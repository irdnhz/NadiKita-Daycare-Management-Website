<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChildController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecordController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\DashboardController;

Route::redirect('/', '/dashboard');

// Only people who are NOT logged in can see the login page
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Everything below needs a login
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Children (Staff and Management)
    Route::get('/children', [ChildController::class, 'index'])->name('children.index');
    Route::post('/children', [ChildController::class, 'store'])->name('children.store');
    Route::put('/children/{child}', [ChildController::class, 'update'])->name('children.update');
    Route::patch('/children/{child}/toggle', [ChildController::class, 'toggle'])->name('children.toggle');

    // Attendance (Staff and Management)
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/{child}/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.in');
    Route::post('/attendance/{child}/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.out');
    Route::post('/attendance/{child}/undo', [AttendanceController::class, 'undo'])->name('attendance.undo');

    // Management only
    Route::middleware('role:Management')->group(function () {
        Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
        Route::get('/alerts/{alert}', [AlertController::class, 'show'])->name('alerts.show');
        Route::post('/alerts/{alert}/review', [AlertController::class, 'review'])->name('alerts.review');
    });

    // Daily records (Staff and Management)
    Route::get('/records', [RecordController::class, 'index'])->name('records.index');
    Route::post('/records/activities', [RecordController::class, 'storeActivity'])->name('records.activity');
    Route::post('/records/concerns', [RecordController::class, 'storeConcern'])->name('records.concern');
    Route::patch('/caregivers/{caregiver}/duty', [RecordController::class, 'toggleDuty'])->name('caregivers.duty');
    Route::patch('/caregivers/{caregiver}/room', [RecordController::class, 'setRoom'])->name('caregivers.room');
});