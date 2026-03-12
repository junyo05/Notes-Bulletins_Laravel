<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    public function index()
    {
        $student  = Auth::user()->student;
        $semesters = $student->bulletins()
            ->orderBy('annee_universitaire')
            ->orderBy('semestre')
            ->get();

        // Semestre actif — par défaut le dernier
        $activeSemester = $semesters->last();

        $grades = $student->grades()
            ->with('course')
            ->whereHas('course', fn($q) =>
                $q->where('niveau', $student->niveau)
                  ->where('annee_universitaire', '2024-2025')
                  ->where('semestre', 'S1')
            )
            ->get();

        $semesterAverage = $grades->avg('note_finale');

        return view('student.grades', compact(
            'student',
            'semesters',
            'grades',
            'semesterAverage'
        ));
    }
}