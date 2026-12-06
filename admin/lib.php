<?php
declare(strict_types=1);

// Prevent direct web execution of the helper library.
if (basename((string)($_SERVER['SCRIPT_FILENAME'] ?? '')) === 'lib.php') {
    http_response_code(403);
    exit('Forbidden');
}

/**
 * Send strict non-indexable, non-cacheable security headers for admin pages.
 */
function cfs_admin_send_headers(): void {
    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: no-referrer');
}

/**
 * Start a hardened PHP session for moderation requests.
 */
function cfs_admin_start_session(): void {
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $isHttps = (
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    );
    session_name('cfs_mod_sid');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/admin/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

/**
 * Load app DB config cleanly without leaking credentials.
 */
function cfs_admin_load_config(): bool {
    $cfgPath = dirname(__DIR__) . '/db_app_config.php';
    if (!is_file($cfgPath)) {
        return false;
    }
    require_once $cfgPath;
    return defined('APP_DB_HOST') && defined('APP_DB_NAME') && defined('APP_DB_USER') && defined('APP_DB_PASS');
}

/**
 * Check whether an admin password hash is properly configured (fail-closed).
 */
function cfs_admin_is_password_configured(): bool {
    if (!defined('CFS_ADMIN_PASS_HASH')) {
        return false;
    }
    $hash = (string)CFS_ADMIN_PASS_HASH;
    if ($hash === '' || str_contains($hash, 'CHANGE_ME')) {
        return false;
    }
    $info = password_get_info($hash);
    return ($info['algo'] ?? null) !== null;
}

/**
 * Open PDO connection to the chipfoundry app database.
 */
function cfs_admin_pdo(): PDO {
    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', APP_DB_HOST, APP_DB_NAME);
    return new PDO($dsn, APP_DB_USER, APP_DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
}

/**
 * Return current CSRF token, creating one lazily in session.
 */
function cfs_admin_csrf_token(): string {
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify submitted CSRF token in constant time.
 */
function cfs_admin_verify_csrf(string $token): bool {
    $expected = $_SESSION['csrf_token'] ?? '';
    return is_string($expected) && $expected !== '' && $token !== '' && hash_equals($expected, $token);
}

/**
 * Check whether current session is authenticated and not idle-expired (2 hours).
 */
function cfs_admin_is_logged_in(): bool {
    if (empty($_SESSION['admin_authed']) || $_SESSION['admin_authed'] !== true) {
        return false;
    }
    $lastActive = (int)($_SESSION['admin_last_active'] ?? 0);
    if ($lastActive <= 0 || (time() - $lastActive) > 7200) {
        cfs_admin_logout();
        return false;
    }
    $_SESSION['admin_last_active'] = time();
    return true;
}

/**
 * Destroy admin authentication state.
 */
function cfs_admin_logout(): void {
    unset($_SESSION['admin_authed'], $_SESSION['admin_last_active']);
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
}

/**
 * Verify admin password with basic session-scoped backoff against brute force.
 *
 * @return array{ok:bool, error:string}
 */
function cfs_admin_attempt_login(string $password): array {
    $lockUntil = (int)($_SESSION['login_lock_until'] ?? 0);
    if ($lockUntil > time()) {
        $wait = $lockUntil - time();
        return ['ok' => false, 'error' => "Too many failed attempts. Please wait {$wait} seconds."];
    }

    if (!cfs_admin_is_password_configured()) {
        return ['ok' => false, 'error' => 'Admin password hash is not configured.'];
    }

    if ($password !== '' && password_verify($password, (string)CFS_ADMIN_PASS_HASH)) {
        session_regenerate_id(true);
        $_SESSION['admin_authed'] = true;
        $_SESSION['admin_last_active'] = time();
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        unset($_SESSION['login_failures'], $_SESSION['login_lock_until']);
        return ['ok' => true, 'error' => ''];
    }

    $failures = (int)($_SESSION['login_failures'] ?? 0) + 1;
    $_SESSION['login_failures'] = $failures;
    if ($failures >= 5) {
        $_SESSION['login_lock_until'] = time() + min(300, 15 * ($failures - 4));
    }
    return ['ok' => false, 'error' => 'Invalid password.'];
}

/**
 * Escape text safely for HTML output.
 */
function cfs_h(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Resolve public preview/comment URL for a post or comment slug.
 */
function cfs_admin_target_url(string $slug): string {
    $safeSlug = preg_replace('/[^a-z0-9\-]/', '', $slug);
    if ($safeSlug === '') {
        return '/blog.php';
    }
    $staticBlog = dirname(__DIR__) . '/blog/' . $safeSlug . '.php';
    if (is_file($staticBlog)) {
        return '/blog/' . rawurlencode($safeSlug) . '.php';
    }
    return '/blog-post.php?slug=' . rawurlencode($safeSlug);
}

/**
 * Store a one-time flash banner in session.
 */
function cfs_admin_set_flash(string $type, string $message): void {
    $_SESSION['admin_flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Consume and return the one-time flash banner.
 *
 * @return array{type:string, message:string}|null
 */
function cfs_admin_pop_flash(): ?array {
    $flash = $_SESSION['admin_flash'] ?? null;
    unset($_SESSION['admin_flash']);
    return is_array($flash) ? $flash : null;
}

/**
 * Return summary counts for posts and comments.
 *
 * @return array{posts_pending:int, posts_approved:int, comments_pending:int, comments_approved:int}
 */
function cfs_admin_counts(PDO $pdo): array {
    $counts = [
        'posts_pending'     => 0,
        'posts_approved'    => 0,
        'comments_pending'  => 0,
        'comments_approved' => 0,
    ];
    foreach ($pdo->query('SELECT approved, COUNT(*) AS cnt FROM blog_posts GROUP BY approved') as $row) {
        if ((int)$row['approved'] === 1) {
            $counts['posts_approved'] = (int)$row['cnt'];
        } else {
            $counts['posts_pending'] += (int)$row['cnt'];
        }
    }
    foreach ($pdo->query('SELECT approved, COUNT(*) AS cnt FROM blog_comments GROUP BY approved') as $row) {
        if ((int)$row['approved'] === 1) {
            $counts['comments_approved'] = (int)$row['cnt'];
        } else {
            $counts['comments_pending'] += (int)$row['cnt'];
        }
    }
    return $counts;
}

/**
 * Build SQL WHERE clause and parameters for post/comment listing.
 *
 * @param array<int, string> $searchColumns
 * @return array{where:string, params:array<int, string|int>}
 */
function cfs_admin_build_filter(string $status, string $query, array $searchColumns, string $category = ''): array {
    $clauses = [];
    $params  = [];

    if ($status === 'pending') {
        $clauses[] = 'approved = 0';
    } elseif ($status === 'approved') {
        $clauses[] = 'approved = 1';
    }

    if ($category !== '') {
        $clauses[] = 'category = ?';
        $params[]  = $category;
    }

    if ($query !== '' && !empty($searchColumns)) {
        $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $query) . '%';
        $orParts = [];
        foreach ($searchColumns as $col) {
            $orParts[] = "{$col} LIKE ? ESCAPE '\\\\'";
            $params[]  = $like;
        }
        $clauses[] = '(' . implode(' OR ', $orParts) . ')';
    }

    return [
        'where'  => empty($clauses) ? '' : ('WHERE ' . implode(' AND ', $clauses)),
        'params' => $params,
    ];
}

/**
 * Normalize an array of positive integer IDs.
 *
 * @param mixed $rawIds
 * @return array<int, int>
 */
function cfs_admin_parse_ids(mixed $rawIds): array {
    if (!is_array($rawIds)) {
        return [];
    }
    $clean = [];
    foreach ($rawIds as $val) {
        $id = (int)$val;
        if ($id > 0) {
            $clean[$id] = $id;
        }
    }
    return array_values($clean);
}

/**
 * Execute moderation mutations on blog_posts or blog_comments.
 *
 * @return array{ok:bool, message:string}
 */
function cfs_admin_handle_action(PDO $pdo, array $post): array {
    $action = (string)($post['action'] ?? '');
    $allowedCategories = ['Semiconductor', 'Generative AI', 'Chip Design', 'Foundry', 'Careers', 'General'];

    if ($action === 'post_approve' || $action === 'post_unapprove') {
        $id = (int)($post['id'] ?? 0);
        if ($id <= 0) {
            return ['ok' => false, 'message' => 'Invalid post ID.'];
        }
        $newVal = $action === 'post_approve' ? 1 : 0;
        $st = $pdo->prepare('UPDATE blog_posts SET approved = ? WHERE id = ?');
        $st->execute([$newVal, $id]);
        return ['ok' => true, 'message' => $newVal === 1 ? "Post #{$id} approved and published." : "Post #{$id} moved back to pending."];
    }

    if ($action === 'post_delete') {
        $id = (int)($post['id'] ?? 0);
        if ($id <= 0) {
            return ['ok' => false, 'message' => 'Invalid post ID.'];
        }
        $st = $pdo->prepare('DELETE FROM blog_posts WHERE id = ?');
        $st->execute([$id]);
        return ['ok' => true, 'message' => "Post #{$id} deleted permanently."];
    }

    if ($action === 'post_edit') {
        $id       = (int)($post['id'] ?? 0);
        $title    = trim((string)($post['title'] ?? ''));
        $category = trim((string)($post['category'] ?? 'General'));
        $author   = trim((string)($post['author_name'] ?? ''));
        $excerpt  = trim((string)($post['excerpt'] ?? ''));
        $body     = trim((string)($post['body'] ?? ''));

        if ($id <= 0 || $title === '' || $author === '' || $excerpt === '' || $body === '') {
            return ['ok' => false, 'message' => 'All post fields are required when saving edits.'];
        }
        if (!in_array($category, $allowedCategories, true)) {
            $category = 'General';
        }
        $st = $pdo->prepare('UPDATE blog_posts SET title = ?, category = ?, author_name = ?, excerpt = ?, body = ? WHERE id = ?');
        $st->execute([
            mb_substr($title, 0, 200),
            $category,
            mb_substr($author, 0, 100),
            mb_substr($excerpt, 0, 300),
            mb_substr($body, 0, 20000),
            $id,
        ]);
        return ['ok' => true, 'message' => "Post #{$id} updated."];
    }

    if ($action === 'comment_approve' || $action === 'comment_unapprove') {
        $id = (int)($post['id'] ?? 0);
        if ($id <= 0) {
            return ['ok' => false, 'message' => 'Invalid comment ID.'];
        }
        $newVal = $action === 'comment_approve' ? 1 : 0;
        $st = $pdo->prepare('UPDATE blog_comments SET approved = ? WHERE id = ?');
        $st->execute([$newVal, $id]);
        return ['ok' => true, 'message' => $newVal === 1 ? "Comment #{$id} approved." : "Comment #{$id} hidden (pending)."];
    }

    if ($action === 'comment_delete') {
        $id = (int)($post['id'] ?? 0);
        if ($id <= 0) {
            return ['ok' => false, 'message' => 'Invalid comment ID.'];
        }
        $st = $pdo->prepare('DELETE FROM blog_comments WHERE id = ?');
        $st->execute([$id]);
        return ['ok' => true, 'message' => "Comment #{$id} deleted permanently."];
    }

    if (in_array($action, ['bulk_posts_approve', 'bulk_posts_unapprove', 'bulk_posts_delete', 'bulk_comments_approve', 'bulk_comments_unapprove', 'bulk_comments_delete'], true)) {
        $ids = cfs_admin_parse_ids($post['ids'] ?? []);
        if (empty($ids)) {
            return ['ok' => false, 'message' => 'Please select at least one item first.'];
        }
        $table = str_starts_with($action, 'bulk_posts_') ? 'blog_posts' : 'blog_comments';
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        if (str_ends_with($action, '_delete')) {
            $st = $pdo->prepare("DELETE FROM {$table} WHERE id IN ({$placeholders})");
            $st->execute($ids);
            return ['ok' => true, 'message' => 'Deleted ' . $st->rowCount() . ' selected item(s).'];
        }
        $newVal = str_ends_with($action, '_approve') ? 1 : 0;
        $st = $pdo->prepare("UPDATE {$table} SET approved = ? WHERE id IN ({$placeholders})");
        $st->execute(array_merge([$newVal], $ids));
        $verb = $newVal === 1 ? 'Approved' : 'Moved to pending';
        return ['ok' => true, 'message' => "{$verb} " . $st->rowCount() . ' selected item(s).'];
    }

    return ['ok' => false, 'message' => 'Unknown action.'];
}
