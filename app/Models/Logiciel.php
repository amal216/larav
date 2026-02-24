<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logiciel extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_logiciel';
    protected $fillable = [
        'nom_logiciel', 'version', 'prix', 'plateforme', 'disponibilite',
        'description', 'garantie', 'duree_garantie', 'remise'
    ];

    public function abonnements()
    {
        return $this->hasMany(Abonnement::class, 'id_logiciel', 'id_logiciel');
    }

    public function packMateriels()
    {
        return $this->hasMany(PackMateriel::class, 'id_logiciel', 'id_logiciel');
    }

    public function achats()
    {
        return $this->hasMany(AchatClient::class, 'id_logiciel', 'id_logiciel');
    }
}
