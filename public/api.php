<?php
// Fichier: public/api.php

// Activer CORS pour permettre les requêtes depuis n'importe quelle origine
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Content-Type: application/json');

// Déterminer la route demandée
$requestUri = $_SERVER['REQUEST_URI'];
$path = explode('/api.php', $requestUri)[1] ?? '';

// Répondre aux différentes routes
if ($path === '/ping' || $path === '/ping/') {
    echo json_encode([
        'message' => 'API connectée avec succès!',
        'timestamp' => date('Y-m-d H:i:s'),
        'status' => 'success'
    ]);
    exit;
}

// Route login
if ($path === '/login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lire les données POST
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Simuler une authentification
    if (isset($data['identifier']) && isset($data['password'])) {
        echo json_encode([
            'success' => true,
            'token' => 'test_token_' . time(),
            'user' => [
                'id' => 1,
                'nom' => 'Utilisateur',
                'prenom' => 'Test',
                'email' => $data['identifier']
            ]
        ]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Identifiants invalides']);
    }
    exit;
}

// Route par défaut si aucune autre route ne correspond
http_response_code(404);
echo json_encode([
    'error' => 'Route not found',
    'path' => $path,
    'method' => $_SERVER['REQUEST_METHOD']
]);