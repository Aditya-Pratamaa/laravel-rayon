<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Department;
use App\Models\Grade;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $students = Student::with(['grade', 'department'])->get();
        
        // Get filter data from models
        $roles = Student::select('role')->distinct()->pluck('role');
        $departments = Department::all();
        $grades = Grade::all();
        
        return view('pages.profile', [
            'students' => $students,
            'roles' => $roles,
            'departments' => $departments,
            'grades' => $grades
        ]);
    }

    public function show($id)
    {
        $student = Student::with(['grade', 'department', 'news'])->findOrFail($id);
        
        return view('pages.profile-detail', [
            'student' => $student
        ]);
    }
} 