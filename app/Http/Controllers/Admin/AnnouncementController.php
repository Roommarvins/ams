<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Http\Requests\Admin\UpdateAnnouncementRequest;
use App\Models\Announcement;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Announcement::class);

        return view('admin.announcements.index', [
            'announcements' => Announcement::with('creator')->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Announcement::class);

        return view('admin.announcements.create');
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $this->authorize('create', Announcement::class);

        $data = [
            'title' => $request->title,
            'body' => $request->body,
            'created_by' => auth()->id(),
            'published_at' => $request->boolean('publish') ? now() : null,
        ];

        if ($request->hasFile('cover_image')) {
            $data['cover_image_path'] = $request->file('cover_image')->store('announcements/covers', 'public');
        }

        $announcement = new Announcement;
        $announcement->forceFill($data)->save();

        AuditLog::record('announcement.created', $announcement);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement created successfully.');
    }

    public function edit(Announcement $announcement): View
    {
        $this->authorize('update', $announcement);

        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $this->authorize('update', $announcement);

        $data = [
            'title' => $request->title,
            'body' => $request->body,
            'published_at' => $request->boolean('publish')
                ? ($announcement->published_at ?? now())
                : null,
        ];

        if ($request->hasFile('cover_image')) {
            if ($announcement->cover_image_path) {
                Storage::disk('public')->delete($announcement->cover_image_path);
            }

            $data['cover_image_path'] = $request->file('cover_image')->store('announcements/covers', 'public');
        }

        $announcement->update($data);

        AuditLog::record('announcement.updated', $announcement);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement updated successfully.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $this->authorize('delete', $announcement);

        AuditLog::record('announcement.deleted', $announcement);

        if ($announcement->cover_image_path) {
            Storage::disk('public')->delete($announcement->cover_image_path);
        }

        $announcement->delete();

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Announcement deleted successfully.');
    }

    public function publish(Announcement $announcement): RedirectResponse
    {
        $this->authorize('update', $announcement);

        $announcement->update(['published_at' => now()]);

        AuditLog::record('announcement.published', $announcement);

        return back()->with('success', 'Announcement published.');
    }
}
