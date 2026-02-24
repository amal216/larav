<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriqueAbonnement extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_client', 'id_abonnement', 'id_concurrent',
        'type_evenement', 'date_evenement', 'raison_changement', 'commentaire'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }

    public function abonnement()
    {
        return $this->belongsTo(Abonnement::class, 'id_abonnement', 'id_abonnement');
    }

    public function concurrent()
    {
        return $this->belongsTo(Concurrent::class, 'id_concurrent', 'id_concurrent');
    }
}
