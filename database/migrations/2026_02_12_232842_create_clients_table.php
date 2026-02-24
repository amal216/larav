<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->bigIncrements('id_client');
            $table->string('nom');
            $table->string('prenom')->nullable();
            $table->string('numero')->nullable();
            $table->string('email')->nullable();
            $table->string('pays')->nullable();
            $table->string('ville')->nullable();
            $table->string('localisation')->nullable();
            $table->string('gerant')->nullable();
            $table->string('projet')->nullable();
            $table->string('canal_contact')->nullable();
            $table->string('statut')->default('actif');
            $table->timestamps();
        });

    }
    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('clients');
    }
}
