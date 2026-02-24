<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConcurrentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('concurrents', function (Blueprint $table) {
            $table->bigIncrements('id_concurrent');
            $table->string('nom');
            $table->string('secteur');
            $table->string('numero')->nullable();
            $table->string('email')->nullable();
            $table->string('site_web')->nullable();
            $table->string('pays');
            $table->string('ville');
            $table->string('localisation')->nullable();
            $table->string('points_forts')->nullable();
            $table->string('points_faibles')->nullable();
            $table->string('part_de_marche')->nullable();
            $table->string('strategie_prix')->nullable();
            $table->string('strategie_marketing')->nullable();
            $table->string('remarques')->nullable();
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
        Schema::dropIfExists('concurrents');
    }
}
