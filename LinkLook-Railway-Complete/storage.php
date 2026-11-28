<?php
declare(strict_types=1);
function linklook_data_dir(): string {
    $dir = getenv('DATA_DIR') ?: (__DIR__ . '/data');
    if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
        throw new RuntimeException('Storage directory is unavailable');
    }
    return $dir;
}
function linklook_json(array $payload, int $status=200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit;
}
function linklook_client_ip(): string {
    // Railway terminates TLS at its proxy; use the first forwarded address and sanitize it.
    $candidate = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $candidate = trim(explode(',', $candidate)[0]);
    return filter_var($candidate, FILTER_VALIDATE_IP) ? $candidate : 'unknown';
}
