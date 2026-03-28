
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;

Route::get('/students-controller', [StudentController::class, 'index']);

Route::get('/student/{id}', function ($id) {
    return "Student ID: ".$id;
});

Route::get('/', function () {
    return "Welcome to Student System";
});

Route::get('/students', function () {
    return "List of Students";
});

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return "Admin Dashboard";
    });

    Route::get('/students', function () {
        return "Admin of Students List";
    });
   
    Route::get('/students-view', function () {
    return view('students');
});
Route::get('/student/edit', function () {
    return view('student-edit');
});

Route::put('/student/update', function () {
    return "Student Updated!";
});
});