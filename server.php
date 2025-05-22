<?php
// server.php
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Redirige les requêtes vers le fichier statique si le fichier existe
if ($uri !== '/' && file_exists(__DIR__.'/public'.$uri)) {
    return false;
}

// Sinon, inclus index.php qui démarrera l'application Laravel
require_once __DIR__.'/public/index.php';