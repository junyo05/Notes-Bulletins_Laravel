<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
     protected $fillable = ['user_id', 'numero_etudiant', 'niveau', 'specialite'];

    // Accéder au nom/email via user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function bulletins()
    {
        return $this->hasMany(Bulletin::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    // Raccourcis pratiques
    public function getNameAttribute()
    {
        return $this->user->name;
    }

    public function getEmailAttribute()
    {
        return $this->user->email;
    }

    public function getStudentIdAttribute(): string
    {
        return $this->numero_etudiant;
    }

    public function getLevelAttribute(): string
    {
        return $this->niveau;
    }

    public function getCurrentAvgAttribute()
    {
        $avg = $this->bulletins()->avg('moyenne');
        return $avg !== null ? round($avg, 2) : '—';
    }

    public function getStatusClassAttribute(): string
    {
        $avg = $this->bulletins()->avg('moyenne');
        if ($avg === null) {
            return 'inprogress';
        }
        return $avg >= 10 ? 'validated' : 'pending';
    }

    public function getStatusLabelAttribute(): string
    {
        $avg = $this->bulletins()->avg('moyenne');
        if ($avg === null) {
            return 'In Progress';
        }
        return $avg >= 10 ? 'Validated' : 'At Risk';
    }
}
