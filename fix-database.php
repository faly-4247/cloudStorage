<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== CORRECTION DE LA BASE DE DONNÉES ===\n\n";

// 1. Ajouter mime_type si nécessaire
if (!Schema::hasColumn('files', 'mime_type')) {
    echo "1. Ajout de la colonne mime_type...\n";
    DB::statement('ALTER TABLE files ADD COLUMN mime_type VARCHAR(255) NULL AFTER size');
    echo "   ✓ Colonne mime_type ajoutée\n";
} else {
    echo "1. ✓ Colonne mime_type existe déjà\n";
}

// 2. Vérifier la colonne type
if (Schema::hasColumn('files', 'type')) {
    echo "2. Vérification de la colonne type...\n";
    
    // Vérifier si elle peut être NULL
    $columnInfo = DB::select("
        SELECT IS_NULLABLE, COLUMN_DEFAULT 
        FROM INFORMATION_SCHEMA.COLUMNS 
        WHERE TABLE_NAME = 'files' AND COLUMN_NAME = 'type'
    ")[0];
    
    if ($columnInfo->IS_NULLABLE === 'NO' && !$columnInfo->COLUMN_DEFAULT) {
        echo "   Ajout d'une valeur par défaut pour type...\n";
        DB::statement("ALTER TABLE files MODIFY COLUMN type VARCHAR(50) DEFAULT 'document'");
        echo "   ✓ Valeur par défaut 'document' ajoutée\n";
    }
    
    // Mettre à jour les valeurs NULL
    DB::table('files')->whereNull('type')->update(['type' => 'document']);
    echo "   ✓ Valeurs NULL mises à jour\n";
} else {
    echo "2. Colonne type n'existe pas (c'est normal)\n";
}

// 3. Afficher la structure finale
echo "\n3. Structure finale de la table files:\n";
$columns = DB::select('DESCRIBE files');
foreach ($columns as $col) {
    printf("%-15s %-20s %-10s %-10s\n", 
        $col->Field, 
        $col->Type, 
        $col->Null, 
        $col->Default ?: 'NULL'
    );
}

echo "\n=== CORRECTION TERMINÉE ===\n";
echo "Vous pouvez maintenant uploader des fichiers.\n";