<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAchatClientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('achat_clients', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('id_client');
            $table->enum('type_offre', ['materiel','logiciel','pack','abonnement'])->nullable();
            $table->unsignedBigInteger('id_materiel')->nullable();
            $table->unsignedBigInteger('id_pack')->nullable();
            $table->unsignedBigInteger('id_abonnement')->nullable();
            $table->decimal('prix', 10, 2)->nullable();
            $table->integer('quantite')->default(1);
            $table->date('date_achat');
            $table->decimal('prix_unitaire', 10, 2);
            $table->decimal('montant_total', 10, 2);
            $table->timestamps();

            $table->foreign('id_client')->references('id_client')->on('clients')->onDelete('cascade');
            $table->foreign('id_materiel')->references('id_materiel')->on('materiels')->nullOnDelete();
            $table->foreign('id_pack')->references('id_pack')->on('packs')->nullOnDelete();
            $table->foreign('id_abonnement')->references('id_abonnement')->on('abonnements')->nullOnDelete();
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('achat_clients');
    }
}
