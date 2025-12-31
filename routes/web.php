<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

//public
Route::get('/', function () {
    return view('about');
});

//USER AUTH (guest / auth)
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

//USER PANEL (auth)
use App\Http\Controllers\{
    HomeController,
    ProjectController,
    TaskController,
    TodoController,
    IdeaController,
    CalendarController,
    UserReportController,
    SettingsController,
    TrashController,
    GoogleCalendarController,
    UserNotificationController,
    UserErrorReportController,
};

Route::middleware(['auth', 'user.only', 'check.status', 'check.maintenance'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Notification
    Route::get('/api/notifications', [UserNotificationController::class, 'getNotifications']);
    Route::delete('/api/notifications/delete-all', [UserNotificationController::class, 'deleteAll']);
    Route::post('/api/notifications/mark-all-read', [UserNotificationController::class, 'markAllRead']);
    Route::post('/api/notifications/{id}/mark-read', [UserNotificationController::class, 'markAsRead']);
    Route::delete('/api/notifications/{id}', [UserNotificationController::class, 'destroy']);

    // Home overview 
    Route::resource('projects', ProjectController::class)->except(['show']);
    Route::resource('tasks', TaskController::class)->except(['show']);
    Route::resource('todos', TodoController::class)->except(['show']);

    // Idea
    Route::get('/ideas', [IdeaController::class, 'index'])->name('ideas.index');
    Route::post('/ideas/quick', [IdeaController::class, 'storeQuick'])->name('ideas.quick.store');
    Route::post('/ideas/{idea}/update-inline', [IdeaController::class, 'updateInline'])->name('ideas.updateInline');
    Route::get('/ideas/{idea}/convert', [IdeaController::class, 'convert'])->name('ideas.convert');
    Route::post('/ideas/{idea}/convert', [IdeaController::class, 'handleConvert'])->name('ideas.handleConvert');
    Route::delete('/ideas/{idea}', [IdeaController::class, 'destroy'])->name('ideas.destroy');

    // Calendar
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');

    // Google Calendar
    Route::prefix('google-calendar')->group(function () {
        Route::get('/connect', [GoogleCalendarController::class, 'redirect'])->name('google.connect');
        Route::get('/callback', [GoogleCalendarController::class, 'callback'])->name('google.callback');
        Route::post('/disconnect', [GoogleCalendarController::class, 'disconnect'])->name('google.disconnect');
    });

    // Reports
    Route::get('/reports', [UserReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [UserReportController::class, 'export'])->name('reports.export');

    // Trash
    Route::get('/trash', [TrashController::class, 'index'])->name('trash');
    Route::post('/trash/projects/{project}/restore', [TrashController::class, 'restoreProject'])->name('trash.projects.restore');
    Route::post('/trash/tasks/{task}/restore', [TrashController::class, 'restoreTask'])->name('trash.tasks.restore');

    // Settings
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings/update-avatar', [SettingsController::class, 'updateAvatar'])->name('settings.updateAvatar');
    Route::post('/settings/name', [SettingsController::class, 'updateName'])->name('settings.updateName');
    Route::post('/settings/password', [SettingsController::class, 'updatePassword'])->name('settings.updatePassword');
    Route::post('/settings/password/reset', [SettingsController::class, 'resetPassword'])->name('settings.resetPassword');

    Route::post('/settings/report-error', [UserErrorReportController::class, 'store'])->name('user.errors.store');
});

//ADMIN AUTH
use App\Http\Controllers\Admin\AuthAdminController;

Route::prefix('admin')->name('admin.')->middleware('guest')->group(function () {
    //Route::get('/login', [AuthAdminController::class, 'showLogin'])->name('login');
    //Route::post('/login', [AuthAdminController::class, 'login']);

    //Route::get('/register', [AuthAdminController::class, 'showRegister'])->name('register');
    //Route::post('/register', [AuthAdminController::class, 'register']);

    Route::post('/logout', [AuthAdminController::class, 'logout'])->name('logout');
});

//ADMIN PANEL (auth + check.admin)
use App\Http\Controllers\Admin\{
    DashboardController,
    UserController,
    BackupController,
    SystemSettingController,
    ReportController,
    ErrorReportController,
    TaskStatusController,
    PriorityLevelController,
    NotificationController,
    ProfileController
};

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'check.admin'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Users
        Route::get('/users', [UserController::class, 'index'])->name('users');
        Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
        Route::post('/users/update/{id}', [UserController::class, 'update'])->name('users.update');
        Route::get('/users/reset/{id}', [UserController::class, 'reset'])->name('users.reset');
        Route::get('/users/toggle/{id}', [UserController::class, 'toggle'])->name('users.toggle');
        Route::get('/users/delete/{id}', [UserController::class, 'delete'])->name('users.delete');

        // Backup
        Route::get('/backup', [BackupController::class, 'index'])->name('backup');
        Route::post('/backup/run', [BackupController::class, 'run'])->name('backup.run');
        Route::post('/backup/settings', [BackupController::class, 'saveSettings'])->name('backup.settings');
        Route::get('/backup/download/{id}', [BackupController::class, 'download'])->name('backup.download');
        Route::delete('/backup/{id}', [BackupController::class, 'delete'])->name('backup.delete');
        Route::post('/backup/restore/{id}', [BackupController::class, 'restore'])->name('backup.restore');

        // Settings
        Route::get('/settings', [SystemSettingController::class, 'index'])->name('settings');
        Route::post('/settings', [SystemSettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/toggleMaintenance', [SystemSettingController::class, 'toggleMaintenance'])->name('settings.toggleMaintenance');

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
        Route::get('/reports/export/activity', [ReportController::class, 'exportActivity'])->name('reports.export.activity');
        Route::get('/reports/export/user-growth', [ReportController::class, 'exportUserGrowth'])->name('reports.export.userGrowth');
        Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
        Route::get('/reports/download/{id}', [ReportController::class, 'download'])->name('reports.download');
        Route::delete('/reports/{id}', [ReportController::class, 'destroy'])->name('reports.destroy');

        // Errors
        Route::get('/errors', [ErrorReportController::class, 'index'])->name('errors');
        Route::post('/errors', [ErrorReportController::class, 'store'])->name('errors.store');
        Route::patch('/errors/{id}/resolve', [ErrorReportController::class, 'resolve'])->name('errors.resolve');
        Route::patch('/errors/{id}/update-status', [ErrorReportController::class, 'updateStatus'])->name('errors.updateStatus');
        Route::delete('/errors/{id}', [ErrorReportController::class, 'destroy'])->name('errors.destroy');

        // Status & Priority
        Route::post('/statuses', [TaskStatusController::class, 'store'])->name('statuses.store');
        Route::put('/statuses/{status}', [TaskStatusController::class, 'update'])->name('statuses.update');
        //Route::delete('/statuses/{status}', [TaskStatusController::class, 'destroy'])->name('statuses.destroy');

        Route::post('/levels', [PriorityLevelController::class, 'store'])->name('levels.store');
        Route::put('/levels/{level}', [PriorityLevelController::class, 'update'])->name('levels.update');
        //Route::delete('/levels/{level}', [PriorityLevelController::class, 'destroy'])->name('levels.destroy');

        // Notifications
        Route::prefix('notifications')->group(function () {
            Route::get('/', [NotificationController::class, 'index']);
            Route::post('{notification}/read', [NotificationController::class, 'markRead']);
            Route::post('read-all', [NotificationController::class, 'markAllRead']);
            Route::delete('{notification}', [NotificationController::class, 'destroy']);
            Route::post('send', [NotificationController::class, 'send'])->name('notifications.send');
        });

        // Profile
        Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
        Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');
        Route::post('/profile/avatar', [ProfileController::class, 'uploadAvatar'])->name('profile.avatar');
    });
