<?php
header('Content-Type: application/json');

require_once __DIR__ . '/db_app_config.php';
$host = APP_DB_HOST;
$db = APP_DB_NAME;
$user = APP_DB_USER;
$pass = APP_DB_PASS;

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

$userId = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;

if (!$userId) {
    echo json_encode(['success' => false, 'error' => 'Missing user_id']);
    exit;
}

try {
    // Get user info
    $stmt = $pdo->prepare('SELECT email, created_at, last_login FROM users WHERE id = ?');
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo json_encode(['success' => false, 'error' => 'User not found']);
        exit;
    }

    // Per-account profile sections, decided server-side so no email list ships in public HTML.
    $emailKey = strtolower(trim($user['email']));
    $pmAccounts = ['gaochengshan@gmail.com' => 'BZ-001'];      // product-manager workspace, by project
    $applicationsAccounts = ['tuantuan2026@gmail.com'];         // "Applications" profile section
    $pmProject = $pmAccounts[$emailKey] ?? null;
    $showApplications = in_array($emailKey, $applicationsAccounts, true);
    
    // Get chat count (from chat_sessions)
    $stmt = $pdo->prepare('SELECT COUNT(*) as count FROM chat_sessions WHERE session_id LIKE ?');
    $stmt->execute(["%user_{$userId}%"]);
    $chatCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Get message count (from group_messages)
    $stmt = $pdo->prepare('SELECT COUNT(*) as count FROM group_messages WHERE user_id = ?');
    $stmt->execute([$userId]);
    $messageCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    // Get group count (from group_participants)
    $stmt = $pdo->prepare('SELECT COUNT(DISTINCT room_id) as count FROM group_participants WHERE user_id = ?');
    $stmt->execute([$userId]);
    $groupCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    
    echo json_encode([
        'success' => true,
        'created_at' => $user['created_at'],
        'last_login' => $user['last_login'],
        'chat_count' => $chatCount,
        'message_count' => $messageCount,
        'group_count' => $groupCount,
        'pm_project' => $pmProject,
        'show_applications' => $showApplications
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Query failed']);
}
?>
