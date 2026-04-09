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
$name = trim($payload['name'] ?? '');
$email = strtolower(trim($payload['email'] ?? ''));
$password = $payload['password'] ?? '';

if ($name === '' || $email === '' || $password === '') {
    sendJson(['message' => 'Name, email, and password are required'], 422);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    sendJson(['message' => 'Enter a valid email address'], 422);
}

if (strlen($password) < 6) {
    sendJson(['message' => 'Password must be at least 6 characters'], 422);
}

$existingUser = $connection->prepare('SELECT id FROM users WHERE email = ?');
$existingUser->bind_param('s', $email);
$existingUser->execute();

if ($existingUser->get_result()->fetch_assoc()) {
    sendJson(['message' => 'An account with that email already exists'], 409);
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $connection->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
$stmt->bind_param('sss', $name, $email, $passwordHash);
$stmt->execute();

sendJson([
    'message' => 'Registration successful',
    'user' => [
        'id' => $connection->insert_id,
        'name' => $name,
        'email' => $email,
    ],
], 201);

