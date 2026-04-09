<?php

function sendJson(array $body, int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode($body);
    exit;
}

function getJsonRequestBody(): array
{
    return json_decode(file_get_contents('php://input'), true) ?? [];
}

function setCorsHeaders(): void
{
    $origin = $_SERVER['HTTP_ORIGIN'] ?? 'http://localhost:4200';
    $allowedOrigins = [
        'http://localhost:4200',
        'http://127.0.0.1:4200',
    ];

    if (in_array($origin, $allowedOrigins, true)) {
        header('Access-Control-Allow-Origin: ' . $origin);
    } else {
        header('Access-Control-Allow-Origin: http://localhost:4200');
    }

    header('Vary: Origin');
    header('Content-Type: application/json');
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
}

