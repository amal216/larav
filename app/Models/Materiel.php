<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materiel extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_materiel';
    protected $fillable = [
        'nom_materiel', 'categorie', 'prix', 'disponibilite',
        'garantie', 'duree_garantie', 'gamme', 'description'
    ];

    public function achats()
    {
        return $this->hasMany(AchatClient::class, 'id_materiel', 'id_materiel');
    }

    public function packMateriels()
    {
        return $this->hasMany(PackMateriel::class, 'id_materiel', 'id_materiel');
    }
}
