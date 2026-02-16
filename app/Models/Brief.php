<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brief extends Model
{
    use HasFactory;

    // Brief → Sprint
    public function sprint()
    {
        return $this->belongsTo(Sprint::class,'sprint_id');
    }

    // Brief → Teacher
    public function teacher()
    {
        return $this->belongsTo(User::class,'teacher_id');
    }

    // Brief ↔ Apprenants (pivot)
    public function apprenants()
    {
        return $this->belongsToMany(User::class,'apprenant_brief','brief_id','apprenant_id')
                    ->withTimestamps();
    }

    // Brief ↔ Compétences (pivot)
    public function competences()
    {
        return $this->belongsToMany(Competence::class,'brief_competence','brief_id','competence_id');
    }

    // Brief → Evaluations
    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    // Brief → Livrables
    public function livrables()
    {
        return $this->hasMany(Livrable::class);
    }
}
