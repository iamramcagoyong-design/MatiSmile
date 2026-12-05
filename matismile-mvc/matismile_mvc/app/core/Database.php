<?php
class Database {
    private static ?PDO $pdo = null;
    public static function get(): PDO {
        if (!self::$pdo) {
            $c = require BASE_PATH . '/config/db.php';
            try {
                self::$pdo = new PDO("mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4", $c['user'], $c['pass'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                http_response_code(500);
                exit('Cannot connect to the database. Check config/db.php and make sure MySQL is running.');
            }
        }
        return self::$pdo;
    }
}
