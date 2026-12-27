<?php
use App\Http\Controllers\HelloController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherController;
Route::get('/', function () {
    return view('welcome');
});


Route::get('/hello/{name}', [HelloController::class, 'greet']);


Route::get('/hi', function () {
   // return "<h1>Hello from HelloController</h1>";
   // return view('hi');
});
//Route::get('/sum/{a}/{b}', function ($a, $b) {
    //$total = $a + $b;
    //return "<h1>Total = $total</h1>";
//});
use App\Http\Controllers\StudentController;
//Route::get('/students', [StudentController::class, 'index'])->name('students.index');
//Route::get('/students/create', [StudentController::class,'create'])->name('students.create');
//Route::post('/students', [StudentController::class,'store'])->name('students.store');
//Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
//Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');
//Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');
//Route::resource('/students', StudentController::class);

Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
Route::get('/teachers/{id}/edit', [TeacherController::class,'edit'])->name('teachers.edit');
Route::put('/teachers/{id}', [TeacherController::class, 'update'])->name('teachers.update');
Route::delete('/teachers/{id}', [TeacherController::class, 'destroy'])->name('teachers.destroy');
//Route::resource('/teachers', TeacherController::class);
