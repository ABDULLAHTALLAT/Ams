<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Player\PortalController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsurePlayer;
use Illuminate\Support\Facades\Route;

/**
 * ============================================================
 *  مسارات نظام AMS
 *  - الضيوف: تسجيل الدخول
 *  - الأدمن (المدرب): /admin/*  إدارة كل شيء
 *  - اللاعب: /me/*  داشبورد خاص به + تحديد مواعيده
 * ============================================================
 *
 * @author Abdullah Tallat <tallata363@gmail.com>
 */

// ---------- الضيوف ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// الصفحة الرئيسية: تحويل حسب الدور
Route::get('/', function () {
    $u = auth()->user();
    if (!$u) {
        return redirect()->route('login');
    }
    return redirect()->route($u->isAdmin() ? 'admin.dashboard' : 'player.dashboard');
})->name('home');

// ---------- الأدمن ----------
Route::middleware(['auth', EnsureAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // اللاعبين
    Route::resource('players', Admin\PlayerController::class);

    // بيانات اللاعب (كلها بتتضاف من الأدمن)
    Route::post('players/{player}/attendance', [Admin\AttendanceController::class, 'storeOne'])->name('players.attendance.store');
    Route::post('players/{player}/measurements', [Admin\MeasurementController::class, 'store'])->name('players.measurements.store');
    Route::post('players/{player}/tests', [Admin\TestResultController::class, 'store'])->name('players.tests.store');
    Route::post('players/{player}/games', [Admin\GameStatController::class, 'store'])->name('players.games.store');
    Route::post('players/{player}/evaluations', [Admin\EvaluationController::class, 'store'])->name('players.evaluations.store');
    Route::get('players/{player}/report', [Admin\ReportController::class, 'player'])->name('players.report');

    Route::delete('attendance/{attendance}', [Admin\AttendanceController::class, 'destroy'])->name('attendance.destroy');
    Route::delete('measurements/{measurement}', [Admin\MeasurementController::class, 'destroy'])->name('measurements.destroy');
    Route::delete('tests/{test}', [Admin\TestResultController::class, 'destroy'])->name('tests.destroy');
    Route::delete('games/{game}', [Admin\GameStatController::class, 'destroy'])->name('games.destroy');
    Route::delete('evaluations/{evaluation}', [Admin\EvaluationController::class, 'destroy'])->name('evaluations.destroy');

    // الحضور اليومي والشهري
    Route::get('attendance', [Admin\AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('attendance', [Admin\AttendanceController::class, 'store'])->name('attendance.store');
    Route::get('attendance/month', [Admin\AttendanceController::class, 'month'])->name('attendance.month');

    // جدول الأسبوع (مواعيد اللاعبين)
    Route::get('schedule', [Admin\ScheduleController::class, 'index'])->name('schedule');

    // التقارير والتصدير
    Route::get('reports', [Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('export/{type}', [Admin\ReportController::class, 'csv'])->name('export');
});

// ---------- اللاعب ----------
Route::middleware(['auth', EnsurePlayer::class])->prefix('me')->name('player.')->group(function () {
    Route::get('/', [PortalController::class, 'dashboard'])->name('dashboard');
    Route::get('availability', [PortalController::class, 'availability'])->name('availability');
    Route::post('availability', [PortalController::class, 'saveAvailability'])->name('availability.save');
    Route::post('wellness', [PortalController::class, 'saveWellness'])->name('wellness');
    Route::get('report', [PortalController::class, 'report'])->name('report');
    Route::post('password', [PortalController::class, 'password'])->name('password');
});
