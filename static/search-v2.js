/**
 * CFS Search V2 — additive live-suggestions dropdown.
 *
 * ADDITIVE: attaches to the EXISTING `#question` input (site/index.html,
 * PHASE1_INSPECTION.md §2) without touching its existing Enter-to-ask
 * `ask()` flow. This script only adds a suggestions dropdown while typing;
 * pressing Enter still goes through the original chat-box behavior exactly
 * as before (this script calls preventDefault() only when a suggestion is
 * actively highlighted and Enter is used to select IT, never otherwise).
 *
 * Requirements implemented (Phase 2):
 *   1. autocomplete trigger after 2 characters
 *   2. debounce + cancellation of stale in-flight requests (AbortController)
 *   3-6. handled server-side (search_api_v2.php cascade)
 *   7. nine-pillar filter chips, each shown only once the API reports ITS
 *      pillar as actually classified — see applyAvailablePillars() below;
 *      Codex #357 #6, corrected per Codex #359 #2
 *   8. result cards: title / snippet / pillar badge / canonical URL / highlighted terms
 *   9. keyboard navigation: ArrowUp/ArrowDown/Enter/Escape, with
 *      aria-activedescendant maintained on the input (Codex #357 #10)
 *   10. ARIA combobox/listbox roles and attributes
 *   11. mobile-responsive presentation (see search-v2.css, matches site breakpoints)
 *   12. loading / empty / offline / error states
 *   13. "Request this topic" action when there are no results
 *   14. output already safely encoded server-side (title_html/snippet_html);
 *       this file never builds HTML from raw, unescaped query text itself
 *   15. limits enforced server-side; client also caps query length defensively
 *
 * CORRECTED per independent Codex review (Team MCP #357):
 *   - finding 8: selectItem() now sends the selection-analytics call via
 *     navigator.sendBeacon() (fetch+keepalive fallback) so it can't be
 *     cancelled by the immediately-following navigation the way a plain
 *     fetch() could.
 *   - finding 6: the pillar filter bar is hidden entirely until the API
 *     reports at least one classified row, instead of rendering 9 chips
 *     that would silently return zero results on a fresh deploy.
 *   - finding 10: aria-activedescendant is now maintained on the input as
 *     keyboard highlight moves (previously only aria-selected on the
 *     option and a CSS class were updated).
 *
 * FURTHER CORRECTED per independent Codex follow-up review (Team MCP
 * #359):
 *   - finding 3 (transport half): every call to search_api_v2.php — the
 *     live search, "request this topic", and the selection beacon — is now
 *     a POST with the query/parameters in the request body, never in the
 *     URL. A GET-with-querystring puts the raw (possibly sensitive) query
 *     text in the request line, which typical reverse-proxy/web-server
 *     access logs DO record and typical POST-body logging does NOT — see
 *     search_api_v2.php's own header comment for the full rationale.
 *   - finding 2: the all-or-nothing `pillarsClassified` boolean is replaced
 *     by `availablePillars`, an array of exactly which pillar keys the API
 *     reports as currently classified — chips are now shown/hidden
 *     individually, not as a single bar-level gate.
 */
(function () {
    'use strict';

    const ENDPOINT = '/search_api_v2.php';
    const DEBOUNCE_MS = 180;
    const MIN_CHARS = 2;
    const MAX_QUERY_LEN = 120;

    // CORRECTED per Codex #367 finding 1, THEN per Codex #370 finding 1:
    // the backend can report the search as truncated (its fuzzy circuit
    // breaker's candidate scan hit CFS_V2_FUZZY_CANDIDATE_CAP) whenever
    // one of three "_incomplete" strategy suffixes shows up — including
    // when the truncated scan still ends up with zero rows. This file
    // originally (pass 4) inferred that state by matching `data.strategy`
    // against a fixed list of those three suffixed names. #370 pointed out
    // that this is inference from a naming convention, not the explicit
    // boolean the backend can and now does provide directly:
    // search_api_v2.php's JSON response carries a top-level
    // `incomplete: true|false` field (search_v2_lib.php's
    // cfs_v2_resolve_fuzzy_outcome()/cfs_v2_search() always set it). This
    // file now reads that field directly — see renderResults() below —
    // rather than string-matching strategy names.
    const PILLARS = [
        { key: 'materials', label: 'Materials' },
        { key: 'devices', label: 'Devices' },
        { key: 'chip-design', label: 'Chip Design' },
        { key: 'wafer-manufacturing', label: 'Wafer Mfg' },
        { key: 'infrastructure', label: 'Infrastructure' },
        { key: 'ai', label: 'AI' },
        { key: 'llm', label: 'LLM' },
        { key: 'applications', label: 'Applications' },
        { key: 'agent-platform', label: 'Agent Platform' },
    ];

    function init() {
        const input = document.getElementById('question');
        if (!input) {
            // The homepage's existing search input isn't present on this page
            // (e.g. a different page reusing this script) — do nothing rather
            // than throw, since this script is additive and must never break
            // a page that lacks the element it augments.
            return;
        }

        const state = {
            activePillar: null,
            debounceTimer: null,
            abortController: null,
            items: [],
            highlightedIndex: -1,
            lastQuery: '',
            open: false,
            availablePillars: null, // null = unknown yet, array of pillar keys once the API has answered once
            availablePillarsKey: null, // internal: cheap change-detection so we don't re-toggle DOM every response
        };

        const root = buildDom(input);
        wireEvents(input, root, state);
    }

    function buildDom(input) {
        const wrap = document.createElement('div');
        wrap.className = 'cfs-v2-wrap';
        input.parentNode.insertBefore(wrap, input);
        wrap.appendChild(input);

        input.setAttribute('role', 'combobox');
        input.setAttribute('aria-autocomplete', 'list');
        input.setAttribute('aria-expanded', 'false');
        input.setAttribute('aria-haspopup', 'listbox');
        input.setAttribute('autocomplete', 'off');

        const filterBar = document.createElement('div');
        filterBar.className = 'cfs-v2-filters';
        filterBar.setAttribute('role', 'group');
        filterBar.setAttribute('aria-label', 'Filter search by pillar');
        // Hidden until we know at least one row is pillar-classified (Codex
        // #357 finding 6) — see applyAvailablePillars() below. Each
        // individual chip also starts hidden (Codex #359 finding 2): the
        // bar becomes visible as soon as ANY pillar is available, but a
        // given chip only becomes visible once ITS OWN pillar is reported
        // available, so partial classification never exposes chips for
        // pillars that would just return zero results.
        filterBar.hidden = true;
        PILLARS.forEach((p) => {
            const chip = document.createElement('button');
            chip.type = 'button';
            chip.className = 'cfs-v2-chip';
            chip.textContent = p.label;
            chip.dataset.pillar = p.key;
            chip.setAttribute('aria-pressed', 'false');
            chip.hidden = true;
            filterBar.appendChild(chip);
        });
        wrap.appendChild(filterBar);

        const listboxId = 'cfs-v2-listbox-' + Math.random().toString(36).slice(2, 8);
        const panel = document.createElement('div');
        panel.className = 'cfs-v2-panel';
        panel.hidden = true;

        const listbox = document.createElement('ul');
        listbox.className = 'cfs-v2-listbox';
        listbox.id = listboxId;
        listbox.setAttribute('role', 'listbox');
        panel.appendChild(listbox);

        wrap.appendChild(panel);
        input.setAttribute('aria-controls', listboxId);

        return { wrap, filterBar, panel, listbox, listboxId };
    }

    const STATE_MESSAGES = {
        loading: 'Searching…',
        offline: 'You appear to be offline. Suggestions will resume when you reconnect.',
        error: 'Search is temporarily unavailable. Please try again.',
    };

    function setPanelState(root, mode) {
        // mode: 'hidden' | 'loading' | 'empty' | 'offline' | 'error' | 'results'
        root.panel.hidden = mode === 'hidden';
        root.panel.dataset.state = mode;
        if (Object.prototype.hasOwnProperty.call(STATE_MESSAGES, mode)) {
            root.listbox.innerHTML = '';
            const li = document.createElement('li');
            li.className = 'cfs-v2-status-row';
            li.setAttribute('role', 'presentation');
            li.textContent = STATE_MESSAGES[mode];
            root.listbox.appendChild(li);
        }
    }

    // Codex #357 finding 6 / #359 finding 2: a fresh deploy has zero
    // pillar-classified rows (migration 002 adds the column but nothing
    // backfills it), so showing 9 clickable filter chips that would
    // silently return zero results is worse than not showing them at all.
    // The ORIGINAL fix (a single "is anything classified" boolean) let one
    // classified row anywhere enable all nine chips — Codex's follow-up
    // review correctly rejected that as not implementing per-pillar
    // readiness. Each chip is now shown/hidden individually based on the
    // actual list of currently-available pillars the API returns, so a
    // partially-classified corpus shows exactly the chips that will work.
    function applyAvailablePillars(root, state, availablePillars) {
        const list = Array.isArray(availablePillars) ? availablePillars.slice() : [];
        const key = list.slice().sort().join(',');
        if (state.availablePillarsKey === key) {
            return;
        }
        state.availablePillarsKey = key;
        state.availablePillars = list;
        root.filterBar.hidden = list.length === 0;
        root.filterBar.querySelectorAll('.cfs-v2-chip').forEach((chip) => {
            const available = list.indexOf(chip.dataset.pillar) !== -1;
            chip.hidden = !available;
            if (!available && chip.classList.contains('active')) {
                // A previously-active filter just became unavailable (e.g. a
                // backfill was rolled back) — clear it rather than leave the
                // UI filtering on a pillar it no longer shows a chip for.
                chip.classList.remove('active');
                chip.setAttribute('aria-pressed', 'false');
                if (state.activePillar === chip.dataset.pillar) {
                    state.activePillar = null;
                }
            }
        });
    }

    function wireEvents(input, root, state) {
        root.filterBar.addEventListener('click', (e) => {
            const chip = e.target.closest('.cfs-v2-chip');
            if (!chip) return;
            const key = chip.dataset.pillar;
            const wasActive = state.activePillar === key;
            root.filterBar.querySelectorAll('.cfs-v2-chip').forEach((c) => {
                c.classList.remove('active');
                c.setAttribute('aria-pressed', 'false');
            });
            state.activePillar = wasActive ? null : key;
            if (!wasActive) {
                chip.classList.add('active');
                chip.setAttribute('aria-pressed', 'true');
            }
            if (input.value.trim().length >= MIN_CHARS) {
                scheduleSearch(input, root, state);
            }
        });

        input.addEventListener('input', () => {
            const val = input.value.slice(0, MAX_QUERY_LEN);
            if (val.length < MIN_CHARS) {
                closePanel(input, root, state);
                return;
            }
            scheduleSearch(input, root, state);
        });

        input.addEventListener('keydown', (e) => {
            if (!state.open) {
                return; // let the existing ask() Enter-handler behave exactly as before
            }
            switch (e.key) {
                case 'ArrowDown':
                    e.preventDefault();
                    moveHighlight(input, root, state, 1);
                    break;
                case 'ArrowUp':
                    e.preventDefault();
                    moveHighlight(input, root, state, -1);
                    break;
                case 'Escape':
                    e.preventDefault();
                    closePanel(input, root, state);
                    break;
                // Enter is intentionally NOT handled here. The homepage's
                // existing "ask anything" flow is wired as
                // `onkeypress="if(event.key==='Enter')ask()"` — a DOM-Level-0
                // handler bound to the 'keypress' event, not 'keydown', and
                // registered at page-parse time (before this script runs).
                // A keydown-level preventDefault()/stopImmediatePropagation()
                // here would NOT stop that separate 'keypress' event/handler
                // from firing afterward. Interception has to happen on
                // 'keypress', in the capture phase, on an ANCESTOR of the
                // input — see the document-level listener below — because a
                // capture-phase listener on the input itself would still run
                // no earlier than the pre-registered inline handler once the
                // event reaches its target. This is what actually lets Enter
                // select a highlighted suggestion instead of falling through
                // to ask(), without ever touching the untouched original file.
                default:
                    break;
            }
        });

        // Capture-phase interception of Enter on 'keypress', registered on
        // `document` (an ancestor of `input`) so it runs during the capture
        // phase — strictly before the event reaches the input and fires its
        // pre-registered inline `onkeypress="...ask()"` handler. See the
        // comment on the keydown switch's default case above for why this
        // can't be done via the keydown handler or via a listener on `input`
        // itself.
        document.addEventListener('keypress', (e) => {
            if (e.target !== input || !state.open || e.key !== 'Enter') {
                return;
            }
            if (state.highlightedIndex >= 0 && state.items[state.highlightedIndex]) {
                e.preventDefault();
                e.stopPropagation();
                selectItem(state.items[state.highlightedIndex], input, root, state);
            }
            // else: no suggestion highlighted — let the event continue
            // uninterrupted so the existing ask() flow runs exactly as before.
        }, true);

        document.addEventListener('click', (e) => {
            if (!root.wrap.contains(e.target)) {
                closePanel(input, root, state);
            }
        });

        window.addEventListener('offline', () => {
            if (state.open) {
                setPanelState(root, 'offline');
            }
        });
    }

    function scheduleSearch(input, root, state) {
        if (state.debounceTimer) {
            clearTimeout(state.debounceTimer);
        }
        state.debounceTimer = setTimeout(() => runSearch(input, root, state), DEBOUNCE_MS);
    }

    function runSearch(input, root, state) {
        const query = input.value.trim().slice(0, MAX_QUERY_LEN);
        if (query.length < MIN_CHARS) {
            closePanel(input, root, state);
            return;
        }
        state.lastQuery = query;

        if (!navigator.onLine) {
            state.open = true;
            input.setAttribute('aria-expanded', 'true');
            setPanelState(root, 'offline');
            return;
        }

        // Cancel any in-flight request before starting a new one — the core
        // "cancel stale requests" requirement.
        if (state.abortController) {
            state.abortController.abort();
        }
        state.abortController = new AbortController();

        state.open = true;
        input.setAttribute('aria-expanded', 'true');
        setPanelState(root, 'loading');

        const params = new URLSearchParams({ q: query });
        if (state.activePillar) {
            params.set('pillar', state.activePillar);
        }

        // Codex #359 finding 3: POST with the query in the body, not a GET
        // querystring — see search_api_v2.php's header comment for why.
        fetch(ENDPOINT, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: params.toString(),
            signal: state.abortController.signal,
        })
            .then((res) => {
                if (!res.ok) {
                    throw new Error('http_' + res.status);
                }
                return res.json();
            })
            .then((data) => {
                // A stale response landing after a newer query started is
                // already prevented by AbortController, but double-check the
                // query still matches in case of a race on very fast typers.
                if (query !== state.lastQuery) {
                    return;
                }
                if (Array.isArray(data.pillars_available)) {
                    applyAvailablePillars(root, state, data.pillars_available);
                }
                renderResults(data, input, root, state);
            })
            .catch((err) => {
                if (err && err.name === 'AbortError') {
                    return; // expected — a newer keystroke superseded this request
                }
                // CORRECTED per Codex #373 finding 3 (second half): the
                // stale-response guard above only ran in the success (.then)
                // path. Every runSearch() call that supersedes a request
                // also aborts it EXCEPT the `!navigator.onLine` early return
                // (it updates state.lastQuery but returns before reaching
                // the abort()/new-AbortController block below) — so the
                // still-in-flight earlier request can later settle with a
                // genuine, non-AbortError failure (a slow request that
                // finally resolves with a real HTTP/network error after the
                // user has since gone offline, or after any other state
                // change that didn't abort it) and, without this guard,
                // unconditionally overwrite whatever newer UI state (e.g.
                // 'offline') has been shown since. Mirror the same
                // query !== state.lastQuery check used in the .then() path.
                if (query !== state.lastQuery) {
                    return;
                }
                setPanelState(root, 'error');
            });
    }

    function renderResults(data, input, root, state) {
        const results = Array.isArray(data.results) ? data.results : [];
        state.items = results;
        state.highlightedIndex = -1;
        input.removeAttribute('aria-activedescendant');
        root.listbox.innerHTML = '';

        // CORRECTED per Codex #367 finding 1, THEN #370 finding 1: surface
        // a truncated fuzzy scan to the user instead of letting it look
        // like an ordinary complete search — read directly from the
        // explicit `incomplete` boolean the API now always returns (see
        // the comment above PILLARS), not inferred from `data.strategy`.
        const incomplete = data.incomplete === true;
        if (incomplete) {
            renderIncompleteNotice(root);
        }

        if (results.length === 0) {
            setPanelState(root, 'empty');
            renderNoResults(root, input, state);
            return;
        }

        results.forEach((item, idx) => {
            const li = document.createElement('li');
            li.className = 'cfs-v2-item';
            li.id = root.listboxId + '-opt-' + idx;
            li.setAttribute('role', 'option');
            li.setAttribute('aria-selected', 'false');

            const titleEl = document.createElement('div');
            titleEl.className = 'cfs-v2-item-title';
            // title_html/snippet_html are pre-escaped and highlighted
            // server-side (search_v2_lib.php: htmlspecialchars() runs before
            // any <mark> wrapping) — safe to insert directly.
            titleEl.innerHTML = item.title_html;

            const badge = document.createElement('span');
            badge.className = 'cfs-v2-badge';
            badge.textContent = item.pillar || '';
            titleEl.appendChild(badge);

            const snippetEl = document.createElement('div');
            snippetEl.className = 'cfs-v2-item-snippet';
            snippetEl.innerHTML = item.snippet_html;

            li.appendChild(titleEl);
            li.appendChild(snippetEl);
            li.addEventListener('click', () => selectItem(item, input, root, state));
            root.listbox.appendChild(li);
        });

        setPanelState(root, 'results');
    }

    function renderIncompleteNotice(root) {
        // CORRECTED per Codex #367 finding 1: the only frontend change
        // needed is to make truncation visible rather than silent — this
        // is a plain informational row, not an error state, so it doesn't
        // call setPanelState() itself and never blocks or replaces the
        // normal results/empty rendering that follows it.
        //
        // CORRECTED per Codex #370 finding 1: this row was originally
        // role="presentation" — that role strips it (and its children)
        // from the accessibility tree entirely, so assistive technology
        // never received it as a status announcement at all, sighted-only.
        // role="status" is the standard ARIA live-region role for exactly
        // this kind of non-critical, asynchronously-appearing status
        // message (implies aria-live="polite"/aria-atomic="true" per the
        // ARIA spec; both are also set explicitly here so the behavior
        // doesn't depend on a screen reader's implicit-role support).
        // Because this element is inserted into the DOM already containing
        // its final text (rather than starting empty and being filled in a
        // moment later), and root.listbox itself is a plain, already-live
        // <ul> with no other live-region ancestor, the explicit attributes
        // on this specific row are what make it announced — omitting them
        // (the previous role="presentation") is exactly why it wasn't.
        const li = document.createElement('li');
        li.className = 'cfs-v2-incomplete-notice';
        li.setAttribute('role', 'status');
        li.setAttribute('aria-live', 'polite');
        li.setAttribute('aria-atomic', 'true');
        li.textContent = 'This search was cut short before checking every possible match — some results may be missing. Try a more specific query.';
        root.listbox.appendChild(li);
    }

    function renderNoResults(root, input, state) {
        const li = document.createElement('li');
        li.className = 'cfs-v2-empty-row';
        li.setAttribute('role', 'presentation');

        const msg = document.createElement('div');
        msg.textContent = 'No topics found for "' + state.lastQuery + '".';
        li.appendChild(msg);

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'cfs-v2-request-btn';
        btn.textContent = 'Request this topic';
        btn.addEventListener('click', () => {
            btn.disabled = true;
            btn.textContent = 'Requested — thank you';
            const params = new URLSearchParams({ action: 'request_topic', q: state.lastQuery });
            // Codex #359 finding 3: POST body, not a GET querystring.
            fetch(ENDPOINT, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: params.toString(),
            }).catch(() => {
                // Best-effort; even if this fails silently, don't block the UI
                // or claim failure — the request action is inherently low-stakes.
            });
        });
        li.appendChild(btn);
        root.listbox.appendChild(li);
    }

    function moveHighlight(input, root, state, delta) {
        if (state.items.length === 0) return;
        const optionEls = root.listbox.querySelectorAll('[role="option"]');
        if (optionEls.length === 0) return;

        if (state.highlightedIndex >= 0 && optionEls[state.highlightedIndex]) {
            optionEls[state.highlightedIndex].classList.remove('highlighted');
            optionEls[state.highlightedIndex].setAttribute('aria-selected', 'false');
        }
        let next = state.highlightedIndex + delta;
        if (next < 0) next = optionEls.length - 1;
        if (next >= optionEls.length) next = 0;
        state.highlightedIndex = next;

        const el = optionEls[next];
        el.classList.add('highlighted');
        el.setAttribute('aria-selected', 'true');
        // Codex #357 finding 10: keep aria-activedescendant on the input in
        // sync with the highlighted option, not just aria-selected on the
        // option itself — this is what lets a screen reader announce the
        // highlighted option while focus stays in the input.
        input.setAttribute('aria-activedescendant', el.id);
        el.scrollIntoView({ block: 'nearest' });
    }

    // Codex #357 finding 8: a plain fetch() here can be cancelled by the
    // browser the instant window.location.href is assigned right after it,
    // since navigation may tear down the document before the request
    // completes. navigator.sendBeacon() is specifically designed to survive
    // that — it's handed to the browser process, not the page — so it's
    // used whenever available, with fetch+keepalive as the fallback for the
    // rare browser that lacks sendBeacon.
    // Codex #359 finding 3: the beacon body carries the query, not the URL —
    // a Blob with an explicit content-type so the request still arrives as
    // a normal application/x-www-form-urlencoded POST body server-side
    // (sendBeacon's default string-body content-type is text/plain, which
    // PHP would NOT auto-populate $_POST from).
    function sendAnalyticsBeacon(url, bodyString) {
        if (typeof navigator.sendBeacon === 'function') {
            const blob = new Blob([bodyString], { type: 'application/x-www-form-urlencoded' });
            const ok = navigator.sendBeacon(url, blob);
            if (ok) {
                return;
            }
            // sendBeacon can return false (queue full/refused) — fall through
            // to the keepalive fetch below rather than silently dropping it.
        }
        if (typeof fetch === 'function') {
            fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: bodyString,
                keepalive: true,
            }).catch(() => {});
        }
    }

    function selectItem(item, input, root, state) {
        const params = new URLSearchParams({
            action: 'select',
            q: state.lastQuery,
            slug: item.slug,
            pillar: item.pillar || '',
        });
        sendAnalyticsBeacon(ENDPOINT, params.toString());
        window.location.href = item.url;
    }

    function closePanel(input, root, state) {
        state.open = false;
        state.highlightedIndex = -1;
        input.setAttribute('aria-expanded', 'false');
        input.removeAttribute('aria-activedescendant');
        setPanelState(root, 'hidden');
        if (state.abortController) {
            state.abortController.abort();
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
