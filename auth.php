<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

/* ===== Google OAuth (CFS-GOOGLE) =====
   Paste the SAME OAuth 2.0 Client ID you put in index.html's
   GOOGLE_CLIENT_ID constant here. Until it is set, the Google
   sign-in endpoint returns a friendly "not configured" message
   and email/password login keeps working unchanged. */
$GOOGLE_CLIENT_ID = '351346303821-qodrid4qcdpuf1fsgt8568l7r1p862u8.apps.googleusercontent.com';

require_once __DIR__ . '/db_app_config.php';
$host = APP_DB_HOST;
$db = APP_DB_NAME;
$user = APP_DB_USER;
$pass = APP_DB_PASS;

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Create users table if not exists
$pdo->exec("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX(email)
)");
// Best-effort: track how each account was created (ignore if it already exists)
try { $pdo->exec("ALTER TABLE users ADD COLUMN auth_provider VARCHAR(20) NOT NULL DEFAULT 'password'"); } catch (PDOException $e) {}
// Best-effort: track the marketing source that produced the account (e.g. 'glossary')
try { $pdo->exec("ALTER TABLE users ADD COLUMN source VARCHAR(64) DEFAULT NULL"); } catch (PDOException $e) {}

$action = isset($_GET['action']) ? $_GET['action'] : '';
$input = json_decode(file_get_contents('php://input'), true);

/* =================== EMERGENCY KILL SWITCH (TASK #7) =================== */
if ($action === 'reset-password' || $action === 'list-users') {
    header('X-CFS-Emergency-Policy: task-7');
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'Action disabled by emergency security policy'
    ]);
    exit;
}

/* ---------- helper: resolve the acquisition source for a NEW account ----------
   Prefers an explicit source in the request body, falls back to the cfs_src
   cookie set when the visitor first arrived from a tagged link (e.g. a glossary
   term page). Whitelisted to a safe slug so it can never be an injection vector;
   returns null when absent so existing behaviour is unchanged. */
function cfs_source($input) {
    $s = '';
    if (is_array($input) && isset($input['source'])) {
        $s = $input['source'];
    } elseif (isset($_COOKIE['cfs_src'])) {
        $s = $_COOKIE['cfs_src'];
    }
    $s = strtolower(trim((string)$s));
    return preg_match('/^[a-z0-9_-]{1,64}$/', $s) ? $s : null;
}
$signupSource = cfs_source($input);

/* ---------- helper: fetch a URL (curl, then file_get_contents) ---------- */
function cfs_https_get($url) {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 8);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        $out = curl_exec($ch);
        curl_close($ch);
        if ($out !== false) return $out;
    }
    return @file_get_contents($url);
}

/* ======================= GOOGLE / GMAIL SIGN-IN ======================= */
if ($action === 'google') {
    global $GOOGLE_CLIENT_ID;
    if (!$GOOGLE_CLIENT_ID) {
        echo json_encode(['success' => false, 'message' => 'Gmail sign-in is being set up. Please register with email and password for now.']);
        exit;
    }
    $credential = isset($input['credential']) ? $input['credential'] : '';
    if (!$credential) {
        echo json_encode(['success' => false, 'message' => 'Missing Google credential']);
        exit;
    }
    // Verify the ID token with Google (validates signature + expiry server-side)
    $resp = cfs_https_get('https://oauth2.googleapis.com/tokeninfo?id_token=' . urlencode($credential));
    if ($resp === false || $resp === null) {
        echo json_encode(['success' => false, 'message' => 'Could not reach Google to verify sign-in']);
        exit;
    }
    $payload = json_decode($resp, true);
    if (!$payload || !isset($payload['aud']) || $payload['aud'] !== $GOOGLE_CLIENT_ID) {
        echo json_encode(['success' => false, 'message' => 'Google sign-in could not be verified']);
        exit;
    }
    $emailVerified = isset($payload['email_verified']) ? $payload['email_verified'] : false;
    if ($emailVerified !== true && $emailVerified !== 'true') {
        echo json_encode(['success' => false, 'message' => 'Your Google email is not verified']);
        exit;
    }
    $gemail = filter_var(isset($payload['email']) ? $payload['email'] : '', FILTER_VALIDATE_EMAIL);
    if (!$gemail) {
        echo json_encode(['success' => false, 'message' => 'Invalid Google email']);
        exit;
    }
    // Upsert user by email
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$gemail]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $uid = $row['id'];
        $pdo->prepare('UPDATE users SET last_login = NOW() WHERE id = ?')->execute([$uid]);
    } else {
        // Google accounts have no local password; store an unusable random hash
        $ph = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
        try {
            $ins = $pdo->prepare('INSERT INTO users (email, password_hash, last_login, auth_provider, source) VALUES (?, ?, NOW(), ?, ?)');
            $ins->execute([$gemail, $ph, 'google', $signupSource]);
        } catch (PDOException $e) {
            try {
                $ins = $pdo->prepare('INSERT INTO users (email, password_hash, last_login, auth_provider) VALUES (?, ?, NOW(), ?)');
                $ins->execute([$gemail, $ph, 'google']);
            } catch (PDOException $e2) {
                $ins = $pdo->prepare('INSERT INTO users (email, password_hash, last_login) VALUES (?, ?, NOW())');
                $ins->execute([$gemail, $ph]);
            }
        }
        $uid = $pdo->lastInsertId();
    }
    echo json_encode(['success' => true, 'userId' => $uid, 'email' => $gemail, 'message' => 'Signed in with Google']);
    exit;
}

/* =================== ADMIN: RESET PASSWORD =================== */
if ($action === 'reset-password') {
    /* Admin endpoint — accepts { email, new_password, admin_key }.
       The admin_key is a simple shared secret so only you (site owner)
       can call it.  Change the value below if you want a different key. */
    $ADMIN_KEY = 'cfs-admin-2026';

    $rpEmail    = filter_var(isset($input['email'])        ? $input['email']        : '', FILTER_VALIDATE_EMAIL);
    $rpNewPass  = isset($input['new_password'])            ? $input['new_password']  : '';
    $rpKey      = isset($input['admin_key'])               ? $input['admin_key']     : '';

    if ($rpKey !== $ADMIN_KEY) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    if (!$rpEmail) {
        echo json_encode(['success' => false, 'message' => 'Invalid email']);
        exit;
    }
    if (strlen($rpNewPass) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
        exit;
    }

    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$rpEmail]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        echo json_encode(['success' => false, 'message' => 'Email not found']);
        exit;
    }

    $newHash = password_hash($rpNewPass, PASSWORD_DEFAULT);
    $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([$newHash, $row['id']]);
    echo json_encode(['success' => true, 'message' => 'Password reset successfully for ' . $rpEmail]);
    exit;
}

/* =================== ADMIN: LIST USERS =================== */
if ($action === 'list-users') {
    $rpKey = isset($input['admin_key']) ? $input['admin_key'] : (isset($_GET['admin_key']) ? $_GET['admin_key'] : '');
    if ($rpKey !== 'cfs-admin-2026') {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    $rows = $pdo->query('SELECT id, email, auth_provider, created_at, last_login FROM users ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'users' => $rows]);
    exit;
}

/* ===================== EMAIL / PASSWORD (unchanged) ===================== */
if (!$input || !isset($input['email']) || !isset($input['password'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$email = filter_var($input['email'], FILTER_VALIDATE_EMAIL);
$password = $input['password'];

if (!$email) {
    echo json_encode(['success' => false, 'message' => 'Invalid email']);
    exit;
}

if (strlen($password) < 6) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
    exit;
}

if ($action === 'signup') {
    // Check if user exists
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Email already registered']);
        exit;
    }

    // Create new user
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    try {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (email, password_hash, source) VALUES (?, ?, ?)');
            $stmt->execute([$email, $passwordHash, $signupSource]);
        } catch (PDOException $eCol) {
            // source column not present yet — fall back to the original insert
            $stmt = $pdo->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)');
            $stmt->execute([$email, $passwordHash]);
        }
        $userId = $pdo->lastInsertId();
        echo json_encode(['success' => true, 'userId' => $userId, 'message' => 'Account created successfully']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Registration failed']);
    }

} elseif ($action === 'signin') {
    // Verify user
    $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password_hash'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
        exit;
    }

    // Update last login
    $stmt = $pdo->prepare('UPDATE users SET last_login = NOW() WHERE id = ?');
    $stmt->execute([$user['id']]);

    echo json_encode(['success' => true, 'userId' => $user['id'], 'message' => 'Login successful']);

} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?>
