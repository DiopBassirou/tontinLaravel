<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tontines extends Model
{
    /** @use HasFactory<\Database\Factories\TontinesFactory> */
    use HasFactory;
    protected $fillable = [
        'id_utilisateur',
        'nom',
        'description',
        'montant_cotisation',
        'frequence',
        'nombre_max_membres',
        'date_demarrage',
        'date_fin',
        'mode_rotation'
    ];
    public function membres()
    {
        return $this->hasMany(Membres::class, 'id_tontine');
    }

    public function paiements()
    {
        return $this->hasMany(Paiements::class, 'id_tontine');
    }

    public function tours()
    {
        return $this->hasMany(Tours::class, 'id_tontine');
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'id_utilisateur');
    }
}
