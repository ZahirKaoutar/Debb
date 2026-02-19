<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Classe extends Model
{
    use HasFactory;
     protected $table = 'classes'; // assure le nom exact de la table
    protected $fillable = ['teacher_id','name','description'];

    // Classe → Apprenants
    public function apprenants()
    {
        return $this->hasMany(User::class,'classes_id')->where('role','apprenant');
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
     public function briefs() {
        return $this->hasMany(Brief::class);
    }
}
