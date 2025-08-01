<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $students = Student::with(['grade', 'department'])->get();
        
        return view('pages.profile', [
            'students' => $students
        ]);
    }

    public function show($id)
    {
        $student = Student::with(['grade', 'department'])->findOrFail($id);
        
        return view('pages.profile-detail', [
            'student' => $student
        ]);
    }
} 