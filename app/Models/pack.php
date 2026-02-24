<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pack extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_pack';
    protected $fillable = [
        'nom_pack', 'prix', 'disponibilite', 'garantie', 'duree_garantie', 'description'
    ];

    public function materiels()
    {
        return $this->hasMany(PackMateriel::class, 'id_pack', 'id_pack');
    }

    public function achats()
    {
        return $this->hasMany(AchatClient::class, 'id_pack', 'id_pack');
    }
}
