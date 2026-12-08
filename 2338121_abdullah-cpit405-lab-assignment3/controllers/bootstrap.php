<?php
// Student: Abdullah Alfattani | Student ID: 2338121

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
function escape($value): string { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function checkCsrf(): void {
    if (!isset($_POST['csrf']) || !is_string($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        throw new InvalidArgumentException('Your session token is invalid. Refresh the page and try again.');
    }
}
function positiveId($value): int {
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) throw new InvalidArgumentException('Choose a valid record.');
    return $id;
}
function orderData(array $input): array {
    require_once dirname(__DIR__) . '/models/Product.php';
    $data = [];
    foreach (['customer_name' => 100, 'email' => 254, 'phone' => 30, 'car_make' => 60, 'car_model' => 60] as $field => $limit) {
        $value = $input[$field] ?? '';
        if (!is_string($value) || trim($value) === '' || mb_strlen(trim($value)) > $limit) throw new InvalidArgumentException('Please complete all customer and vehicle fields within their limits.');
        $data[$field] = trim($value);
    }
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) throw new InvalidArgumentException('Enter a valid email address.');
    if (!preg_match('/^[+0-9 ()-]{7,30}$/', $data['phone'])) throw new InvalidArgumentException('Enter a valid phone number.');
    $quantity = filter_var($input['quantity'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]]);
    $year = filter_var($input['car_year'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1950, 'max_range' => (int) date('Y') + 1]]);
    if ($quantity === false || $year === false) throw new InvalidArgumentException('Quantity must be 1-100 and vehicle year must be valid.');
    $date = $input['needed_date'] ?? '';
    if (!is_string($date)) throw new InvalidArgumentException('Enter a valid needed date.');
    $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    if (!$parsed || $parsed->format('Y-m-d') !== $date) throw new InvalidArgumentException('Enter a valid needed date.');
    $comment = $input['comment'] ?? '';
    if (!is_string($comment) || mb_strlen($comment) > 1000) throw new InvalidArgumentException('Comment must be at most 1000 characters.');
    $product = Product::find(positiveId($input['product_id'] ?? null));
    if (!$product) throw new InvalidArgumentException('The selected part is unavailable.');
    return $data + ['product_id' => (int) $product['id'], 'product_name' => $product['name'], 'unit_price' => $product['price'], 'quantity' => $quantity, 'car_year' => $year, 'needed_date' => $date, 'comment' => trim($comment)];
}
