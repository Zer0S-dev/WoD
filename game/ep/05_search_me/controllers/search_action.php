<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $status, array $payload): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['success' => false, 'error' => 'Method not allowed.']);
}
if (empty($_SESSION['wod_ep04_complete'])) {
    respond(403, ['success' => false, 'error' => 'Complete the previous episode first.']);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    respond(400, ['success' => false, 'error' => 'Invalid request.']);
}
$providedToken = (string) ($input['csrf'] ?? '');
$sessionToken = (string) ($_SESSION['wod_ep05_csrf'] ?? '');
if ($sessionToken === '' || !hash_equals($sessionToken, $providedToken)) {
    respond(403, ['success' => false, 'error' => 'Session expired. Reload the episode.']);
}

$filename = trim((string) ($input['filename'] ?? ''));
if (strcasecmp($filename, 'WoD.exe') !== 0) {
    respond(200, ['success' => false, 'error' => 'No matching file was found. Check the filename and try again.']);
}

$_SESSION['wod_ep05_found'] = true;
respond(200, ['success' => true, 'filename' => 'WoD.exe']);
