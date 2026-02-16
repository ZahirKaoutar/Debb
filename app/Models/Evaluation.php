<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = ['brief_id','apprenant_id','teacher_id','comment'];

    // Evaluation → Brief
    public function brief()
    {
        return $this->belongsTo(Brief::class);
    }

    // Evaluation → Apprenant
    public function apprenant()
    {
        return $this->belongsTo(User::class,'apprenant_id');
    }

    // Evaluation → Teacher
    public function teacher()
    {
        return $this->belongsTo(User::class,'teacher_id');
    }

    // Evaluation → Competences évaluées
    public function competences()
    {
        return $this->hasMany(EvaluationCompetence::class);
    }
}

