<?php

namespace App\Http\Controllers\Department;

use App\Http\Controllers\Controller;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $head     = auth()->user()->departmentHead;
        $students = Student::with('user')->get();

        return view('department.students', compact('head', 'students'));
    }

    public function show(Student $student)
    {
        $head = auth()->user()->departmentHead;
        $student->load(['user', 'grades.course', 'bulletins', 'reports']);

        return view('department.student-show', compact('head', 'student'));
    }
}