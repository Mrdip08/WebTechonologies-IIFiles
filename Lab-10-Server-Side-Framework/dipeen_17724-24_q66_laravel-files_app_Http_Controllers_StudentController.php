<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class StudentController extends Controller
{
    public function create() { return view('students.create'); }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'course' => 'required|string|max:100',
        ]);
        return view('students.result', compact('data'));
    }
}
