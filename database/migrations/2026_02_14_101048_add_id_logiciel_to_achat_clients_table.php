<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('achat_clients', function (Blueprint $table) {
            // Ajouter la colonne id_logiciel
            $table->unsignedBigInteger('id_logiciel')->nullable()->after('id_abonnement');

            // Ajouter la clé étrangère vers la table logiciels
            $table->foreign('id_logiciel')->references('id_logiciel')->on('logiciels')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('achat_clients', function (Blueprint $table) {
            // Supprimer la clé étrangère et la colonne si rollback
            $table->dropForeign(['id_logiciel']);
            $table->dropColumn('id_logiciel');
        });
    }
};
