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

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    respond(400, ['success' => false, 'error' => 'Invalid request.']);
}

$csrf = (string) ($input['csrf'] ?? '');
$sessionCsrf = (string) ($_SESSION['wod_ep04_csrf'] ?? '');
if ($sessionCsrf === '' || !hash_equals($sessionCsrf, $csrf)) {
    respond(403, ['success' => false, 'error' => 'Session expired. Reload the episode and try again.']);
}

$expectedNames = [
    'image_01' => 'image_01.JPG',
    'image_02' => 'image_02.JPG',
    'image_03' => 'image_03.JPG',
];

$fileId = (string) ($input['file_id'] ?? '');
$action = (string) ($input['action'] ?? '');

if (!isset($expectedNames[$fileId])) {
    respond(400, ['success' => false, 'error' => 'Unknown file.']);
}

if (!isset($_SESSION['wod_ep04_files'][$fileId])) {
    respond(403, ['success' => false, 'error' => 'File recovery has not been initialized.']);
}

if ($action === 'rename') {
    $filename = trim((string) ($input['filename'] ?? ''));
    if (!hash_equals($expectedNames[$fileId], $filename)) {
        respond(422, [
            'success' => false,
            'error' => 'Incorrect filename. Enter ' . $expectedNames[$fileId] . '.'
        ]);
    }

    $_SESSION['wod_ep04_files'][$fileId]['renamed'] = true;

    $renamedCount = 0;
    foreach ($_SESSION['wod_ep04_files'] as $state) {
        if (!empty($state['renamed'])) {
            $renamedCount++;
        }
    }

    // Episode 04 is complete as soon as all three filenames are repaired.
    $complete = $renamedCount === count($expectedNames);
    if ($complete) {
        $_SESSION['wod_ep04_complete'] = true;
    }

    respond(200, [
        'success' => true,
        'filename' => $expectedNames[$fileId],
        'renamed_count' => $renamedCount,
        'complete' => $complete
    ]);
}

if ($action === 'open') {
    if (empty($_SESSION['wod_ep04_files'][$fileId]['renamed'])) {
        respond(403, ['success' => false, 'error' => 'Rename this file before opening it.']);
    }

    $_SESSION['wod_ep04_files'][$fileId]['opened'] = true;

    $openedCount = 0;
    foreach ($_SESSION['wod_ep04_files'] as $state) {
        if (!empty($state['opened'])) {
            $openedCount++;
        }
    }

    // Opening a recovered image must never revoke episode completion.
    $renamedCount = 0;
    foreach ($_SESSION['wod_ep04_files'] as $state) {
        if (!empty($state['renamed'])) {
            $renamedCount++;
        }
    }
    $complete = $renamedCount === count($expectedNames);
    if ($complete) {
        $_SESSION['wod_ep04_complete'] = true;
    }

    respond(200, [
        'success' => true,
        'filename' => $expectedNames[$fileId],
        'opened_count' => $openedCount,
        'complete' => $complete
    ]);
}

respond(400, ['success' => false, 'error' => 'Unknown action.']);
