<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;

// Home
Route::get('/', [PageController::class, 'home'])
->name('home');
// Students
Route::get('/students', [StudentController::class, 'index'])
->name('students.index');
Route::get('/teachers',[TeacherController::class, 'index'])
->name('teachers.index');
// About
Route::get('/about', [PageController::class, 'about'])
->name('about');
// Contact
Route::get('/contact', [PageController::class, 'contact'])
->name('contact');

// Display registration form
Route::get('/students/create',[StudentController::class, 'create']
)->name('students.create');
// Process registration form
Route::post('/students',[StudentController::class, 'store']
)->name('students.store');

Route::get('/teachers/create',[TeacherController::class, 'create']
)->name('teachers.create');
// Process registration form
Route::post('/teachers',[TeacherController::class, 'store']
)->name('teachers.store');