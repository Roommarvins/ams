<?php

namespace App\Http\Controllers\Alumni;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AlumniSuggestionService;
use App\Services\ConversationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NetworkController extends Controller
{
    public function __construct(
        private AlumniSuggestionService $suggestionService,
        private ConversationService $conversationService
    ) {}

    public function index(Request $request): View
    {
        $viewer = auth()->user();

        $alumniQuery = User::approvedAlumni()
            ->where('id', '!=', $viewer->id)
            ->with('alumniProfile')
            ->orderBy('name');

        $search = $request->string('search')->trim()->toString();
        $department = $request->string('department')->trim()->toString();
        $year = $request->string('year')->trim()->toString();

        if ($department !== '') {
            $alumniQuery->whereHas('alumniProfile', fn ($query) => $query->where('department', 'like', '%'.$department.'%'));
        }

        if ($year !== '') {
            $alumniQuery->whereHas('alumniProfile', fn ($query) => $query->where('graduation_year', $year));
        }

        if ($search !== '') {
            $alumniQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhereHas('alumniProfile', function ($profileQuery) use ($search) {
                        $profileQuery->where('company', 'like', '%'.$search.'%')
                            ->orWhere('job_title', 'like', '%'.$search.'%')
                            ->orWhere('programme', 'like', '%'.$search.'%');
                    });
            });
        }

        return view('alumni.network.index', [
            'suggestions' => $this->suggestionService->scoreAndRank($viewer),
            'alumni' => $alumniQuery->paginate(12)->withQueryString(),
            'filters' => [
                'search' => $search,
                'department' => $department,
                'year' => $year,
            ],
        ]);
    }

    public function message(User $user): RedirectResponse
    {
        $viewer = auth()->user();

        $this->authorize('messageAsAlumniPeer', $user);

        $conversation = $this->conversationService->findOrCreateAlumniPeerConversation($viewer, $user);

        return redirect()->route('conversations.show', $conversation);
    }
}
