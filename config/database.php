<?php
// ============================================================
// CONFIGURATION BASE DE DONNÉES
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'gestionimmobilier');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

define('APP_NAME', 'Gestion Immobilière');
define('APP_VERSION', '1.0');
define('APP_URL', 'http://localhost/immobilier');

// Connexion PDO
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = array(
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        );
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die(json_encode(array('error' => 'Connexion impossible: ' . $e->getMessage())));
        }
    }
    return $pdo;
}