<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bulletin extends Model
{
    //
    protected $fillable = [
        'student_id', 'niveau', 'semestre',
        'annee_universitaire', 'moyenne',
        'is_validated', 'is_available', 'pdf_path', 'generated_at'
    ];

    protected $casts = [
        'is_validated' => 'boolean',
        'is_available' => 'boolean',
        'generated_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // Label lisible ex: "L3 — Semester 1"
    public function getLabelAttribute(): string
    {
        return "{$this->niveau} — Semester {$this->semestre[1]}";
    }
}
