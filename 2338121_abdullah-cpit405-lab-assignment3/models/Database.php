<?php
// Student: Abdullah Alfattani | Student ID: 2338121

final class Database {
    private static ?PDO $connection = null;
    public static function connection(): PDO {
        if (self::$connection === null) {
            $file = dirname(__DIR__) . '/config.local.php';
            $config = require is_file($file) ? $file : dirname(__DIR__) . '/config.example.php';
            $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $config['host'], $config['port'], $config['database']);
            self::$connection = new PDO($dsn, $config['username'], $config['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]);
        }
        return self::$connection;
    }
    public static function names(): array {
        return self::connection()->query('SHOW DATABASES')->fetchAll(PDO::FETCH_COLUMN);
    }
}
