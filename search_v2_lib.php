<?php
/**
 * CFS Search V2 — core search logic library.
 *
 * Every function here takes an already-open mysqli connection as a
 * parameter rather than opening one itself. This is deliberate: it means
 * every function in this file can be exercised directly against the local
 * disposable fixture in Phase 5 tests, with zero dependency on production's
 * actual `db_app_config.php` — a file this project has never read (see
 * PHASE1_INSPECTION.md). The only place that config-contract uncertainty
 * lives is search_v2_bootstrap.php, which is NOT required by this file and
 * is not exercised by the fixture tests. That boundary is intentional.
 *
 * All SQL in this file uses mysqli prepared statements with bound
 * parameters. No user input is ever concatenated into SQL. All values
 * placed into HTML output are passed through htmlspecialchars() before any
 * <mark> highlighting is added, so highlighting can never (re)introduce
 * unescaped markup even if the query string contains HTML metacharacters.
 *
 * CORRECTED per independent Codex review (Team MCP #357) of package #353.
 * Changes in this revision, each tied to one numbered finding in #357:
 *   - #5: a real controlled fuzzy/typo fallback (cfs_v2_run_fuzzy_fallback),
 *     inserted into the cascade after the FULLTEXT prefix pass and before
 *     the blind substring LIKE fallback.
 *   - #7: cfs_v2_fulltext_index_available() — a runtime preflight so a
 *     missing `ft_keywords` FULLTEXT index fails closed with a clear error
 *     instead of a raw SQL error surfacing to the caller.
 *   - #9: cfs_v2_normalize_for_analytics() lowercases the value written to
 *     search_analytics (matching migrations/003's own documented design —
 *     display/matching casing via cfs_v2_normalize_query() is unchanged,
 *     since nothing required changing that), and
 *     cfs_v2_query_looks_confidential() + cfs_v2_log_analytics()'s new
 *     $normalizedQueryForDisplay/$rawForConfidentialityCheck handling skip
 *     logging entirely for queries that look like pasted secrets.
 *   - #6: cfs_v2_any_pillar_classified() — lets the API/front-end hide the
 *     pillar filter bar entirely rather than show 9 chips that silently
 *     return nothing until a separate backfill/classification pass runs
 *     (see DEPLOYMENT_PACKAGE.md).
 * Nothing else in the #357 pass changed; the SQL-safety and escaping
 * design Codex verified sound (§357: "SQL parameterization and output-
 * escaping design are sound in the reviewed paths") is untouched.
 *
 * FURTHER CORRECTED per independent Codex follow-up review (Team MCP
 * #359) of the #357 correction pass, which found real defects in that
 * pass's own fixes:
 *   - #359 finding 1: cfs_v2_run_fuzzy_fallback()'s candidate cap was
 *     raised from 5,000 to 300,000 (see its constant's own comment) — the
 *     old cap combined with `ORDER BY id` silently excluded any row not
 *     among the lowest-numbered 5,000, regardless of how close a typo was.
 *   - #359 finding 2: cfs_v2_any_pillar_classified() (one boolean) is
 *     replaced by cfs_v2_available_pillars() (the actual list of pillars
 *     with real content) — see its own doc comment.
 *   - #359 finding 3: cfs_v2_query_looks_confidential() gained explicit
 *     checks for GitHub/OpenAI-Anthropic/Slack/AWS token shapes and JWTs,
 *     which the separator-based heuristic alone did not catch. The
 *     transport-level half of this finding (raw query in a GET URL,
 *     reaching access logs before this function ever runs) is fixed in
 *     search_api_v2.php/search-v2.js, not here — see those files.
 *   - #359 finding 4: cfs_v2_fulltext_index_available() now verifies
 *     INDEX_TYPE='FULLTEXT' and COLUMN_NAME='keywords', not just that some
 *     index named 'ft_keywords' exists.
 *
 * FURTHER CORRECTED per independent Codex follow-up review (Team MCP
 * #364) of the #360 correction pass, which found the #359 fixes above
 * still incomplete:
 *   - #364 finding 1: raising the cap (5,000 -> 300,000) did not remove
 *     the defect class, it only postponed it — any corpus larger than the
 *     cap still silently loses rows past it under `ORDER BY id LIMIT
 *     <cap>`. cfs_v2_run_fuzzy_fallback() no longer uses a fixed cap as
 *     the query LIMIT at all: it queries the corpus's own live COUNT(*)
 *     (respecting any pillar filter) and uses that as the LIMIT, so the
 *     candidate window always equals "every row currently in scope" and
 *     no row can ever be excluded by id order. CFS_V2_FUZZY_CANDIDATE_CAP
 *     is retained only as an explicit circuit breaker for pathological
 *     growth — if live COUNT(*) ever exceeds it, the function does NOT
 *     silently scan a truncated subset; it returns an explicit
 *     'incomplete' => true flag so the omission is visible to the caller
 *     (cfs_v2_search() surfaces this as strategy 'fuzzy_fallback_incomplete'
 *     rather than 'fuzzy_fallback') instead of hidden. The core distance-
 *     scoring logic is now factored out into the pure, DB-free
 *     cfs_v2_fuzzy_score_candidates() specifically so it can be exercised
 *     with zero database contact — see tests/run_search_v2_unit_tests_nodb.php.
 *   - #364 finding 2: cfs_v2_fulltext_index_available()'s #359 fix still
 *     only checked that a `keywords`/FULLTEXT/seq-1 row existed under the
 *     `ft_keywords` name — a COMPOSITE index such as
 *     `ft_keywords(keywords, response)` still has such a row and passed,
 *     despite indexing an extra column. The preflight now fetches every
 *     information_schema.STATISTICS row for that index name and requires
 *     there be exactly one (single-column), via the new pure function
 *     cfs_v2_fulltext_index_shape_ok() — also directly unit-testable with
 *     zero database contact.
 */

const CFS_V2_VALID_PILLARS = [
    'materials', 'devices', 'chip-design', 'wafer-manufacturing',
    'infrastructure', 'ai', 'llm', 'applications', 'agent-platform',
];

const CFS_V2_MAX_QUERY_LEN = 120;   // matches search_analytics.normalized_query VARCHAR(120)
const CFS_V2_MIN_QUERY_LEN = 1;     // server floor; client enforces the UX-level 2-char autocomplete trigger
const CFS_V2_DEFAULT_LIMIT = 8;
const CFS_V2_MAX_LIMIT = 20;
const CFS_V2_SNIPPET_LEN = 160;
const CFS_V2_FUZZY_MIN_QUERY_LEN = 3;      // fuzzy matching on 1-2 chars is noise, not signal
// CORRECTED per Codex follow-up review (Team MCP #364, finding 1): raising
// this constant (5,000 -> 300,000 in the #359 pass) only postponed the
// silent-omission defect, it did not remove it — any corpus bigger than
// whatever number is here still loses rows past it under `ORDER BY id
// LIMIT <this constant>`. cfs_v2_run_fuzzy_fallback() no longer uses this
// constant as the query LIMIT: it queries the corpus's own live COUNT(*)
// and uses THAT as the LIMIT (see the function), so no row can ever be
// excluded by id order regardless of corpus size. This constant is now
// used only as an explicit circuit breaker: if live COUNT(*) ever exceeds
// it, the function refuses to silently truncate and instead returns
// 'incomplete' => true so callers/tests can detect and surface it. Set
// high enough (2,000,000) to be a pathological-growth guard, not a
// routine limit, against the current 26,144-row corpus.
const CFS_V2_FUZZY_CANDIDATE_CAP = 2000000;
const CFS_V2_FUZZY_MAX_DISTANCE = 3;       // absolute cap regardless of title length

/**
 * Normalize a raw query string for both matching and analytics logging:
 * trim, collapse internal whitespace, hard-cap length. Case is preserved
 * for display; matching functions lowercase where needed internally.
 */
function cfs_v2_normalize_query(string $raw): string
{
    $q = html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $q = trim($q);
    $q = preg_replace('/\s+/u', ' ', $q) ?? $q;
    if (function_exists('mb_substr')) {
        $q = mb_substr($q, 0, CFS_V2_MAX_QUERY_LEN, 'UTF-8');
    } else {
        $q = substr($q, 0, CFS_V2_MAX_QUERY_LEN);
    }
    return $q;
}

/**
 * Lowercase a normalized query specifically for the analytics store, so
 * `search_analytics.normalized_query` actually matches what
 * migrations/003_search_analytics.sql's own header comment documents
 * ("lowercased, trimmed, whitespace-collapsed"). Deliberately separate
 * from cfs_v2_normalize_query(): the live API response echoes the query
 * back for on-page display (e.g. "No topics found for '...'") and search
 * matching itself already lowercases internally where needed (FULLTEXT
 * collation, primary-keyword comparison) — neither of those needed to
 * change, and changing them would have been a larger, unrequested
 * behavior change than the one thing Codex's review (#357, finding 9)
 * actually flagged: the analytics column's documented contract.
 */
function cfs_v2_normalize_for_analytics(string $normalizedQuery): string
{
    return function_exists('mb_strtolower')
        ? mb_strtolower($normalizedQuery, 'UTF-8')
        : strtolower($normalizedQuery);
}

/**
 * Conservative heuristic for "this looks like a pasted secret, not a
 * search query" — Directive #352 (Phase 3) requires "no credential or
 * confidential-query logging" but the original implementation stored every
 * normalized query verbatim with no such check (Codex #357, finding 9).
 * This can never be perfect (there is no reliable way to detect arbitrary
 * secrets in free text), so it is deliberately narrow and biased toward
 * NOT flagging ordinary technical search terms (which legitimately look
 * like "gate-all-around-gaafet" or "EUV®") while catching the shapes most
 * likely to be an accidentally-pasted credential:
 *   - an explicit sensitive keyword (password, api key, token, secret, ...)
 *   - an email-address-shaped string
 *   - a single long (20+ char) token with no whitespace at all — a normal
 *     search phrase has spaces; a pasted token/key/hash typically does not
 *   - a run of 13-19 digits (credit-card-shaped)
 * A match means: do not write this query to search_analytics at all (not
 * even redacted) — see cfs_v2_log_analytics().
 */
function cfs_v2_query_looks_confidential(string $normalizedQuery): bool
{
    $q = $normalizedQuery;
    if ($q === '') {
        return false;
    }
    if (preg_match('/\b(password|passwd|pwd|secret|api[_-]?key|access[_-]?token|auth[_-]?token|private[_-]?key|ssn|social\s*security)\b/iu', $q)) {
        return true;
    }
    if (preg_match('/[^\s@]+@[^\s@]+\.[^\s@]+/u', $q)) {
        return true;
    }
    // CORRECTED per Codex follow-up review (Team MCP #359, finding 3): named
    // credential/token SHAPES, checked in addition to (not instead of) the
    // separator-based rule below. The separator rule alone treats '.', '_',
    // and '-' as always-safe, which meant real secret formats that use
    // those characters slipped through entirely — Codex's own direct check
    // confirmed a ghp_ (GitHub personal access token), an sk-proj (OpenAI-
    // style API key), and a JWT (header.payload.signature) all logged.
    // These patterns are narrow and specific to known real-world token
    // formats, so they don't reopen the false-positive problem the
    // separator rule was added to fix (an ordinary slug never happens to
    // start with "ghp_"/"sk-"/"xox_-" or take the three-dot-separated
    // base64url shape of a JWT).
    if (preg_match('/\b(ghp|gho|ghu|ghs|ghr|github_pat)_[A-Za-z0-9_]{20,}\b/', $q)) {
        return true; // GitHub token shapes
    }
    if (preg_match('/\bsk-(proj-|ant-)?[A-Za-z0-9_-]{16,}\b/i', $q)) {
        return true; // OpenAI/Anthropic-style API key shapes
    }
    if (preg_match('/\bxox[baprs]-[A-Za-z0-9-]{10,}\b/', $q)) {
        return true; // Slack token shapes
    }
    if (preg_match('/\bAKIA[0-9A-Z]{16}\b/', $q)) {
        return true; // AWS access key id shape
    }
    if (preg_match('/^[A-Za-z0-9_-]{10,}\.[A-Za-z0-9_-]{10,}\.[A-Za-z0-9_-]{10,}$/', $q)) {
        return true; // JWT shape: header.payload.signature
    }
    // A normal technical search term is often typed as a hyphen/underscore
    // slug ("gate-all-around-gaafet") rather than with spaces — treat those
    // as word separators too, so only a genuinely unbroken long blob (the
    // shape of a pasted token/key/hash) trips this check.
    if (!preg_match('/[\s._-]/u', $q) && mb_strlen($q, 'UTF-8') >= 20) {
        return true;
    }
    if (preg_match('/(?:\d[\s-]?){13,19}/', $q)) {
        return true;
    }
    return false;
}

/**
 * Validate a normalized query length. Returns true/false; does not throw,
 * so callers can produce a clean 400 JSON response instead of a stack trace.
 */
function cfs_v2_validate_query_length(string $q): bool
{
    $len = function_exists('mb_strlen') ? mb_strlen($q, 'UTF-8') : strlen($q);
    return $len >= CFS_V2_MIN_QUERY_LEN && $len <= CFS_V2_MAX_QUERY_LEN;
}

/**
 * Validate an optional pillar filter against the fixed 9-value allow-list.
 * Returns the pillar string if valid, or null if absent/invalid (invalid
 * silently means "no filter" rather than an error — a stray/garbled pillar
 * param should never break search, it should just not filter).
 */
function cfs_v2_validate_pillar(?string $pillar): ?string
{
    if ($pillar === null || $pillar === '') {
        return null;
    }
    return in_array($pillar, CFS_V2_VALID_PILLARS, true) ? $pillar : null;
}

function cfs_v2_clamp_limit($rawLimit): int
{
    $n = is_numeric($rawLimit) ? (int)$rawLimit : CFS_V2_DEFAULT_LIMIT;
    if ($n < 1) {
        $n = CFS_V2_DEFAULT_LIMIT;
    }
    if ($n > CFS_V2_MAX_LIMIT) {
        $n = CFS_V2_MAX_LIMIT;
    }
    return $n;
}

/** First comma-separated token of `keywords`, matching glossary.php's own
 *  documented title convention (Phase 1, §3, cited to message #328): "Title
 *  is the first comma-separated keywords token." */
function cfs_v2_title_from_keywords(string $keywords): string
{
    $parts = explode(',', $keywords, 2);
    return trim($parts[0]);
}

function cfs_v2_canonical_url(string $slug): string
{
    if ($slug === '') {
        return '/glossary.php';
    }
    // Matches the existing, unmodified production routing documented in
    // Phase 1 (glossary.php is the actual content-serving page).
    return '/glossary.php?term=' . rawurlencode($slug);
}

/**
 * Build a safe plain-text snippet from a `response` field that production
 * stores and renders as raw, unescaped HTML (Phase 1 finding).
 * Fenced diagram/code blocks (```svg, ```flowchart, etc.) and bare <svg>
 * blocks are removed first so their specs and <text> labels do not leak
 * into the snippet. If stripping empties the string, falls back to legacy
 * strip_tags behaviour so no entry ever loses its snippet.
 */
function cfs_v2_plain_snippet(string $rawResponseHtml, int $maxLen = CFS_V2_SNIPPET_LEN): string
{
    $text = $rawResponseHtml;
    // Legacy rows store literal backslash-n / backslash-t instead of real
    // whitespace; restore them so the fence pattern below can match.
    $text = str_replace(['\n', '\t'], ["\n", ' '], $text);
    // Fenced diagram/code blocks are specs, not prose. Without this the snippet
    // leaks "```svg" followed by every text label inside the diagram.
    $text = preg_replace('/```[a-zA-Z0-9_+-]*[ \t]*\r?\n[\s\S]*?```/', ' ', $text) ?? $text;
    // Bare <svg> blocks: strip_tags drops the tags but keeps the labels.
    $text = preg_replace('/<svg[^>]*>[\s\S]*?<\/svg>/i', ' ', $text) ?? $text;
    $clean = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $clean = trim(preg_replace('/\s+/u', ' ', $clean) ?? $clean);

    $mb = function_exists('mb_strlen');

    // Never return worse than the old behaviour: if stripping emptied it, fall back.
    if ($clean === '') {
        $old = html_entity_decode(strip_tags($rawResponseHtml), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $old = trim(preg_replace('/\s+/u', ' ', $old) ?? $old);
        $len = $mb ? mb_strlen($old, 'UTF-8') : strlen($old);
        if ($len <= $maxLen) {
            return $old;
        }
        $truncated = $mb ? mb_substr($old, 0, $maxLen, 'UTF-8') : substr($old, 0, $maxLen);
        return rtrim($truncated) . '…';
    }

    $len = $mb ? mb_strlen($clean, 'UTF-8') : strlen($clean);
    if ($len <= $maxLen) {
        return $clean;
    }
    $truncated = $mb ? mb_substr($clean, 0, $maxLen, 'UTF-8') : substr($clean, 0, $maxLen);
    return rtrim($truncated) . '…';
}

/**
 * Escape a string for HTML output, then wrap case-insensitive occurrences
 * of each term in $terms with <mark>...</mark>. Escaping happens BEFORE
 * highlighting is applied, and the terms themselves are escaped the same
 * way before being used to build the match regex, so a malicious query
 * (e.g. containing "<script>") can never survive into the output — it is
 * neutralized by htmlspecialchars() regardless of whether it happens to
 * also match and get wrapped in <mark>.
 */
function cfs_v2_escape_and_highlight(string $raw, array $terms): string
{
    $decoded = html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $escaped = htmlspecialchars($decoded, ENT_QUOTES, 'UTF-8');
    $terms = array_values(array_unique(array_filter(array_map('trim', $terms), fn($t) => $t !== '')));
    if (empty($terms)) {
        return $escaped;
    }
    $escapedTerms = array_map(
        fn($t) => preg_quote(htmlspecialchars(html_entity_decode($t, ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES, 'UTF-8'), '/'),
        $terms
    );
    // Longest-first so multi-word terms aren't shadowed by a shorter substring term.
    usort($escapedTerms, fn($a, $b) => strlen($b) <=> strlen($a));
    $pattern = '/(' . implode('|', $escapedTerms) . ')/iu';
    return preg_replace($pattern, '<mark>$1</mark>', $escaped) ?? $escaped;
}

/**
 * Runtime preflight: does `qa_responses.keywords` actually carry the
 * `ft_keywords` FULLTEXT index this file's FULLTEXT/prefix/ranking passes
 * depend on? Added per Codex review #357, finding 7: neither migration
 * created this index, and the package's own measurement doc disclosed that
 * its existence in production was never independently verified. Checked
 * once per connection (mysqli doesn't cache this itself) via INFORMATION_
 * SCHEMA rather than a raw SHOW INDEX string-parse, and the result is
 * cheap enough to call on every request — this is a preflight, not a
 * migration; migrations/004_add_fulltext_and_slug_index.sql is what
 * actually creates the index (idempotently) when authorized to run.
 */
/**
 * Pure decision logic for the FULLTEXT preflight, isolated from the
 * database so it is directly unit-testable with hand-built rows and zero
 * mysqli/MariaDB dependency (Codex #364 finding 6). Takes every
 * information_schema.STATISTICS row already fetched for one index name
 * (each row: COLUMN_NAME, INDEX_TYPE, SEQ_IN_INDEX) and decides whether
 * that index is usable as this file's single-column FULLTEXT `keywords`
 * index.
 *
 * CORRECTED per Codex follow-up review (Team MCP #364, finding 2): the
 * #359-pass fix (INDEX_TYPE='FULLTEXT' + COLUMN_NAME='keywords' +
 * SEQ_IN_INDEX=1) still passed a COMPOSITE index such as
 * `ft_keywords(keywords, response)`, because `keywords` genuinely is
 * column 1 of that index — the #359 fix never checked whether there was
 * ALSO a column 2. Rejecting on `count($statisticsRows) !== 1` catches
 * exactly that: a real single-column FULLTEXT(keywords) index produces
 * exactly one information_schema.STATISTICS row for its name; any
 * composite index produces one row per indexed column.
 */
function cfs_v2_fulltext_index_shape_ok(array $statisticsRows): bool
{
    if (count($statisticsRows) !== 1) {
        return false; // no such index, or a composite index (>1 column)
    }
    $row = $statisticsRows[0];
    return ($row['INDEX_TYPE'] ?? null) === 'FULLTEXT'
        && ($row['COLUMN_NAME'] ?? null) === 'keywords'
        && (int)($row['SEQ_IN_INDEX'] ?? 0) === 1;
}

function cfs_v2_fulltext_index_available(mysqli $db, string $tableName = 'qa_responses'): bool
{
    static $cache = [];
    if (array_key_exists($tableName, $cache)) {
        return $cache[$tableName];
    }
    // CORRECTED per Codex follow-up review (Team MCP #359, finding 4) and
    // FURTHER CORRECTED per (#364, finding 2): fetch every STATISTICS row
    // for this index name (not just a COUNT(*) of matching rows) and hand
    // them to the pure cfs_v2_fulltext_index_shape_ok() so a composite
    // index is rejected too, not just a wrong-type/wrong-column one.
    // $tableName is parameterized only so this can be exercised directly
    // against a scratch table in tests without touching the real
    // qa_responses fixture — every real call site still calls this with
    // zero arguments (i.e. the real table).
    $sql = "SELECT COLUMN_NAME, INDEX_TYPE, SEQ_IN_INDEX FROM information_schema.STATISTICS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = 'ft_keywords'
            ORDER BY SEQ_IN_INDEX ASC";
    $stmt = $db->prepare($sql);
    if ($stmt === false) {
        error_log('cfs_v2_fulltext_index_available prepare failed: ' . $db->error);
        $cache[$tableName] = false;
        return false;
    }
    $stmt->bind_param('s', $tableName);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    $cache[$tableName] = cfs_v2_fulltext_index_shape_ok($rows);
    return $cache[$tableName];
}

/**
 * Core search dispatcher. Runs a cascade of strategies from most to least
 * precise, stopping as soon as a strategy yields results (Phase 2 items
 * 3-6: exact match, primary-keyword/alias match, FULLTEXT ranking,
 * controlled prefix/fuzzy fallback). Every path uses parameterized SQL.
 *
 * Returns: ['strategy' => string, 'rows' => array<assoc row>, 'incomplete'
 * => bool]. Each row has: id, keywords, pillar, slug, response, old_slug
 * (raw DB columns).
 *
 * CORRECTED per Codex #370 finding 1: 'incomplete' was previously encoded
 * ONLY as a suffix on the 'strategy' string (e.g. 'no_results_incomplete')
 * — real information, but not the explicit boolean field a caller (or an
 * API contract) can check without string-matching against a specific set
 * of strategy names. EVERY return path of this function now also carries
 * an explicit top-level 'incomplete' boolean: false for every precise
 * strategy (exact/FULLTEXT — those never scan a bounded/possibly-capped
 * window, so they cannot be incomplete in this sense), and whatever
 * cfs_v2_resolve_fuzzy_outcome() determined for the fuzzy/substring tail.
 * search_api_v2.php now forwards this same field into the JSON response.
 */
function cfs_v2_search(mysqli $db, string $normalizedQuery, ?string $pillar, int $limit): array
{
    $pillarSql = '';
    $pillarParam = null;
    if ($pillar !== null) {
        $pillarSql = ' AND pillar = ? ';
    }

    // 1. Exact slug match (a user who types/pastes a known slug should get it instantly).
    $slugLike = strtolower(str_replace(' ', '-', $normalizedQuery));
    $rows = cfs_v2_run_exact($db, 'slug', $slugLike, $pillar, $limit);
    if (!empty($rows)) {
        return ['strategy' => 'exact_slug', 'rows' => $rows, 'incomplete' => false];
    }

    // 2. Exact primary-keyword (title) match — the first comma-separated token,
    //    matching glossary.php's own title convention exactly (case-insensitive).
    $rows = cfs_v2_run_exact_primary_keyword($db, $normalizedQuery, $pillar, $limit);
    if (!empty($rows)) {
        return ['strategy' => 'exact_primary_keyword', 'rows' => $rows, 'incomplete' => false];
    }

    $ftAvailable = cfs_v2_fulltext_index_available($db);

    if ($ftAvailable) {
        // 3. FULLTEXT natural-language ranking over the full keywords field
        //    (covers primary keyword AND aliases, since production folds aliases
        //    into the same comma-separated `keywords` field — see PHASE1_INSPECTION.md).
        $rows = cfs_v2_run_fulltext_natural($db, $normalizedQuery, $pillar, $limit);
        if (!empty($rows)) {
            return ['strategy' => 'fulltext_natural', 'rows' => $rows, 'incomplete' => false];
        }

        // 4. Controlled prefix fallback via FULLTEXT boolean-mode prefix
        //    (`term*`), NOT a naive `LIKE 'term%'` — see cfs_v2_run_fulltext_prefix().
        $rows = cfs_v2_run_fulltext_prefix($db, $normalizedQuery, $pillar, $limit);
        if (!empty($rows)) {
            return ['strategy' => 'fulltext_prefix', 'rows' => $rows, 'incomplete' => false];
        }
    }
    // else: FULLTEXT unavailable — fail closed on the FULLTEXT-dependent
    // passes only (per Codex #357 finding 7) and continue the cascade with
    // the passes that don't depend on it, rather than throwing.

    // 5. Controlled fuzzy/typo fallback (Directive #352 Phase 2 item 6;
    //    Codex #357 finding 5: the original package had no real fuzzy match
    //    at all — "trasnsitor" returned no_results). Bounded, parameterized,
    //    last-precision-tier before the blind substring fallback.
    $fuzzy = cfs_v2_run_fuzzy_fallback($db, $normalizedQuery, $pillar, $limit);
    if (!empty($fuzzy['rows'])) {
        // The fuzzy pass itself found something — no need to spend a second
        // query on the substring pass. cfs_v2_resolve_fuzzy_outcome() only
        // looks at $substringRows when $fuzzy['rows'] is empty, so passing
        // [] here is safe and avoids an unnecessary DB round-trip.
        return cfs_v2_resolve_fuzzy_outcome($fuzzy, []);
    }

    // 6. Last-resort fuzzy fallback: parameterized substring LIKE. Only
    //    reached when everything above finds nothing at all — e.g. very
    //    short or stopword-only queries. Still fully parameterized; never
    //    string-built.
    //
    // CORRECTED per Codex #367 finding 1: the previous version only
    // consulted $fuzzy['incomplete'] inside the `if (!empty($fuzzy['rows']))`
    // branch above. When the circuit breaker truncated the candidate scan
    // AND the truncated window happened to contain zero matches, execution
    // fell through to here with $fuzzy['incomplete'] never read again, so a
    // truncated-and-empty fuzzy pass was silently reported as an ordinary
    // 'no_results' or 'substring_fallback' — indistinguishable from a
    // genuinely exhaustive search that found nothing. The decision is now
    // made in one place (cfs_v2_resolve_fuzzy_outcome()) that always
    // receives $fuzzy['incomplete'], so that signal can never be dropped
    // regardless of which branch runs.
    $substringRows = cfs_v2_run_substring_like($db, $normalizedQuery, $pillar, $limit);
    return cfs_v2_resolve_fuzzy_outcome($fuzzy, $substringRows);
}

/**
 * Pure decision logic for the tail of the search cascade (steps 5-6 of
 * cfs_v2_search()): given the fuzzy-fallback outcome and the substring-LIKE
 * rows (only fetched when the fuzzy pass found nothing), decides the final
 * strategy name and rows. Extracted per Codex #367 finding 1 so the exact
 * wrapper/propagation branch that previously dropped the `incomplete` flag
 * on an empty fuzzy scan can be exercised directly by a zero-database unit
 * test, not just the pure scorer/predicate functions underneath it.
 *
 * $fuzzy is the ['rows' => array, 'incomplete' => bool] shape returned by
 * cfs_v2_run_fuzzy_fallback(). $substringRows is [] whenever the fuzzy pass
 * already found rows (the substring pass is never run in that case — see
 * the call site above).
 *
 * Returns: ['strategy' => string, 'rows' => array<assoc row>, 'incomplete'
 * => bool], where 'strategy' is one of: fuzzy_fallback,
 * fuzzy_fallback_incomplete, substring_fallback,
 * substring_fallback_incomplete, no_results, no_results_incomplete. The
 * '_incomplete' suffix means the fuzzy candidate scan was truncated by the
 * circuit breaker (Codex #364 finding 1).
 *
 * CORRECTED per Codex #370 finding 1: the 'incomplete' state used to live
 * ONLY inside the 'strategy' string's suffix — real information, but not
 * an explicit field a caller could check without matching against
 * specific strategy names. This function now ALSO returns a top-level
 * 'incomplete' boolean (always exactly $fuzzy['incomplete'], cast to a
 * real bool, regardless of which branch below returns) alongside the
 * strategy name — callers/UI must not treat a result as exhaustive without
 * checking this field, and no longer have to string-match to do so.
 */
function cfs_v2_resolve_fuzzy_outcome(array $fuzzy, array $substringRows): array
{
    $incomplete = !empty($fuzzy['incomplete']);

    if (!empty($fuzzy['rows'])) {
        return [
            'strategy' => $incomplete ? 'fuzzy_fallback_incomplete' : 'fuzzy_fallback',
            'rows' => $fuzzy['rows'],
            'incomplete' => $incomplete,
        ];
    }

    if ($incomplete) {
        return [
            'strategy' => empty($substringRows) ? 'no_results_incomplete' : 'substring_fallback_incomplete',
            'rows' => $substringRows,
            'incomplete' => true,
        ];
    }

    return [
        'strategy' => empty($substringRows) ? 'no_results' : 'substring_fallback',
        'rows' => $substringRows,
        'incomplete' => false,
    ];
}

function cfs_v2_run_exact(mysqli $db, string $column, string $value, ?string $pillar, int $limit): array
{
    $allowedColumns = ['slug', 'old_slug'];
    if (!in_array($column, $allowedColumns, true)) {
        // Defensive: this function is never called with user-controlled
        // column names in this file, but fail closed if it ever were.
        return [];
    }
    $sql = "SELECT id, keywords, pillar, slug, response, old_slug FROM qa_responses WHERE {$column} = ?";
    $types = 's';
    $params = [$value];
    if ($pillar !== null) {
        $sql .= ' AND pillar = ?';
        $types .= 's';
        $params[] = $pillar;
    }
    $sql .= ' LIMIT ?';
    $types .= 'i';
    $params[] = $limit;

    return cfs_v2_exec($db, $sql, $types, $params);
}

function cfs_v2_run_exact_primary_keyword(mysqli $db, string $query, ?string $pillar, int $limit): array
{
    // SUBSTRING_INDEX(keywords, ',', 1) = the first comma-separated token,
    // compared case-insensitively (utf8mb4_general_ci collation already
    // does this for `=`), trimmed of leading/trailing space.
    // Deferred join: filters matching IDs on lightweight columns first,
    // avoiding reading off-page LOB response columns during full scan.
    $sql = "SELECT q.id, q.keywords, q.pillar, q.slug, q.response, q.old_slug
            FROM qa_responses q
            JOIN (
                SELECT id FROM qa_responses
                WHERE TRIM(SUBSTRING_INDEX(keywords, ',', 1)) = ?
                  AND slug IS NOT NULL AND slug <> ''";
    $types = 's';
    $params = [$query];
    if ($pillar !== null) {
        $sql .= ' AND pillar = ?';
        $types .= 's';
        $params[] = $pillar;
    }
    $sql .= ' LIMIT ?) t ON q.id = t.id';
    $types .= 'i';
    $params[] = $limit;

    return cfs_v2_exec($db, $sql, $types, $params);
}

/**
 * NATURAL LANGUAGE MODE ranking pass — the query string is passed straight
 * through as a bound parameter (not string-built), which is safe because
 * natural language mode has no operator syntax to inject in the first
 * place. Matches Phase 1's own measured/validated query shape exactly
 * (PHASE1_QUERY_BEHAVIOR_MEASUREMENT.md).
 */
function cfs_v2_run_fulltext_natural(mysqli $db, string $query, ?string $pillar, int $limit): array
{
    if (trim($query) === '') {
        return [];
    }
    $sql = "SELECT id, keywords, pillar, slug, response, old_slug,
                   MATCH(keywords) AGAINST (? IN NATURAL LANGUAGE MODE) AS relevance
            FROM qa_responses
            WHERE MATCH(keywords) AGAINST (? IN NATURAL LANGUAGE MODE)
              AND slug IS NOT NULL AND slug <> ''";
    $types = 'ss';
    $params = [$query, $query];
    if ($pillar !== null) {
        $sql .= ' AND pillar = ?';
        $types .= 's';
        $params[] = $pillar;
    }
    $sql .= ' ORDER BY relevance DESC LIMIT ?';
    $types .= 'i';
    $params[] = $limit;

    return cfs_v2_exec($db, $sql, $types, $params);
}

/**
 * BOOLEAN MODE prefix pass — each cleaned token gets a trailing `*` and
 * terms are OR'd (no leading `+`), so autocomplete gets "any prefix
 * matches, best-ranked first" rather than requiring every typed word to
 * have a prefix hit (which would make multi-word partial typing fail more
 * often than it should for a live-suggestions UI).
 */
function cfs_v2_run_fulltext_prefix(mysqli $db, string $query, ?string $pillar, int $limit): array
{
    $boolQuery = cfs_v2_build_boolean_prefix_query($query);
    if ($boolQuery === '') {
        return [];
    }
    $sql = "SELECT id, keywords, pillar, slug, response, old_slug,
                   MATCH(keywords) AGAINST (? IN BOOLEAN MODE) AS relevance
            FROM qa_responses
            WHERE MATCH(keywords) AGAINST (? IN BOOLEAN MODE)
              AND slug IS NOT NULL AND slug <> ''";
    $types = 'ss';
    $params = [$boolQuery, $boolQuery];
    if ($pillar !== null) {
        $sql .= ' AND pillar = ?';
        $types .= 's';
        $params[] = $pillar;
    }
    $sql .= ' ORDER BY relevance DESC LIMIT ?';
    $types .= 'i';
    $params[] = $limit;

    return cfs_v2_exec($db, $sql, $types, $params);
}

/**
 * Build a MariaDB BOOLEAN MODE prefix-query string from user input.
 * Each token is reduced to Unicode letters/digits/underscore/hyphen only —
 * every character with special meaning in boolean mode (+ - > < ( ) ~ * "
 * @) is stripped, so user input can never inject its own boolean-mode
 * operators. A token that contains no letter or digit at all (e.g. a bare
 * "_", "-", or punctuation) is dropped entirely rather than emitted as a
 * bare wildcard, which MariaDB's FTS boolean-mode parser rejects as a
 * syntax error (empirically confirmed against this fixture: "+_*" and
 * "+%*"-shaped inputs both raised "syntax error ... expecting FTS_TERM").
 */
function cfs_v2_build_boolean_prefix_query(string $query): string
{
    $words = preg_split('/\s+/u', trim($query)) ?: [];
    $clean = [];
    foreach ($words as $w) {
        $w = preg_replace('/[^\p{L}\p{N}_-]/u', '', $w) ?? '';
        // A run of hyphens (leading, trailing, or embedded) confuses the FTS
        // boolean-mode parser once a trailing '*' is appended — empirically
        // confirmed against this fixture with input "admin'--" (cleaned to
        // "admin--", then "admin--*" raised "syntax error, unexpected '-'").
        // Collapsing internal hyphen runs to a single hyphen and trimming
        // leading/trailing hyphens keeps legitimate hyphenated terms (e.g.
        // "wide-bandgap") working while eliminating the parser-hostile shape.
        $w = preg_replace('/-{2,}/', '-', $w) ?? $w;
        $w = trim($w, '-');
        if ($w === '' || !preg_match('/[\p{L}\p{N}]/u', $w)) {
            continue; // no letter/digit survived cleaning — not a usable FTS term
        }
        $clean[] = $w . '*';
    }
    return implode(' ', $clean);
}

/**
 * Controlled fuzzy/typo fallback (Codex #357 finding 5; Directive #352
 * Phase 2 item 6). Reached only when exact/FULLTEXT passes above find
 * nothing. Compares the normalized query against a BOUNDED candidate set's
 * primary-keyword (title) using PHP's levenshtein() — cheap for short
 * strings — and accepts a candidate only within a small, length-scaled
 * edit-distance threshold, so "trasnsitor" matches "transistor" (distance
 * 2) but a genuinely unrelated query does not start matching arbitrary
 * titles. "Controlled" here means: bounded candidate pool
 * (CFS_V2_FUZZY_CANDIDATE_CAP), bounded query length
 * (CFS_V2_FUZZY_MIN_QUERY_LEN floor), and a hard absolute distance cap
 * (CFS_V2_FUZZY_MAX_DISTANCE) — this is deliberately not an unbounded
 * fuzzy search over arbitrary substrings.
 */
/**
 * Pure scoring logic for the fuzzy/typo fallback, isolated from the
 * database and all I/O so it is directly unit-testable with hand-built
 * PHP arrays and zero mysqli/MariaDB dependency (Codex #364 finding 6:
 * under this review's no-database boundary, "fresh suite totals are 0
 * runs/0 tests" — this function is exactly the logic that gap leaves
 * unverifiable, so it is factored out to close that gap). Takes candidate
 * rows already fetched (each an assoc array with at least a 'keywords'
 * key) and returns the matches within threshold, nearest-first, capped at
 * $limit. Bit-for-bit the same comparison logic this file has always run
 * inline — extracting it changes nothing about production behavior, only
 * where it can be exercised from. See tests/run_search_v2_unit_tests_nodb.php.
 */
function cfs_v2_fuzzy_score_candidates(string $needle, array $candidates, int $limit, int $maxDistance = CFS_V2_FUZZY_MAX_DISTANCE): array
{
    $needleLower = strtolower($needle);
    $needleWordLen = strlen($needleLower);
    $threshold = min($maxDistance, max(1, (int)floor($needleWordLen / 4)));

    $scored = [];
    foreach ($candidates as $row) {
        $keywords = $row['keywords'] ?? '';
        if ($keywords === '' || !preg_match('/^[\x20-\x7E]*$/', $keywords)) {
            continue; // keep the same ASCII-only comparison guarantee both sides
        }
        // Compare against every individual word across ALL of this row's
        // keywords/aliases, not just the first comma-separated title — a
        // typo like "trasnsitor" must resolve even when the word appears
        // inside a longer multi-word title such as "Bipolar Junction
        // Transistors (BJT)", not only when the title IS that one word.
        $words = preg_split('/[^A-Za-z0-9]+/', strtolower($keywords), -1, PREG_SPLIT_NO_EMPTY);
        $bestDistance = null;
        foreach ($words as $word) {
            $wordLen = strlen($word);
            if ($wordLen < 3 || abs($wordLen - $needleWordLen) > $maxDistance) {
                continue; // too short, or too length-mismatched to ever beat the threshold
            }
            $distance = levenshtein($needleLower, $word);
            if ($bestDistance === null || $distance < $bestDistance) {
                $bestDistance = $distance;
            }
        }
        if ($bestDistance !== null && $bestDistance <= $threshold) {
            $scored[] = ['distance' => $bestDistance, 'row' => $row];
        }
    }
    if (empty($scored)) {
        return [];
    }
    usort($scored, fn($a, $b) => $a['distance'] <=> $b['distance']);
    $scored = array_slice($scored, 0, $limit);
    return array_map(fn($s) => $s['row'], $scored);
}

/**
 * Fetches the candidate rows (per Codex #364 finding 1: sized to the
 * corpus's own actual row count, never a fixed guess) and scores them via
 * cfs_v2_fuzzy_score_candidates(). Returns ['rows' => array, 'incomplete'
 * => bool] — 'incomplete' is true only if the candidate scan hit the
 * CFS_V2_FUZZY_CANDIDATE_CAP circuit breaker, in which case the scan was
 * capped and the result may be missing matches; callers must not treat a
 * non-empty result as complete without checking this flag.
 *
 * CORRECTED per Codex #367 finding 2: a prior version of this function
 * determined the candidate window with a separate `SELECT COUNT(*)`
 * statement, then issued the candidate SELECT using that count as its
 * LIMIT — two round-trips with a race window between them, where a
 * concurrent insert could be silently excluded from the SELECT's `ORDER
 * BY id LIMIT <stale count>` while 'incomplete' stayed false. This
 * version issues ONE statement (`LIMIT candidateCap + 1`) and infers
 * completeness from how many rows actually came back — no COUNT(*), no
 * race window, no stale-count-vs-live-data gap of any size.
 * $tableName is parameterized only for test isolation against a scratch
 * table (never user input) — restricted to a plain identifier shape as a
 * defensive check, matching cfs_v2_run_exact()'s column allow-list style,
 * since a table name cannot be passed as a bound parameter in SQL.
 * $candidateCap defaults to the real CFS_V2_FUZZY_CANDIDATE_CAP constant;
 * it exists as a parameter (rather than reading the constant directly)
 * solely so tests/run_search_v2_tests.php can exercise the 'incomplete'
 * circuit-breaker branch itself with a small scratch table instead of
 * requiring a multi-million-row corpus to prove the same code path — see
 * Section 8 (Codex #364 finding 1). No real call site ever passes this
 * argument, so production always uses the real constant.
 */
function cfs_v2_run_fuzzy_fallback(mysqli $db, string $query, ?string $pillar, int $limit, string $tableName = 'qa_responses', int $candidateCap = CFS_V2_FUZZY_CANDIDATE_CAP): array
{
    if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $tableName)) {
        error_log('cfs_v2_run_fuzzy_fallback: rejected non-identifier tableName');
        return ['rows' => [], 'incomplete' => false];
    }
    $needle = trim($query);
    $needleLen = function_exists('mb_strlen') ? mb_strlen($needle, 'UTF-8') : strlen($needle);
    if ($needleLen < CFS_V2_FUZZY_MIN_QUERY_LEN) {
        return ['rows' => [], 'incomplete' => false];
    }
    // levenshtein() is byte-oriented; restrict this pass to queries whose
    // normalized form is plain ASCII so distances stay meaningful (Unicode
    // queries are already served by the FULLTEXT/prefix passes above, which
    // are the directive's primary matching mechanism; this pass is a narrow
    // typo-tolerance net, not a replacement for them).
    if ($needle !== '' && !preg_match('/^[\x20-\x7E]+$/', $needle)) {
        return ['rows' => [], 'incomplete' => false];
    }
    if ($candidateCap <= 0) {
        // Defensive: a non-positive cap can't distinguish "table is empty"
        // from "capped at zero" — report it honestly as truncated rather
        // than guess.
        return ['rows' => [], 'incomplete' => true];
    }

    // Single statement, no COUNT(*) pre-check (see Codex #367 finding 2 in
    // the doc comment above): ask for one MORE row than the cap allows. If
    // that many (or more, in principle) come back, there were more
    // candidates than the circuit breaker permits scanning — trim to the
    // cap and report incomplete=true. Otherwise, whatever came back (0 to
    // $candidateCap rows) is, unconditionally and as of this exact query,
    // the complete set.
    $sql = "SELECT id, keywords, pillar, slug, response, old_slug FROM {$tableName} WHERE slug IS NOT NULL AND slug <> ''";
    $types = '';
    $params = [];
    if ($pillar !== null) {
        $sql .= ' AND pillar = ?';
        $types .= 's';
        $params[] = $pillar;
    }
    $sql .= ' ORDER BY id LIMIT ?';
    $types .= 'i';
    $params[] = $candidateCap + 1;

    $candidates = cfs_v2_exec($db, $sql, $types, $params);

    $incomplete = count($candidates) > $candidateCap;
    if ($incomplete) {
        $candidates = array_slice($candidates, 0, $candidateCap);
    }

    $rows = cfs_v2_fuzzy_score_candidates($needle, $candidates, $limit);
    return ['rows' => $rows, 'incomplete' => $incomplete];
}

function cfs_v2_run_substring_like(mysqli $db, string $query, ?string $pillar, int $limit): array
{
    if ($query === '') {
        return [];
    }
    $escapedForLike = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $query);
    $likeParam = '%' . $escapedForLike . '%';

    // Deferred join avoids scanning off-page LOB response column on full scan
    $sql = "SELECT q.id, q.keywords, q.pillar, q.slug, q.response, q.old_slug
            FROM qa_responses q
            JOIN (
                SELECT id FROM qa_responses
                WHERE keywords LIKE ? ESCAPE '\\\\' AND slug IS NOT NULL AND slug <> ''";
    $types = 's';
    $params = [$likeParam];
    if ($pillar !== null) {
        $sql .= ' AND pillar = ?';
        $types .= 's';
        $params[] = $pillar;
    }
    $sql .= ' LIMIT ?) t ON q.id = t.id';
    $types .= 'i';
    $params[] = $limit;

    return cfs_v2_exec($db, $sql, $types, $params);
}

/** Shared prepared-statement executor. Always parameterized, never string-built SQL. */
function cfs_v2_exec(mysqli $db, string $sql, string $types, array $params): array
{
    $stmt = $db->prepare($sql);
    if ($stmt === false) {
        error_log('cfs_v2_exec prepare failed: ' . $db->error);
        return [];
    }
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    if (!$stmt->execute()) {
        error_log('cfs_v2_exec execute failed: ' . $stmt->error);
        $stmt->close();
        return [];
    }
    $result = $stmt->get_result();
    $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    return $rows;
}

/**
 * Build the JSON-serializable "result card" shape from a raw DB row
 * (Phase 2 item: title, concise snippet, pillar badge, canonical URL,
 * highlighted matching terms). All text fields are HTML-escaped before
 * highlighting is applied — see cfs_v2_escape_and_highlight().
 */
function cfs_v2_build_result_card(array $row, string $normalizedQuery): array
{
    $title = cfs_v2_title_from_keywords($row['keywords']);
    $snippetPlain = cfs_v2_plain_snippet($row['response'] ?? '');
    $terms = preg_split('/\s+/u', trim($normalizedQuery)) ?: [];

    $slug = (string)($row['slug'] ?? '');
    return [
        'slug' => $slug,
        'title_html' => cfs_v2_escape_and_highlight($title, $terms),
        'snippet_html' => cfs_v2_escape_and_highlight($snippetPlain, $terms),
        'pillar' => $row['pillar'] ?? null,
        'url' => cfs_v2_canonical_url($slug),
    ];
}

/**
 * Which of the fixed 9 pillars actually have at least one classified row
 * right now? Added per Codex review #357, finding 6, and CORRECTED per
 * Codex follow-up review (Team MCP #359, finding 2): the original
 * cfs_v2_any_pillar_classified() returned one boolean for "any row at all
 * classified," which meant a single classified row (out of any pillar)
 * would make the front-end show all nine filter chips — eight of which
 * could still be entirely empty/broken. This returns only the pillar keys
 * that genuinely have content right now, so search-v2.js can show each
 * chip individually based on real availability instead of an all-or-
 * nothing gate. Not cached across calls (unlike the sibling FULLTEXT
 * preflight): this is a single cheap indexed-column DISTINCT query
 * (idx_pillar), called once per request, and NOT caching avoids any risk
 * of a stale answer if this were ever called more than once per request.
 */
function cfs_v2_available_pillars(mysqli $db): array
{
    $result = $db->query("SELECT DISTINCT pillar FROM qa_responses WHERE pillar IS NOT NULL AND pillar <> ''");
    $pillars = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            if (in_array($row['pillar'], CFS_V2_VALID_PILLARS, true)) {
                $pillars[] = $row['pillar'];
            }
        }
    }
    sort($pillars);
    return $pillars;
}

/**
 * Derive a rotating, anonymous session identifier. NEVER derived from IP
 * address. Built from a random per-browser token (stored client-side in a
 * cookie the caller manages) combined with a day-granularity value, so the
 * resulting id is stable within a day and changes every day — see
 * migrations/003_search_analytics.sql's design-goals comment block.
 */
function cfs_v2_anon_session_id(string $clientRandomToken, ?string $dateOverride = null): string
{
    $day = $dateOverride ?? gmdate('Y-m-d');
    return substr(hash('sha256', $clientRandomToken . '|' . $day), 0, 32);
}

/**
 * Write one analytics row. Wrapped by the caller in try/catch so an
 * analytics failure never breaks the actual search response — analytics is
 * strictly best-effort and secondary to serving results.
 *
 * CORRECTED (Codex #357, finding 9): now (a) lowercases the stored query
 * via cfs_v2_normalize_for_analytics() to match migrations/003's own
 * documented "lowercased" contract, and (b) refuses to log anything at all
 * — returning true without writing, i.e. a deliberate, silent no-op, not a
 * failure — when cfs_v2_query_looks_confidential() flags the query as
 * looking like a pasted secret rather than a search term, per Directive
 * #352's explicit "no credential or confidential-query logging"
 * requirement.
 */
function cfs_v2_log_analytics(
    mysqli $db,
    string $normalizedQuery,
    int $resultCount,
    ?string $selectedSlug,
    ?string $selectedPillar,
    string $anonSessionId
): bool {
    if (cfs_v2_query_looks_confidential($normalizedQuery)) {
        return true; // deliberate no-op: never persisted, per Directive #352
    }
    $queryForAnalytics = cfs_v2_normalize_for_analytics($normalizedQuery);
    $sql = 'INSERT INTO search_analytics
                (normalized_query, result_count, selected_slug, selected_pillar, anon_session_id)
            VALUES (?, ?, ?, ?, ?)';
    $stmt = $db->prepare($sql);
    if ($stmt === false) {
        error_log('cfs_v2_log_analytics prepare failed: ' . $db->error);
        return false;
    }
    $stmt->bind_param('sisss', $queryForAnalytics, $resultCount, $selectedSlug, $selectedPillar, $anonSessionId);
    $ok = $stmt->execute();
    if (!$ok) {
        error_log('cfs_v2_log_analytics execute failed: ' . $stmt->error);
    }
    $stmt->close();
    return $ok;
}

/**
 * "Request this topic" logging (Phase 2 item: request action when no result
 * exists). Deliberately reuses `search_analytics` with a documented
 * `REQUEST::` sentinel prefix on `selected_slug` rather than introducing a
 * third migration/table in this phase — this is a disclosed scope decision,
 * not an oversight: a dedicated `topic_requests` table would be the cleaner
 * long-term design if/when this signal needs its own review workflow.
 */
function cfs_v2_log_topic_request(mysqli $db, string $normalizedQuery, string $anonSessionId): bool
{
    $sentinelSlug = 'REQUEST::' . $normalizedQuery;
    // selected_slug is VARCHAR(200); truncate defensively even though
    // normalized_query is already capped at 120.
    if (function_exists('mb_substr')) {
        $sentinelSlug = mb_substr($sentinelSlug, 0, 200, 'UTF-8');
    } else {
        $sentinelSlug = substr($sentinelSlug, 0, 200);
    }
    return cfs_v2_log_analytics($db, $normalizedQuery, 0, $sentinelSlug, null, $anonSessionId);
}
