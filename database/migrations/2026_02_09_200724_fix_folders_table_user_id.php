<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('folders', function (Blueprint $table) {
            // Si user_id existe mais n'est pas nullable
            if (Schema::hasColumn('folders', 'user_id')) {
                // Rendre nullable
                $table->foreignId('user_id')->nullable()->change();
            } else {
                // Créer la colonne
                $table->foreignId('user_id')
                      ->nullable()
                      ->after('parent_id')
                      ->constrained('users')
                      ->onDelete('cascade');
            }
            
            // Définir une valeur par défaut pour les anciennes lignes
            $adminId = \App\Models\User::first()?->id ?? 1;
            \DB::table('folders')->whereNull('user_id')->update(['user_id' => $adminId]);
        });
    }

    public function down()
    {
        Schema::table('folders', function (Blueprint $table) {
            // Ne pas supprimer, juste rendre nullable
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};