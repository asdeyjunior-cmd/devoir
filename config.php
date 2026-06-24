<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // ← Changez selon votre config
define('DB_PASS', '');            // ← Votre mot de passe MySQL
define('DB_NAME', 'dear_shop');

// Connexion PDO
function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            die(json_encode(['success' => false, 'message' => 'Erreur de connexion à la base de données : ' . $e->getMessage()]));
        }
    }
    return $pdo;
}

// Démarrer la session si pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
