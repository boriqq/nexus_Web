<?php
// config/database.php
// Update these constants with your DB credentials
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'ariq_paw');
define('DB_USER', 'root');
define('DB_PASS', '');

function getPDO(){
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            // In production, do not show raw errors. Log them instead.
            die('Database connection failed: ' . $e->getMessage());
        }
    }
    return $pdo;
}
?>