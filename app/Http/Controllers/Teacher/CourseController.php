<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index()
    {
        $teacher = Auth::user()->teacher;
        $courses = $teacher->courses()->get();

        return view('teacher.courses', compact('teacher', 'courses'));
    }

    public function show(Course $course)
    {
        $teacher = Auth::user()->teacher;

        // Sécurité : vérifier que ce cours appartient bien à ce teacher
        abort_if($course->teacher_id !== $teacher->id, 403);

        // Récupérer les étudiants du bon niveau avec leurs notes pour ce cours
        $students = Student::where('niveau', $course->niveau)
            ->with(['user', 'grades' => fn($q) => $q->where('course_id', $course->id)])
            ->get();

        foreach ($students as $s) {
            $s->grade = $s->grades->first();
        }

        $courses = $teacher->courses()->get();

        return view('teacher.courses', compact('teacher', 'course', 'courses', 'students'));
    }

    public function storeGrades(Request $request, Course $course)
    {
        $teacher = Auth::user()->teacher;
        abort_if($course->teacher_id !== $teacher->id, 403);
        abort_if($course->is_locked, 403, 'This course is locked.');

        $request->validate([
            'grades'         => 'required|array',
            'grades.*.td'    => 'nullable|numeric|min:0|max:20',
            'grades.*.tp'    => 'nullable|numeric|min:0|max:20',
            'grades.*.exam'  => 'nullable|numeric|min:0|max:20',
        ]);

        foreach ($request->grades as $studentId => $data) {
            $grade = Grade::firstOrNew([
                'student_id' => $studentId,
                'course_id'  => $course->id,
            ]);

            $grade->note_td   = $data['td']   ?? null;
            $grade->note_tp   = $data['tp']   ?? null;
            $grade->note_exam = $data['exam'] ?? null;

            // Calculer la note finale si les 3 composantes sont présentes
            if ($grade->note_td !== null && $grade->note_tp !== null && $grade->note_exam !== null) {
                $grade->note_finale = $grade->calculerNoteFinale();
            }

            $grade->save();
        }

        // Si action = submit, changer le status du cours
        if ($request->action === 'submit') {
            $course->update(['status' => 'submitted']);
            return redirect()->route('teacher.courses')
                ->with('success', 'Grades submitted successfully.');
        }

        return back()->with('success', 'Grades saved.');
    }
}