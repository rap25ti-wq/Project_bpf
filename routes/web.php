<?php

use App\Http\Controllers\Admin\BlockController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\PelaksanaController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Pelaksana\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'pelaksana.dashboard');
    }

    return view('auth.home');
})->name('home');

// ---------- Autentikasi ----------
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.submit');
    Route::get('/admin/register', [AuthController::class, 'showRegister'])->name('admin.register');
    Route::post('/admin/register', [AuthController::class, 'register'])->name('admin.register.submit');

    Route::get('/pelaksana/login', [AuthController::class, 'showPelaksanaLogin'])->name('pelaksana.login');
    Route::post('/pelaksana/login', [AuthController::class, 'pelaksanaLogin'])->name('pelaksana.login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Panel Admin ----------
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [DashboardController::class, '__invoke'])->name('dashboard');

    Route::resource('blocks', BlockController::class)->except('show');
    Route::resource('schedules', ScheduleController::class);
    Route::resource('pelaksana', PelaksanaController::class)->except('show');

    Route::get('/riwayat', [HistoryController::class, 'index'])->name('history');
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/pdf', [ReportController::class, 'pdf'])->name('reports.pdf');
});

// ---------- Panel Pelaksana ----------
Route::prefix('pelaksana')->name('pelaksana.')->middleware(['auth', 'role:pelaksana'])->group(function () {
    Route::get('/dashboard', [TaskController::class, 'dashboard'])->name('dashboard');
    Route::get('/tugas', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tugas/{assignment}', [TaskController::class, 'show'])->name('tasks.show');
    Route::post('/tugas/{assignment}/selesai', [TaskController::class, 'complete'])->name('tasks.complete');
});
