<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Utilisateurs extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UtilisateursFactory> */
    use HasFactory,Notifiable;
        protected $table = 'utilisateurs';

    protected $fillable = [
        'nom',
        'telephone',
        'email',
        'password',
        'is_active',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];
    public function tontines()
    {
        return $this->hasMany(Tontines::class, 'id_utilisateur');
    }

     public function membres()
    {
        return $this->hasMany(Membres::class, 'id_utilisateur');
    }

    public function paiements()
    {
        return $this->hasMany(Paiements::class, 'id_utilisateur');
    }

    public function tours(){
        return $this->hasMany(Tours::class, 'id_utilisateur');
    }

}
