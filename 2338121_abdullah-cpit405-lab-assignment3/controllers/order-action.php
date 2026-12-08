<?php
// Student: Abdullah Alfattani | Student ID: 2338121

require_once __DIR__ . '/bootstrap.php';
require_once dirname(__DIR__) . '/models/Order.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Allow: POST'); http_response_code(405); exit('POST required.'); }
$destination = '../views/orders.php';
try {
    checkCsrf();
    $action = $_POST['action'] ?? '';
    if ($action === 'create') {
        $destination = '../views/index.php';
        $id = Order::create(orderData($_POST));
        $_SESSION['flash'] = "Order #$id created successfully.";
        $destination = '../views/orders.php';
    } elseif ($action === 'update') {
        $status = $_POST['status'] ?? '';
        if (!in_array($status, ['Pending', 'Processing', 'Completed'], true)) throw new InvalidArgumentException('Invalid order status.');
        if (!Order::updateStatus(positiveId($_POST['id'] ?? null), $status)) throw new InvalidArgumentException('Order not found.');
        $_SESSION['flash'] = 'Order status updated.';
    } elseif ($action === 'delete') {
        if (!Order::delete(positiveId($_POST['id'] ?? null))) throw new InvalidArgumentException('Order not found.');
        $_SESSION['flash'] = 'Order deleted.';
    } else { throw new InvalidArgumentException('Unknown action.'); }
} catch (InvalidArgumentException $error) { $_SESSION['flash'] = $error->getMessage(); }
catch (PDOException $error) { $_SESSION['flash'] = 'The database operation failed. Please check the database connection.'; }
header('Location: ' . $destination, true, 303); exit;
