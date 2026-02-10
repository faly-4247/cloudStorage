<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Si la colonne type existe et est NOT NULL, la rendre nullable
        if (Schema::hasColumn('files', 'type')) {
            Schema::table('files', function (Blueprint $table) {
                $table->string('type')->nullable()->change();
            });
        } else {
            // Si elle n'existe pas, l'ajouter
            Schema::table('files', function (Blueprint $table) {
                $table->string('type')->nullable()->after('mime_type');
            });
        }
        
        // Ajouter d'autres colonnes manquantes si nécessaire
        if (!Schema::hasColumn('files', 'file_size')) {
            Schema::table('files', function (Blueprint $table) {
                $table->integer('file_size')->nullable()->after('path');
            });
        }
        
        if (!Schema::hasColumn('files', 'mime_type')) {
            Schema::table('files', function (Blueprint $table) {
                $table->string('mime_type')->nullable()->after('file_size');
            });
        }
    }

    public function down()
    {
        Schema::table('files', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};