<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvaluationCompetence extends Model
{
    use HasFactory;

    protected $fillable = ['evaluation_id','competence_id','niveau'];

    // Détail compétence évaluée → Evaluation
    public function evaluation()
    {
        return $this->belongsTo(Evaluation::class);
    }

    // Détail compétence évaluée → Competence
    public function competence()
    {
        return $this->belongsTo(Competence::class);
    }
}
