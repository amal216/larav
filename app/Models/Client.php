<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_client';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'nom',
        'prenom',
        'numero',
        'email',
        'pays',
        'ville',
        'localisation',
        'gerant',
        'projet',
        'canal_contact',
        'statut'
    ];

    // Relations
    public function projets()
    {
        return $this->hasMany(Projet::class, 'id_client', 'id_client');
    }

    public function abonnements()
    {
        return $this->belongsToMany(Abonnement::class, 'abonnement_clients', 'id_client', 'id_abonnement')
            ->withPivot('type_abonnement','durée','date_debut','date_fin','status','commentaire')
            ->withTimestamps();
    }

    public function achats()
    {
        return $this->hasMany(AchatClient::class, 'id_client', 'id_client');
    }

    public function avis()
    {
        return $this->hasMany(AvisClient::class, 'id_client', 'id_client');
    }

    public function historiqueAbonnements()
    {
        return $this->hasMany(HistoriqueAbonnement::class, 'id_client', 'id_client');
    }
}
