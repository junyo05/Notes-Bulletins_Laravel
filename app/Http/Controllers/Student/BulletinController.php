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
        $bulletin = $student->bulletins()->with('student.user')->findOrFail($id);

        if (!$bulletin->is_available) {
            return back()->with('error', 'Ce bulletin n\'est pas encore disponible.');
        }

        if (!class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return back()->with('info', 'Installez le package PDF : composer require barryvdh/laravel-dompdf');
        }
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.bulletin', compact('bulletin'));
        $filename = 'mon-bulletin-' . $bulletin->niveau . '-' . $bulletin->semestre . '.pdf';
        return $pdf->download($filename);
    }
}