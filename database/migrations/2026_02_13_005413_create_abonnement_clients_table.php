<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAbonnementClientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('abonnement_clients', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_client');
            $table->unsignedBigInteger('id_abonnement');
            $table->enum('type_abonnement', ['premium', 'standard','basic']);
            $table->enum('durée', ['1mois','3mois','6mois','1an']);
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->enum('status', ['suspendu', 'actif','expiré','inactif']);
            $table->string('commentaire')->nullable();
            $table->timestamps();

            $table->foreign('id_client')->references('id_client')->on('clients')->onDelete('cascade');
            $table->foreign('id_abonnement')->references('id_abonnement')->on('abonnements')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('abonnement_clients');
    }
}
