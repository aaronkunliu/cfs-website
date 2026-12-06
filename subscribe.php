<?php
/* CFS newsletter capture — same-origin, stores to the chipfoundry MySQL DB you own.
   POST {email} -> JSON. GET ?action=export&key=... -> CSV of subscribers. */
header('Content-Type: application/json');

require_once __DIR__ . '/db_app_config.php';
$host = APP_DB_HOST;
$db   = APP_DB_NAME;
$user = APP_DB_USER;
$pass = APP_DB_PASS;
$EXPORT_KEY = 'CFS_LIST_9x2Qm7Kd';   // change anytime; needed to download the list

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Storage unavailable']);
    exit;
}

$pdo->exec("CREATE TABLE IF NOT EXISTS subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    source VARCHAR(64) DEFAULT 'homepage',
    ip VARCHAR(64),
    user_agent VARCHAR(255),
    confirmed TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// ----- Export (owner only) -----
if (($_GET['action'] ?? '') === 'export') {
    if (($_GET['key'] ?? '') !== $EXPORT_KEY) { http_response_code(403); echo json_encode(['success'=>false,'message'=>'Forbidden']); exit; }
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="cfs_subscribers.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['email','source','created_at']);
    $rows = $pdo->query("SELECT email, source, created_at FROM subscribers ORDER BY created_at DESC");
    foreach ($rows as $r) fputcsv($out, [$r['email'],$r['source'],$r['created_at']]);
    fclose($out); exit;
}

// ----- Subscribe -----
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['success'=>false,'message'=>'POST only']); exit; }

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) $data = $_POST;

// Honeypot: real users never fill this hidden field
if (!empty($data['website'])) { echo json_encode(['success'=>true,'message'=>'Thanks!']); exit; }

$email = strtolower(trim($data['email'] ?? ''));
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254) {
    echo json_encode(['success'=>false,'message'=>'Please enter a valid email.']); exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO subscribers (email, source, ip, user_agent) VALUES (?, 'homepage', ?, ?)");
    $stmt->execute([$email, $_SERVER['REMOTE_ADDR'] ?? '', substr($_SERVER['HTTP_USER_AGENT'] ?? '',0,255)]);
    echo json_encode(['success'=>true,'message'=>"You're on the list — thanks!"]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') { echo json_encode(['success'=>true,'message'=>"You're already subscribed."]); }
    else { http_response_code(500); echo json_encode(['success'=>false,'message'=>'Could not save. Try again.']); }
}
