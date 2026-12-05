<?php
declare(strict_types=1);

const DB_HOST = '127.0.0.1';
const DB_NAME = 'elficiency_db';
const DB_USER = 'root';
const DB_PASS = '';
const MAX_ATTEMPTS = 2;
const TIME_LIMIT_MS = 180000;
const CONTACT_PENALTY_MS = 5000;
const MAJOR_THRESHOLD_MS = 60000;
const MINOR_THRESHOLD_MS = 120000;

function json_response(bool $ok, mixed $data = null, ?string $error = null, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => $ok, 'data' => $data, 'error' => $error], JSON_UNESCAPED_UNICODE);
    exit;
}

function request_json(): array {
    $raw = file_get_contents('php://input') ?: '{}';
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function require_fields(array $data, array $fields): void {
    foreach ($fields as $field) if (!isset($data[$field]) || trim((string)$data[$field]) === '') json_response(false, null, "Missing field: {$field}", 422);
}

function prize_tier(int $adjustedMs): string {
    return $adjustedMs <= MAJOR_THRESHOLD_MS ? 'MAJOR' : ($adjustedMs <= MINOR_THRESHOLD_MS ? 'MINOR' : 'NONE');
}
