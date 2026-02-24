<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMaterielsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('materiels', function (Blueprint $table) {
            $table->bigIncrements('id_materiel');
            $table->string('nom_materiel');
            $table->string('categorie')->nullable();
            $table->decimal('prix', 10, 2)->nullable();
            $table->enum('disponibilite', ['en stock', 'rupture','précommande','sur commande','épuisé','indisponible']);
            $table->enum('garantie', ['oui', 'non'])->nullable();
            $table->enum('duree_garantie', ['1 an', '6 mois'])->nullable();
            $table->enum('gamme', ['excellente', 'moyenne',''])->nullable();
            $table->string('description')->nullable();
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
        Schema::dropIfExists('materiels');
    }
}
