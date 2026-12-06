<?php
// Question 65 — Laravel Routing and Views
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Q65 - Laravel Routing and Views</title><style>body{font-family:Arial,sans-serif;max-width:900px;margin:30px auto;padding:0 16px;line-height:1.55;color:#222}input,select,textarea,button{padding:8px;margin:5px 3px}button{cursor:pointer}table{border-collapse:collapse;margin:12px 0}th,td{padding:8px;border:1px solid #999}textarea{min-width:260px;min-height:70px}</style></head><body><h1>Question 65: Laravel Routing and Views</h1><p>Create Home, About, Contact and Student routes and views in the framework.</p><hr>
<?php
// Put these routes in routes/web.php of your Laravel project.
/*
use Illuminate\Support\Facades\Route;
Route::view('/', 'home');
Route::view('/about', 'about');
Route::view('/contact', 'contact');
Route::get('/student', function () {
    $students = ['Ram', 'Sita', 'Hari'];
    return view('student', compact('students'));
});
*/
echo 'Create resources/views/home.blade.php, about.blade.php, contact.blade.php and student.blade.php. See README for complete Blade examples.';
?>
</body></html>