<?php

declare(strict_types=1);

/*
 * US-327: stub of the Dependency-Track API for bin/dependency-track-upload. Every request is appended to DT_STUB_LOG as one
 * JSON line (method, path, API key, decoded body); the answer status comes from DT_STUB_STATUS (200 by default).
 */

$log = (string) getenv('DT_STUB_LOG');
file_put_contents($log, json_encode([
    'method' => $_SERVER['REQUEST_METHOD'],
    'path' => parse_url(\is_string($_SERVER['REQUEST_URI'] ?? null) ? $_SERVER['REQUEST_URI'] : '', \PHP_URL_PATH),
    'key' => $_SERVER['HTTP_X_API_KEY'] ?? null,
    'body' => json_decode((string) file_get_contents('php://input'), true),
]) . "\n", \FILE_APPEND);

$status = (int) (getenv('DT_STUB_STATUS') ?: 200);
http_response_code($status);
header('Content-Type: application/json');
echo $status < 300 ? '{"token":"stub-token-42"}' : '{"error":"forbidden"}';
