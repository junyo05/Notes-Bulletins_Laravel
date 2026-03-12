<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class BulletinController extends Controller
{
    public function index()
    {
        $student  = Auth::user()->student;
        $bulletins = $student->bulletins()
            ->orderBy('annee_universitaire')
            ->orderBy('semestre')
            ->get();

        return view('student.bulletins', compact('student', 'bulletins'));
    }

    public function download($id)
    {
        $student  = Auth::user()->student;
        $bulletin = $student->bulletins()->findOrFail($id);

        if (!$bulletin->is_available || !$bulletin->pdf_path) {
            return back()->withErrors(['error' => 'Bulletin not available yet.']);
        }

        return response()->download(storage_path('app/' . $bulletin->pdf_path));
    }
}