<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePackMaterielsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pack_materiels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_pack');       // correspond à packs.id_pack
            $table->unsignedBigInteger('id_logiciel')->nullable();  // correspond à logiciels.id_logiciel
            $table->unsignedBigInteger('id_materiel')->nullable(); // correspond à materiels.id_materiel
            $table->decimal('prix', 10, 2)->nullable();
            $table->decimal('remise', 10, 2)->nullable();
            $table->decimal('montant_total', 10, 2)->nullable();
            $table->integer('quantite')->nullable();
            $table->timestamps();

            // Clés étrangères
            $table->foreign('id_pack')->references('id_pack')->on('packs')->onDelete('cascade');
            $table->foreign('id_logiciel')->references('id_logiciel')->on('logiciels')->nullOnDelete();
            $table->foreign('id_materiel')->references('id_materiel')->on('materiels')->nullOnDelete();
        });


    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pack_materiels');
    }
}
