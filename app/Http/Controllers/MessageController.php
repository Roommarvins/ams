<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Http\Requests\ToggleReactionRequest;
use App\Http\Requests\UpdateMessageRequest;
use App\Http\Requests\VotePollRequest;
use App\Models\AuditLog;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\MessagePollVote;
use App\Models\MessageReaction;
use App\Services\ChatAttachmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use InvalidArgumentException;

class MessageController extends Controller
{
    public function __construct(
        private ChatAttachmentService $attachments
    ) {}

    public function store(StoreMessageRequest $request, Conversation $conversation): RedirectResponse|JsonResponse
    {
        $this->authorize('sendMessage', $conversation);

        $type = $request->input('type', Message::TYPE_TEXT);
        $metadata = null;
        $body = $request->validated('body');

        if (in_array($type, [Message::TYPE_IMAGE, Message::TYPE_FILE, Message::TYPE_VOICE], true)) {
            try {
                $stored = $this->attachments->store($request->file('attachment'), $conversation, $type);
            } catch (InvalidArgumentException $e) {
                return $this->jsonOrRedirect($request, $conversation, null, $e->getMessage(), 422);
            }
            $metadata = $stored;

            if ($type === Message::TYPE_VOICE) {
                $metadata['duration'] = (float) $request->input('voice_duration', 0);
                $maxSeconds = (int) config('ams.chat.max_voice_seconds', 120);
                if ($metadata['duration'] > $maxSeconds) {
                    return $this->jsonOrRedirect($request, $conversation, null, 'Voice note exceeds the maximum length.', 422);
                }

                if ($request->filled('waveform')) {
                    $waveform = json_decode($request->input('waveform'), true);
                    if (is_array($waveform)) {
                        $metadata['waveform'] = array_values(array_map(
                            static fn ($value) => max(0, min(1, (float) $value)),
                            array_slice($waveform, 0, 48)
                        ));
                    }
                }
            }

            $body = $body ?: match ($type) {
                Message::TYPE_IMAGE => 'Photo',
                Message::TYPE_FILE => $stored['original_name'] ?? 'File',
                Message::TYPE_VOICE => 'Voice message',
                default => '',
            };
        }

        if ($type === Message::TYPE_POLL) {
            $body = $request->input('poll_question');
            $metadata = [
                'question' => $request->input('poll_question'),
                'options' => array_values($request->input('poll_options', [])),
            ];
        }

        $message = $conversation->messages()->create([
            'user_id' => auth()->id(),
            'reply_to_message_id' => $request->validated('reply_to_id'),
            'body' => $body,
            'type' => $type,
            'metadata' => $metadata,
        ]);

        $message->load(['user:id,name', 'replyTo.user:id,name']);

        $auditAction = $conversation->isAlumniPeer() ? 'peer.message.sent' : 'message.sent';
        AuditLog::record($auditAction, $message);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => $message->toChatArray(auth()->user()),
            ], 201);
        }

        return redirect()->route('chat.show', $conversation)
            ->with('success', 'Message sent.');
    }

    public function index(Conversation $conversation): JsonResponse
    {
        $this->authorize('view', $conversation);

        $viewer = auth()->user();
        $afterId = request()->integer('after_id', 0);
        $updatedSince = request()->string('updated_since')->toString();

        $eager = ['user:id,name', 'replyTo.user:id,name', 'reactions', 'pollVotes'];

        $newMessages = $conversation->messages()
            ->withTrashed()
            ->with($eager)
            ->when($afterId > 0, fn ($query) => $query->where('id', '>', $afterId))
            ->orderBy('id')
            ->get()
            ->map(fn (Message $message) => $message->toChatArray($viewer));

        $updates = collect();

        if ($updatedSince !== '') {
            try {
                $since = Carbon::parse($updatedSince);
            } catch (\Throwable) {
                $since = null;
            }

            if ($since) {
                $updates = $conversation->messages()
                    ->withTrashed()
                    ->with($eager)
                    ->where(function ($query) use ($since) {
                        $query->where('updated_at', '>', $since)
                            ->orWhere('edited_at', '>', $since)
                            ->orWhere('deleted_at', '>', $since)
                            ->orWhereHas('reactions', fn ($reactionQuery) => $reactionQuery->where('updated_at', '>', $since))
                            ->orWhereHas('pollVotes', fn ($voteQuery) => $voteQuery->where('updated_at', '>', $since));
                    })
                    ->orderBy('id')
                    ->get()
                    ->map(fn (Message $message) => $message->toChatArray($viewer));
            }
        }

        if ($newMessages->isNotEmpty()) {
            app(\App\Services\ConversationService::class)
                ->markMessagesAsRead($conversation, $viewer);
        }

        return response()->json([
            'messages' => $newMessages->values(),
            'updates' => $updates->values(),
            'server_time' => now()->toIso8601String(),
        ]);
    }

    public function update(UpdateMessageRequest $request, Conversation $conversation, Message $message): JsonResponse
    {
        $this->authorize('update', [$message, $conversation]);

        $message->update([
            'body' => $request->validated('body'),
            'edited_at' => now(),
        ]);

        $message->load(['user:id,name', 'replyTo.user:id,name', 'reactions', 'pollVotes']);

        return response()->json([
            'message' => $message->toChatArray(auth()->user()),
        ]);
    }

    public function destroy(Conversation $conversation, Message $message): JsonResponse
    {
        $this->authorize('delete', [$message, $conversation]);

        $message->delete();

        AuditLog::record('message.deleted', $message);

        $message->load(['user:id,name', 'replyTo.user:id,name', 'reactions', 'pollVotes']);

        return response()->json([
            'message' => $message->toChatArray(auth()->user()),
        ]);
    }

    public function vote(VotePollRequest $request, Conversation $conversation, Message $message): JsonResponse
    {
        $this->authorize('vote', [$message, $conversation]);

        $optionIndex = (int) $request->validated('option_index');
        $options = $message->metadata['options'] ?? [];

        if (! array_key_exists($optionIndex, $options)) {
            return response()->json(['message' => 'Invalid poll option.'], 422);
        }

        MessagePollVote::updateOrCreate(
            [
                'message_id' => $message->id,
                'user_id' => auth()->id(),
            ],
            ['option_index' => $optionIndex]
        );

        $message->load(['user:id,name', 'replyTo.user:id,name', 'reactions', 'pollVotes']);

        return response()->json([
            'message' => $message->toChatArray(auth()->user()),
        ]);
    }

    public function toggleReaction(ToggleReactionRequest $request, Conversation $conversation, Message $message): JsonResponse
    {
        $this->authorize('react', [$message, $conversation]);

        $emoji = $request->validated('emoji');

        $existing = MessageReaction::query()
            ->where('message_id', $message->id)
            ->where('user_id', auth()->id())
            ->where('emoji', $emoji)
            ->first();

        if ($existing) {
            $existing->delete();
        } else {
            MessageReaction::create([
                'message_id' => $message->id,
                'user_id' => auth()->id(),
                'emoji' => $emoji,
            ]);
        }

        $message->load(['user:id,name', 'replyTo.user:id,name', 'reactions', 'pollVotes']);

        return response()->json([
            'message' => $message->toChatArray(auth()->user()),
        ]);
    }

    private function jsonOrRedirect(
        StoreMessageRequest $request,
        Conversation $conversation,
        ?Message $message,
        string $error,
        int $status = 422
    ): RedirectResponse|JsonResponse {
        if ($request->wantsJson()) {
            return response()->json(['message' => $error], $status);
        }

        return redirect()->route('chat.show', $conversation)->withErrors(['body' => $error]);
    }
}
