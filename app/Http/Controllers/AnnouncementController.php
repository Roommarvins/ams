<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAnnouncementCommentRequest;
use App\Models\Announcement;
use App\Models\AnnouncementComment;
use App\Models\AnnouncementLike;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Announcement::class);

        return view('announcements.index', [
            'announcements' => Announcement::published()
                ->with('creator')
                ->withCount(['likes', 'comments'])
                ->latest('published_at')
                ->paginate(10),
        ]);
    }

    public function show(Announcement $announcement): View
    {
        $this->authorize('view', $announcement);

        $announcement->load([
            'creator',
            'comments.user',
        ])->loadCount(['likes', 'comments']);

        return view('announcements.show', [
            'announcement' => $announcement,
            'liked' => $announcement->isLikedBy(auth()->user()),
        ]);
    }

    public function toggleLike(Announcement $announcement): RedirectResponse
    {
        $this->authorize('like', $announcement);

        $existing = AnnouncementLike::where('announcement_id', $announcement->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existing) {
            $existing->delete();
        } else {
            AnnouncementLike::create([
                'announcement_id' => $announcement->id,
                'user_id' => auth()->id(),
            ]);
        }

        return back();
    }

    public function storeComment(StoreAnnouncementCommentRequest $request, Announcement $announcement): RedirectResponse
    {
        $this->authorize('comment', $announcement);

        AnnouncementComment::create([
            'announcement_id' => $announcement->id,
            'user_id' => auth()->id(),
            'body' => $request->validated('body'),
        ]);

        return back()->with('success', 'Comment posted.');
    }

    public function destroyComment(Announcement $announcement, AnnouncementComment $comment): RedirectResponse
    {
        if ($comment->announcement_id !== $announcement->id) {
            abort(404);
        }

        $this->authorize('delete', $comment);

        $comment->delete();

        return back()->with('success', 'Comment deleted.');
    }
}
