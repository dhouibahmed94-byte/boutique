<?php
// Affichage des erreurs pendant le développement (à retirer en production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// Chemin de base du site, utilisé dans toutes les vues
define('BASE_URL', '/boutique/public');

// Chargement automatique des classes selon leur dossier
spl_autoload_register(function (string $classe) {
    $dossiers = [
        __DIR__ . '/../core/',
        __DIR__ . '/../app/controllers/',
        __DIR__ . '/../app/models/',
    ];
    foreach ($dossiers as $dossier) {
        $fichier = $dossier . $classe . '.php';
        if (file_exists($fichier)) {
            require_once $fichier;
            return;
        }
    }
});

require_once __DIR__ . '/../config/database.php';

$routeur = new Router();
$routeur->run();