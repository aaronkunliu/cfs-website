<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/inquiry_lib.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed.']);
    exit;
}
if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'multipart/form-data') === 0 || !empty($_FILES)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'File uploads are not accepted.']);
    exit;
}
if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 20000) {
    http_response_code(413);
    echo json_encode(['ok' => false, 'error' => 'Submission is too large.']);
    exit;
}

$providedToken = cfs_clean_scalar($_POST['csrf_token'] ?? '');
if (!cfs_csrf_valid((string)($_SESSION['cfs_csrf'] ?? ''), $providedToken)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Your form session expired. Refresh and try again.']);
    exit;
}
if (cfs_clean_scalar($_POST['website'] ?? '') !== '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Submission rejected.']);
    exit;
}

$validated = cfs_validate_inquiry($_POST);
if ($validated['errors'] !== []) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'errors' => $validated['errors']]);
    exit;
}

try {
    $db = cfs_open_inquiry_pg();
    $bucket = hash('sha256', session_id() . '|' . ($_SERVER['HTTP_USER_AGENT'] ?? ''));
    if (!cfs_rate_allowed($db, $bucket, time())) {
        http_response_code(429);
        echo json_encode(['ok' => false, 'error' => 'Please wait before submitting another inquiry.']);
        exit;
    }
    $sessionId = hash('sha256', session_id());
    $id = cfs_store_inquiry($db, $validated['data'], gmdate('c'), $sessionId);
} catch (PDOException $error) {
    if ($error->getCode() === '23505' || str_contains($error->getMessage(), 'duplicate') || str_contains($error->getMessage(), 'duplicate_key')) {
        http_response_code(409);
        echo json_encode(['ok' => false, 'error' => 'A matching inquiry is already in the review queue.']);
        exit;
    }
    error_log('CFS inquiry persistence failure: ' . hash('sha256', $error->getMessage()));
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'The inquiry service is temporarily unavailable.']);
    exit;
} catch (Throwable $error) {
    error_log('CFS inquiry service failure: ' . hash('sha256', $error->getMessage()));
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'The inquiry service is temporarily unavailable.']);
    exit;
}

$_SESSION['cfs_csrf'] = bin2hex(random_bytes(32));

// The inquiry is already safely stored at this point. Everything from here
// on (the email notification) is best-effort and must never affect what the
// browser sees or how long it waits: finish the HTTP response to the client
// first, then send the notification email afterward in the background.
// Without this, a slow or stalled SMTP connection can run past PHP-FPM's
// request_terminate_timeout and kill the whole request with a non-JSON
// error response, even though the inquiry was already recorded.
$responsePayload = json_encode([
    'ok' => true,
    'csrf_token' => $_SESSION['cfs_csrf'],
    'inquiry_id' => $id,
    'message' => 'Thanks. Your non-confidential inquiry is queued for human review.',
]);
echo $responsePayload;

if (function_exists('fastcgi_finish_request')) {
    session_write_close();
    fastcgi_finish_request();
}

cfs_notify_inquiry_by_email($validated['data'], $id);
