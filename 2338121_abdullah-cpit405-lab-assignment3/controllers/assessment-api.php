<?php
// Student: Abdullah Alfattani | Student ID: 2338121

require_once dirname(__DIR__) . '/models/Assessment.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'GET') { header('Allow: GET'); http_response_code(405); echo json_encode(['error' => 'GET required.']); exit; }
echo json_encode(Assessment::totals(), JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
