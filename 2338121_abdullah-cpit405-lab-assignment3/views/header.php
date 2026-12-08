<?php
// Student: Abdullah Alfattani | Student ID: 2338121

require_once dirname(__DIR__) . '/controllers/bootstrap.php';
?><!doctype html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Great Auto Parts - Lab 11</title><link rel="stylesheet" href="../css/style.css"></head><body><main><header><div><span class="eyebrow">CPIT 405 / LAB 11</span><strong>Great Auto Parts</strong></div><nav><a href="index.php">Catalog &amp; order</a><a href="orders.php">Manage orders</a><a href="assessment.php">Lab assessment</a></nav></header>
<?php if (isset($_SESSION['flash'])): ?><p role="status" class="notice"><?= escape($_SESSION['flash']) ?></p><?php unset($_SESSION['flash']); endif; ?>
