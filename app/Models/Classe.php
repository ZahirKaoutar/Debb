<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    use HasFactory;

    // Classe → Apprenants
    public function apprenants()
    {
        return $this->hasMany(User::class)->where('role','apprenant');
    }

    // Classe → Teachers
    public function teachers()
    {
        return $this->hasMany(User::class)->where('role','teacher');
    }

    // Classe → Sprints
    public function sprints()
    {
        return $this->hasMany(Sprint::class);
    }
}
