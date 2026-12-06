<?php
/**
 * CFS Search V2 — production bootstrap (connection + entry point wiring).
 *
 * CORRECTED (Codex review, Team MCP #357, finding 4): the original version
 * of this file assumed `db_app_config.php` defines DB_HOST/DB_NAME/DB_USER/
 * DB_PASS. Codex's independent review found that assumption contradicts
 * this project's own governed evidence: BLUE_GREEN_CREDENTIAL_MIGRATION_
 * RUNBOOK_V4.md (§7 Step 0 and its config-rewrite helper, live-verified
 * against the real file at /opt/bitnami/nginx/html/db_app_config.php)
 * documents the real contract as APP_DB_HOST, APP_DB_NAME, APP_DB_USER,
 * APP_DB_PASS, with APP_DB_PORT or APP_DB_SOCKET optional depending on
 * connection method. This file now matches that documented, previously-
 * verified contract instead of a guessed one. This is still the only file
 * in the Search V2 package carrying any assumption about the real config
 * file's shape — search_v2_lib.php takes a connection as a parameter and
 * is fully fixture-tested independent of this file.
 */

require_once __DIR__ . '/search_v2_lib.php';

function cfs_v2_bootstrap_connect(): mysqli
{
    // If APP_DB_HOST/APP_DB_NAME/APP_DB_USER/APP_DB_PASS are already defined
    // (e.g. a local E2E test harness pre-defined them via a router script
    // before this file loaded — see tests/e2e_router.php), skip requiring
    // db_app_config.php entirely. In production nothing pre-defines these
    // constants, so this branch is inert there and the real file is always
    // required exactly as before. This exists ONLY to let Phase 5's
    // end-to-end browser test exercise the real endpoint against the local
    // fixture without ever placing a stand-in db_app_config.php inside this
    // deployable backend/ directory, where it could be mistaken for the
    // real thing or accidentally shipped.
    if (!defined('APP_DB_HOST') || !defined('APP_DB_NAME') || !defined('APP_DB_USER') || !defined('APP_DB_PASS')) {
        $configPath = __DIR__ . '/db_app_config.php';
        if (!is_file($configPath)) {
            throw new RuntimeException(
                'db_app_config.php not found next to search_api_v2.php. ' .
                'This bootstrap assumes it lives alongside the other production PHP ' .
                'entry points (api.php, topic.php, glossary.php) — verify the actual ' .
                'path before deployment.'
            );
        }
        require_once $configPath;
    }

    if (!defined('APP_DB_HOST') || !defined('APP_DB_NAME') || !defined('APP_DB_USER') || !defined('APP_DB_PASS')) {
        throw new RuntimeException(
            'db_app_config.php did not define APP_DB_HOST/APP_DB_NAME/APP_DB_USER/APP_DB_PASS ' .
            'as documented in BLUE_GREEN_CREDENTIAL_MIGRATION_RUNBOOK_V4.md. Fails closed rather ' .
            'than guessing at a different contract — update cfs_v2_bootstrap_connect() only after ' .
            'confirming the real contract, per this project\'s standing discipline.'
        );
    }

    mysqli_report(MYSQLI_REPORT_OFF); // we check return values explicitly; no exceptions-on-warning surprises
    $port = defined('APP_DB_PORT') ? (int)APP_DB_PORT : (int)(ini_get('mysqli.default_port') ?: 3306);
    $socket = defined('APP_DB_SOCKET') ? APP_DB_SOCKET : null;
    $db = @new mysqli(APP_DB_HOST, APP_DB_USER, APP_DB_PASS, APP_DB_NAME, $port, $socket);
    if ($db->connect_errno) {
        throw new RuntimeException('DB connection failed: ' . $db->connect_error);
    }
    $db->set_charset('utf8mb4');
    return $db;
}

/**
 * Read (or mint) the anonymous rotating client token from a cookie. Never
 * derived from IP. HttpOnly + SameSite=Lax.
 *
 * CORRECTED (Codex review #357, finding 9): the original version never set
 * the Secure flag and left it to Antigravity to confirm before deployment.
 * This version detects the request scheme itself (the same detection every
 * other consumer of this pattern on this codebase needs) and sets Secure
 * automatically when the request arrived over HTTPS or behind a TLS-
 * terminating proxy that sets the standard forwarded-proto header, while
 * still working correctly (non-Secure) against the local HTTP-only E2E test
 * harness in tests/e2e_router.php. Antigravity should still confirm this
 * matches the rest of the site's cookie flags before deployment, but the
 * flag is no longer simply absent.
 */
function cfs_v2_bootstrap_is_https_request(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    $forwardedProto = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '';
    if (strtolower((string)$forwardedProto) === 'https') {
        return true;
    }
    return (int)($_SERVER['SERVER_PORT'] ?? 0) === 443;
}

function cfs_v2_bootstrap_client_token(): string
{
    $cookieName = 'cfs_anon_v2';
    if (!empty($_COOKIE[$cookieName]) && preg_match('/^[a-f0-9]{32}$/', $_COOKIE[$cookieName])) {
        return $_COOKIE[$cookieName];
    }
    $token = bin2hex(random_bytes(16));
    // 1-day lifetime matches the "rotates every 24h" analytics design goal.
    setcookie($cookieName, $token, [
        'expires' => time() + 86400,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => cfs_v2_bootstrap_is_https_request(),
    ]);
    return $token;
}
