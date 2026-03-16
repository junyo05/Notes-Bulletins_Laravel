<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Student\GradeController as StudentGrade;
use App\Http\Controllers\Student\BulletinController as StudentBulletin;
use App\Http\Controllers\Student\ReportController as StudentReport;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboard;
use App\Http\Controllers\Teacher\CourseController as TeacherCourse;
use App\Http\Controllers\Department\DashboardController as DeptDashboard;
use App\Http\Controllers\Department\StudentController as DeptStudent;
use App\Http\Controllers\Department\BulletinController as DeptBulletin;
use App\Http\Controllers\Department\ReportController as DeptReport;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('student')->name('student.')->middleware('auth.role:student')->group(function () {
    Route::get('/dashboard', [StudentDashboard::class, 'index'])->name('dashboard');
    Route::get('/grades', [StudentGrade::class, 'index'])->name('grades');
    Route::get('/bulletins', [StudentBulletin::class, 'index'])->name('bulletins');
    Route::get('/bulletins/{id}/download', [StudentBulletin::class, 'download'])->name('bulletins.download');
    // Route::get('/report', [StudentReport::class, 'index'])->name('report');
    Route::post('/report', [StudentReport::class, 'store'])->name('report.store');
    Route::get('/report', [StudentReport::class, 'index'])->name('report');
});

Route::prefix('teacher')->name('teacher.')->middleware('auth.role:teacher')->group(function () {
    Route::get('/dashboard', [TeacherDashboard::class, 'index'])->name('dashboard');
    Route::get('/courses', [TeacherCourse::class, 'index'])->name('courses');
    Route::get('/courses/{course}', [TeacherCourse::class, 'show'])->name('courses.show');
    Route::post('/courses/{course}/grades', [TeacherCourse::class, 'storeGrades'])->name('courses.grades.store');
});

Route::prefix('department')->name('department.')->middleware('auth.role:department_head')->group(function () {
    Route::get('/dashboard', [DeptDashboard::class, 'index'])->name('dashboard');
    Route::get('/students', [DeptStudent::class, 'index'])->name('students');
    Route::get('/students/{student}', [DeptStudent::class, 'show'])->name('students.show');
    Route::get('/bulletins', [DeptBulletin::class, 'index'])->name('bulletins');
    Route::post('/bulletins/generate', [DeptBulletin::class, 'generate'])->name('bulletins.generate');
    Route::get('/bulletins/{id}/download', [DeptBulletin::class, 'download'])->name('bulletins.download');
    Route::get('/bulletins/{id}/preview', [DeptBulletin::class, 'preview'])->name('bulletins.preview');
    Route::get('/reports', [DeptReport::class, 'index'])->name('reports');
    Route::patch('/reports/{report}', [DeptReport::class, 'update'])->name('reports.update');
});