<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackMateriel extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_pack', 'id_logiciel', 'id_materiel', 'prix', 'remise', 'montant_total', 'quantite'
    ];

    public function pack()
    {
        return $this->belongsTo(Pack::class, 'id_pack', 'id_pack');
    }

    public function materiel()
    {
        return $this->belongsTo(Materiel::class, 'id_materiel', 'id_materiel');
    }

    public function logiciel()
    {
        return $this->belongsTo(Logiciel::class, 'id_logiciel', 'id_logiciel');
    }
}
