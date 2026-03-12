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
}
