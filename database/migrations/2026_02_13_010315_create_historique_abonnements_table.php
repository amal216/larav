<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistoriqueAbonnementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {Schema::create('historique_abonnements', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('id_client'); // doit correspondre à clients.id_client
        $table->unsignedBigInteger('id_abonnement'); // doit correspondre à abonnements.id_abonnement
        $table->unsignedBigInteger('id_concurrent')->nullable(); // nullable, clé étrangère

        $table->enum('type_evenement', ['souscription', 'renouvellement', 'resiliation', 'changement_concurrent']);
        $table->date('date_evenement');
        $table->text('raison_changement')->nullable();
        $table->text('commentaire')->nullable();
        $table->timestamps();

        // Clés étrangères
        $table->foreign('id_client')->references('id_client')->on('clients')->onDelete('cascade');
        $table->foreign('id_abonnement')->references('id_abonnement')->on('abonnements')->onDelete('cascade');
        $table->foreign('id_concurrent')->references('id_concurrent')->on('concurrents')->nullOnDelete();
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('historique_abonnements');
    }
}
