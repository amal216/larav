<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AchatClient extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_client', 'type_offre', 'id_materiel', 'id_pack', 'id_abonnement',
        'prix', 'quantite', 'date_achat', 'prix_unitaire', 'montant_total'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }

    public function materiel()
    {
        return $this->belongsTo(Materiel::class, 'id_materiel', 'id_materiel');
    }

    public function pack()
    {
        return $this->belongsTo(Pack::class, 'id_pack', 'id_pack');
    }

    public function abonnement()
    {
        return $this->belongsTo(Abonnement::class, 'id_abonnement', 'id_abonnement');
    }
}
