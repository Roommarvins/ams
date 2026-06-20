<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAnnouncementCommentRequest;
use App\Models\Announcement;
use App\Models\AnnouncementComment;
use App\Models\AnnouncementLike;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Announcement::class);

        $user = auth()->user();
        $announcements = Announcement::published()
            ->with('creator')
            ->withCount(['likes', 'comments'])
            ->latest('published_at')
            ->paginate(10);

        $announcementIds = $announcements->getCollection()->pluck('id');
        $knownConnectionIds = $user->knownConnectionUserIds();

        $likedIds = AnnouncementLike::query()
            ->where('user_id', $user->id)
            ->whereIn('announcement_id', $announcementIds)
            ->pluck('announcement_id');

        $knownLikerSummaries = $this->buildKnownLikerSummaries($announcementIds, $knownConnectionIds);

        return view('announcements.index', [
            'announcements' => $announcements,
            'likedIds' => $likedIds,
            'knownLikerSummaries' => $knownLikerSummaries,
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

    public function toggleLike(Announcement $announcement): RedirectResponse|JsonResponse
    {
        $this->authorize('like', $announcement);

        $existing = AnnouncementLike::where('announcement_id', $announcement->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            AnnouncementLike::create([
                'announcement_id' => $announcement->id,
                'user_id' => auth()->id(),
            ]);
            $liked = true;
        }

        if (request()->wantsJson()) {
            return response()->json([
                'liked' => $liked,
                'count' => $announcement->likes()->count(),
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

    /**
     * @param  Collection<int, int>  $announcementIds
     * @param  Collection<int, int>  $knownConnectionIds
     * @return array<int, string>
     */
    private function buildKnownLikerSummaries(Collection $announcementIds, Collection $knownConnectionIds): array
    {
        if ($announcementIds->isEmpty() || $knownConnectionIds->isEmpty()) {
            return [];
        }

        $likes = AnnouncementLike::query()
            ->with('user:id,name')
            ->whereIn('announcement_id', $announcementIds)
            ->whereIn('user_id', $knownConnectionIds)
            ->latest()
            ->get()
            ->groupBy('announcement_id');

        $summaries = [];

        foreach ($likes as $announcementId => $announcementLikes) {
            $firstNames = $announcementLikes
                ->take(3)
                ->map(fn (AnnouncementLike $like) => explode(' ', trim($like->user->name))[0] ?? $like->user->name)
                ->all();

            $summary = User::formatKnownLikerSummary($firstNames);

            if ($summary) {
                $summaries[$announcementId] = $summary;
            }
        }

        return $summaries;
    }
}
