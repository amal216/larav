<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Concurrent extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_concurrent';
    protected $fillable = [
        'nom', 'secteur', 'numero', 'email', 'site_web', 'pays', 'ville',
        'localisation', 'points_forts', 'points_faibles', 'part_de_marche',
        'strategie_prix', 'strategie_marketing', 'remarques'
    ];

    public function historique()
    {
        return $this->hasMany(HistoriqueAbonnement::class, 'id_concurrent', 'id_concurrent');
    }
}
