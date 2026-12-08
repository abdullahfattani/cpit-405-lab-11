<?php
// Student: Abdullah Alfattani | Student ID: 2338121

require_once __DIR__ . '/bootstrap.php';
require_once dirname(__DIR__) . '/models/Order.php';
$orders = []; $databaseError = '';
try { $orders = Order::all(); }
catch (PDOException $error) { http_response_code(503); $databaseError = 'Database unavailable. Start MariaDB and check the installation instructions.'; }
