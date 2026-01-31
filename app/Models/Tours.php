<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tours extends Model
{
    /** @use HasFactory<\Database\Factories\ToursFactory> */
    use HasFactory;
    protected $fillable = [
        'id_tontine',
        'id_utilisateur',
        'periode',
        'date_reception',
        'montant_recu',
        'date_prevue',
        'statut'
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
