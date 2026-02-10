<?php
// create_db.php
$dbPath = __DIR__ . '/database/database.sqlite';

if (!file_exists($dbPath)) {
    if (touch($dbPath)) {
        echo "Fichier database.sqlite créé avec succès!\n";
        
        // Changez les permissions
        chmod($dbPath, 0666);
        
        // Testez si Laravel peut y accéder
        if (is_writable($dbPath)) {
            echo "Le fichier est accessible en écriture.\n";
        } else {
            echo "Attention: Problème de permissions.\n";
        }
    } else {
        echo "Erreur: Impossible de créer le fichier.\n";
        echo "Vérifiez les permissions du dossier 'database'.\n";
    }
} else {
    echo "Le fichier existe déjà.\n";
    echo "Taille: " . filesize($dbPath) . " bytes\n";
}

// Vérifiez le chemin complet
echo "Chemin: " . realpath($dbPath) . "\n";