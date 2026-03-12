<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $teacher = Auth::user()->teacher;

        $courses = $teacher->courses()
            ->withCount('grades')
            ->orderBy('annee_universitaire', 'desc')
            ->get();

        $gradesEntered = $courses->sum(fn($c) =>
            $c->grades()->whereNotNull('note_finale')->count()
        );
        $gradesTotal   = $courses->sum('grades_count');
        $pendingCount  = $courses->where('status', 'draft')->count();
        $completionRate = $gradesTotal > 0
            ? round(($gradesEntered / $gradesTotal) * 100)
            : 0;

        return view('teacher.dashboard', compact(
            'teacher',
            'courses',
            'gradesEntered',
            'gradesTotal',
            'pendingCount',
            'completionRate'
        ));
    }
}