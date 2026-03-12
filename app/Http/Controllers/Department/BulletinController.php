<?php

namespace App\Http\Controllers\Department;

use App\Http\Controllers\Controller;
use App\Models\Bulletin;
use App\Models\Student;
use Illuminate\Http\Request;

class BulletinController extends Controller
{
    public function index()
    {
        $head      = auth()->user()->departmentHead;
        $bulletins = Bulletin::with('student.user')->latest()->get();

        return view('department.bulletins', compact('head', 'bulletins'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'level'    => 'required|in:L1,L2,L3',
            'semester' => 'required|in:S1,S2',
            'year'     => 'required',
        ]);

        $students = Student::where('niveau', $request->level)->get();

        foreach ($students as $student) {
            // Calculer la moyenne du semestre
            $grades = $student->grades()
                ->whereHas('course', fn($q) =>
                    $q->where('niveau', $request->level)
                      ->where('semestre', $request->semester)
                      ->where('annee_universitaire', $request->year)
                )
                ->with('course')
                ->get();

            if ($grades->isEmpty()) continue;

            $totalPoints = $grades->sum(fn($g) => $g->note_finale * $g->course->coefficient);
            $totalCoeff  = $grades->sum(fn($g) => $g->course->coefficient);
            $moyenne     = $totalCoeff > 0 ? round($totalPoints / $totalCoeff, 2) : null;

            Bulletin::updateOrCreate(
                [
                    'student_id'          => $student->id,
                    'niveau'              => $request->level,
                    'semestre'            => $request->semester,
                    'annee_universitaire' => $request->year,
                ],
                [
                    'moyenne'      => $moyenne,
                    'is_available' => true,
                    'is_validated' => true,
                    'generated_at' => now(),
                ]
            );
        }

        return redirect()->route('department.bulletins')
            ->with('success', 'Bulletins generated successfully.');
    }

    public function download($id)
    {
        $bulletin = Bulletin::findOrFail($id);
        // À implémenter avec une lib PDF (ex: barryvdh/laravel-dompdf)
        return back()->with('info', 'PDF generation coming soon.');
    }

    public function preview($id)
    {
        $bulletin = Bulletin::with('student.user')->findOrFail($id);
        return view('department.bulletin-preview', compact('bulletin'));
    }
}