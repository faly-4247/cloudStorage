<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('folders', function (Blueprint $table) {
            // Ajouter user_id si elle n'existe pas
            if (!Schema::hasColumn('folders', 'user_id')) {
                $table->foreignId('user_id')
                      ->nullable()
                      ->constrained('users')
                      ->onDelete('cascade');
            }
            
            // Ajouter created_by si nécessaire
            if (!Schema::hasColumn('folders', 'created_by')) {
                $table->foreignId('created_by')
                      ->nullable()
                      ->constrained('users')
                      ->onDelete('set null');
            }
        });
    }

    public function down()
    {
        Schema::table('folders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            
            $table->dropForeign(['created_by']);
            $table->dropColumn('created_by');
        });
    }
};