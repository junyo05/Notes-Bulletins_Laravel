<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $student   = Auth::user()->student;
        $myReports = $student->reports()->with('course')->latest()->get();
        $subjects  = \App\Models\Course::whereIn('id', $student->grades()->pluck('course_id')->unique()->filter())->orderBy('code')->get();

        return view('student.report-issue', compact('student', 'myReports', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type'        => 'required|in:grade_error,bulletin_error,missing_grade,other',
            'description' => 'required|min:10',
            'subject_id'  => 'nullable|exists:courses,id',
        ]);

        $student = Auth::user()->student;

        Report::create([
            'student_id'  => $student->id,
            'course_id'   => $request->subject_id,
            'type'        => $request->type,
            'description' => $request->description,
            'status'      => 'pending',
        ]);

        return redirect()->route('student.report')
            ->with('success', 'Your report has been submitted successfully.');
    }
}