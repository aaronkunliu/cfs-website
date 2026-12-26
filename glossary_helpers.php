<?php
// glossary_helpers.php — Shared helper functions for glossary SEO upgrade
// Included by: glossary.php, backfill_slugs.php

/**
 * Derive a URL-safe slug from a keywords string.
 * 
 * Algorithm:
 * 1. Lowercase the input
 * 2. Replace every non-alphanumeric character with a hyphen
 * 3. Collapse consecutive hyphens into one
 * 4. Trim leading/trailing hyphens
 * 5. Truncate at 200 chars (word boundary)
 *
 * @param string $keywords The raw keywords value from qa_responses
 * @param int $maxLen Maximum slug length (default 200)
 * @return string The derived slug, or empty string if input produces nothing
 */
function make_slug(string $keywords, int $maxLen = 200): string {
    $slug = mb_strtolower(trim($keywords), 'UTF-8');
    // Replace any character that isn't a-z or 0-9 with a hyphen
    $slug = preg_replace('/[^a-z0-9]/', '-', $slug);
    // Collapse runs of hyphens
    $slug = preg_replace('/-{2,}/', '-', $slug);
    // Trim leading/trailing hyphens
    $slug = trim($slug, '-');

    if (strlen($slug) > $maxLen) {
        $slug = substr($slug, 0, $maxLen);
        // Truncate at last word boundary (last hyphen) if reasonable
        $lastHyphen = strrpos($slug, '-');
        if ($lastHyphen !== false && $lastHyphen > $maxLen * 0.6) {
            $slug = substr($slug, 0, $lastHyphen);
        }
        $slug = rtrim($slug, '-');
    }

    return $slug;
}

/**
 * Extract clean plain text from an HTML definition.
 * 
 * Handles:
 * - Literal backslash-escaped newlines/tabs (KB storage convention) — restored to spaces
 * - Fenced ```flowchart/```svg/```html diagram blocks — removed entirely
 * - SVG blocks (diagrams, flowcharts) — removed entirely
 * - KaTeX containers (nested spans, MathML duplicates) — removed via DOM
 * - aria-hidden blocks — removed
 * - Remaining HTML tags — stripped
 * - Leftover Markdown syntax (bold, lists, headings, tables) — stripped
 * - Garble detection — falls back to first sentence if math symbols dominate
 *
 * @param string $html The raw response column value (Markdown + occasional raw HTML)
 * @return string Clean plain text suitable for meta descriptions and JSON-LD
 */
function strip_to_text(string $html): string {
    if (empty($html)) {
        return '';
    }

    $text = $html;

    // 0. KB stores newlines/tabs as literal backslash sequences — restore
    // real whitespace so words don't run together once markup is stripped.
    $text = str_replace(["\\r\\n", "\\r", "\\n"], ' ', $text);
    $text = preg_replace('/\\\\t(?![a-zA-Z])/', ' ', $text);

    // 0b. Remove fenced code/diagram blocks (```flowchart, ```svg, ```html,
    // ```python, etc.) — these are diagram specs or code, not readable
    // prose, and would otherwise leak raw JSON/tags/operators (e.g. "**"
    // used as exponentiation) into meta descriptions and JSON-LD.
    $text = preg_replace('/```[a-zA-Z0-9_+-]*[ \t]*\n[\s\S]*?```/', ' ', $text);

    // 0c. Remove raw math blocks and LaTeX delimiters ($$...$$, \[...\], \(...\), $...$)
    // so equations and delimiters never pollute meta descriptions or JSON-LD.
    $text = preg_replace('/\$\$[\s\S]*?\$\$/', ' ', $text);
    $text = preg_replace('/\\\\\[[\s\S]*?\\\\\]/', ' ', $text);
    $text = preg_replace('/\\\\\([\s\S]*?\\\\\)/', ' ', $text);
    $text = preg_replace('/(?<!\$)\$(?!\$)[^$\n\r]+?(?<!\$)\$(?!\$)/', ' ', $text);

    // 1. Remove SVG blocks entirely (diagrams, flowcharts)
    $text = preg_replace('/<svg[^>]*>[\s\S]*?<\/svg>/i', '', $text);

    // 2. Remove KaTeX containers via DOM parsing (handles deeply nested spans)
    if (strpos($text, 'class="katex') !== false || strpos($text, 'aria-hidden') !== false) {
        $dom = new DOMDocument();
        // UTF-8 encoding declaration prevents multibyte corruption
        // LIBXML_NOERROR|LIBXML_NOWARNING suppresses warnings on partial HTML
        @$dom->loadHTML(
            '<?xml encoding="UTF-8">' . $text,
            LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );

        $xpath = new DOMXPath($dom);

        // Remove all elements with class containing "katex"
        $katexNodes = $xpath->query('//*[contains(@class, "katex")]');
        if ($katexNodes) {
            // Iterate in reverse to avoid DOM mutation issues
            $nodesToRemove = [];
            foreach ($katexNodes as $node) {
                $nodesToRemove[] = $node;
            }
            foreach ($nodesToRemove as $node) {
                if ($node->parentNode) {
                    $node->parentNode->removeChild($node);
                }
            }
        }

        // Remove aria-hidden MathML blocks
        $ariaNodes = $xpath->query('//*[@aria-hidden="true"]');
        if ($ariaNodes) {
            $nodesToRemove = [];
            foreach ($ariaNodes as $node) {
                $nodesToRemove[] = $node;
            }
            foreach ($nodesToRemove as $node) {
                if ($node->parentNode) {
                    $node->parentNode->removeChild($node);
                }
            }
        }

        // Extract from body node to avoid <html><body> wrapper artifacts
        $body = $dom->getElementsByTagName('body')->item(0);
        $text = $body ? $dom->saveHTML($body) : $dom->saveHTML();
        // Strip the <body> wrapper tags themselves
        $text = preg_replace('/^<body>|<\/body>$/i', '', $text);
    }

    // 3. Strip all remaining HTML tags. A plain strip_tags() call is unsafe
    // here: PHP's implementation treats any lone "<" (e.g. math/comparison
    // notation like "r << d") as the start of a tag and silently swallows
    // everything up to the next literal ">" it finds, which can delete large
    // chunks of legitimate prose. Only remove sequences that look like real
    // tags instead.
    $text = preg_replace('/<[a-zA-Z\/!][^<>]*>/', '', $text);

    // 3b. Strip leftover Markdown syntax (bold, list markers, headings,
    // table pipes, TOC, markdown links, horizontal rules) so search-engine
    // snippets and JSON-LD show clean prose instead of raw markup.
    $text = preg_replace('/(?:\*\*)?Table of Contents(?:\*\*)?[\s\S]*?(?:---\s*|\n{2,}(?=\*\*?[0-9]))/i', ' ', $text);
    $text = preg_replace('/\[([^\]]+)\]\([^)]+\)/', '$1', $text);
    $text = preg_replace('/\(#[a-zA-Z0-9_\-]+\)/', ' ', $text);
    $text = preg_replace('/^\s*---+\s*$/m', ' ', $text);
    $text = preg_replace('/`([^`\n]+)`/', '$1', $text);
    $text = preg_replace('/```[a-zA-Z0-9_+-]*[ \t]*/', ' ', $text);
    $text = preg_replace('/\*\*([\s\S]+?)\*\*/', '$1', $text);
    $text = preg_replace('/(?<=^|[\s(\[])\*([^\s*](?:[^*\n]*?[^\s*])?)\*(?=$|[\s.,;:!?)\]])/', '$1', $text);
    $text = str_replace(['**', '$$', '||', '`'], ' ', $text);
    $text = preg_replace('/^\s*[-*•]\s+/m', '', $text);
    $text = preg_replace('/^\s{0,3}#{1,6}\s+/m', '', $text);
    $text = preg_replace('/^\s*\|?[\s:|-]+\|?\s*$/m', ' ', $text);
    $text = preg_replace('/^\s*(?:-{3,}|\*{3,}|_{3,})\s*$/m', ' ', $text);
    $text = str_replace(['|', '---'], ' ', $text);

    // 4. Decode HTML entities and collapse whitespace
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace('/\s+/', ' ', $text);
    $text = trim($text);

    // 5. Garble detection: if result is dominated by math symbols (e.g. a
    // botched KaTeX-to-text dump), fall back to the first plain-text
    // sentence. Measures density of the *math/arrow symbols themselves*,
    // not "any non-ASCII character" — the old check conflated the two,
    // which misfired on ordinary CJK/Cyrillic/etc. prose that merely
    // contains an occasional arrow (e.g. "妈 → mā") and fell back to raw,
    // un-cleaned Markdown text for those entries.
    if ($text !== '' && preg_match_all('/[\x{2200}-\x{22FF}\x{2190}-\x{21FF}\x{2100}-\x{214F}]/u', $text, $mathMatches)) {
        $mathSymbolLen = count($mathMatches[0]);
        $totalLen = max(mb_strlen($text, 'UTF-8'), 1);
        if ($mathSymbolLen / $totalLen > 0.3) {
            // Fallback: brute-force safe tag-strip on original, take first sentence
            $raw = trim(preg_replace('/\s+/', ' ', preg_replace('/<[a-zA-Z\/!][^<>]*>/', '', $html)));
            // Still clean up leftover Markdown markers so the fallback text
            // doesn't leak raw "**", "`", "##", or "---" into meta descriptions/JSON-LD either.
            $raw = preg_replace('/`([^`\n]+)`/', '$1', $raw);
            $raw = preg_replace('/\*\*(.+?)\*\*/', '$1', $raw);
            $raw = preg_replace('/^\s{0,3}#{1,6}\s+/m', '', $raw);
            $raw = str_replace(['**', '`', '---'], ' ', $raw);
            if (preg_match('/^(.+?[.!?])\s/', $raw, $m)) {
                $text = $m[1];
            } else {
                $text = mb_substr($raw, 0, 160, 'UTF-8');
            }
        }
    }

    return $text;
}

/**
 * Cleanly truncate text at a sentence or word boundary, avoiding mid-word chops.
 *
 * @param string $text Raw plain text
 * @param int $maxLen Maximum desired length
 * @param bool $preferSentence Whether to prefer stopping at a clean sentence end (. ! ?)
 * @return string Truncated text with ellipsis or clean sentence end
 */
function truncate_at_boundary(string $text, int $maxLen = 155, bool $preferSentence = true): string {
    $text = trim($text);
    $len = mb_strlen($text, 'UTF-8');
    if ($len <= $maxLen) {
        return $text;
    }

    // 1. Sentence boundary check: if a complete sentence ends between 90 and ($maxLen + 5) chars
    if ($preferSentence) {
        if (preg_match('/^(.{90,' . ($maxLen + 5) . '}[.!?])(?:\s|$)/us', $text, $m)) {
            return trim($m[1]);
        }
    }

    // 2. Lookahead: if the current word completes within 7 chars and <= 162 total chars, allow finishing the word
    $nextSpace = mb_strpos($text, ' ', $maxLen, 'UTF-8');
    if ($nextSpace !== false && ($nextSpace - $maxLen) <= 7 && $nextSpace <= 162) {
        $sub = mb_substr($text, 0, $nextSpace, 'UTF-8');
    } else {
        // Truncate at previous word boundary
        $sub = mb_substr($text, 0, $maxLen, 'UTF-8');
        $lastSpace = mb_strrpos($sub, ' ', 0, 'UTF-8');
        if ($lastSpace !== false && $lastSpace >= (int)($maxLen * 0.7)) {
            $sub = mb_substr($sub, 0, $lastSpace, 'UTF-8');
        }
    }

    // Strip trailing dangling conjunctions/prepositions: and, or, the, of, in, to, for, with, a, an, at, by, from
    $sub = preg_replace('/\s+(?:and|or|the|of|in|to|for|with|a|an|at|by|from)\s*$/i', '', $sub);

    // Strip trailing punctuation before appending ellipsis
    $sub = rtrim($sub, " \t\n\r\0\x0B,;:-–—");
    return $sub . '…';
}

/**
 * Format a technical term name to Title Case with semiconductor & AI acronym preservation.
 *
 * @param string $term Raw term/keyword string
 * @return string Formatted Title Case display name
 */
function format_term_display_title(string $term): string {
    $term = trim($term);
    if ($term === '') {
        return '';
    }

    // Comprehensive map of domain-specific technical acronyms & canonical capitalizations
    static $specialCasing = [
        // Semiconductor devices & physics
        'pvt' => 'PVT',
        'cmp' => 'CMP',
        'fet' => 'FET',
        'finfet' => 'FinFET',
        'gaafet' => 'GAAFET',
        'cfet' => 'CFET',
        'cowos' => 'CoWoS',
        'mes' => 'MES',
        'ate' => 'ATE',
        'oee' => 'OEE',
        'feol' => 'FEOL',
        'beol' => 'BEOL',
        'pdn' => 'PDN',
        'noc' => 'NoC',
        'cts' => 'CTS',
        'sta' => 'STA',
        'rtl' => 'RTL',
        'vram' => 'VRAM',
        'gddr' => 'GDDR',
        'ddr' => 'DDR',
        'hpc' => 'HPC',
        'mosfet' => 'MOSFET',
        'cmos' => 'CMOS',
        'bjt' => 'BJT',
        'hemt' => 'HEMT',
        'igbt' => 'IGBT',
        'tsv' => 'TSV',
        'hbm' => 'HBM',
        'hbm2' => 'HBM2',
        'hbm2e' => 'HBM2e',
        'hbm3' => 'HBM3',
        'hbm3e' => 'HBM3e',
        'sram' => 'SRAM',
        'dram' => 'DRAM',
        'nand' => 'NAND',
        'nor' => 'NOR',
        'mram' => 'MRAM',
        'rram' => 'RRAM',
        'pram' => 'PRAM',
        'fram' => 'FRAM',
        'euv' => 'EUV',
        'duv' => 'DUV',
        'ald' => 'ALD',
        'cvd' => 'CVD',
        'pecvd' => 'PECVD',
        'lpcvd' => 'LPCVD',
        'pvd' => 'PVD',
        'rie' => 'RIE',
        'drie' => 'DRIE',
        'icp' => 'ICP',
        'ccp' => 'CCP',
        'mems' => 'MEMS',
        'nems' => 'NEMS',
        'asic' => 'ASIC',
        'fpga' => 'FPGA',
        'soc' => 'SoC',
        'sip' => 'SiP',
        'eda' => 'EDA',
        'drc' => 'DRC',
        'lvs' => 'LVS',
        'erc' => 'ERC',
        'ppa' => 'PPA',
        'gds' => 'GDS',
        'gdsii' => 'GDSII',
        'oasis' => 'OASIS',
        'lef' => 'LEF',
        'def' => 'DEF',
        'lib' => 'LIB',
        'sdc' => 'SDC',
        'upf' => 'UPF',
        'cpf' => 'CPF',
        'spice' => 'SPICE',
        'rc' => 'RC',
        'rlc' => 'RLC',
        'ir' => 'IR',
        'esd' => 'ESD',
        'bti' => 'BTI',
        'nbti' => 'NBTI',
        'pbti' => 'PBTI',
        'hci' => 'HCI',
        'em' => 'EM',
        'tddb' => 'TDDB',
        'eedf' => 'EEDF',
        'pic' => 'PIC',
        'mcc' => 'MCC',
        'arde' => 'ARDE',
        'iedf' => 'IEDF',
        'iadf' => 'IADF',
        'harc' => 'HARC',
        'sem' => 'SEM',
        'tem' => 'TEM',
        'stem' => 'STEM',
        'afm' => 'AFM',
        'xps' => 'XPS',
        'sims' => 'SIMS',
        'edx' => 'EDX',
        'cd' => 'CD',
        'cdsem' => 'CD-SEM',
        'ovl' => 'OVL',
        'wlcsp' => 'WLCSP',
        'bga' => 'BGA',
        'fcbga' => 'FCBGA',
        'abf' => 'ABF',
        'pop' => 'PoP',
        'rf' => 'RF',
        'rfic' => 'RFIC',
        'mmwave' => 'mmWave',
        'gan' => 'GaN',
        'sic' => 'SiC',
        'gaas' => 'GaAs',
        'inp' => 'InP',
        'sio2' => 'SiO2',
        'si3n4' => 'Si3N4',
        'hfo2' => 'HfO2',
        'ti' => 'Ti',
        'tin' => 'TiN',
        'ta' => 'Ta',
        'tan' => 'TaN',
        'cu' => 'Cu',
        'al' => 'Al',
        'w' => 'W',
        'co' => 'Co',
        'ru' => 'Ru',
        'rmg' => 'RMG',
        'ale' => 'ALE',
        'xray' => 'X-ray',
        'hkmg' => 'HKMG',
        'dft' => 'DFT',
        'atpg' => 'ATPG',
        'bist' => 'BIST',
        'mbist' => 'MBIST',
        'jtag' => 'JTAG',
        'pcie' => 'PCIe',
        'cxl' => 'CXL',
        'uci' => 'UCIe',
        'ucie' => 'UCIe',
        'phy' => 'PHY',
        'mac' => 'MAC',
        'serdes' => 'SerDes',
        'pll' => 'PLL',
        'dll' => 'DLL',
        'adc' => 'ADC',
        'dac' => 'DAC',
        'ldo' => 'LDO',
        'pmic' => 'PMIC',
        'vco' => 'VCO',
        'tia' => 'TIA',
        'pga' => 'PGA',

        // AI & Machine Learning
        'ai' => 'AI',
        'ml' => 'ML',
        'dl' => 'DL',
        'nlp' => 'NLP',
        'cv' => 'CV',
        'llm' => 'LLM',
        'llms' => 'LLMs',
        'slm' => 'SLM',
        'rnn' => 'RNN',
        'lstm' => 'LSTM',
        'gru' => 'GRU',
        'cnn' => 'CNN',
        'mlp' => 'MLP',
        'gan' => 'GAN',
        'vae' => 'VAE',
        'bert' => 'BERT',
        'gpt' => 'GPT',
        'gpt3' => 'GPT-3',
        'gpt4' => 'GPT-4',
        'lora' => 'LoRA',
        'qlora' => 'QLoRA',
        'moe' => 'MoE',
        'rag' => 'RAG',
        'rlhf' => 'RLHF',
        'rlaif' => 'RLAIF',
        'dpo' => 'DPO',
        'ppo' => 'PPO',
        'vit' => 'ViT',
        'gqa' => 'GQA',
        'mqa' => 'MQA',
        'mha' => 'MHA',
        'rope' => 'RoPE',
        'alibi' => 'ALiBi',
        'fp8' => 'FP8',
        'int8' => 'INT8',
        'int4' => 'INT4',
        'bf16' => 'BF16',
        'fp16' => 'FP16',
        'fp32' => 'FP32',
        'fp64' => 'FP64',
        'cuda' => 'CUDA',
        'cudnn' => 'cuDNN',
        'nccl' => 'NCCL',
        'sgd' => 'SGD',
        'adam' => 'Adam',
        'adamw' => 'AdamW',
        'gpu' => 'GPU',
        'gpus' => 'GPUs',
        'cpu' => 'CPU',
        'cpus' => 'CPUs',
        'tpu' => 'TPU',
        'tpus' => 'TPUs',
        'npu' => 'NPU',
        'npus' => 'NPUs',
        'dpu' => 'DPU',
        'api' => 'API',
        'sdk' => 'SDK',
        'iot' => 'IoT',
        '3d' => '3D',
        '2d' => '2D',
        '2.5d' => '2.5D',

        // Foundries, Equipment Titans & Consortia
        'asml' => 'ASML',
        'tsmc' => 'Foundry B',
        'kla' => 'KLA',
        'imec' => 'IMEC',
        'samsung' => 'Samsung',
        'intel' => 'Intel',
        'arm' => 'ARM',
        'nvidia' => 'NVIDIA',
        'amd' => 'AMD',
        'smic' => 'SMIC',

        // Device Architectures & Advanced Packaging
        'opc' => 'OPC',
        'sraf' => 'SRAF',
        'gaa' => 'GAA',
        'mbcfet' => 'MBCFET',
        'soic' => 'SoIC',
        'cowos' => 'CoWoS',
        'info' => 'InFO',
        'emib' => 'EMIB',
        'foveros' => 'Foveros',
        'w2w' => 'W2W',
        'd2w' => 'D2W',
        'c2w' => 'C2W',
        'pdk' => 'PDK',
        'mpw' => 'MPW',
        'cot' => 'COT',
        'nre' => 'NRE',
        'tat' => 'TAT',
        'high-na' => 'High-NA',
    ];

    // Common lowercase English stop words in titles (unless at beginning or after colon/dash)
    static $stopWords = [
        'and' => true, 'or' => true, 'the' => true, 'of' => true, 'in' => true,
        'on' => true, 'at' => true, 'to' => true, 'for' => true, 'with' => true,
        'by' => true, 'as' => true, 'via' => true, 'vs' => true, 'from' => true,
        'an' => true, 'a' => true, 'into' => true, 'over' => true, 'per' => true,
    ];

    $formatSingleWord = function (string $w, bool $isFirst, bool $prevEndsPunct) use (&$formatSingleWord, $specialCasing, $stopWords): string {
        // Handle parentheses: e.g. "(harc)" or "(xps)"
        if (preg_match('/^(\()([^)]+)(\))$/', $w, $pm)) {
            return '(' . $formatSingleWord($pm[2], true, false) . ')';
        }

        // Handle slash-separated tokens: e.g. "etch/cvd", "pic/mcc", "ff/ss/tt"
        if (strpos($w, '/') !== false) {
            $slashParts = explode('/', $w);
            $formattedSlash = [];
            foreach ($slashParts as $sp) {
                $formattedSlash[] = $formatSingleWord($sp, true, false);
            }
            return implode('/', $formattedSlash);
        }

        // Handle hyphen-separated tokens: e.g. "1-bit", "sequence-to-sequence", "encoder-decoder"
        if (strpos($w, '-') !== false) {
            $parts = explode('-', $w);
            $formattedParts = [];
            foreach ($parts as $pIdx => $p) {
                $pLower = strtolower($p);
                if (isset($specialCasing[$pLower])) {
                    $formattedParts[] = $specialCasing[$pLower];
                } elseif (isset($stopWords[$pLower]) && $pIdx > 0) {
                    $formattedParts[] = $pLower;
                } else {
                    $formattedParts[] = ucfirst($pLower);
                }
            }
            return implode('-', $formattedParts);
        }

        // Trailing punctuation handling: e.g. "corner," or "analysis:"
        if (preg_match('/^([a-zA-Z0-9.]+)([:;,.]*)$/', $w, $m)) {
            $core = strtolower($m[1]);
            $punct = $m[2];

            if (isset($specialCasing[$core])) {
                return $specialCasing[$core] . $punct;
            }
            if (isset($stopWords[$core]) && !$isFirst && !$prevEndsPunct) {
                return $core . $punct;
            }
            return ucfirst($core) . $punct;
        }

        $wLower = strtolower($w);
        if (isset($specialCasing[$wLower])) {
            return $specialCasing[$wLower];
        }
        if (isset($stopWords[$wLower]) && !$isFirst && !$prevEndsPunct) {
            return $wLower;
        }
        return ucfirst($wLower);
    };

    // Split on whitespace while preserving punctuation boundaries
    $words = preg_split('/\s+/', $term);
    $count = count($words);
    $formattedWords = [];

    for ($i = 0; $i < $count; $i++) {
        $w = $words[$i];
        $isFirst = ($i === 0);
        $prevWordEndsPunct = ($i > 0 && preg_match('/[:\-\–\—]$/', $words[$i - 1]));
        $formattedWords[] = $formatSingleWord($w, $isFirst, $prevWordEndsPunct);
    }

    return implode(' ', $formattedWords);
}

/**
 * Build a high-CTR, search-optimized <title> tag for a glossary term.
 * Formats title according to term length to maximize SERP visibility.
 *
 * @param string $displayTitle Capitalized display title
 * @return string Full <title> string
 */
function build_term_page_title(string $displayTitle): string {
    $len = mb_strlen($displayTitle, 'UTF-8');
    if ($len <= 45) {
        return "{$displayTitle}: Technical Definition & Engineering Guide | Chip Foundry Services";
    }
    if ($len <= 70) {
        return "{$displayTitle} — Technical Definition | Chip Foundry Services";
    }
    return "{$displayTitle} | Chip Foundry Services";
}

/**
 * Return contextual interactive tool CTA metadata based on glossary term topic.
 * Maps semiconductor and AI terms to corresponding interactive browser suites.
 *
 * @param string $slug Term slug
 * @param string $keywords Term keywords
 * @return array Tool CTA specification [badge, title, description, button_text, url, icon]
 */
function get_contextual_tool_cta(string $slug, string $keywords): array {
    $text = strtolower($slug . ' ' . $keywords);

    $rules = [
        [
            'pattern' => '/\b(kv-?cache|paged-?attention|prefix-?cach|context-length)\b/i',
            'badge' => 'AI Memory Simulator',
            'title' => 'KV Cache & Memory Pressure Simulator',
            'description' => 'Model KV cache footprint, batch concurrency, and HBM capacity limits across long-context LLM inference.',
            'button_text' => 'Launch KV Cache Simulator →',
            'url' => '/kvcache',
            'icon' => '💾',
        ],
        [
            'pattern' => '/\b(flash-?attention|tiling|softmax|attention-kernel)\b/i',
            'badge' => 'Kernel Simulator',
            'title' => 'FlashAttention SRAM Tiling Simulator',
            'description' => 'Analyze HBM vs SRAM traffic, IO-aware tiling block sizes, and attention kernel speedup.',
            'button_text' => 'Launch FlashAttention Tool →',
            'url' => '/flashattention',
            'icon' => '⚡',
        ],
        [
            'pattern' => '/\b(mixture-of-experts|moe|expert-routing|all-to-all|top-k-gating)\b/i',
            'badge' => 'AI Architecture Simulator',
            'title' => 'Mixture-of-Experts (MoE) Routing Simulator',
            'description' => 'Model MoE expert capacity factors, token drop rates, load balancing, and all-to-all communication.',
            'button_text' => 'Launch MoE Simulator →',
            'url' => '/moe',
            'icon' => '🔀',
        ],
        [
            'pattern' => '/\b(quantization|fp8|fp4|int8|int4|awq|gptq|ptq|qat|bfloat16)\b/i',
            'badge' => 'AI Precision Simulator',
            'title' => 'LLM Quantization & Precision Simulator',
            'description' => 'Evaluate memory savings, bandwidth speedup, and perplexity trade-offs from FP16 to FP8/INT4.',
            'button_text' => 'Launch Quantization Tool →',
            'url' => '/quantization',
            'icon' => '📐',
        ],
        [
            'pattern' => '/\b(speculative-decod|draft-model|medusa|eagle)\b/i',
            'badge' => 'Inference Acceleration',
            'title' => 'Speculative Decoding Speedup Simulator',
            'description' => 'Model draft-token acceptance rates, verification overhead, and end-to-end token latency.',
            'button_text' => 'Launch SpecDec Simulator →',
            'url' => '/specdec',
            'icon' => '🚀',
        ],
        [
            'pattern' => '/\b(hbm|hbm3|hbm3e|hbm4|high-bandwidth-memory|gddr|memory-bandwidth|roofline)\b/i',
            'badge' => 'Memory Subsystem Simulator',
            'title' => 'HBM & Memory Bandwidth Simulator',
            'description' => 'Calculate HBM stack bandwidth, pin counts, roofline ridge points, and AI accelerator memory bounds.',
            'button_text' => 'Launch HBM Simulator →',
            'url' => '/hbm',
            'icon' => '🧱',
        ],
        [
            'pattern' => '/\b(sram|6t-sram|bitcell|static-random-access)\b/i',
            'badge' => 'Memory Cell Simulator',
            'title' => '6T SRAM Cell & Stability Simulator',
            'description' => 'Simulate SRAM static noise margin (SNM), read/write stability, and bitcell leakage scaling.',
            'button_text' => 'Launch SRAM Simulator →',
            'url' => '/sram',
            'icon' => '🧮',
        ],
        [
            'pattern' => '/^(?!.*applied[ -]materials).*?\b(cache-hierarchy|amat|l1-cache|l2-cache|l3-cache|llc|cache-miss)\b/is',
            'badge' => 'Architecture Simulator',
            'title' => 'Cache Hierarchy & AMAT Simulator',
            'description' => 'Model L1/L2/L3 hit rates, average memory access time (AMAT), and stall CPI bottlenecks.',
            'button_text' => 'Launch Cache Simulator →',
            'url' => '/cache',
            'icon' => '🗂️',
        ],
        [
            'pattern' => '/\b(systolic|tensor-core|matmul|gemm|mac-array|tpu)\b/i',
            'badge' => 'Compute Array Simulator',
            'title' => 'Systolic Array & GEMM Simulator',
            'description' => 'Simulate PE array utilization, dataflow stationary modes, and matrix-multiply throughput.',
            'button_text' => 'Launch Systolic Simulator →',
            'url' => '/systolic',
            'icon' => '🔲',
        ],
        [
            'pattern' => '/\b(parallelism|tensor-parallel|pipeline-parallel|data-parallel|fsdp|zero|megatron|nccl)\b/i',
            'badge' => 'Distributed AI Simulator',
            'title' => 'Distributed AI Parallelism Simulator',
            'description' => 'Model TP/PP/DP communication overhead, bubble ratios, and multi-GPU scaling efficiency.',
            'button_text' => 'Launch Parallelism Tool →',
            'url' => '/parallelism',
            'icon' => '🌐',
        ],
        [
            'pattern' => '/\b(training|pre-training|gradient-accumulation|batch-size|chinchilla|rlhf)\b/i',
            'badge' => 'Training Compute Simulator',
            'title' => 'LLM Training Compute & Cluster Simulator',
            'description' => 'Estimate cluster FLOPs, GPU-hours, memory footprint, and MFU for large-scale LLM training.',
            'button_text' => 'Launch Training Simulator →',
            'url' => '/training',
            'icon' => '🏋️',
        ],
        [
            'pattern' => '/\b(warpage|cte-mismatch|underfill|substrate-bow|package-warpage)\b/i',
            'badge' => 'Packaging Mechanics',
            'title' => '2.5D / CoWoS Package Warpage Simulator',
            'description' => 'Model CTE mismatch, reflow curvature, and mechanical stress across silicon interposers and substrates.',
            'button_text' => 'Launch Warpage Simulator →',
            'url' => '/warpage',
            'icon' => '📏',
        ],
        [
            'pattern' => '/\b(photonic|silicon-photonics|co-packaged-optics|cpo|wdm|optical-interconnect)\b/i',
            'badge' => 'Optical Link Simulator',
            'title' => 'Silicon Photonics & CPO Link Budget Simulator',
            'description' => 'Calculate optical link margin, WDM aggregate bandwidth, laser power, and pJ/bit energy efficiency.',
            'button_text' => 'Launch Photonics Tool →',
            'url' => '/photonics',
            'icon' => '💡',
        ],
        [
            'pattern' => '/\b(serdes|pam4|nrz|eye-diagram|die-to-die|ucie|nvlink)\b/i',
            'badge' => 'High-Speed I/O Simulator',
            'title' => 'SerDes & Die-to-Die Link Simulator',
            'description' => 'Simulate PAM4/NRZ channel insertion loss, equalization, BER, and shoreline bandwidth density.',
            'button_text' => 'Launch SerDes Simulator →',
            'url' => '/serdes',
            'icon' => '📡',
        ],
        [
            'pattern' => '/\b(noc|network-on-chip|mesh-topology|router-arbitration|flit|wormhole)\b/i',
            'badge' => 'On-Chip Network',
            'title' => 'Network-on-Chip (NoC) Congestion Simulator',
            'description' => 'Model 2D mesh hop latency, bisection bandwidth, and virtual-channel congestion under traffic.',
            'button_text' => 'Launch NoC Simulator →',
            'url' => '/noc',
            'icon' => '🕸️',
        ],
        [
            'pattern' => '/\b(thermal|junction-temp|hotspot|tdp|heat-flux|tim|thermal-resistance)\b/i',
            'badge' => 'Thermal Physics',
            'title' => 'Chip Thermal & Junction Temperature Simulator',
            'description' => 'Simulate die hotspot temperature rise, TIM resistance, and cooling budget at high power density.',
            'button_text' => 'Launch Thermal Simulator →',
            'url' => '/thermal',
            'icon' => '🌡️',
        ],
        [
            'pattern' => '/\b(liquid-cooling|cold-plate|immersion-cooling|chiller|heat-exchanger|reynolds)\b/i',
            'badge' => 'Data Center Cooling',
            'title' => 'Direct-to-Chip Liquid Cooling Simulator',
            'description' => 'Model cold-plate thermal resistance, coolant flow rate, pressure drop, and rack heat rejection.',
            'button_text' => 'Launch Cooling Simulator →',
            'url' => '/cooling',
            'icon' => '❄️',
        ],
        [
            'pattern' => '/\b(pdn|ir-drop|power-delivery|decoupling|decap|vrm|backside-power|bspdn)\b/i',
            'badge' => 'Power Integrity',
            'title' => 'Power Delivery Network (PDN) & IR-Drop Simulator',
            'description' => 'Analyze transient di/dt droop, target impedance, decap sizing, and IR drop across metal grids.',
            'button_text' => 'Launch PDN Simulator →',
            'url' => '/pdn',
            'icon' => '🔋',
        ],
        [
            'pattern' => '/\b(electromigration|black-s-equation|blech|voiding|current-density)\b/i',
            'badge' => 'Reliability Physics',
            'title' => 'Electromigration & MTTF Simulator',
            'description' => 'Predict interconnect mean time to failure (MTTF) using Black\'s equation and current density limits.',
            'button_text' => 'Launch EM Simulator →',
            'url' => '/electromigration',
            'icon' => '⏳',
        ],
        [
            'pattern' => '/\b(clock-tree|clock-skew|jitter|pll|cts|h-tree)\b/i',
            'badge' => 'Timing & Clocking',
            'title' => 'Clock-Tree Skew, Jitter & Power Simulator',
            'description' => 'Model clock distribution skew, buffer insertion delay, jitter budget, and dynamic clock power.',
            'button_text' => 'Launch Clock-Tree Tool →',
            'url' => '/clocktree',
            'icon' => '⏱️',
        ],
        [
            'pattern' => '/\b(place-and-route|pnr|congestion|wirelength|routing|floorplan|sta)\b/i',
            'badge' => 'Physical Design',
            'title' => 'Place & Route Congestion Simulator',
            'description' => 'Explore cell utilization, Rent\'s rule wirelength scaling, and routing track congestion.',
            'button_text' => 'Launch P&R Simulator →',
            'url' => '/placeroute',
            'icon' => '🗺️',
        ],
        [
            'pattern' => '/\b(interconnect|rc-delay|elmore|beol|low-k|copper-resistivity)\b/i',
            'badge' => 'BEOL Physics',
            'title' => 'BEOL Interconnect RC Delay Simulator',
            'description' => 'Model wire resistance, parasitic capacitance, repeater insertion, and Elmore delay across nodes.',
            'button_text' => 'Launch Interconnect Tool →',
            'url' => '/interconnect',
            'icon' => '🔌',
        ],
        [
            'pattern' => '/\b(reliability|nbti|pbti|hci|tddb|aging|bathtub)\b/i',
            'badge' => 'Device Reliability',
            'title' => 'BTI, HCI & TDDB Reliability Simulator',
            'description' => 'Simulate transistor threshold-voltage drift, oxide breakdown lifetime, and voltage acceleration.',
            'button_text' => 'Launch Reliability Tool →',
            'url' => '/reliability',
            'icon' => '🛡️',
        ],
        [
            'pattern' => '/\b(dynamic-power|leakage|dvfs|clock-gating|dark-silicon|cv2f)\b/i',
            'badge' => 'Power Architecture',
            'title' => 'Chip Power & DVFS Scaling Simulator',
            'description' => 'Model dynamic CV²f vs subthreshold leakage power across voltage, frequency, and node scaling.',
            'button_text' => 'Launch Power Simulator →',
            'url' => '/power',
            'icon' => '⚡',
        ],
        [
            'pattern' => '/\b(cost|yield|die-per-wafer|wafer-pricing|mask-set|capex|opex|economics|fab-cost)\b/i',
            'badge' => 'Interactive Cost Engine',
            'title' => 'Wafer Yield & Die Cost Engine',
            'description' => 'Model defect density, die per wafer, and manufacturing cost curves across 3nm, 5nm, and 28nm nodes.',
            'button_text' => 'Launch Cost Engine →',
            'url' => '/yield',
            'icon' => '📊',
        ],
        [
            'pattern' => '/\b(asml|litho|euv|duv|opc|sraf|patterning|pellicle|scanner|reticle|high-na)\b/i',
            'badge' => 'Interactive Simulator',
            'title' => 'Computational Lithography & EUV Simulator',
            'description' => 'Simulate EUV exposure, optical proximity correction (OPC), and sub-20nm patterning resolution limits.',
            'button_text' => 'Launch Litho Simulator →',
            'url' => '/lithography',
            'icon' => '🔬',
        ],
        [
            'pattern' => '/\b(ald|cvd|deposition|pvd|sputter|sputtering|atomic-layer|pecvd|lpcvd|precursor|epitaxy|barrier)\b/i',
            'badge' => 'Deposition Kinetics',
            'title' => 'Thin Film Deposition & ALD Kinetics',
            'description' => 'Simulate atomic layer deposition (ALD) self-limiting kinetics, step coverage, and thin film uniformity.',
            'button_text' => 'Launch Deposition Tool →',
            'url' => '/deposition',
            'icon' => '🧪',
        ],
        [
            'pattern' => '/\b(nanosheet|gaafet|finfet|mosfet|transistor|gate-all-around|mbcfet)\b/i',
            'badge' => 'Next-Gen Device Demo',
            'title' => 'GAA Nanosheet & Transistor Simulator',
            'description' => 'Explore nanosheet ribbon release, gate-all-around electrostatics, and sub-2nm channel architectures.',
            'button_text' => 'Explore GAA Architecture →',
            'url' => '/gpu-demo/gaf.html',
            'icon' => '⚛️',
        ],
        [
            'pattern' => '/\b(etch|arde|harc|rie|drie|plasma|selectivity|aspect-ratio|phosphoric|wet-clean|sc-1|sc-2)\b/i',
            'badge' => 'Interactive Simulator',
            'title' => 'Plasma Etch & Trench Profile Simulator',
            'description' => 'Simulate ion angular distributions (IADF), aspect-ratio-dependent etching (ARDE), and trench profile evolution.',
            'button_text' => 'Launch Etch Simulator →',
            'url' => '/simulate',
            'icon' => '⚡',
        ],
        [
            'pattern' => '/\b(bonding|packaging|chiplet|hybrid-bonding|fusion-bonding|tsv|cowos|soic|microbump|copper-pillar|interposer|fan-out|wlcsp|bga)\b/i',
            'badge' => 'Heterogeneous Integration',
            'title' => 'Chiplet & 3D Packaging Suite',
            'description' => 'Calculate interconnect density, thermal dissipation, hybrid bonding pitch, and 3D stacking yield.',
            'button_text' => 'Launch Chiplet Suite →',
            'url' => '/chiplet',
            'icon' => '🧩',
        ],
        [
            'pattern' => '/\b(cmp|dishing|erosion|slurry|polishing|pad-conditioning|preston|topography)\b/i',
            'badge' => 'Interactive Modeler',
            'title' => 'CMP Planarization & Dishing Engine',
            'description' => 'Model oxide and copper dishing, pattern density variations, and planarization step profiles.',
            'button_text' => 'Launch CMP Tool →',
            'url' => '/cmp',
            'icon' => '🪞',
        ],
        [
            'pattern' => '/\b(diffusion|fick|carrier-transport|drift-diffusion|ambipolar)\b/i',
            'badge' => 'Carrier Transport Modeler',
            'title' => 'Carrier Transport & Transistor Engine',
            'description' => 'Model Fickian diffusion, carrier mobility, and concentration profiles across thermal cycles.',
            'button_text' => 'Launch Transistor Modeler →',
            'url' => '/transistor',
            'icon' => '⚛️',
        ],
        [
            'pattern' => '/\b(metrology|cd-sem|sem|tem|afm|ellipsometry|overlay|inspection)\b/i',
            'badge' => 'Metrology & Patterning',
            'title' => 'In-line Metrology & CD-SEM Suite',
            'description' => 'Explore critical dimension scanning electron microscopy (CD-SEM) measurement variance and overlay accuracy.',
            'button_text' => 'Launch Patterning & CD Suite →',
            'url' => '/lithography',
            'icon' => '🔍',
        ],
        [
            'pattern' => '/\b(sgd|llm|transformer|inference|attention)\b/i',
            'badge' => 'AI Compute Benchmark',
            'title' => 'AI Silicon & Inference Engine',
            'description' => 'Benchmark LLM inference memory bandwidth, attention latency, and KV-cache requirements on AI silicon.',
            'button_text' => 'Launch AI Engine →',
            'url' => '/infer',
            'icon' => '🧠',
        ],
    ];

    foreach ($rules as $rule) {
        if (preg_match($rule['pattern'], $text)) {
            unset($rule['pattern']);
            return $rule;
        }
    }

    return [
        'badge' => '32 Live Simulators',
        'title' => 'Explore 32 Interactive Semiconductor & AI Simulators',
        'description' => 'Simulate wafer fabs, device physics, advanced packaging, and AI compute architectures directly in your browser.',
        'button_text' => 'Browse All 32 Simulators →',
        'url' => '/simulators/',
        'icon' => '⚡'
    ];
}

/**
 * Generate meta description from a definition, with fallbacks.
 *
 * @param string $response The raw HTML response
 * @param string $termName The term's keywords value
 * @param int $maxLen Maximum description length (default 155)
 * @return string The meta description text
 */
function make_meta_description(string $response, string $termName, int $maxLen = 155): string {
    $plain = strip_to_text($response);

    // Fallback for empty or markup-only content
    if (empty($plain)) {
        return "$termName — Technical definition and engineering overview from the Chip Foundry Services glossary";
    }

    // Short definition padding
    if (mb_strlen($plain, 'UTF-8') < 50) {
        $plain .= ' — Technical definition and engineering overview from the Chip Foundry Services glossary';
    }

    return truncate_at_boundary($plain, $maxLen, true);
}

/**
 * Generate a short, tag-free preview snippet for the index/browse listing
 * cards. Unlike make_meta_description(), this never pads with boilerplate —
 * an empty result just means the card shows no preview text.
 *
 * @param string $response The raw response column value
 * @param int $maxLen Maximum snippet length (default 180)
 * @return string Clean plain text snippet
 */
function make_snippet(string $response, int $maxLen = 180): string {
    $plain = strip_to_text($response);
    if ($plain === '') {
        return '';
    }
    return truncate_at_boundary($plain, $maxLen, false);
}

/**
 * Render a KB response to safe HTML for the glossary term page's main
 * content area. Two authoring conventions exist in qa_responses.response:
 *
 * 1. A small batch of "pillar" entries are already hand-authored HTML
 *    (start with a block tag like <h3>/<p>) — these are passed through
 *    as-is (only literal backslash-newlines are restored).
 * 2. Everything else is Markdown — bold (**text**), "- " lists, pipe
 *    tables, fenced ```svg/```html/```flowchart diagram blocks, and plain
 *    paragraphs — mirroring the client-side mdToHtml() used on the
 *    interactive tool pages, so the same stored content renders
 *    consistently everywhere instead of dumping raw "**"/tag characters.
 *
 * Many Markdown entries also end with a template-appended navigation block
 * ("How does it connect to the next layer?") that is itself real HTML; that
 * is detected and passed through untouched rather than escaped.
 *
 * @param string $response The raw response column value
 * @return string Safe HTML ready to insert into the page
 */
/**
 * Render a ```flowchart JSON spec into a process diagram.
 *
 * The knowledge base stores most process flows as an ordered list of rows,
 * each one of:
 *   - "nodes":  a rank of side-by-side steps
 *   - "group":  a bracketed stage, optionally a repeating loop ("cycle"/"loop")
 *   - "arrow":  a connector between ranks
 * Each step carries a "title", an optional "sub" caption and an optional
 * "tone" (green / orange / blue / red / purple).
 *
 * Nothing parsed this dialect before, so the whole spec fell through to the
 * raw-code path and readers saw JSON on the definition page.
 *
 * @param string $code The fence body
 * @return string|null Diagram HTML, or null when the spec cannot be drawn
 */
/**
 * Render the older flowchart.js DSL dialect that some entries still use:
 * "id=>type: label" node lines plus an "a->b->c" chain line naming the order.
 *
 * The mobile app has always drawn this dialect; the glossary had no parser for
 * it, so terms like EUV lithography and photoresist dumped the raw
 * "st=>start: ..." pseudocode onto the page. Same markup as
 * render_flowchart_spec() so both dialects land on one set of styles.
 *
 * @param string $code The fence body
 * @return string|null Diagram HTML, or null when the DSL cannot be drawn
 */
function render_flowchart_dsl(string $code): ?string {
    $nodes = [];
    $chain = null;
    foreach (preg_split('/\r?\n/', $code) as $line) {
        if (preg_match('/^\s*([A-Za-z0-9_]+)\s*=>\s*(start|end|operation|condition|subroutine|inputoutput)\s*:\s*(.*)$/i', $line, $m)) {
            $nodes[$m[1]] = ['type' => strtolower($m[2]), 'label' => trim($m[3])];
        } elseif ($chain === null && strpos($line, '->') !== false) {
            $chain = $line;
        }
    }
    if ($chain === null || !$nodes) {
        return null;
    }

    $arrow = '<div class="flow-arrow" aria-hidden="true">'
           . '<svg viewBox="0 0 16 26" width="16" height="26" fill="none">'
           . '<path d="M8 1 V17" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>'
           . '<path d="M2.5 12.5 L8 19.5 L13.5 12.5" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/>'
           . '</svg></div>';

    $parts = [];
    foreach (explode('->', $chain) as $rawId) {
        // Drop the "(yes)" / "(no)" branch labels a condition edge can carry.
        $id = trim(preg_replace('/\(.*?\)/', '', $rawId));
        if (!isset($nodes[$id])) {
            continue;
        }
        $n = $nodes[$id];
        if ($parts) {
            $parts[] = $arrow;
        }
        $cls = match ($n['type']) {
            'start'     => ' flow-tone-blue',
            'end'       => ' flow-tone-green',
            'condition' => ' flow-tone-orange',
            default     => '',
        };
        // "Title: caption" splits into a heading and a subcaption.
        $bits  = explode(':', $n['label'], 2);
        $title = htmlspecialchars(trim($bits[0]), ENT_QUOTES, 'UTF-8');
        $sub   = isset($bits[1]) ? htmlspecialchars(trim($bits[1]), ENT_QUOTES, 'UTF-8') : '';
        $parts[] = '<div class="flow-row"><div class="flow-node' . $cls . '">'
                 . '<div class="flow-node-title">' . $title . '</div>'
                 . ($sub !== '' ? '<div class="flow-node-sub">' . $sub . '</div>' : '')
                 . '</div></div>';
    }

    return $parts ? '<figure class="kb-flowdiagram">' . implode('', $parts) . '</figure>' : null;
}

function render_flowchart_spec(string $code): ?string {
    $spec = json_decode(trim($code), true);
    if (!is_array($spec) || empty($spec['rows']) || !is_array($spec['rows'])) {
        return null;
    }

    $esc = fn($v) => htmlspecialchars(trim((string)$v), ENT_QUOTES, 'UTF-8');

    $toneClass = function ($tone): string {
        $t = strtolower(trim((string)$tone));
        return in_array($t, ['green', 'orange', 'blue', 'red', 'purple'], true)
            ? ' flow-tone-' . $t
            : '';
    };

    $nodeHtml = function (array $item) use ($esc, $toneClass): string {
        $title = $esc($item['title'] ?? '');
        if ($title === '') {
            return '';
        }
        $sub = isset($item['sub']) ? $esc($item['sub']) : '';
        return '<div class="flow-node' . $toneClass($item['tone'] ?? '') . '">'
             . '<div class="flow-node-title">' . $title . '</div>'
             . ($sub !== '' ? '<div class="flow-node-sub">' . $sub . '</div>' : '')
             . '</div>';
    };

    $nodeRow = function ($items) use ($nodeHtml): string {
        if (!is_array($items)) {
            return '';
        }
        $cells = '';
        $n = 0;
        foreach ($items as $item) {
            if (is_array($item)) {
                $cells .= $nodeHtml($item);
                $n++;
            }
        }
        if ($cells === '') {
            return '';
        }
        $rowClass = $n === 1 ? 'flow-row flow-row-solo' : 'flow-row';
        return '<div class="' . $rowClass . '">' . $cells . '</div>';
    };

    $arrow = '<div class="flow-arrow" aria-hidden="true">'
           . '<svg viewBox="0 0 16 26" width="16" height="26" fill="none">'
           . '<path d="M8 1 V17" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>'
           . '<path d="M2.5 12.5 L8 19.5 L13.5 12.5" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/>'
           . '</svg></div>';

    $parts = [];
    $lastColCount = 1;
    foreach ($spec['rows'] as $row) {
        if (!is_array($row)) {
            continue;
        }
        $type = strtolower(trim((string)($row['type'] ?? '')));

        if ($type === 'arrow') {
            $n = max(1, min(2, $lastColCount));
            if ($n <= 1) {
                $parts[] = $arrow;
            } else {
                $parts[] = '<div class="flow-row">' . str_repeat($arrow, $n) . '</div>';
            }
            continue;
        }

        if ($type === 'group') {
            $lastColCount = 1;
            $title = $esc($row['title'] ?? '');
            $note  = $esc($row['note'] ?? '');
            $head = '';
            if ($title !== '' || $note !== '') {
                $head = '<div class="flow-group-head">'
                      . ($title !== '' ? '<span class="flow-group-title">' . $title . '</span>' : '')
                      . ($note !== ''  ? '<span class="flow-group-note">' . $note . '</span>' : '')
                      . '</div>';
            }
            $loopLabel = '';
            if (!empty($row['loop'])) {
                $loopLabel = $esc($row['loop']);
            } elseif (!empty($row['cycle'])) {
                $loopLabel = '&#8635; repeat';
            }

            $items = is_array($row['items'] ?? null) ? array_values(array_filter($row['items'], 'is_array')) : [];
            $isCycle = (!empty($row['cycle']) || $loopLabel !== '') && count($items) >= 2;

            if ($isCycle) {
                $hArrowRight = '<span class="flow-cycle-arrow-h" aria-hidden="true"><svg viewBox="0 0 26 16" width="22" height="14" fill="none"><path d="M1 8 H21" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M14.5 2.5 L21 8 L14.5 13.5" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></span>';
                $hArrowLeft  = '<span class="flow-cycle-arrow-h" aria-hidden="true"><svg viewBox="0 0 26 16" width="22" height="14" fill="none"><path d="M25 8 H5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M11.5 2.5 L5 8 L11.5 13.5" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></span>';
                $vArrowDown  = '<span class="flow-cycle-arrow-v" aria-hidden="true"><svg viewBox="0 0 16 26" width="14" height="22" fill="none"><path d="M8 1 V17" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M2.5 12.5 L8 19.5 L13.5 12.5" stroke="currentColor" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg></span>';

                $chunks = array_chunk($items, 2);
                $rowsHtml = [];

                foreach ($chunks as $ri => $chunk) {
                    $reversed = ($ri % 2 === 1);
                    $display  = $reversed ? array_reverse($chunk) : $chunk;
                    $arrowDir = $reversed ? $hArrowLeft : $hArrowRight;

                    if ($ri > 0) {
                        $prevReversed  = (($ri - 1) % 2 === 1);
                        $continuingCol = $prevReversed ? 'left' : 'right';
                        $leftCell = '';
                        $rightCell = '';
                        if ($continuingCol === 'right') {
                            $rightCell = $vArrowDown;
                        } else {
                            $leftCell = $vArrowDown;
                        }
                        if ($ri === count($chunks) - 1 && $loopLabel !== '') {
                            $loopCell = '<span class="flow-cycle-loop">' . $loopLabel . '</span>';
                            if ($continuingCol === 'right') {
                                $leftCell = $loopCell;
                            } else {
                                $rightCell = $loopCell;
                            }
                        }
                        $rowsHtml[] = '<div class="flow-cycle-connector"><div class="fc-l">' . $leftCell . '</div><div class="fc-m"></div><div class="fc-r">' . $rightCell . '</div></div>';
                    }

                    if (count($display) === 2) {
                        $rowsHtml[] = '<div class="flow-cycle-row"><div class="fc-l">' . $nodeHtml($display[0]) . '</div><div class="fc-m">' . $arrowDir . '</div><div class="fc-r">' . $nodeHtml($display[1]) . '</div></div>';
                    } else {
                        $onlyItem = $display[0];
                        $col = $reversed ? 'right' : 'left';
                        $rowsHtml[] = $col === 'left'
                            ? '<div class="flow-cycle-row single"><div class="fc-l">' . $nodeHtml($onlyItem) . '</div><div class="fc-m"></div><div class="fc-r"></div></div>'
                            : '<div class="flow-cycle-row single"><div class="fc-l"></div><div class="fc-m"></div><div class="fc-r">' . $nodeHtml($onlyItem) . '</div></div>';
                    }
                }

                if (count($chunks) <= 1 && $loopLabel !== '') {
                    $rowsHtml[] = '<div class="flow-cycle-loop-standalone">' . $loopLabel . '</div>';
                }

                $inner = implode('', $rowsHtml);
                $parts[] = '<div class="flow-group flow-group-cycle">' . $head . $inner . '</div>';
                continue;
            }

            $inner = $nodeRow($row['items'] ?? null);
            if ($inner === '') {
                continue;
            }
            $loop = $loopLabel !== '' ? '<div class="flow-loop">' . $loopLabel . '</div>' : '';
            $parts[] = '<div class="flow-group">' . $head . $inner . $loop . '</div>';
            continue;
        }

        // "nodes", and any unlabelled row that still carries items
        $r = $nodeRow($row['items'] ?? null);
        if ($r !== '') {
            $parts[] = $r;
            $itemsCount = is_array($row['items'] ?? null) ? count(array_filter($row['items'], 'is_array')) : 1;
            $lastColCount = max(1, $itemsCount);
        }
    }

    // Only a bare arrow-only part (not a group/row that merely contains an
    // arrow nested inside it) counts as a "connector" part here.
    $isPureArrowPart = function (string $html): bool {
        return str_starts_with($html, '<div class="flow-arrow"')
            || str_starts_with($html, '<div class="flow-row"><div class="flow-arrow"');
    };

    // Auto-connect any two consecutive content blocks (nodes/groups) that
    // the author didn't separate with an explicit "arrow" row — e.g. a
    // sequence of plain "group" rows with nothing in between should still
    // read top-to-bottom as a connected flow.
    $connected = [];
    foreach ($parts as $i => $p) {
        if ($i > 0 && !$isPureArrowPart($parts[$i - 1]) && !$isPureArrowPart($p)) {
            $connected[] = $arrow;
        }
        $connected[] = $p;
    }
    $parts = $connected;

    // Never open or close on a dangling connector left behind by a skipped row.
    while ($parts && $isPureArrowPart($parts[0])) {
        array_shift($parts);
    }
    while ($parts && $isPureArrowPart($parts[count($parts) - 1])) {
        array_pop($parts);
    }
    if (!$parts) {
        return null;
    }

    return '<figure class="kb-flowdiagram">' . implode('', $parts) . '</figure>';
}

function md_to_html(string $response): string {
    if ($response === '') {
        return '';
    }

    // Convention 1: already-authored HTML (e.g. pillar/overview entries).
    // Only literal backslash-newlines need restoring; leave tags untouched.
    if (preg_match('/^\s*<(h[1-6]|p|div|ul|ol|table)[ >]/i', $response)) {
        $html = str_replace(["\\r\\n", "\\r", "\\n"], "\n", $response);
        return preg_replace('/\\\\t(?![a-zA-Z])/', '  ', $html);
    }

    // Convention 2: Markdown.
    $s = $response;

    // qa_responses stores newlines and tabs as LITERAL backslash sequences
    // ("\n" as two characters). Every rule below — the fenced-block patterns
    // immediately following, then the paragraph/list/table splitters — is
    // line-oriented, so none of them can match until these are restored. Doing
    // this AFTER the fence patterns ran is what leaked "```flowchart", the raw
    // flowchart JSON spec and a bare "```svg" marker onto the term page as
    // visible text.
    //
    // A run of two or more is a paragraph break and can never be LaTeX, so it
    // converts unconditionally; a lone one only converts when what follows is
    // not a letter, which keeps LaTeX commands (\nabla, \nu, \newline) intact.
    $s = preg_replace('/\\\\r\\\\n|\\\\r(?![a-zA-Z])/', "\n", $s);
    $s = preg_replace('/(?:\\\\n){2,}/', "\n\n", $s);
    $s = preg_replace('/\\\\n(?![a-zA-Z])/', "\n", $s);
    $s = preg_replace('/\\\\t(?![a-zA-Z])/', '  ', $s);
    // Repair DB entries where an old import stripped backslashes from \n\n and |\n|
    $s = preg_replace('/([.!?…)"\'\]|]|\*\*|__)nn(?=\s*(?:\*\*|#{1,6}\s|\||[-*]\s|\d+\.\s|```|<svg|[A-Z]))/u', "$1\n\n", $s);
    $s = preg_replace('/(```|<\/svg>)nn(?=\s*(?:\*\*|#{1,6}\s|\||[-*]\s|\d+\.\s|[A-Z]))/iu', "$1\n\n", $s);
    $s = preg_replace('/\|n(?=\|)/', "|\n", $s);

    // Hold aside authored HTML/diagram blocks so they render as real markup
    // rather than escaped tag text. Uses \x01 (not \x00) as the sentinel
    // wrapper because PHP's trim() strips null bytes by default and would
    // silently eat a \x00-based marker further down.
    $raw = [];
    $RSENT = "\x01R";

    // The template-appended "next layer" nav block some entries end with.
    $s = preg_replace_callback('/<h3>How does it connect to the next layer\?<\/h3>\s*<p>[\s\S]*?<\/p>/i', function ($m) use (&$raw, $RSENT) {
        $i = count($raw);
        $raw[] = ['html' => $m[0], 'wrap' => false];
        return "\n\n" . $RSENT . $i . "\x01\n\n";
    }, $s);

    // Flowchart diagram specs — rendered into a real process diagram by
    // render_flowchart_spec(). A spec that cannot be drawn is dropped rather
    // than dumped as a code block: a reader of a definition page wants a
    // diagram or nothing, and raw JSON full of "type"/"tone" keys is neither.
    $s = preg_replace_callback('/```flowchart[ \t]*\n([\s\S]*?)```/i', function ($m) use (&$raw, $RSENT) {
        // Two authoring dialects live behind this fence: the JSON "rows" spec
        // (the common one) and older flowchart.js "a=>op: label" text.
        $diagram = render_flowchart_spec($m[1]) ?? render_flowchart_dsl($m[1]);
        if ($diagram === null) {
            return "\n\n";
        }
        $i = count($raw);
        $raw[] = ['html' => $diagram, 'wrap' => false];
        return "\n\n" . $RSENT . $i . "\x01\n\n";
    }, $s);

    // Fenced ```svg / ```html diagram blocks — authored diagrams, pass through.
    $s = preg_replace_callback('/```(?:svg|html)[ \t]*\n([\s\S]*?)```/i', function ($m) use (&$raw, $RSENT) {
        $i = count($raw);
        $raw[] = ['html' => trim($m[1]), 'wrap' => true];
        return "\n\n" . $RSENT . $i . "\x01\n\n";
    }, $s);

    // Bare <svg>…</svg> blocks.
    $s = preg_replace_callback('/<svg[\s\S]*?<\/svg>/i', function ($m) use (&$raw, $RSENT) {
        $i = count($raw);
        $raw[] = ['html' => $m[0], 'wrap' => true];
        return "\n\n" . $RSENT . $i . "\x01\n\n";
    }, $s);

    // Any other fenced code block (```python, ```js, unlabeled, etc.) —
    // render as an escaped <pre><code> block so code content (which often
    // contains "**" as an exponentiation/multiplication operator) is never
    // mistaken for Markdown bold by the inline rules below.
    $s = preg_replace_callback('/```[a-zA-Z0-9_+-]*[ \t]*\n([\s\S]*?)```/', function ($m) use (&$raw, $RSENT) {
        $i = count($raw);
        $raw[] = ['html' => '<pre><code>' . htmlspecialchars(trim($m[1]), ENT_QUOTES, 'UTF-8') . '</code></pre>', 'wrap' => false];
        return "\n\n" . $RSENT . $i . "\x01\n\n";
    }, $s);

    // Safety net for a fence the knowledge base left unterminated (an entry
    // truncated mid-diagram). None of the paired patterns above can match it,
    // so the bare "```svg" marker would otherwise survive into the prose.
    $s = preg_replace('/```[a-zA-Z0-9_+-]*[ \t]*\n?/', '', $s);

    // Hold aside math spans FIRST so LaTeX commands (\text, \times, \to, \right, \rho, etc.)
    // are never corrupted by newline/tab unescaping or markdown inline rules.
    $math = [];
    $SENT = "\x01M";
    // Block math ($$...$$, \[...\])
    $s = preg_replace_callback('/\$\$([\s\S]+?)\$\$|\\\\\[([\s\S]+?)\\\\\]/', function ($m) use (&$math, $SENT) {
        $i = count($math);
        $math[] = ['code' => $m[0], 'block' => true];
        return "\n\n" . $SENT . $i . "\x01\n\n";
    }, $s);

    // Inline math (\(...\), $...$)
    $s = preg_replace_callback('/\\\\\(([\s\S]+?)\\\\\)|(?<!\$)\$(?!\$)([^$\n\r]+?)(?<!\$)\$(?!\$)/', function ($m) use (&$math, $SENT) {
        if (isset($m[2]) && preg_match('/^\s*\d+([.,]\d+)?\s*(k|m|b|million|billion|trillion)?\s*$/i', $m[2])) {
            return $m[0];
        }
        $i = count($math);
        $math[] = ['code' => $m[0], 'block' => false];
        return $SENT . $i . "\x01";
    }, $s);

    // (Newlines and tabs were already restored at the top of Convention 2,
    // before the fenced-block patterns needed them.)

    // Escape remaining HTML special chars so any stray literal tags/entities
    // in the authored text render as visible text instead of being parsed
    // as markup (e.g. inline JSX/HTML code examples in unrelated entries).
    $s = str_replace(['&', '<', '>'], ['&amp;', '&lt;', '&gt;'], $s);

    // Inline Markdown formatter: protect `code` spans first, then links, bold, italic.
    $inline = function (string $t): string {
        $codes = [];
        $t = preg_replace_callback('/`([^`\n]+)`/', function ($m) use (&$codes) {
            $i = count($codes);
            $codes[] = '<code>' . $m[1] . '</code>';
            return "\x01C{$i}\x01";
        }, $t);
        $t = preg_replace_callback('/\[([^\]]+)\]\(((?:https?:\/\/|\/|#)[^)\s]+)\)/', function ($m) {
            $url = htmlspecialchars(str_replace('&amp;', '&', $m[2]), ENT_QUOTES, 'UTF-8');
            $ext = preg_match('/^https?:\/\//i', $m[2]) ? ' target="_blank" rel="noopener noreferrer"' : '';
            return '<a href="' . $url . '"' . $ext . '>' . $m[1] . '</a>';
        }, $t);
        $t = preg_replace('/\*\*\*([^*\n]+?)\*\*\*/', '<strong><em>$1</em></strong>', $t);
        $t = preg_replace('/\*\*([\s\S]+?)\*\*/', '<strong>$1</strong>', $t);
        $t = preg_replace('/__([^_\n]+?)__/', '<strong>$1</strong>', $t);
        $t = str_replace('**', '', $t);
        $t = preg_replace('/(^|[\s(\[\{\x{2014}-])\*([^\s*](?:[^*\n]*?[^\s*])?)\*(?=$|[\s.,;:!?\)\]\}\'"])/u', '$1<em>$2</em>', $t);
        if (!empty($codes)) {
            $t = preg_replace_callback('/\x01C(\d+)\x01/', fn($m) => $codes[(int)$m[1]], $t);
        }
        return $t;
    };

    $isTableRow = static function (string $line): bool {
        $tr = trim($line);
        return strpos($tr, '|') !== false && ($tr[0] === '|' || substr_count($tr, '|') >= 2);
    };
    $isTableSep = static function (string $line): bool {
        $tr = trim($line);
        return strpos($tr, '-') !== false && (bool)preg_match('/^\|?[\s:|-]+\|?$/', $tr);
    };
    $cellsOf = static function (string $line) use ($inline): array {
        $line = preg_replace('/\|\|+/', '|', trim($line));
        $line = preg_replace('/^\||\|$/', '', $line);
        return array_map(fn($c) => $inline(trim($c)), explode('|', $line));
    };

    // Line-by-line block parser so headings, rules, lists, quotes, and tables
    // never leak literal Markdown even when separated by a single newline.
    $allLines = explode("\n", $s);
    $nLines = count($allLines);
    $out = [];
    $para = [];
    $listTag = null;

    $flushPara = static function () use (&$para, &$out, $inline): void {
        if (!empty($para)) {
            $pText = str_replace('||', ' ', implode('<br>', $para));
            $out[] = '<p>' . $inline($pText) . '</p>';
            $para = [];
        }
    };
    $closeList = static function () use (&$listTag, &$out): void {
        if ($listTag !== null) {
            $out[] = "</{$listTag}>";
            $listTag = null;
        }
    };

    for ($li = 0; $li < $nLines; $li++) {
        $rawLine = $allLines[$li];
        $tr = trim($rawLine);

        if ($tr === '') {
            $flushPara();
            $closeList();
            continue;
        }

        // Lone raw HTML/diagram sentinel or display math sentinel
        if (preg_match('/^\x01[RM]\d+\x01$/', $tr)) {
            $flushPara();
            $closeList();
            $out[] = $tr;
            continue;
        }

        // Thematic break: ---, ***, ___
        if (preg_match('/^(?:-{3,}|\*{3,}|_{3,})$/', preg_replace('/\s+/', '', $tr))) {
            $flushPara();
            $closeList();
            $out[] = '<hr>';
            continue;
        }

        // ATX-style heading (#..###### -> h2..h5)
        if (preg_match('/^(#{1,6})[ \t]+(.+?)[ \t]*#*$/', $tr, $hm)) {
            $flushPara();
            $closeList();
            $level = min(5, max(2, strlen($hm[1]) + 1));
            $out[] = "<h{$level}>" . $inline(trim($hm[2])) . "</h{$level}>";
            continue;
        }

        // Pipe table: header row + "---|---" separator + body rows
        if ($isTableRow($tr) && $li + 1 < $nLines && $isTableSep($allLines[$li + 1])) {
            $flushPara();
            $closeList();
            $headCells = array_filter($cellsOf($tr), fn($c) => $c !== '');
            $head = implode('', array_map(fn($c) => "<th>{$c}</th>", $headCells));
            $li += 2;
            $rows = '';
            while ($li < $nLines && trim($allLines[$li]) !== '' && $isTableRow($allLines[$li])) {
                $rowCells = array_filter($cellsOf($allLines[$li]), fn($c) => $c !== '');
                $rows .= '<tr>' . implode('', array_map(fn($c) => "<td>{$c}</td>", $rowCells)) . '</tr>';
                $li++;
            }
            $li--;
            $out[] = "<table><thead><tr>{$head}</tr></thead><tbody>{$rows}</tbody></table>";
            continue;
        }

        // Blockquote (&gt; ...)
        if (preg_match('/^&gt;\s?(.*)$/', $tr, $bqm)) {
            $flushPara();
            $closeList();
            $bqLines = [$bqm[1]];
            while ($li + 1 < $nLines && preg_match('/^&gt;\s?(.*)$/', trim($allLines[$li + 1]), $nbq)) {
                $bqLines[] = $nbq[1];
                $li++;
            }
            $out[] = '<blockquote><p>' . $inline(implode('<br>', $bqLines)) . '</p></blockquote>';
            continue;
        }

        // Unordered list (-, *, +, •)
        if (preg_match('/^\s*(?:[-*+•])\s+(.+)$/u', $rawLine, $ulm)) {
            $flushPara();
            if ($listTag !== 'ul') {
                $closeList();
                $out[] = '<ul>';
                $listTag = 'ul';
            }
            $out[] = '<li>' . $inline(trim($ulm[1])) . '</li>';
            continue;
        }

        // Ordered list (1. or 1))
        if (preg_match('/^\s*\d+[.)]\s+(.+)$/', $rawLine, $olm)) {
            $flushPara();
            if ($listTag !== 'ol') {
                $closeList();
                $out[] = '<ol>';
                $listTag = 'ol';
            }
            $out[] = '<li>' . $inline(trim($olm[1])) . '</li>';
            continue;
        }

        $closeList();
        $para[] = $tr;
    }
    $flushPara();
    $closeList();

    $html = implode('', $out);

    // Restore math spans in KaTeX-ready containers
    $html = preg_replace_callback('/\x01M(\d+)\x01/', function ($m) use ($math) {
        $entry = $math[(int)$m[1]];
        $code = $entry['code'];
        // Repair known automated-LaTeX-conversion artifacts (e.g., FinFET -> F \in \mathrm{FET})
        $code = preg_replace('/F\s*\\\\in\s*\\\\mathrm\{FET\}/', '\\\\mathrm{FinFET}', $code);
        $code = preg_replace('/(?<![a-zA-Z\\\\])silon(?=[_\s}])/', '\\\\epsilon', $code);
        $escaped = htmlspecialchars($code, ENT_QUOTES, 'UTF-8');
        return $entry['block']
            ? '<div class="math-block" data-math-block="true">' . $escaped . '</div>'
            : '<span class="math-inline" data-math-inline="true">' . $escaped . '</span>';
    }, $html);

    // Unwrap any <p> tags enclosing math-block divs
    $html = preg_replace('/<p>\s*(<div class="math-block"[\s\S]*?<\/div>)\s*<\/p>/', '$1', $html);

    // Restore authored HTML/diagrams (unwrap the stray <p> the block
    // splitter puts around a lone sentinel so it isn't nested inside <p>).
    // Diagram blocks get a <figure> wrapper; already-valid HTML (e.g. the
    // "next layer" nav block) is inserted directly.
    $restore = function ($m) use ($raw) {
        $entry = $raw[(int)$m[1]];
        return $entry['wrap'] ? '<figure class="kb-figure">' . $entry['html'] . '</figure>' : $entry['html'];
    };
    $html = preg_replace_callback('/<p>\s*\x01R(\d+)\x01\s*<\/p>/', $restore, $html);
    $html = preg_replace_callback('/\x01R(\d+)\x01/', $restore, $html);

    // Strip any residual stray double pipes outside code blocks
    $html = preg_replace('/\|\|+/', ' ', $html);

    return $html;
}

/**
 * Generate DefinedTerm JSON-LD for a term page.
 *
 * @param array $row DB row with keywords, response
 * @param string $slug The term's slug
 * @return string JSON-encoded LD+JSON string
 */
function emit_defined_term_jsonld(array $row, string $slug): string {
    $plainText = strip_to_text($row['response']);
    $desc = mb_substr($plainText, 0, 160, 'UTF-8');
    // Use first keyword if comma-separated
    $name = trim(explode(',', $row['keywords'])[0]);

    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'DefinedTerm',
        'name' => $name,
        'description' => $desc,
        'url' => "https://www.chipfoundryservices.com/glossary.php?term={$slug}",
        'inDefinedTermSet' => [
            '@type' => 'DefinedTermSet',
            'name' => 'Chip Foundry Services Technical Glossary',
            'url' => 'https://www.chipfoundryservices.com/glossary.php'
        ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT);
}

/**
 * Generate BreadcrumbList JSON-LD for a term page.
 * Last item omits 'item' property per Google structured data guidelines.
 *
 * @param string $termName Display name of the term
 * @param string|null $slug The term's slug (null for index page)
 * @return string JSON-encoded LD+JSON string
 */
function emit_breadcrumb_jsonld(string $termName, ?string $slug = null): string {
    $items = [
        [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => 'Chip Foundry Services',
            'item' => 'https://www.chipfoundryservices.com/'
        ],
        [
            '@type' => 'ListItem',
            'position' => 2,
            'name' => 'Glossary',
            'item' => 'https://www.chipfoundryservices.com/glossary.php'
        ]
    ];

    if ($slug !== null) {
        // Term page: 3rd item with no 'item' property (current page)
        $items[] = [
            '@type' => 'ListItem',
            'position' => 3,
            'name' => $termName
        ];
    }

    return json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $items
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT);
}
