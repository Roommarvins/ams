<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Conversation;
use App\Models\ConversationParticipant;
use App\Models\MentorshipGroup;
use App\Models\MentorshipGroupMember;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class MentorshipGroupService
{
    public function create(array $data, User $admin): MentorshipGroup
    {
        return DB::transaction(function () use ($data, $admin) {
            $group = MentorshipGroup::create([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'field_of_interest' => $data['field_of_interest'],
                'max_students' => $data['max_students'] ?? null,
                'status' => MentorshipGroup::STATUS_DRAFT,
                'created_by' => $admin->id,
                'admin_notes' => $data['admin_notes'] ?? null,
            ]);

            AuditLog::record('mentorship_group.created', $group);

            return $group;
        });
    }

    public function assignMentor(MentorshipGroup $group, User $alumni): MentorshipGroup
    {
        if (! $alumni->isAlumni() || ! $alumni->isApproved()) {
            throw new InvalidArgumentException('Mentor must be an approved alumni.');
        }

        return DB::transaction(function () use ($group, $alumni) {
            $locked = MentorshipGroup::lockForUpdate()->findOrFail($group->id);

            $locked->forceFill([
                'alumni_id' => $alumni->id,
                'status' => MentorshipGroup::STATUS_PENDING_MENTOR,
            ])->save();

            AuditLog::record('mentorship_group.mentor_assigned', $locked);

            return $locked->fresh(['mentor', 'members.user']);
        });
    }

    /**
     * @param  array<int>  $studentIds
     */
    public function addStudents(MentorshipGroup $group, array $studentIds): int
    {
        $studentIds = array_values(array_unique(array_map('intval', $studentIds)));

        if ($studentIds === []) {
            return 0;
        }

        $students = User::query()
            ->whereIn('id', $studentIds)
            ->where('role', 'student')
            ->where('status', 'approved')
            ->pluck('id')
            ->all();

        if ($students === []) {
            throw new InvalidArgumentException('No valid approved students selected.');
        }

        return DB::transaction(function () use ($group, $students) {
            $locked = MentorshipGroup::lockForUpdate()->findOrFail($group->id);

            if (in_array($locked->status, [MentorshipGroup::STATUS_COMPLETED, MentorshipGroup::STATUS_CANCELLED], true)) {
                throw new InvalidArgumentException('Cannot add students to a closed group.');
            }

            $existingCount = $locked->members()->count();
            $newIds = array_diff($students, $locked->members()->pluck('user_id')->all());

            if ($newIds === []) {
                return 0;
            }

            if ($locked->max_students !== null && ($existingCount + count($newIds)) > $locked->max_students) {
                throw new InvalidArgumentException('Adding these students would exceed the group maximum.');
            }

            $now = now();
            $rows = array_map(fn (int $userId) => [
                'mentorship_group_id' => $locked->id,
                'user_id' => $userId,
                'role' => 'student',
                'joined_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ], $newIds);

            MentorshipGroupMember::insert($rows);

            return count($newIds);
        });
    }

    public function removeStudent(MentorshipGroup $group, User $student): void
    {
        DB::transaction(function () use ($group, $student) {
            $locked = MentorshipGroup::lockForUpdate()->findOrFail($group->id);

            if (in_array($locked->status, [MentorshipGroup::STATUS_COMPLETED, MentorshipGroup::STATUS_CANCELLED], true)) {
                throw new InvalidArgumentException('Cannot remove students from a closed group.');
            }

            $locked->members()->where('user_id', $student->id)->delete();

            if ($locked->isActive() && $locked->conversation) {
                ConversationParticipant::where('conversation_id', $locked->conversation->id)
                    ->where('user_id', $student->id)
                    ->delete();
            }
        });
    }

    public function acceptAsMentor(MentorshipGroup $group, User $alumni): MentorshipGroup
    {
        return DB::transaction(function () use ($group, $alumni) {
            $locked = MentorshipGroup::lockForUpdate()->findOrFail($group->id);

            if ($locked->alumni_id !== $alumni->id || ! $locked->isPendingMentor()) {
                throw new InvalidArgumentException('This group is not awaiting your acceptance.');
            }

            $locked->forceFill(['status' => MentorshipGroup::STATUS_ACTIVE])->save();
            AuditLog::record('mentorship_group.mentor_accepted', $locked);
            $this->createGroupConversation($locked);

            return $locked->fresh(['mentor', 'members.user', 'conversation']);
        });
    }

    public function declineAsMentor(MentorshipGroup $group, User $alumni): MentorshipGroup
    {
        return DB::transaction(function () use ($group, $alumni) {
            $locked = MentorshipGroup::lockForUpdate()->findOrFail($group->id);

            if ($locked->alumni_id !== $alumni->id || ! $locked->isPendingMentor()) {
                throw new InvalidArgumentException('This group is not awaiting your response.');
            }

            $locked->forceFill([
                'alumni_id' => null,
                'status' => MentorshipGroup::STATUS_DRAFT,
            ])->save();

            AuditLog::record('mentorship_group.mentor_declined', $locked);

            return $locked->fresh(['mentor', 'members.user']);
        });
    }

    public function activate(MentorshipGroup $group): MentorshipGroup
    {
        return DB::transaction(function () use ($group) {
            $locked = MentorshipGroup::lockForUpdate()->findOrFail($group->id);

            if (! $locked->alumni_id) {
                throw new InvalidArgumentException('Assign a mentor before activating the group.');
            }

            $locked->forceFill(['status' => MentorshipGroup::STATUS_ACTIVE])->save();
            $this->createGroupConversation($locked);

            return $locked->fresh(['mentor', 'members.user', 'conversation']);
        });
    }

    public function complete(MentorshipGroup $group): MentorshipGroup
    {
        return DB::transaction(function () use ($group) {
            $locked = MentorshipGroup::lockForUpdate()->findOrFail($group->id);
            $locked->forceFill(['status' => MentorshipGroup::STATUS_COMPLETED])->save();
            AuditLog::record('mentorship_group.completed', $locked);

            return $locked->fresh(['mentor', 'members.user', 'conversation']);
        });
    }

    public function updateStatus(MentorshipGroup $group, string $status): MentorshipGroup
    {
        if (! in_array($status, [
            MentorshipGroup::STATUS_DRAFT,
            MentorshipGroup::STATUS_PENDING_MENTOR,
            MentorshipGroup::STATUS_ACTIVE,
            MentorshipGroup::STATUS_COMPLETED,
            MentorshipGroup::STATUS_CANCELLED,
        ], true)) {
            throw new InvalidArgumentException('Invalid group status.');
        }

        if ($status === MentorshipGroup::STATUS_ACTIVE) {
            return $this->activate($group);
        }

        if ($status === MentorshipGroup::STATUS_COMPLETED) {
            return $this->complete($group);
        }

        return DB::transaction(function () use ($group, $status) {
            $locked = MentorshipGroup::lockForUpdate()->findOrFail($group->id);
            $locked->forceFill(['status' => $status])->save();
            AuditLog::record('mentorship_group.status_updated', $locked);

            return $locked->fresh(['mentor', 'members.user', 'conversation']);
        });
    }

    public function createGroupConversation(MentorshipGroup $group): Conversation
    {
        return DB::transaction(function () use ($group) {
            $locked = MentorshipGroup::lockForUpdate()->findOrFail($group->id);

            $conversation = Conversation::firstOrCreate(
                [
                    'type' => Conversation::TYPE_MENTORSHIP_GROUP,
                    'mentorship_group_id' => $locked->id,
                ],
                [
                    'mentorship_request_id' => null,
                    'peer_user_low_id' => null,
                    'peer_user_high_id' => null,
                ]
            );

            $participantIds = $locked->members()->pluck('user_id')->all();

            if ($locked->alumni_id) {
                $participantIds[] = $locked->alumni_id;
            }

            foreach (array_unique($participantIds) as $userId) {
                ConversationParticipant::firstOrCreate([
                    'conversation_id' => $conversation->id,
                    'user_id' => $userId,
                ]);
            }

            if ($conversation->wasRecentlyCreated) {
                AuditLog::record('conversation.mentorship_group.created', $conversation);
            }

            return $conversation;
        });
    }
}
