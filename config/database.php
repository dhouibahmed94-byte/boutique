<?php
// Paramètres de connexion à la base MySQL (XAMPP en local)
define('DB_HOST', 'localhost');
define('DB_NAME', 'boutique');
define('DB_USER', 'root');
define('DB_PASS', '');      // vide par défaut sous XAMPP
define('DB_CHARSET', 'utf8mb4');

function getConnexion(): PDO
{
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // erreurs sous forme d'exceptions
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // tableaux associatifs
        PDO::ATTR_EMULATE_PREPARES   => false,                  // vraies requêtes préparées
    ];

    return new PDO($dsn, DB_USER, DB_PASS, $options);
}