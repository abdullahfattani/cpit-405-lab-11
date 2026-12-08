<?php
// Student: Abdullah Alfattani | Student ID: 2338121

require_once __DIR__ . '/Database.php';
final class Order {
    public static function all(): array {
        return Database::connection()->query('SELECT * FROM orders ORDER BY id DESC')->fetchAll();
    }
    public static function create(array $data): int {
        $statement = Database::connection()->prepare('INSERT INTO orders (product_id, product_name, unit_price, quantity, customer_name, email, phone, car_make, car_model, car_year, needed_date, comment) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $statement->execute([$data['product_id'], $data['product_name'], $data['unit_price'], $data['quantity'], $data['customer_name'], $data['email'], $data['phone'], $data['car_make'], $data['car_model'], $data['car_year'], $data['needed_date'], $data['comment']]);
        return (int) Database::connection()->lastInsertId();
    }
    public static function updateStatus(int $id, string $status): bool {
        // Existence is checked separately because an unchanged status is still a successful request.
        $check = Database::connection()->prepare('SELECT id FROM orders WHERE id = ?');
        $check->execute([$id]);
        if (!$check->fetch()) return false;
        $statement = Database::connection()->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $statement->execute([$status, $id]); return true;
    }
    public static function delete(int $id): bool {
        $statement = Database::connection()->prepare('DELETE FROM orders WHERE id = ?');
        $statement->execute([$id]); return $statement->rowCount() === 1;
    }
}
