<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Livrable extends Model
{
    use HasFactory;

    protected $fillable = ['brief_id','apprenant_id','title','path'];

    public function brief()
    {
        return $this->belongsTo(Brief::class);
    }

    public function apprenant()
    {
        return $this->belongsTo(User::class,'apprenant_id');
    }
}

