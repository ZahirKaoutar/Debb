<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class EvaluationCompetence extends Model
{
    use HasFactory;

    protected $fillable = ['evaluation_id','competence_id','niveau'];

    public function competence()
    {
        return $this->belongsTo(Competence::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'sapprenant_id');
    }

    public function evaluation()
    {
        return $this->belongsTo(Evaluation::class);
    }
}
