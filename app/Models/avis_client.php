<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AvisClient extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_client',
        'id_service_collecte',
        'projet',
        'date_appel',
        'note_globale',
        'note_service',
        'note_qualite',
        'note_prix',
        'note_livraison',
        'note_facilite_utilisation',
        'note_service_apres_vente',
        'canal_collecte',
        'point_positif',
        'point_negatif',
        'suggestion_amelioration',
        'type_produit',
        'nom_produit',
        'recommande',
        'niveau_satisfaction',
        'incident',
        'niveau_urgence',
        'date_traitement',
        'commentaire'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }
}
