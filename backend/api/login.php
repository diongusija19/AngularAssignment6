<?php
require_once __DIR__ . '/../config/common.php';
require_once __DIR__ . '/../config/db.php';

setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJson(['message' => 'Method not allowed'], 405);
}

$payload = getJsonRequestBody();
$email = strtolower(trim($payload['email'] ?? ''));
$password = $payload['password'] ?? '';

if ($email === '' || $password === '') {
    sendJson(['message' => 'Email and password are required'], 422);
}

$stmt = $connection->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

if (!$result || !password_verify($password, $result['password_hash'])) {
    sendJson(['message' => 'Invalid email or password'], 401);
}

sendJson([
    'message' => 'Login successful',
    'user' => [
        'id' => (int) $result['id'],
        'name' => $result['name'],
        'email' => $result['email'],
    ],
]);

