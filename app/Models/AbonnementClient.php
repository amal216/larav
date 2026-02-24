<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class AbonnementClient extends Pivot
{
    use HasFactory;

    protected $table = 'abonnement_clients';
    protected $fillable = [
        'id_client', 'id_abonnement', 'type_abonnement', 'durée',
        'date_debut', 'date_fin', 'status', 'commentaire'
    ];
}
