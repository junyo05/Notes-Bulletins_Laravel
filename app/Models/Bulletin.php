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

    public function getStudentNameAttribute(): string
    {
        return $this->student?->user?->name ?? '—';
    }

    public function getLevelAttribute(): string
    {
        return $this->niveau;
    }

    public function getSemesterAttribute(): string
    {
        return $this->semestre . ' ' . $this->annee_universitaire;
    }

    public function getAverageAttribute()
    {
        return $this->moyenne;
    }

    public function getStatusAttribute(): string
    {
        if ($this->is_validated && $this->is_available) {
            return 'Validated';
        }
        return 'Pending';
    }

    public function getStatusClassAttribute(): string
    {
        return $this->is_validated && $this->is_available ? 'validated' : 'pending';
    }
}
