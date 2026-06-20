<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PendingUserListRequest;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Http\Requests\Admin\UserListRequest;
use App\Models\AlumniProfile;
use App\Models\AuditLog;
use App\Models\StudentProfile;
use App\Models\User;
use App\Notifications\UserRegistrationApproved;
use App\Notifications\UserRegistrationRejected;
use App\Services\AvatarUploadService;
use App\Services\StudentVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(UserListRequest $request): View
    {
        $this->authorize('viewAny', User::class);

        $validated = $request->validated();

        $query = User::query()->orderBy('name');

        if (! empty($validated['search'])) {
            $search = $validated['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('htu_index_number', 'like', "%{$search}%");
            });
        }

        if (! empty($validated['role'])) {
            $query->where('role', $validated['role']);
        }

        if (! empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        return view('admin.users.index', [
            'users' => $query->paginate(15)->withQueryString(),
            'filters' => $validated,
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('admin.users.create');
    }

    public function store(
        StoreUserRequest $request,
        StudentVerificationService $studentVerificationService,
        AvatarUploadService $avatarUpload,
    ): RedirectResponse {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $htuIndex = $validated['role'] === 'student'
            ? $studentVerificationService->extractIndexFromEmail($validated['email'])
            : ($validated['htu_index_number'] ?? null);

        $avatarPath = $avatarUpload->store($request->file('avatar'));

        $user->forceFill([
            'role' => $validated['role'],
            'status' => $validated['status'],
            'htu_index_number' => $htuIndex,
            'email_verified_at' => $validated['status'] === 'approved' ? now() : null,
            'avatar_path' => $avatarPath ?? $user->avatar_path,
        ])->save();

        $this->syncRoleProfile($user, $validated);

        AuditLog::record('user.created', $user);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "{$user->name} has been created.");
    }

    public function edit(User $user): View
    {
        $this->authorize('update', $user);

        $user->load(['alumniProfile', 'studentProfile']);

        return view('admin.users.edit', compact('user'));
    }

    public function update(
        UpdateUserRequest $request,
        User $user,
        StudentVerificationService $studentVerificationService,
        AvatarUploadService $avatarUpload,
    ): RedirectResponse {
        $validated = $request->validated();

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $htuIndex = $validated['role'] === 'student'
            ? $studentVerificationService->extractIndexFromEmail($validated['email'])
            : ($validated['htu_index_number'] ?? null);

        $avatarPath = $avatarUpload->store($request->file('avatar'), $user->avatar_path);
        if ($avatarPath) {
            $user->avatar_path = $avatarPath;
        }

        $user->forceFill([
            'role' => $validated['role'],
            'status' => $validated['status'],
            'htu_index_number' => $htuIndex,
        ]);

        if ($validated['status'] === 'approved' && ! $user->email_verified_at) {
            $user->email_verified_at = now();
        }

        $user->save();

        $this->syncRoleProfile($user, $validated);

        AuditLog::record('user.updated', $user);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "{$user->name} has been updated.");
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->authorize('delete', $user);

        $name = $user->name;

        AuditLog::record('user.deleted', $user);

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "{$name} has been deleted.");
    }

    public function pending(PendingUserListRequest $request): View
    {
        $this->authorize('viewAny', User::class);

        $validated = $request->validated();

        $query = User::where('status', 'pending')
            ->whereIn('role', ['alumni', 'student'])
            ->orderBy('created_at');

        if (! empty($validated['search'])) {
            $search = $validated['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('htu_index_number', 'like', "%{$search}%");
            });
        }

        return view('admin.users.pending', [
            'users' => $query->paginate(15)->withQueryString(),
            'filters' => $validated,
        ]);
    }

    public function approve(User $user): RedirectResponse
    {
        $this->authorize('approve', $user);

        $user->forceFill(['status' => 'approved'])->save();

        AuditLog::record('user.approved', $user);

        $user->notify(new UserRegistrationApproved);

        return back()->with('success', "{$user->name} has been approved and notified by email.");
    }

    public function reject(User $user): RedirectResponse
    {
        $this->authorize('reject', $user);

        $user->forceFill(['status' => 'rejected'])->save();

        AuditLog::record('user.rejected', $user);

        $user->notify(new UserRegistrationRejected);

        return back()->with('success', "{$user->name} has been rejected and notified by email.");
    }

    private function syncRoleProfile(User $user, array $validated): void
    {
        if ($validated['role'] === 'alumni') {
            AlumniProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'bio' => $validated['bio'] ?? null,
                    'company' => $validated['company'] ?? null,
                    'job_title' => $validated['job_title'] ?? null,
                    'department' => $validated['department'] ?? null,
                    'programme' => $validated['programme'] ?? null,
                    'graduation_year' => $validated['graduation_year'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                    'location' => $validated['location'] ?? null,
                    'industry' => $validated['industry'] ?? null,
                ],
            );
        }

        if ($validated['role'] === 'student') {
            StudentProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'department' => $validated['student_department'] ?? null,
                    'program' => $validated['student_program'] ?? null,
                    'level' => $validated['student_level'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                ],
            );
        }
    }
}
