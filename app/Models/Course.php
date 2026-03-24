<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    //
    protected $fillable = [
        'teacher_id', 'code', 'name', 'coefficient',
        'niveau', 'semestre', 'annee_universitaire', 'status'
    ];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    // Nombre de notes saisies vs total étudiants
    public function getGradesEnteredAttribute()
    {
        return $this->grades()->whereNotNull('note_finale')->count();
    }

    public function getIsLockedAttribute()
    {
        return $this->status === 'locked';
    }

    public function getLevelAttribute(): string
    {
        return $this->niveau . ' - S' . ($this->semestre === 'S1' ? '1' : '2');
    }

    public function getGradesTotalAttribute(): int
    {
        return \App\Models\Student::where('niveau', $this->niveau)->count();
    }

    public function getCompletionPctAttribute(): int
    {
        $total = $this->grades_total;
        if ($total === 0) {
            return 0;
        }
        $entered = $this->grades()->whereNotNull('note_finale')->count();
        return (int) round(($entered / $total) * 100);
    }

    public function getStatusClassAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'not-submitted',
            'submitted' => 'submitted',
            'locked' => 'locked',
            default => 'not-submitted',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'Non soumis',
            'submitted' => 'Soumis',
            'locked' => 'Verrouillé',
            default => 'Non soumis',
        };
    }
}
