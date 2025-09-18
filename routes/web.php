<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\HomeroomController;
use App\Http\Controllers\GradeController; // cukup sekali aja di sini

// Default: redirect ke login
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Redirect halaman setelah login
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');

// Custom route
Route::get('/students/by-class', [StudentController::class, 'byClass'])->name('students.byClass');

// Resource routes
Route::resource('students', StudentController::class);
Route::resource('teachers', TeacherController::class);
Route::resource('homerooms', HomeroomController::class);
Route::resource('classes', ClassController::class);
Route::resource('groups', GroupController::class);
Route::resource('grades', GradeController::class);
Route::get('grades-export', [GradeController::class, 'export'])->name('grades.export');


// API groups
use App\Models\Group;

Route::get('/api/groups/{id}', function ($id) {
    $group = Group::with('teacher')->find($id);

    if (!$group) {
        return response()->json(['message' => 'Kelompok tidak ditemukan'], 404);
    }

    return response()->json([
        'id' => $group->id,
        'name' => $group->name,
        'teacher' => $group->teacher ? [
            'id' => $group->teacher->id,
            'name' => $group->teacher->name,
        ] : null,
    ]);
});

// API homeroom
use App\Models\Homeroom;

Route::get('/api/classes/{id}/homeroom', function ($id) {
    $homeroom = Homeroom::with('teacher')->where('class_id', $id)->first();
    return response()->json($homeroom);
});
