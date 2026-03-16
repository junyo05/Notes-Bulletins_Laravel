<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    //
    protected $fillable = [
        'student_id', 'course_id', 'type',
        'description', 'reponse', 'status'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function getStudentNameAttribute(): string
    {
        return $this->student?->user?->name ?? '—';
    }

    public function getSubjectAttribute(): string
    {
        if ($this->course) {
            return $this->course->code . ' — ' . $this->course->name;
        }
        return match ($this->type) {
            'grade_error' => 'Erreur de note',
            'bulletin_error' => 'Erreur de bulletin',
            'missing_grade' => 'Note manquante',
            default => 'Général',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Pending',
            'in_review' => 'In Review',
            'resolved' => 'Resolved',
            default => $this->status,
        };
    }

    public function getStatusClassAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'pending',
            'in_review' => 'review',
            'resolved' => 'resolved',
            default => 'pending',
        };
    }

    public function getSubjectNameAttribute(): string
    {
        return $this->subject;
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'grade_error' => 'Erreur de note',
            'bulletin_error' => 'Erreur de bulletin',
            'missing_grade' => 'Note manquante',
            default => 'Autre',
        };
    }
}
