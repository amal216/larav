<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAvisClientsTable extends Migration
{
    public function up()
    {
        Schema::create('avis_clients', function (Blueprint $table) {
            $table->bigIncrements('id'); // identifiant principal
            $table->unsignedBigInteger('id_client');
            $table->unsignedBigInteger('id_service_collecte')->nullable();
            $table->string('projet')->nullable();
            $table->dateTime('date_appel')->nullable();
            $table->tinyInteger('note_globale')->nullable();
            $table->tinyInteger('note_service')->nullable();
            $table->tinyInteger('note_qualite')->nullable();
            $table->tinyInteger('note_prix')->nullable();
            $table->tinyInteger('note_livraison')->nullable();
            $table->tinyInteger('note_facilite_utilisation')->nullable();
            $table->tinyInteger('note_service_apres_vente')->nullable();
            $table->string('canal_collecte')->nullable();
            $table->text('point_positif')->nullable();
            $table->text('point_negatif')->nullable();
            $table->text('suggestion_amelioration')->nullable();
            $table->string('type_produit')->nullable();
            $table->string('nom_produit')->nullable();
            $table->boolean('recommande')->nullable();
            $table->tinyInteger('niveau_satisfaction')->nullable();
            $table->text('incident')->nullable();
            $table->tinyInteger('niveau_urgence')->nullable();
            $table->dateTime('date_traitement')->nullable();
            $table->text('commentaire')->nullable();
            $table->timestamps();

            $table->foreign('id_client')->references('id_client')->on('clients')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('avis_clients');
    }
}
