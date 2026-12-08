<?php
// Student: Abdullah Alfattani | Student ID: 2338121

require dirname(__DIR__) . '/controllers/orders.php';
require __DIR__ . '/header.php';
?>
<h1>Manage orders</h1><p>Review requests, update their status and delete completed test requests.</p>
<?php if ($databaseError): ?><p role="alert" class="error"><?= escape($databaseError) ?></p><?php endif; ?>
<p id="orders-message" role="status"></p><section id="orders" class="grid">
<?php if (!$orders): ?><p id="empty-orders">No orders yet.</p><?php endif; ?>
<?php foreach ($orders as $order): ?><article class="card" data-order-id="<?= escape($order['id']) ?>"><span class="eyebrow">ORDER #<?= escape($order['id']) ?></span><h2><?= escape($order['product_name']) ?></h2><p><?= escape($order['customer_name']) ?> / <?= escape($order['email']) ?></p><p><?= escape($order['car_make'] . ' ' . $order['car_model'] . ' ' . $order['car_year']) ?></p><p>Quantity: <?= escape($order['quantity']) ?> / Total: SAR <?= number_format((float) $order['unit_price'] * $order['quantity'], 2) ?></p><p>Needed: <?= escape($order['needed_date']) ?></p><p><?= escape($order['comment']) ?></p><form action="../controllers/order-action.php" method="post" class="status-form"><input type="hidden" name="csrf" value="<?= escape($_SESSION['csrf']) ?>"><input type="hidden" name="id" value="<?= escape($order['id']) ?>"><input type="hidden" name="action" value="update"><label for="status-<?= escape($order['id']) ?>">Status</label><select id="status-<?= escape($order['id']) ?>" name="status"><?php foreach (['Pending', 'Processing', 'Completed'] as $status): ?><option <?= $status === $order['status'] ? 'selected' : '' ?>><?= escape($status) ?></option><?php endforeach; ?></select><button>Update status</button></form><form action="../controllers/order-action.php" method="post" class="delete-form"><input type="hidden" name="csrf" value="<?= escape($_SESSION['csrf']) ?>"><input type="hidden" name="id" value="<?= escape($order['id']) ?>"><input type="hidden" name="action" value="delete"><button class="secondary">Delete order</button></form></article><?php endforeach; ?></section>
<script src="../js/app.js"></script><?php require __DIR__ . '/footer.php'; ?>
