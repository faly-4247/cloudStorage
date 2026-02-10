<?php
// fix_mysql.php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);

echo "Correction de la configuration MySQL...\n\n";

// 1. Met à jour le fichier .env
$envPath = __DIR__ . '/.env';
$envContent = file_get_contents($envPath);

$newContent = preg_replace([
    '/DB_CONNECTION=.*/',
    '/# DB_HOST=.*/',
    '/# DB_PORT=.*/',
    '/# DB_DATABASE=.*/',
    '/# DB_USERNAME=.*/',
    '/# DB_PASSWORD=.*/'
], [
    'DB_CONNECTION=mysql',
    'DB_HOST=127.0.0.1',
    'DB_PORT=3306',
    'DB_DATABASE=cloud_storage',
    'DB_USERNAME=root',
    'DB_PASSWORD='
], $envContent);

file_put_contents($envPath, $newContent);
echo "✓ Fichier .env mis à jour\n";

// 2. Efface le cache
$kernel->call('config:clear');
echo "✓ Cache de configuration effacé\n";

$kernel->call('cache:clear');
echo "✓ Cache effacé\n";

// 3. Teste la connexion
try {
    $app->make('db')->connection()->getPdo();
    echo "✓ Connexion MySQL réussie\n";
    
    // 4. Vérifie les tables
    $tables = $app->make('db')->select('SHOW TABLES');
    echo "✓ " . count($tables) . " tables trouvées dans la base de données\n";
    
} catch (Exception $e) {
    echo "✗ Erreur de connexion: " . $e->getMessage() . "\n";
}

echo "\nConfiguration corrigée !\n";
echo "Accédez à : http://localhost:8000\n";