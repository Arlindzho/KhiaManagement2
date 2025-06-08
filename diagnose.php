<?php
// diagnose.php - Placez ce fichier à la racine de Laravel et exécutez : php diagnose.php

echo "\n🔍 === DIAGNOSTIC API LARAVEL ===\n\n";

// 1. Vérifier l'environnement
echo "1. ENVIRONNEMENT\n";
echo "   PHP Version: " . PHP_VERSION . "\n";
echo "   OS: " . PHP_OS . "\n";
echo "   Laravel Root: " . __DIR__ . "\n\n";

// 2. Vérifier les fichiers essentiels
echo "2. FICHIERS ESSENTIELS\n";
$files = [
    'routes/api.php',
    'app/Http/Controllers/AuthController.php',
    '.env',
    'config/sanctum.php'
];

foreach ($files as $file) {
    echo "   ✓ $file: " . (file_exists($file) ? "EXISTS" : "MISSING!") . "\n";
}
echo "\n";

// 3. Vérifier les routes API
echo "3. ROUTES API DÉFINIES\n";
$apiRoutes = file_get_contents('routes/api.php');
if (strpos($apiRoutes, '/auth/login') !== false) {
    echo "   ✓ Route /auth/login trouvée\n";
} else {
    echo "   ✗ Route /auth/login NON TROUVÉE!\n";
}
if (strpos($apiRoutes, '/ping') !== false) {
    echo "   ✓ Route /ping trouvée\n";
} else {
    echo "   ✗ Route /ping NON TROUVÉE!\n";
}
echo "\n";

// 4. Vérifier AuthController
echo "4. AUTHCONTROLLER\n";
if (file_exists('app/Http/Controllers/AuthController.php')) {
    $controller = file_get_contents('app/Http/Controllers/AuthController.php');
    if (strpos($controller, 'function login') !== false) {
        echo "   ✓ Méthode login() trouvée\n";
    } else {
        echo "   ✗ Méthode login() NON TROUVÉE!\n";
    }
} else {
    echo "   ✗ AuthController.php MANQUANT!\n";
}
echo "\n";

// 5. Test de connexion à la base de données
echo "5. BASE DE DONNÉES\n";
try {
    require_once 'vendor/autoload.php';
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();
    
    $pdo = new PDO(
        'mysql:host=' . $_ENV['DB_HOST'] . ';dbname=' . $_ENV['DB_DATABASE'],
        $_ENV['DB_USERNAME'],
        $_ENV['DB_PASSWORD']
    );
    echo "   ✓ Connexion DB OK\n";
    
    // Vérifier la table utilisateurs
    $stmt = $pdo->query("SHOW TABLES LIKE 'utilisateurs'");
    if ($stmt->rowCount() > 0) {
        echo "   ✓ Table 'utilisateurs' existe\n";
        
        // Compter les utilisateurs
        $count = $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();
        echo "   ✓ Nombre d'utilisateurs: $count\n";
    } else {
        echo "   ✗ Table 'utilisateurs' MANQUANTE!\n";
    }
} catch (Exception $e) {
    echo "   ✗ Erreur DB: " . $e->getMessage() . "\n";
}
echo "\n";

// 6. Test des endpoints
echo "6. TEST DES ENDPOINTS (localhost:8000)\n";

function testEndpoint($url) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_NOBODY, false);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Accept: application/json',
        'Content-Type: application/json'
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $body = substr($response, $headerSize);
    curl_close($ch);
    
    return [
        'code' => $httpCode,
        'body' => $body
    ];
}

// Test /api/test
$result = testEndpoint('http://localhost:8000/api/test');
echo "   GET /api/test: ";
if ($result['code'] == 200) {
    echo "✓ OK (200)\n";
    echo "   Response: " . substr($result['body'], 0, 100) . "\n";
} else {
    echo "✗ ERREUR (Code: {$result['code']})\n";
}

// Test /api/ping
$result = testEndpoint('http://localhost:8000/api/ping');
echo "\n   GET /api/ping: ";
if ($result['code'] == 200) {
    echo "✓ OK (200)\n";
    echo "   Response: " . substr($result['body'], 0, 100) . "\n";
} else {
    echo "✗ ERREUR (Code: {$result['code']})\n";
}

echo "\n=== FIN DU DIAGNOSTIC ===\n\n";
echo "💡 Si tous les tests sont ✓ mais que l'API ne fonctionne toujours pas,\n";
echo "   vérifiez les logs Laravel dans storage/logs/laravel.log\n";