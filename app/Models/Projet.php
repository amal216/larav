<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Projet extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_projet';
    protected $fillable = [
        'id_client', 'nom_projet', 'type_activite', 'localisation', 'ville', 'pays', 'description'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client', 'id_client');
    }
}
