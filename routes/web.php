<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LabourController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectAttendanceController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectReportController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\WeeklyOffController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::get('/sitemap.xml', function () {
    $urls = [url('/login'), url('/register')];
    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $u) {
        $xml .= "  <url><loc>{$u}</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>\n";
    }
    $xml .= '</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml']);
});

// Guest Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.post');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
});

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/subscription', [SubscriptionController::class, 'index'])->name('subscription.index');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Labour Management (Read for all authenticated, Write for Admin)
    Route::get('/labours', [LabourController::class, 'index'])->name('labours.index');
    Route::get('/labours/{labour}', [LabourController::class, 'show'])->name('labours.show');

    // Attendance Register & Daily Attendance (Read for all, Write for Admin)
    Route::get('/attendance/register', [AttendanceController::class, 'register'])->name('attendance.register');
    Route::get('/attendance/daily', [AttendanceController::class, 'daily'])->name('attendance.daily');

    // Weekly Off Management (Read for all, Write for Admin)
    Route::get('/weekly-offs', [WeeklyOffController::class, 'index'])->name('weekly-offs.index');

    // Reports & Exports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');

    // Project Management, Project Attendance & Project Reports
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
    Route::get('/project-attendance', [ProjectAttendanceController::class, 'index'])->name('project-attendance.index');
    Route::get('/project-reports/weekly', [ProjectReportController::class, 'weekly'])->name('project-reports.weekly');
    Route::get('/project-reports/complete', [ProjectReportController::class, 'complete'])->name('project-reports.complete');
    Route::get('/project-reports/export/pdf', [ProjectReportController::class, 'exportPdf'])->name('project-reports.export.pdf');
    Route::get('/project-reports/export/excel', [ProjectReportController::class, 'exportExcel'])->name('project-reports.export.excel');

    Route::middleware('super_admin')->prefix('super-admin')->name('super-admin.')->group(function () {
        Route::get('/', [SuperAdminController::class, 'index'])->name('index');
        Route::post('/tenants', [SuperAdminController::class, 'storeTenant'])->name('tenants.store');
        Route::put('/tenants/{tenant}', [SuperAdminController::class, 'updateTenant'])->name('tenants.update');
        Route::patch('/tenants/{tenant}/toggle', [SuperAdminController::class, 'toggleTenant'])->name('tenants.toggle');
    });

    // Admin-Only Routes
    Route::middleware('admin')->group(function () {
        Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
        Route::put('/projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
        Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
        Route::patch('/projects/{project}/toggle-status', [ProjectController::class, 'toggleStatus'])->name('projects.toggle-status');
        Route::post('/projects/{project}/assign-labour', [ProjectController::class, 'assignLabour'])->name('projects.assign-labour');
        Route::delete('/projects/{project}/remove-labour/{labour}', [ProjectController::class, 'removeLabour'])->name('projects.remove-labour');
        Route::post('/project-attendance', [ProjectAttendanceController::class, 'store'])->name('project-attendance.store');
        Route::post('/project-attendance/mark-cell', [ProjectAttendanceController::class, 'markCell'])->name('project-attendance.mark-cell');
        Route::post('/project-reports/save-payment', [ProjectReportController::class, 'savePayment'])->name('project-reports.save-payment');
        Route::post('/labours', [LabourController::class, 'store'])->name('labours.store');
        Route::post('/labours/bulk', [LabourController::class, 'bulkStore'])->name('labours.bulk-store');
        Route::put('/labours/{labour}', [LabourController::class, 'update'])->name('labours.update');
        Route::delete('/labours/{labour}', [LabourController::class, 'destroy'])->name('labours.destroy');
        Route::patch('/labours/{labour}/toggle-status', [LabourController::class, 'toggleStatus'])->name('labours.toggle-status');

        Route::post('/attendance/mark-cell', [AttendanceController::class, 'markCell'])->name('attendance.mark-cell');
        Route::post('/attendance/daily', [AttendanceController::class, 'saveDaily'])->name('attendance.daily.save');

        Route::put('/weekly-offs/{labour}', [WeeklyOffController::class, 'update'])->name('weekly-offs.update');

        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('/settings/users', [SettingController::class, 'storeUser'])->name('settings.users.store');
        Route::patch('/settings/users/{user}/toggle', [SettingController::class, 'toggleUser'])->name('settings.users.toggle');
    });
});
