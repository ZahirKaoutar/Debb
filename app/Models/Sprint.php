<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sprint extends Model
{
    use HasFactory;

    // Sprint → Classe
    public function classe()
    {
        return $this->belongsTo(Classe::class,'class_id');
    }

    // Sprint → Briefs
    public function briefs()
    {
        return $this->hasMany(Brief::class);
    }
}
