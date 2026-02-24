<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLogicielsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('logiciels', function (Blueprint $table) {
            $table->bigIncrements('id_logiciel');
            $table->string('nom_logiciel');
            $table->string('version')->nullable();
            $table->decimal('prix', 10, 2)->nullable();
            $table->string('plateforme')->nullable();
            $table->enum('disponibilite', ['en stock', 'rupture','précommande','sur commande','épuisé','indisponible']);
            $table->string('description')->nullable();
            $table->string('garantie')->nullable();
            $table->string('duree_garantie')->nullable();
            $table->string('remise')->nullable();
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
        Schema::dropIfExists('logiciels');
    }
}
