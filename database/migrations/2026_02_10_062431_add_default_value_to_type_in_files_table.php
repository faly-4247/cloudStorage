<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Solution 1: Ajouter une valeur par défaut
        DB::statement('ALTER TABLE files MODIFY COLUMN type VARCHAR(255) DEFAULT "file"');
        
        // OU Solution 2: Mettre à jour les enregistrements existants
        // DB::table('files')->whereNull('type')->update(['type' => 'file']);
    }

    public function down()
    {
        DB::statement('ALTER TABLE files MODIFY COLUMN type VARCHAR(255) DEFAULT NULL');
    }
};