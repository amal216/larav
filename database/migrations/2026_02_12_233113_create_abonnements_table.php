<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAbonnementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('abonnements', function (Blueprint $table) {
            $table->bigIncrements('id_abonnement');
            $table->string('nom_abonnement');
            $table->unsignedBigInteger('id_logiciel');
            $table->decimal('prix', 10, 2)->nullable();
            $table->string('commentaire')->nullable();
            $table->timestamps();

            $table->foreign('id_logiciel')->references('id_logiciel')->on('logiciels')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('abonnements');
    }
}
