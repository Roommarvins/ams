<?php

use App\Http\Controllers\Admin\AdminSearchController;
use App\Http\Controllers\Admin\AlumniDirectoryController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\AnnouncementSubmissionController as AdminAnnouncementSubmissionController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\DonationController as AdminDonationController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\JobPostController as AdminJobPostController;
use App\Http\Controllers\Admin\MentorshipGroupController as AdminMentorshipGroupController;
use App\Http\Controllers\Admin\MentorshipRequestController as AdminMentorshipRequestController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VerifiedGraduateController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Alumni\AnnouncementSubmissionController as AlumniAnnouncementSubmissionController;
use App\Http\Controllers\Alumni\DonationController as AlumniDonationController;
use App\Http\Controllers\Alumni\JobPostController as AlumniJobPostController;
use App\Http\Controllers\Alumni\MentorshipGroupController as AlumniMentorshipGroupController;
use App\Http\Controllers\Alumni\MentorshipRequestController as AlumniMentorshipRequestController;
use App\Http\Controllers\Alumni\NetworkController;
use App\Http\Controllers\AlumniDashboardController;
use App\Http\Controllers\AlumniProfileController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AwaitingApprovalController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\JobPostController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PaystackWebhookController;
use App\Http\Controllers\PortalSearchController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\MentorshipGroupController as StudentMentorshipGroupController;
use App\Http\Controllers\Student\MentorshipRequestController as StudentMentorshipRequestController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\StudentProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect(auth()->user()->homeRoute());
    }

    return app(WelcomeController::class)();
})->name('welcome');

Route::post('/paystack/webhook', [PaystackWebhookController::class, 'handle'])->name('paystack.webhook');

Route::middleware('auth')->group(function () {
    Route::get('/awaiting-approval', AwaitingApprovalController::class)
        ->middleware('verified')
        ->name('awaiting-approval');

    Route::middleware(['verified', 'approved'])->group(function () {
        Route::get('/admin/dashboard', AdminDashboardController::class)
            ->middleware('admin')
            ->name('admin.dashboard');

        Route::get('/alumni/dashboard', AlumniDashboardController::class)
            ->middleware('alumni')
            ->name('alumni.dashboard');

        Route::get('/student/dashboard', StudentDashboardController::class)
            ->middleware('student')
            ->name('student.dashboard');

        Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
        Route::get('/announcements/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');
        Route::post('/announcements/{announcement}/like', [AnnouncementController::class, 'toggleLike'])->name('announcements.like');
        Route::post('/announcements/{announcement}/comments', [AnnouncementController::class, 'storeComment'])
            ->middleware('throttle:10,1')
            ->name('announcements.comments.store');
        Route::delete('/announcements/{announcement}/comments/{comment}', [AnnouncementController::class, 'destroyComment'])
            ->name('announcements.comments.destroy');

        Route::get('/events', [EventController::class, 'index'])->name('events.index');
        Route::get('/events/calendar', [EventController::class, 'calendar'])->name('events.calendar');
        Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
        Route::get('/events/{event}/rsvp/confirm', [EventController::class, 'confirmRsvp'])->name('events.rsvp.confirm');
        Route::post('/events/{event}/rsvp', [EventController::class, 'rsvp'])->name('events.rsvp');
        Route::post('/events/{event}/paystack/initialize', [EventController::class, 'initializePaystack'])
            ->middleware('throttle:10,1')
            ->name('events.paystack.initialize');
        Route::get('/events/{event}/paystack/callback', [EventController::class, 'paystackCallback'])->name('events.paystack.callback');

        Route::get('/jobs', [JobPostController::class, 'index'])->name('jobs.index');
        Route::get('/jobs/{jobPost}', [JobPostController::class, 'show'])->name('jobs.show');

        Route::get('/portal/search', PortalSearchController::class)
            ->middleware('throttle:30,1')
            ->name('portal.search');

        Route::get('/chat', [ConversationController::class, 'index'])->name('chat.index');
        Route::get('/chat/{conversation}', [ConversationController::class, 'show'])->name('chat.show');
        Route::post('/chat/{conversation}/messages', [MessageController::class, 'store'])
            ->middleware('throttle:30,1')
            ->name('chat.messages.store');
        Route::get('/chat/{conversation}/messages', [MessageController::class, 'index'])
            ->name('chat.messages.index');
        Route::patch('/chat/{conversation}/messages/{message}', [MessageController::class, 'update'])
            ->middleware('throttle:30,1')
            ->name('chat.messages.update');
        Route::delete('/chat/{conversation}/messages/{message}', [MessageController::class, 'destroy'])
            ->middleware('throttle:30,1')
            ->name('chat.messages.destroy');
        Route::post('/chat/{conversation}/messages/{message}/vote', [MessageController::class, 'vote'])
            ->middleware('throttle:30,1')
            ->name('chat.messages.vote');
        Route::post('/chat/{conversation}/messages/{message}/reactions', [MessageController::class, 'toggleReaction'])
            ->middleware('throttle:60,1')
            ->name('chat.messages.reactions');

        Route::get('/conversations', [ConversationController::class, 'redirectIndex'])->name('conversations.index');
        Route::get('/conversations/{conversation}', [ConversationController::class, 'redirectShow'])->name('conversations.show');
        Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store'])
            ->middleware('throttle:30,1')
            ->name('conversations.messages.store');
        Route::get('/conversations/{conversation}/messages', [MessageController::class, 'index'])
            ->name('conversations.messages.index');
        Route::patch('/conversations/{conversation}/messages/{message}', [MessageController::class, 'update'])
            ->middleware('throttle:30,1')
            ->name('conversations.messages.update');
        Route::delete('/conversations/{conversation}/messages/{message}', [MessageController::class, 'destroy'])
            ->middleware('throttle:30,1')
            ->name('conversations.messages.destroy');
        Route::post('/conversations/{conversation}/messages/{message}/vote', [MessageController::class, 'vote'])
            ->middleware('throttle:30,1')
            ->name('conversations.messages.vote');
        Route::post('/conversations/{conversation}/messages/{message}/reactions', [MessageController::class, 'toggleReaction'])
            ->middleware('throttle:60,1')
            ->name('conversations.messages.reactions');

        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::patch('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
            Route::get('/search', AdminSearchController::class)
                ->middleware('throttle:30,1')
                ->name('search');

            Route::get('/users/pending', [AdminUserController::class, 'pending'])->name('users.pending');
            Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
            Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
            Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
            Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
            Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
            Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
            Route::patch('/users/{user}/approve', [AdminUserController::class, 'approve'])->name('users.approve');
            Route::patch('/users/{user}/reject', [AdminUserController::class, 'reject'])->name('users.reject');

            Route::get('/alumni', [AlumniDirectoryController::class, 'index'])->name('alumni.index');

            Route::resource('announcements', AdminAnnouncementController::class)->except(['show']);
            Route::patch('/announcements/{announcement}/publish', [AdminAnnouncementController::class, 'publish'])->name('announcements.publish');

            Route::get('/announcement-submissions', [AdminAnnouncementSubmissionController::class, 'index'])->name('announcement-submissions.index');
            Route::patch('/announcement-submissions/{announcementSubmission}/approve', [AdminAnnouncementSubmissionController::class, 'approve'])->name('announcement-submissions.approve');
            Route::patch('/announcement-submissions/{announcementSubmission}/reject', [AdminAnnouncementSubmissionController::class, 'reject'])->name('announcement-submissions.reject');

            Route::resource('mentorship-groups', AdminMentorshipGroupController::class);
            Route::post('/mentorship-groups/{mentorshipGroup}/students', [AdminMentorshipGroupController::class, 'addStudents'])->name('mentorship-groups.students.store');
            Route::delete('/mentorship-groups/{mentorshipGroup}/students/{user}', [AdminMentorshipGroupController::class, 'removeStudent'])->name('mentorship-groups.students.destroy');
            Route::patch('/mentorship-groups/{mentorshipGroup}/assign-mentor', [AdminMentorshipGroupController::class, 'assignMentor'])->name('mentorship-groups.assign-mentor');

            Route::resource('events', AdminEventController::class);

            Route::resource('jobs', AdminJobPostController::class)
                ->except(['show'])
                ->parameters(['jobs' => 'jobPost']);

            Route::get('/mentorship', [AdminMentorshipRequestController::class, 'index'])->name('mentorship.index');
            Route::delete('/mentorship/{mentorshipRequest}', [AdminMentorshipRequestController::class, 'destroy'])->name('mentorship.destroy');

            Route::get('/donations/export', [AdminDonationController::class, 'export'])->name('donations.export');
            Route::get('/donations/{donation}/receipt', [AdminDonationController::class, 'receipt'])->name('donations.receipt');
            Route::patch('/donations/{donation}/void', [AdminDonationController::class, 'void'])->name('donations.void');
            Route::patch('/donations/{donation}/confirm', [AdminDonationController::class, 'confirm'])->name('donations.confirm');
            Route::resource('donations', AdminDonationController::class)->except(['show']);

            Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
            Route::get('/reports/export/alumni', [AdminReportController::class, 'exportAlumni'])->name('reports.export.alumni');
            Route::get('/reports/export/donations', [AdminReportController::class, 'exportDonations'])->name('reports.export.donations');

            Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

            Route::get('/verified-graduates', [VerifiedGraduateController::class, 'index'])->name('verified-graduates.index');
            Route::post('/verified-graduates/import', [VerifiedGraduateController::class, 'import'])->name('verified-graduates.import');
            Route::post('/verified-graduates/import/htu-website', [VerifiedGraduateController::class, 'importFromHtuWebsite'])->name('verified-graduates.import.htu-website');
            Route::post('/verified-graduates/import/bundled-csv', [VerifiedGraduateController::class, 'importBundledCsv'])->name('verified-graduates.import.bundled-csv');
        });

        Route::middleware('alumni')->prefix('alumni')->name('alumni.')->group(function () {
            Route::get('/profile', [AlumniProfileController::class, 'edit'])->name('profile.edit');
            Route::put('/profile', [AlumniProfileController::class, 'update'])->name('profile.update');

            Route::resource('jobs', AlumniJobPostController::class)
                ->except(['show'])
                ->parameters(['jobs' => 'jobPost']);

            Route::get('/mentorship', [AlumniMentorshipRequestController::class, 'index'])->name('mentorship.index');
            Route::patch('/mentorship/{mentorshipRequest}/accept', [AlumniMentorshipRequestController::class, 'accept'])->name('mentorship.accept');
            Route::patch('/mentorship/{mentorshipRequest}/decline', [AlumniMentorshipRequestController::class, 'decline'])->name('mentorship.decline');

            Route::get('/mentorship-groups', fn () => redirect()->route('chat.index', ['filter' => 'mentorship_group']))
                ->name('mentorship-groups.index');
            Route::patch('/mentorship-groups/{mentorshipGroup}/accept', [AlumniMentorshipGroupController::class, 'accept'])->name('mentorship-groups.accept');
            Route::patch('/mentorship-groups/{mentorshipGroup}/decline', [AlumniMentorshipGroupController::class, 'decline'])->name('mentorship-groups.decline');

            Route::get('/announcement-submissions', [AlumniAnnouncementSubmissionController::class, 'index'])->name('announcement-submissions.index');
            Route::get('/announcement-submissions/create', [AlumniAnnouncementSubmissionController::class, 'create'])->name('announcement-submissions.create');
            Route::post('/announcement-submissions', [AlumniAnnouncementSubmissionController::class, 'store'])->name('announcement-submissions.store');

            Route::get('/network', [NetworkController::class, 'index'])->name('network.index');
            Route::post('/network/{user}/message', [NetworkController::class, 'message'])->name('network.message');

            Route::get('/donations', [AlumniDonationController::class, 'index'])->name('donations.index');
            Route::get('/donations/create', [AlumniDonationController::class, 'create'])->name('donations.create');
            Route::post('/donations/store-manual', [AlumniDonationController::class, 'storeManual'])->name('donations.store-manual');
            Route::get('/donations/{donation}/receipt', [AlumniDonationController::class, 'receipt'])->name('donations.receipt');
            Route::post('/donations/paystack/initialize', [AlumniDonationController::class, 'initializePaystack'])
                ->middleware('throttle:10,1')
                ->name('donations.paystack.initialize');
            Route::get('/donations/paystack/callback', [AlumniDonationController::class, 'paystackCallback'])->name('donations.paystack.callback');
        });

        Route::middleware('student')->prefix('student')->name('student.')->group(function () {
            Route::get('/profile', [StudentProfileController::class, 'edit'])->name('profile.edit');
            Route::put('/profile', [StudentProfileController::class, 'update'])->name('profile.update');

            Route::get('/mentorship', [StudentMentorshipRequestController::class, 'index'])->name('mentorship.index');
            Route::get('/mentorship/alumni/search', [StudentMentorshipRequestController::class, 'searchAlumni'])
                ->middleware('throttle:30,1')
                ->name('mentorship.alumni.search');
            Route::post('/mentorship', [StudentMentorshipRequestController::class, 'store'])->name('mentorship.store');

            Route::get('/mentorship-groups', fn () => redirect()->route('chat.index', ['filter' => 'mentorship_group']))
                ->name('mentorship-groups.index');
        });
    });
});

Route::get('/dashboard', function () {
    return redirect(auth()->user()?->homeRoute() ?? '/');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';
