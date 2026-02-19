<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Competence extends Model
{
    use HasFactory;
      protected $fillable = [
        'label',
        'code',

    ];

    // Competence ↔ Briefs (pivot)
    public function briefs()
    {
        return $this->belongsToMany(Brief::class,'brief_competence','competence_id','brief_id');
    }

    // Competence ↔ EvaluationCompetence
    public function evaluationCompetences()
    {
        return $this->hasMany(EvaluationCompetence::class);
    }
}
