<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\RombelController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceSettingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Authentication Routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    
    // Staff Management
    Route::resource('staff', StaffController::class)->names([
        'index' => 'admin.staff.index',
        'create' => 'admin.staff.create',
        'store' => 'admin.staff.store',
        'show' => 'admin.staff.show',
        'edit' => 'admin.staff.edit',
        'update' => 'admin.staff.update',
        'destroy' => 'admin.staff.destroy',
    ]);
    
    // Rombel Management
    Route::resource('rombel', RombelController::class)->names([
        'index' => 'admin.rombel.index',
        'create' => 'admin.rombel.create',
        'store' => 'admin.rombel.store',
        'show' => 'admin.rombel.show',
        'edit' => 'admin.rombel.edit',
        'update' => 'admin.rombel.update',
        'destroy' => 'admin.rombel.destroy',
    ]);
    
    // Student Management
    Route::resource('student', StudentController::class)->names([
        'index' => 'admin.student.index',
        'create' => 'admin.student.create',
        'store' => 'admin.student.store',
        'show' => 'admin.student.show',
        'edit' => 'admin.student.edit',
        'update' => 'admin.student.update',
        'destroy' => 'admin.student.destroy',
    ]);
    Route::post('/student/import', [StudentController::class, 'import'])->name('admin.student.import');
    
    // Attendance Settings
    Route::get('/attendance/settings', [AttendanceSettingController::class, 'index'])->name('attendance.settings');
    Route::post('/attendance/settings', [AttendanceSettingController::class, 'update'])->name('attendance.settings.update');
    
    // Attendance Reports
    Route::get('/attendance/report', [AttendanceController::class, 'adminIndex'])->name('attendance.report');
    Route::get('/attendance/report/export', [AttendanceController::class, 'export'])->name('attendance.report.export');
});

// Student Routes
Route::middleware(['auth', 'role:student'])->prefix('student')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'studentDashboard'])->name('student.dashboard');
    
    // Attendance
    Route::get('/attendance', [AttendanceController::class, 'studentForm'])->name('student.attendance');
    Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('student.attendance.check-in');
    Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('student.attendance.check-out');
    Route::get('/attendance/history', [AttendanceController::class, 'studentHistory'])->name('student.attendance.history');
});
