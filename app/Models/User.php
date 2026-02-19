<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'classes_id'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class,'classes_id');
    }

    public function briefs()
    {
        return $this->hasMany(Brief::class,'teacher_id');
    }


    public function briefsParticipes()
    {
        return $this->belongsToMany(Brief::class,'apprenant_brief','apprenant_id','brief_id')
                    ->withTimestamps();
    }


    public function evaluations()
    {
        return $this->hasMany(Evaluation::class,'apprenant_id');
    }


    public function livrables()
    {
        return $this->hasMany(Livrable::class,'apprenant_id');
    }
}
