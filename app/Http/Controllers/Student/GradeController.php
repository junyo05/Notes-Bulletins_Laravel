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

        // Semestre actif : dernier bulletin ou niveau actuel S1
        $activeBulletin = $semesters->last();
        $level = $activeBulletin?->niveau ?? $student->niveau;
        $semestre = $activeBulletin?->semestre ?? 'S1';
        $year = $activeBulletin?->annee_universitaire ?? date('Y') . '-' . (date('Y') + 1);

        $grades = $student->grades()
            ->with('course')
            ->whereHas('course', fn($q) =>
                $q->where('niveau', $level)
                  ->where('annee_universitaire', $year)
                  ->where('semestre', $semestre)
            )
            ->get();

        $semesterAverage = $grades->isEmpty() ? null : $grades->avg('note_finale');

        return view('student.grades', compact(
            'student',
            'semesters',
            'grades',
            'semesterAverage'
        ));
    }
}