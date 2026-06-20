<?php

namespace App\Providers;

use App\Listeners\AutoApproveStudentOnEmailVerified;
use App\Models\Conversation;
use App\Models\JobPost;
use App\Models\MentorshipGroup;
use App\Models\MentorshipRequest;
use App\Models\Message;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('local') && request()->header('X-Forwarded-Proto') === 'https') {
            URL::forceScheme('https');
        }

        Event::listen(Verified::class, AutoApproveStudentOnEmailVerified::class);

        Route::bind('mentorshipRequest', function (string $value) {
            $query = MentorshipRequest::where('id', $value);
            $routeName = request()->route()?->getName() ?? '';

            if (str_starts_with($routeName, 'alumni.mentorship.')) {
                $query->where('alumni_id', auth()->id());
            }

            return $query->firstOrFail();
        });

        Route::bind('jobPost', function (string $value) {
            $query = JobPost::where('id', $value);
            $routeName = request()->route()?->getName() ?? '';

            if (str_starts_with($routeName, 'alumni.jobs.')) {
                $query->where('user_id', auth()->id());
            }

            return $query->firstOrFail();
        });

        Route::bind('mentorshipGroup', function (string $value) {
            $query = MentorshipGroup::where('id', $value);
            $routeName = request()->route()?->getName() ?? '';

            if (str_starts_with($routeName, 'alumni.mentorship-groups.')) {
                $query->where('alumni_id', auth()->id());
            }

            return $query->firstOrFail();
        });

        Route::bind('conversation', function (string $value) {
            $user = auth()->user();
            $query = Conversation::where('id', $value)
                ->where(function ($scope) use ($user) {
                    $scope->where(function ($mentorshipScope) use ($user) {
                        $mentorshipScope->where('type', Conversation::TYPE_MENTORSHIP)
                            ->whereHas('mentorshipRequest', function ($q) use ($user) {
                                if ($user?->isStudent()) {
                                    $q->where('student_id', $user->id);
                                } elseif ($user?->isAlumni()) {
                                    $q->where('alumni_id', $user->id);
                                } else {
                                    $q->whereRaw('1 = 0');
                                }
                            });
                    })->orWhere(function ($peerScope) use ($user) {
                        $peerScope->where('type', Conversation::TYPE_ALUMNI_PEER)
                            ->whereHas('participants', fn ($q) => $q->where('user_id', $user?->id));
                    })->orWhere(function ($groupScope) use ($user) {
                        $groupScope->where('type', Conversation::TYPE_MENTORSHIP_GROUP)
                            ->whereHas('participants', fn ($q) => $q->where('user_id', $user?->id))
                            ->whereHas('mentorshipGroup', function ($groupQuery) {
                                $groupQuery->whereIn('status', ['active', 'completed']);
                            });
                    });
                });

            return $query->firstOrFail();
        });

        Route::bind('message', function (string $value) {
            $conversation = request()->route('conversation');

            if (! $conversation instanceof Conversation) {
                abort(404);
            }

            return Message::withTrashed()
                ->where('conversation_id', $conversation->id)
                ->where('id', $value)
                ->firstOrFail();
        });

        View::composer('layouts.ams', function ($view) {
            $user = auth()->user();

            if ($user && ($user->isStudent() || $user->isAlumni())) {
                $view->with('unreadMessageCount', $user->unreadMessageCount());
            }
        });
    }
}
