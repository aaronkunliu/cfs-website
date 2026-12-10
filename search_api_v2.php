<?php
/**
 * CFS Search V2 — additive search endpoint.
 *
 * ADDITIVE ONLY: this file is new. It does not modify, replace, or get
 * called by the existing `/api.php` "ask anything" chat-box flow (Phase 1
 * finding: that flow is untouched and out of scope). This endpoint powers
 * the new live-suggestions dropdown attached to the existing `#question`
 * input (see static/search-v2.js).
 *
 * Contract (POST only as of Team MCP #359 finding 3 — see below; a GET
 * request is rejected with 405):
 *   POST search_api_v2.php   body: q=...&pillar=...&limit=...
 *     -> {"query":"...", "pillar":null|"...", "strategy":"...",
 *         "incomplete": true|false,
 *         "results":[{slug,title_html,snippet_html,pillar,url}, ...],
 *         "resultCount": N, "pillars_available": ["materials", ...]}
 *     "incomplete" (added per Codex #370 finding 1) is true only when the
 *     fuzzy-fallback circuit breaker truncated its candidate scan
 *     (search_v2_lib.php's cfs_v2_run_fuzzy_fallback()/
 *     cfs_v2_resolve_fuzzy_outcome()) — an explicit boolean, not something
 *     the client must infer from "strategy" ending in "_incomplete".
 *   POST search_api_v2.php   body: action=request_topic&q=...
 *     -> {"ok": true}
 *   POST search_api_v2.php   body: action=select&q=...&slug=...&pillar=...
 *     -> {"ok": true}
 *
 * All error responses are JSON with an "error" key and an appropriate HTTP
 * status; no internal exception detail is ever sent to the client —
 * details go to error_log() only.
 *
 * CORRECTED per independent Codex review (Team MCP #357, finding 6): the
 * search response now includes a top-level <code>pillars_classified</code> boolean so
 * the front-end can hide the pillar filter bar entirely until a separate
 * backfill/classification pass has run — see search_v2_lib.php's
 * cfs_v2_any_pillar_classified() and DEPLOYMENT_PACKAGE.md.
 *
 * FURTHER CORRECTED per independent Codex follow-up review (Team MCP
 * #359):
 *   - finding 2: <code>pillars_classified</code> (boolean) is replaced by
 *     <code>pillars_available</code> (the array of pillar keys that actually have
 *     classified rows right now) — see search_v2_lib.php's
 *     cfs_v2_available_pillars().
 *   - finding 3 (transport half): every parameter this endpoint reads —
 *     q, pillar, limit, action, slug — now comes from $_POST, not $_GET.
 *     The original GET-with-querystring design meant the raw (possibly
 *     sensitive) query text was placed in the request URL itself, where it
 *     could land in browser history and in reverse-proxy/web-server access
 *     logs BEFORE this file's own confidentiality filter ever runs —
 *     independent of whether cfs_v2_log_analytics() decides to store it.
 *     A request body is not part of the request line most access-log
 *     formats record, so moving the query (and every other parameter) out
 *     of the URL closes that exposure at the transport layer, not just at
 *     the analytics-insert layer. This endpoint now requires POST; a GET
 *     is rejected with 405 rather than silently accepted with an empty
 *     query.
 */

declare(strict_types=1);

require_once __DIR__ . '/search_v2_bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function cfs_v2_json_error(int $httpStatus, string $publicMessage): never
{
    http_response_code($httpStatus);
    echo json_encode(['error' => $publicMessage], JSON_UNESCAPED_SLASHES);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    // Codex #359 finding 3: GET-with-querystring is exactly the transport
    // shape that put raw query text at risk of landing in access logs and
    // browser history before this file's own logic ever runs. Rejecting
    // GET outright (rather than still reading $_GET as a fallback) is
    // deliberate — a fallback would silently reopen the same exposure for
    // any caller that didn't get the memo.
    cfs_v2_json_error(405, 'This endpoint requires POST.');
}

$rawQuery = isset($_POST['q']) ? (string)$_POST['q'] : '';
$normalizedQuery = cfs_v2_normalize_query($rawQuery);
$action = isset($_POST['action']) ? (string)$_POST['action'] : '';

if (!cfs_v2_validate_query_length($normalizedQuery)) {
    cfs_v2_json_error(400, 'Query must be between ' . CFS_V2_MIN_QUERY_LEN . ' and ' . CFS_V2_MAX_QUERY_LEN . ' characters.');
}

try {
    $db = cfs_v2_bootstrap_connect();
} catch (Throwable $e) {
    error_log('search_api_v2.php DB bootstrap failed: ' . $e->getMessage());
    cfs_v2_json_error(503, 'Search is temporarily unavailable.');
}

$clientToken = cfs_v2_bootstrap_client_token();
$anonSessionId = cfs_v2_anon_session_id($clientToken);

if ($action === 'request_topic') {
    try {
        cfs_v2_log_topic_request($db, $normalizedQuery, $anonSessionId);
    } catch (Throwable $e) {
        error_log('search_api_v2.php request_topic logging failed: ' . $e->getMessage());
        // Still return ok:true — from the user's perspective the request was
        // "received"; a logging hiccup server-side shouldn't surface as an error.
    }
    echo json_encode(['ok' => true]);
    exit;
}

if ($action === 'select') {
    // Fired (navigator.sendBeacon or fetch keepalive) when the user actually
    // clicks/activates a result card, so analytics captures which result was
    // chosen — not just that a query ran. Best-effort, never blocks navigation.
    $selectedSlugRaw = isset($_POST['slug']) ? (string)$_POST['slug'] : '';
    $selectedSlug = preg_match('/^[a-z0-9-]{1,200}$/', $selectedSlugRaw) ? $selectedSlugRaw : null;
    $selectedPillar = cfs_v2_validate_pillar($_POST['pillar'] ?? null);
    try {
        cfs_v2_log_analytics($db, $normalizedQuery, 0, $selectedSlug, $selectedPillar, $anonSessionId);
    } catch (Throwable $e) {
        error_log('search_api_v2.php select logging failed: ' . $e->getMessage());
    }
    echo json_encode(['ok' => true]);
    exit;
}

$pillar = cfs_v2_validate_pillar($_POST['pillar'] ?? null);
$limit = cfs_v2_clamp_limit($_POST['limit'] ?? null);

try {
    $searchResult = cfs_v2_search($db, $normalizedQuery, $pillar, $limit);
} catch (Throwable $e) {
    error_log('search_api_v2.php search failed: ' . $e->getMessage());
    cfs_v2_json_error(503, 'Search is temporarily unavailable.');
}

$cards = array_map(
    fn(array $row) => cfs_v2_build_result_card($row, $normalizedQuery),
    $searchResult['rows']
);

try {
    $pillarsAvailable = cfs_v2_available_pillars($db);
} catch (Throwable $e) {
    error_log('search_api_v2.php pillar-availability check failed: ' . $e->getMessage());
    $pillarsAvailable = []; // fail closed: hide every chip rather than risk showing a broken filter
}

// Analytics logging is best-effort and must never break the search response.
try {
    $selectedSlug = null;   // this endpoint only logs the QUERY event; selection is
    $selectedPillar = null; // logged by a separate lightweight call when the user clicks a card.
    cfs_v2_log_analytics($db, $normalizedQuery, count($cards), $selectedSlug, $selectedPillar, $anonSessionId);
} catch (Throwable $e) {
    error_log('search_api_v2.php analytics logging failed: ' . $e->getMessage());
}

$responsePayload = [
    'query' => $normalizedQuery,
    'pillar' => $pillar,
    'strategy' => $searchResult['strategy'],
    // CORRECTED per Codex #370 finding 1: cfs_v2_search() now always
    // returns an explicit 'incomplete' boolean alongside 'strategy' (see
    // search_v2_lib.php) — forward it into the JSON contract rather than
    // leaving the frontend to infer it from the strategy string.
    'incomplete' => (bool)($searchResult['incomplete'] ?? false),
    'results' => $cards,
    'resultCount' => count($cards),
    'pillars_available' => $pillarsAvailable,
];

echo json_encode($responsePayload, JSON_UNESCAPED_SLASHES);
exit;
