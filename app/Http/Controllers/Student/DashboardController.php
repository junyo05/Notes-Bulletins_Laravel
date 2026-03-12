<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $student = Auth::user()->student;

        // Notes du semestre en cours
        $currentGrades = $student->grades()
            ->with('course')
            ->whereHas('course', fn($q) =>
                $q->where('annee_universitaire', '2024-2025')
                  ->where('semestre', 'S1')
                  ->where('niveau', $student->niveau)
            )
            ->get();

        // Historique des semestres (bulletins validés)
        $semesterHistory = $student->bulletins()
            ->orderBy('annee_universitaire')
            ->orderBy('semestre')
            ->get();

        // Stats
        $overallAverage   = $student->bulletins()->avg('moyenne');
        $bulletinsTotal   = $student->bulletins()->count();
        $bulletinsAvailable = $student->bulletins()->where('is_available', true)->count();
        $openReports      = $student->reports()->whereIn('status', ['pending', 'in_review'])->count();

        return view('student.dashboard', compact(
            'student',
            'currentGrades',
            'semesterHistory',
            'overallAverage',
            'bulletinsTotal',
            'bulletinsAvailable',
            'openReports'
        ));
    }
}