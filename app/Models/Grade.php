<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    //
    protected $fillable = [
        'student_id', 'course_id',
        'note_td', 'note_tp', 'note_exam', 'note_finale'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Calcul automatique de la note finale
    public function calculerNoteFinale(): float
    {
        return round(
            ($this->note_td   * 0.20) +
            ($this->note_tp   * 0.30) +
            ($this->note_exam * 0.50),
            2
        );
    }

    public function getCodeAttribute(): ?string
    {
        return $this->course?->code;
    }

    public function getSubjectAttribute(): ?string
    {
        return $this->course?->name;
    }

    public function getCoefficientAttribute(): ?int
    {
        return $this->course?->coefficient;
    }

    public function getTdAttribute()
    {
        return $this->note_td;
    }

    public function getTpAttribute()
    {
        return $this->note_tp;
    }

    public function getExamAttribute()
    {
        return $this->note_exam;
    }

    public function getFinalAttribute()
    {
        return $this->note_finale;
    }

    public function getValueAttribute()
    {
        return $this->note_finale;
    }
}
