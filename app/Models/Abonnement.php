<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Abonnement extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_abonnement';
    protected $fillable = [
        'nom_abonnement', 'id_logiciel', 'prix', 'commentaire'
    ];

    public function logiciel()
    {
        return $this->belongsTo(Logiciel::class, 'id_logiciel', 'id_logiciel');
    }

    public function clients()
    {
        return $this->belongsToMany(Client::class, 'abonnement_clients', 'id_abonnement', 'id_client')
            ->withPivot('type_abonnement','durée','date_debut','date_fin','status','commentaire')
            ->withTimestamps();
    }

    public function historique()
    {
        return $this->hasMany(HistoriqueAbonnement::class, 'id_abonnement', 'id_abonnement');
    }

    public function achats()
    {
        return $this->hasMany(AchatClient::class, 'id_abonnement', 'id_abonnement');
    }
}
