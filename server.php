<?php

/**
 * Routeur pour le serveur de développement PHP intégré (php artisan serve).
 * Redirige toutes les requêtes vers public/index.php sauf les fichiers statiques existants.
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));

if ($uri !== '/' && file_exists(__DIR__ . '/public' . $uri)) {
    return false;
}

require_once __DIR__ . '/public/index.php';
