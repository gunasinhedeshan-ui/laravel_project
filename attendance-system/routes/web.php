<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\QRController;

Route::get('/', function () {
    return view('welcome');
});

// ==================== AUTH ====================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register/student', [AuthController::class, 'showStudentRegister']);
Route::post('/register/student', [AuthController::class, 'registerStudent']);

Route::get('/register/lecturer', [AuthController::class, 'showLecturerRegister']);
Route::post('/register/lecturer', [AuthController::class, 'registerLecturer']);

// ==================== ADMIN ROUTES ====================
Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // ADD NEW USERS
    Route::post('/add-student', [AdminController::class, 'addStudent'])->name('add-student');
    Route::post('/add-lecturer', [AdminController::class, 'addLecturer'])->name('add-lecturer');

    // APPROVE / REJECT STUDENTS
    Route::post('/approve-student/{id}', [AdminController::class, 'approveStudent'])->name('approve-student');
    Route::post('/reject-student/{id}', [AdminController::class, 'rejectStudent'])->name('reject-student');

    // APPROVE / REJECT LECTURERS
    Route::post('/approve-lecturer/{id}', [AdminController::class, 'approveLecturer'])->name('approve-lecturer');
    Route::post('/reject-lecturer/{id}', [AdminController::class, 'rejectLecturer'])->name('reject-lecturer');
});

// ==================== LECTURER ROUTES ====================
Route::middleware('auth:lecturer')->prefix('lecturer')->group(function () {
    Route::get('/dashboard', [LecturerController::class, 'dashboard']);
    Route::post('/generate-qr/{course}', [QRController::class, 'generate']);
    Route::get('/attendance/{course}', [LecturerController::class, 'attendance']);
});

// ==================== STUDENT ROUTES ====================
// Student
    Route::middleware('auth:student')->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/scan', [StudentController::class, 'scan']);
    Route::get('/subject/{course}', [StudentController::class, 'subject'])->name('subject'); // THIS WAS MISSING!
});

// ==================== PUBLIC QR SCAN ====================
Route::get('/mark-attendance', [QRController::class, 'markAttendance']);