<?php
namespace Src\Config;

use PDO;
use PDOException;

class Database {
    private static ?PDO $pdo = null;

    /**
     * Mengembalikan koneksi PDO.
     * 
     * @param array $cfg Konfigurasi database ['db' => ['dsn'=>'', 'user'=>'', 'pass'=>'']]
     * @return PDO
     */
    public static function connect(array $cfg = []): PDO {
        if (!self::$pdo) {
            // set default konfigurasi jika tidak ada
            $dsn = $cfg['db']['dsn'] ?? 'mysql:host=localhost;dbname=apiphp;charset=utf8';
            $user = $cfg['db']['user'] ?? 'root';
            $pass = $cfg['db']['pass'] ?? '';

            try {
                self::$pdo = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }
        }

        return self::$pdo;
    }
}
