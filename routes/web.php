<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\GroupController;
use App\Http\Controllers\Web\ScheduleController;
use App\Http\Controllers\Web\CourseController;
use App\Http\Controllers\Web\RoomController;
use App\Http\Controllers\Web\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

// ============================================
// AUTH
// ============================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ============================================
// DASHBOARD
// ============================================
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// ============================================
// PROFILE
// ============================================
Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
Route::get('/profile/edit', [AuthController::class, 'editProfile'])->name('profile.edit');
Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
Route::post('/profile/change-password', [AuthController::class, 'changePassword'])->name('profile.change-password');

// ============================================
// GROUPS (CRUD LENGKAP)
// ============================================
Route::resource('groups', GroupController::class);
Route::post('/groups/{id}/members', [GroupController::class, 'addMember'])->name('groups.add-member');
Route::delete('/groups/{id}/members/{userId}', [GroupController::class, 'removeMember'])->name('groups.remove-member');
Route::put('/groups/{id}/members/{userId}/role', [GroupController::class, 'updateMemberRole'])->name('groups.update-role');
Route::post('/groups/{id}/kick/{userId}', [GroupController::class, 'kickMember'])->name('groups.kick-member');
Route::post('/groups/{id}/join', [GroupController::class, 'joinGroup'])->name('groups.join');
Route::post('/groups/{id}/leave', [GroupController::class, 'leaveGroup'])->name('groups.leave');
Route::patch('/groups/{id}/restore', [GroupController::class, 'restore'])->name('groups.restore');
Route::get('/groups/search', [GroupController::class, 'search'])->name('groups.search');

// ============================================
// SCHEDULES (CRUD LENGKAP)
// ============================================
Route::resource('schedules', ScheduleController::class);
Route::get('/groups/{id}/schedules', [ScheduleController::class, 'byGroup'])->name('schedules.by-group');
Route::patch('/schedules/{id}/status', [ScheduleController::class, 'updateStatus'])->name('schedules.update-status');

// ============================================
// COURSES (CRUD LENGKAP)
// ============================================
Route::resource('courses', CourseController::class);

// ============================================
// ROOMS (CRUD LENGKAP)
// ============================================
Route::resource('rooms', RoomController::class);

// ============================================
// NOTIFICATIONS (LENGKAP)
// ============================================
Route::prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [DashboardController::class, 'notifications'])->name('index');
    Route::put('/{id}/read', [DashboardController::class, 'markRead'])->name('read');
    Route::put('/read-all', [DashboardController::class, 'markAllRead'])->name('read-all');
    Route::delete('/{id}', [DashboardController::class, 'destroyNotification'])->name('destroy');
    Route::delete('/destroy-all', [DashboardController::class, 'destroyAllNotifications'])->name('destroy-all');
    Route::get('/unread', [DashboardController::class, 'getUnreadNotifications'])->name('unread');
});

// ============================================
// DOSEN (LENGKAP)
// ============================================
Route::get('/dosen', [DashboardController::class, 'dosenList'])->name('dosen.list');
Route::get('/dosen/{id}', [DashboardController::class, 'dosenDetail'])->name('dosen.detail');

// ============================================
// PENGGUNA (LENGKAP)
// ============================================
Route::get('/pengguna', [DashboardController::class, 'penggunaList'])->name('pengguna.list');
Route::get('/pengguna/{id}', [DashboardController::class, 'penggunaDetail'])->name('pengguna.detail');