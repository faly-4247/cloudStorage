<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Supprimer la table si elle existe déjà
        Schema::dropIfExists('files');
        
        // Créer la table avec TOUTES les colonnes nécessaires
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->string('name');                          // NOM DU FICHIER
            $table->string('file_path');                     // CHEMIN DU FICHIER
            $table->string('file_type')->nullable();         // TYPE MIME
            $table->bigInteger('file_size')->nullable();     // TAILLE EN OCTETS
            $table->string('folder')->nullable();            // DOSSIER (optionnel)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->timestamps();
            
            // Index pour améliorer les performances
            $table->index('user_id');
            $table->index('folder');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};