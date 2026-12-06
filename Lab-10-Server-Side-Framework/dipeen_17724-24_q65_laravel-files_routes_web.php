<?php
use Illuminate\Support\Facades\Route;
Route::view('/', 'home');
Route::view('/about', 'about');
Route::view('/contact', 'contact');
Route::get('/student', function () {
    $students = ['Ram Bahadur', 'Sita Sharma', 'Hari Thapa'];
    return view('student', compact('students'));
});
