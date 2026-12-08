<?php
// Student: Abdullah Alfattani | Student ID: 2338121

require_once __DIR__ . '/bootstrap.php';
require_once dirname(__DIR__) . '/models/Product.php';
require_once dirname(__DIR__) . '/models/Order.php';
header('Cache-Control: no-store');
function respond(array $payload, int $status = 200, string $format = 'json'): void {
    http_response_code($status);
    if ($format === 'xml') {
        header('Content-Type: application/xml; charset=utf-8');
        $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><response/>');
        $append = function ($node, $values) use (&$append) {
            foreach ($values as $key => $value) {
                $name = is_int($key) ? 'item' : $key;
                if (is_array($value)) $append($node->addChild($name), $value);
                else $node->addChild($name, htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8'));
            }
        };
        $append($xml, $payload); echo $xml->asXML();
    } else { header('Content-Type: application/json; charset=utf-8'); echo json_encode($payload, JSON_THROW_ON_ERROR); }
    exit;
}
$format = ($_GET['format'] ?? 'json') === 'xml' ? 'xml' : 'json';
try {
    $method = $_SERVER['REQUEST_METHOD'];
    if ($method === 'GET') {
        $resource = $_GET['resource'] ?? 'products';
        if ($resource === 'products') {
            $search = $_GET['search'] ?? '';
            if (!is_string($search) || mb_strlen($search) > 100) throw new InvalidArgumentException('Search must be at most 100 characters.');
            respond(['ok' => true, 'data' => Product::all(trim($search))], 200, $format);
        }
        if ($resource === 'orders') respond(['ok' => true, 'data' => Order::all()], 200, $format);
        respond(['ok' => false, 'message' => 'Resource not found.'], 404, $format);
    }
    if ($method !== 'POST') { header('Allow: GET, POST'); respond(['ok' => false, 'message' => 'Use GET or POST.'], 405, $format); }
    checkCsrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $id = Order::create(orderData($_POST));
        respond(['ok' => true, 'id' => $id, 'message' => "Order #$id created successfully."], 201);
    }
    if ($action === 'update') {
        $status = $_POST['status'] ?? '';
        if (!in_array($status, ['Pending', 'Processing', 'Completed'], true)) throw new InvalidArgumentException('Invalid order status.');
        if (!Order::updateStatus(positiveId($_POST['id'] ?? null), $status)) respond(['ok' => false, 'message' => 'Order not found.'], 404);
        respond(['ok' => true, 'message' => 'Order status updated.']);
    }
    if ($action === 'delete') {
        if (!Order::delete(positiveId($_POST['id'] ?? null))) respond(['ok' => false, 'message' => 'Order not found.'], 404);
        respond(['ok' => true, 'message' => 'Order deleted.']);
    }
    throw new InvalidArgumentException('Unknown action.');
} catch (InvalidArgumentException $error) { respond(['ok' => false, 'message' => $error->getMessage()], 422, $format); }
catch (PDOException $error) { respond(['ok' => false, 'message' => 'Database unavailable. Start MariaDB and check the configuration.'], 503, $format); }
