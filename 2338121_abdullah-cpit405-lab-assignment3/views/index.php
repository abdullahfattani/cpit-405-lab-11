<?php
// Student: Abdullah Alfattani | Student ID: 2338121

require dirname(__DIR__) . '/controllers/catalog.php';
require __DIR__ . '/header.php';
?>
<span class="eyebrow">KEEP YOUR CAR MOVING</span><h1>The right part.<br>The right fit.</h1><p class="intro">Browse our parts and send an order with your vehicle details.</p>
<?php if ($databaseError): ?><p role="alert" class="error"><?= escape($databaseError) ?></p><?php endif; ?>
<section class="panel"><h2>Load parts with Ajax</h2><label for="part-search">Search catalog</label><input id="part-search" placeholder="Part name or category"><button id="load-json" type="button">Load JSON</button> <button id="load-xml" type="button">Load XML</button><p id="catalog-status" role="status"></p></section><section class="grid" id="catalog" aria-label="Parts catalog"><?php foreach ($products as $product): ?><article class="card"><span class="eyebrow"><?= escape($product['category']) ?></span><h2><?= escape($product['name']) ?></h2><p><?= escape($product['description']) ?></p><strong>SAR <?= escape($product['price']) ?></strong></article><?php endforeach; ?></section>
<section class="panel"><h2>Request auto parts</h2><form action="../controllers/order-action.php" method="post" id="order-form"><?php require __DIR__ . '/order-fields.php'; ?></form><p id="order-message" role="status"></p></section>
<script src="../js/app.js"></script><?php require __DIR__ . '/footer.php'; ?>
