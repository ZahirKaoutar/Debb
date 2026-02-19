<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Sprint extends Model
{
    protected $fillable = [
        'name',
        'ordre',
        'duration',
       'classes_id'
    ];

    use HasFactory;

    // Sprint → Classe
    public function classe()
    {
        return $this->belongsTo(Classe::class,'classes_id');
    }

    // Sprint → Briefs
    public function briefs()
    {
        return $this->hasMany(Brief::class);
    }
}
