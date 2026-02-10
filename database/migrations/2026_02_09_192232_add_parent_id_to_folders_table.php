<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('folders', function (Blueprint $table) {
            // Ajouter la colonne parent_id (nullable pour les dossiers racine)
            $table->foreignId('parent_id')
                  ->nullable()
                  ->constrained('folders')
                  ->onDelete('cascade');
            
            // Optionnel : ajouter d'autres colonnes si nécessaire
            $table->foreignId('created_by')->nullable()->constrained('users');
        });
    }

    public function down()
    {
        Schema::table('folders', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn('parent_id');
            $table->dropForeign(['created_by']);
            $table->dropColumn('created_by');
        });
    }
};