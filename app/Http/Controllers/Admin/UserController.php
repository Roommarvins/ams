<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PendingUserListRequest;
use App\Http\Requests\Admin\UserListRequest;
use App\Models\AuditLog;
use App\Models\User;
use App\Notifications\UserRegistrationApproved;
use App\Notifications\UserRegistrationRejected;
use Illuminate\Http\RedirectResponse;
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
}
