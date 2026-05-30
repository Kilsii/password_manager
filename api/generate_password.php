<?php

require_once dirname(__DIR__) . '/includes/init.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
    exit;
}

$length    = max(4,  (int)($_POST['length']    ?? 12));
$lowercase = max(0,  (int)($_POST['lowercase'] ?? 3));
$uppercase = max(0,  (int)($_POST['uppercase'] ?? 3));
$numbers   = max(0,  (int)($_POST['numbers']   ?? 2));
$special   = max(0,  (int)($_POST['special']   ?? 2));

try {
    $gen      = new PasswordGenerator();
    $password = $gen->generate($length, $lowercase, $uppercase, $numbers, $special);
    echo json_encode(['password' => $password]);
} catch (InvalidArgumentException $e) {
    http_response_code(400);
    echo json_encode(['error' => $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error.']);
}
