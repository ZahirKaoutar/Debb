<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Brief extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'duration',
        'type',
        'teacher_id',
        'sprint_id'
    ];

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


    // Brief ↔ Compétences (pivot)
    public function competences()
    {
        return $this->belongsToMany(Competence::class,'brief_competence','brief_id','competence_id');
    }

    // Brief → Evaluations
    public function evaluation()
    {
        return $this->hasOne(Evaluation::class);
    }

    // Brief → Livrables
    public function livrables()
    {
        return $this->hasMany(Livrable::class);
    }
    public function classe() {
        return $this->belongsTo(Classe::class);
    }
}
