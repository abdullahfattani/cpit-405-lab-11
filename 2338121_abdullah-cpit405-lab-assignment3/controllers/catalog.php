<?php
// Student: Abdullah Alfattani | Student ID: 2338121

require_once __DIR__ . '/bootstrap.php';
require_once dirname(__DIR__) . '/models/Product.php';
$products = []; $databaseError = '';
try { $products = Product::all(); }
catch (PDOException $error) { http_response_code(503); $databaseError = 'Database unavailable. Start MariaDB, import Documents/db-install-statements.sql and check config.local.php.'; }
