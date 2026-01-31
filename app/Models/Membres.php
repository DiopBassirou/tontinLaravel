<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membres extends Model
{
    /** @use HasFactory<\Database\Factories\MembresFactory> */
    use HasFactory;
    protected $fillable = [
        'id_tontine',
        'id_utilisateur',
        'role',
        'position',
        'date_adhesion'
    ];
    public function tontines()
    {
        return $this->belongsTo(Tontines::class, 'id_tontine');
    }

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateurs::class, 'id_utilisateur');
    }
}
