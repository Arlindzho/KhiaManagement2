<?php
// router.php - à la racine du projet
$uri = $_SERVER['REQUEST_URI'];

// Si le fichier demandé existe, retourne-le directement
if (file_exists(__DIR__ . '/public' . $uri) && !is_dir(__DIR__ . '/public' . $uri)) {
    return false;
}

// Sinon, charge l'application Laravel
require_once __DIR__ . '/public/index.php';