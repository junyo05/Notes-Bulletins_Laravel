<?php

namespace App\Http\Controllers\Department;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Bulletin;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $head = Auth::user()->departmentHead;

        $totalStudents     = Student::count();
        $bulletinsTotal    = Bulletin::count();
        $bulletinsGenerated = Bulletin::where('is_available', true)->count();
        $pendingReports    = Report::where('status', 'pending')->count();
        $resolvedReports   = Report::where('status', 'resolved')->count();

        $recentReports = Report::with(['student.user', 'course'])
            ->latest()
            ->take(5)
            ->get();

        $students = Student::with('user')
            ->take(5)
            ->get();

        return view('department.dashboard', compact(
            'head',
            'totalStudents',
            'bulletinsTotal',
            'bulletinsGenerated',
            'pendingReports',
            'resolvedReports',
            'recentReports',
            'students'
        ));
    }
}