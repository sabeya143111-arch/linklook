<?php
declare(strict_types=1);
require_once __DIR__ . '/storage.php';
try {
    $entry = [
        'time' => gmdate('c'),
        'ip' => linklook_client_ip(),
        'user_agent' => substr((string)($_SERVER['HTTP_USER_AGENT'] ?? 'unknown'), 0, 500),
        'path' => substr((string)($_SERVER['REQUEST_URI'] ?? '/'), 0, 300)
    ];
    file_put_contents(linklook_data_dir() . '/access.jsonl', json_encode($entry, JSON_UNESCAPED_SLASHES) . "\n", FILE_APPEND | LOCK_EX);
} catch (Throwable $e) { error_log('LinkLook access log unavailable: ' . $e->getMessage()); }
