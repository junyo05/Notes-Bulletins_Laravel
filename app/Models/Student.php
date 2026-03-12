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
}
