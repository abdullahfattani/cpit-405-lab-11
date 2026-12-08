<?php
// Student: Abdullah Alfattani | Student ID: 2338121

require_once __DIR__ . '/Database.php';
final class Product {
    public static function all(string $search = ''): array {
        $statement = Database::connection()->prepare('SELECT id, name, category, price, description FROM products WHERE name LIKE ? OR category LIKE ? ORDER BY name');
        $statement->execute(['%' . $search . '%', '%' . $search . '%']);
        return $statement->fetchAll();
    }
    public static function find(int $id): ?array {
        $statement = Database::connection()->prepare('SELECT * FROM products WHERE id = ?');
        $statement->execute([$id]);
        return $statement->fetch() ?: null;
    }
}
