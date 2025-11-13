<?php
require 'vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

header('Content-Type: application/json');

$jwt_secret = 'CHANGE_ME_to_a_long_random_secret_>=32_chars'; // sama dengan yang di jwt.php

// Ambil token dari header Authorization
$headers = apache_request_headers();
$authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : (isset($headers['authorization']) ? $headers['authorization'] : '');

if (!$authHeader || !preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
    echo json_encode([
        "status" => "error",
        "message" => "Token tidak ditemukan"
    ]);
    exit;
}

$token = $matches[1];

try {
    // Decode token
    $decoded = JWT::decode($token, new Key($jwt_secret, 'HS256'));

    $now = time();
    $exp = $decoded->exp;

    // Hitung sisa waktu token
    $expires_in = $exp - $now;

    if ($expires_in > 0) {
        echo json_encode([
            "status" => "valid",
            "message" => "Token masih berlaku",
            "payload" => $decoded,
            "expires_in_seconds" => $expires_in,
            "expired_at" => date('Y-m-d H:i:s', $exp),
            "now" => date('Y-m-d H:i:s', $now)
        ], JSON_PRETTY_PRINT);
    } else {
        echo json_encode([
            "status" => "expired",
            "message" => "Token sudah kedaluwarsa",
            "expired_at" => date('Y-m-d H:i:s', $exp)
        ], JSON_PRETTY_PRINT);
    }

} catch (Exception $e) {
    echo json_encode([
        "status" => "invalid",
        "message" => "Token tidak valid: " . $e->getMessage()
    ], JSON_PRETTY_PRINT);
}
