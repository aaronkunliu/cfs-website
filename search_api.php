<?php
set_time_limit(5); ini_set("max_execution_time","5");
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if (empty($q)) {
    echo json_encode(['error' => 'No search query provided']);
    exit;
}

try {
    require_once __DIR__ . '/db_app_config.php';
    $pdo = new PDO(
        "mysql:host=" . APP_DB_HOST . ";dbname=" . APP_DB_NAME . ";charset=utf8mb4",
        APP_DB_USER,
        APP_DB_PASS
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $q_norm = strtolower(trim(preg_replace('/[?!.,;:;\r\n\t]/', ' ', $q)));
    $q_norm = preg_replace('/\s+/', ' ', $q_norm);
    $q_norm = html_entity_decode($q_norm, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $canonicalExactIds = [
        'diffusion model' => 188,
        'variational autoencoders vae' => 112881,
        'graph neural network' => 706,
        'band structure calculation' => 5311,
        'carbon nanotube transistor' => 11080,
        'overlapping process window' => 4934,
        'explain backside power delivery network bspdn powervia' => 112993,
        'explain backside power delivery network bspdn / powervia' => 112993,
    // Homepage Chips Sequence Canonical Resolutions
    // AI Stack Core
    'artificial intelligence' => 100098,
    'machine intelligence' => 100098,
    'machine learning' => 5638,
    'deep learning' => 4505,
    'neural networks' => 37,
    'neural network' => 37,
    'transformer architecture' => 37,
    'transformer architectures' => 37,
    'mathematics science' => 10686,
    'mathematics' => 10686,
    'mathematical modeling' => 10686,
    'statistics science' => 3132,
    // Solid-State Memory Hardware & Advanced Packaging
    'physical solid-state memory' => 10794,
    'solid-state memory' => 10794,
    'solid state memory' => 10794,
    'memory hardware' => 10794,
    'monolithic 3d dram' => 11193,
    '3d dram' => 11193,
    '3d dynamic random-access memory' => 11193,
    '3d stacked dram' => 11193,
    'cxl 3.0 memory pools' => 112995,
    'cxl 3.0 memory pool' => 112995,
    'cxl 3 0 memory pools' => 112995,
    'cxl 3 0 memory pool' => 112995,
    'cxl 3.0' => 112995,
    'cxl 3 0' => 112995,
    'processing-in-memory' => 2881,
    'processing in memory' => 2881,
    'processing-in-memory (pim)' => 2881,
    'processing in memory (pim)' => 2881,
    'processing in memory pim' => 2881,
    'pim' => 2881,
    '2.5d & 3d packaging' => 248,
    '2.5d and 3d packaging' => 248,
    '2 5d & 3d packaging' => 248,
    '2 5d and 3d packaging' => 248,
    '3d packaging' => 1714,
    'chiplet architecture' => 248,
    'chiplet architectures' => 248,
    'chiplets' => 248,
    'chiplet' => 248,
    'cowos & emib' => 112994,
    'cowos and emib' => 112994,
    '3d nand flash' => 112996,
    '3d nand' => 112996,
    'chip simulation' => 100189,
    'chip simulations' => 100189,
    'ai chip design' => 100188,
    'ai chip designs' => 100188,
    'chip architecture' => 100190,
    'chip architectures' => 100190,
    'transformer chips' => 13329,
    'transformer chip' => 13329,
    'large language model' => 100170,
    'large language models' => 100170,
    'ai agents' => 112989,
    'ai agent' => 112989,
    'agent platform' => 112989,
    'agent platforms' => 112989,
    'plasma etch process' => 12300,
    'plasma etch processes' => 12300,
        'finfet vs gaafet' => 112990,
        'high-na euv' => 2987,
        'high na euv' => 2987,
        'high-na euv (0 55 na)' => 2987,
        'high na euv (0 55 na)' => 2987,
        'cowos & 3d packaging' => 112994,
        'cowos and 3d packaging' => 112994,
        'cowos 3d packaging' => 112994,
        'cowos' => 112994,
        'cowos packaging' => 112994,
        'explain cowos info and 3d hybrid bonding packaging' => 112994,
        'explain cowos, info, and 3d hybrid bonding packaging' => 112994,
        'backside power bspdn' => 112993,
        'backside power delivery network' => 112993,
        'backside power delivery' => 112993,
        'backside power' => 112993,
        'bspdn' => 112993,
        'explain backside power delivery network (bspdn / powervia)' => 112993,
        'hbm4 vs hbm3e' => 112991,
        'hbm4 vs hbm3' => 112991,
        'hbm4' => 112991,
        '400-layer 3d nand' => 112996,
        '400 layer 3d nand' => 112996,
        'nand flash memory' => 112996,
        '3d nand flash 400-layer cua' => 112996,
        'cxl memory pooling' => 112995,
        'how does cxl 3.0 memory pooling solve the ai memory wall?' => 112995,
        'how does cxl 3 0 memory pooling solve the ai memory wall' => 112995,
        'lpddr6 & kv cache' => 112992,
        'lpddr6 and kv cache' => 112992,
        'compare lpddr6, gddr7, and kv cache bandwidth requirements' => 112992,
        'compare lpddr6 gddr7 and kv cache bandwidth requirements' => 112992,
        // Equipment Engineering & Fab Modules (Task #48 Batch 1)
        'chemical vapor deposition' => 11198,
        'chemical vapor depositions' => 11198,
        'cvd' => 2215,
        'physical vapor deposition' => 1727,
        'physical vapor depositions' => 1727,
        'pvd' => 1727,
        'magnetron sputtering' => 2254,
        'sputtering' => 2251,
        'chemical mechanical planarization' => 2267,
        'chemical mechanical planarizations' => 2267,
        'chemical mechanical polishing' => 2267,
        'chemical mechanical polishings' => 2267,
        'cmp' => 2267,
        'lithography' => 1708,
        'lithographies' => 1708,
        '193i immersion' => 2144,
        'immersion lithography' => 2144,
        'arf immersion' => 2144,
        'euv' => 2140,
        'euv lithography' => 2140,
        'extreme ultraviolet lithography' => 2140,
        'ion implantation' => 4106,
        'ion implantations' => 4106,
        'rapid thermal annealing' => 2302,
        'rapid thermal anneal' => 2302,
        'rta' => 2302,
        'atomic layer deposition' => 12886,
        'atomic layer depositions' => 12886,
        'ald' => 12886,
        // Metrology & Inspection + ALE (Task #48 Batch 2)
        'cd-sem' => 102156,
        'cd sem' => 105431,
        'cdsem' => 102156,
        'critical dimension sem' => 102156,
        'scanning electron microscopy' => 2353,
        'scanning electron microscopies' => 2353,
        'transmission electron microscopy' => 104003,
        'transmission electron microscopies' => 104003,
        'tem' => 13192,
        'ellipsometry' => 2324,
        'ellipsometries' => 2324,
        'spectroscopic ellipsometry' => 2324,
        'scatterometry' => 2327,
        'optical critical dimension' => 2327,
        'ocd' => 2327,
        'atomic layer etching' => 11077,
        'atomic layer etchings' => 11077,
        'atomic layer etch' => 11077,
        'ale' => 11077,
        'overlay metrology' => 11015,
        'defect inspection' => 2340,
        'defect inspections' => 2340,
        // BEOL, Advanced Etch, Resistivity Scaling (Task #49 Batch 2B)
        'electromigration' => 2481,
        'electromigrations' => 2481,
        'em' => 2481,
        'blech length' => 8214,
        'blech lengths' => 8214,
        'blech effect' => 8214,
        'blech threshold' => 8214,
        "black's equation" => 3500,
        'blacks equation' => 3500,
        'black equation' => 3500,
        'resistivity scaling' => 13499,
        'resistivity size effect' => 13499,
        'resistivity size effects' => 13499,
        'fuchs-sondheimer' => 13499,
        'fuchs sondheimer' => 13499,
        'mayadas-shatzkes' => 13499,
        'mayadas shatzkes' => 13499,
        'dual damascene' => 4070,
        'dual-damascene' => 4070,
        'copper interconnect' => 4070,
        'copper interconnects' => 4070,
        'drie' => 100778,
        'deep reactive ion etching' => 100778,
        'deep reactive ion etch' => 100778,
        'bosch process' => 2207,
        'bosch etch' => 2207,
        'inductively coupled plasma' => 100486,
        'icp' => 100486,
        'icp etch' => 100486,
        'broadband plasma inspection' => 112997,
        'broadband plasma' => 112997,
        'bbp' => 112997,
        'bbp inspection' => 112997,
        // 3D Packaging, Heterogeneous Integration & BSPDN (Task #50 Batch 3)
        'bs-pdn' => 13081,
        'buried power rail' => 13081,
        'buried power rails' => 13081,
        'bpr' => 13081,
        'power delivery network' => 13081,
        'power delivery networks' => 13081,
        'pdn' => 13081,
        'ir drop' => 13081,
        'ir-drop' => 13081,
        'backside contact' => 7015,
        'backside contacts' => 7015,
        'back-to-front contact' => 7015,
        'nano-tsv' => 113001,
        'nano tsv' => 113001,
        'nanotsv' => 113001,
        'nano-tsvs' => 113001,
        'cowos-s' => 2442,
        'cowos-l' => 2442,
        'cowos-r' => 2442,
        'interposer' => 2442,
        'interposers' => 2442,
        'silicon interposer' => 2442,
        'organic interposer' => 2442,
        'emib' => 115567,
        'bridge interposer' => 2442,
        'tsv density' => 112999,
        'through silicon via density' => 112999,
        'keep-out zone' => 112999,
        'koz' => 112999,
        'warpage' => 5851,
        'cte mismatch' => 5851,
        'coefficient of thermal expansion mismatch' => 5851,
        'hybrid bonding' => 12412,
        'hybrid bond' => 12412,
        'direct bond interconnect' => 12412,
        'dbi' => 12412,
        'cu-cu bonding' => 5737,
        'cu cu bonding' => 5737,
        'copper to copper bonding' => 5737,
        'copper-to-copper bonding' => 5737,
        'direct bonding' => 5737,
        'sicn' => 112998,
        'silicon carbonitride' => 112998,
        'dielectric bonding' => 112998,
        'heterogeneous integration' => 100750,
        'hbm' => 13091,
        'hbm3e' => 13091,
        'high bandwidth memory' => 13091,
        'high-bandwidth memory' => 13091,
        'memory interface' => 13091,
        '2048-bit interface' => 13091,
        'base logic die' => 113000,
        'micro-bump' => 13412,
        'microbump' => 13412,
        'micro bump' => 13412,
        'advanced packaging' => 13412,
    // Angstrom-era glossary: chip-article-style rewrites, exact-match canonicalization
    // (prevents keywords-LIKE fallback from hijacking these to unrelated legacy rows)
    'asml-exe-5200' => 115524,
    'asml exe 5200' => 115524,
    'asml exe 5200b' => 115524,
    'what is asml exe 5200b' => 115524,
    'euv-double-patterning' => 115525,
    'euv double patterning' => 115525,
    'what is euv double patterning' => 115525,
    'lpddr5x' => 115526,
    'what is lpddr5x' => 115526,
    'lpddr5x definition' => 115526,
    '4f2-dram' => 115527,
    '4f2 dram' => 115527,
    'what is 4f2 dram' => 115527,
    '4f² dram' => 115527,
    'cmos-bonded-array' => 115528,
    'cmos bonded array' => 115528,
    'cmos bonded to array' => 115528,
    'what is cmos bonded array' => 115528,
    'soic' => 115529,
    'tsmc soic' => 115529,
    'what is tsmc soic' => 115529,
    'advanced-packaging-bottleneck' => 115530,
    'advanced packaging bottleneck' => 115530,
    'what is advanced packaging bottleneck' => 115530,
    'nvidia-a100' => 115531,
    'nvidia a100' => 115531,
    'what is nvidia a100' => 115531,
    'nvidia-rubin' => 115532,
    'nvidia rubin' => 115532,
    'what is nvidia rubin' => 115532,
    'ai-superchip' => 115533,
    'ai superchip' => 115533,
    'what is ai superchip' => 115533,
    'grace-hopper' => 115534,
    'grace hopper' => 115534,
    'nvidia grace hopper' => 115534,
    'what is grace hopper' => 115534,
    'aws-trainium' => 115535,
    'aws trainium' => 115535,
    'what is aws trainium' => 115535,
    'google-trillium' => 115536,
    'google trillium' => 115536,
    'what is google trillium' => 115536,
    'microsoft-maia' => 115537,
    'microsoft maia' => 115537,
    'what is microsoft maia' => 115537,
    'meta-mtia' => 115538,
    'meta mtia' => 115538,
    'what is meta mtia' => 115538,
    'ai-pc' => 115539,
    'ai pc' => 115539,
    'what is ai pc' => 115539,
    '800v-power-architecture' => 115540,
    '800v data-center power architecture' => 115540,
    'what is 800v data-center power architecture' => 115540,
    'gallium-oxide' => 115541,
    'gallium oxide' => 115541,
    'what is gallium oxide' => 115541,
    'european-chips-act' => 115542,
    'european chips act' => 115542,
    'what is european chips act' => 115542,
    'smic-7nm' => 115543,
    'smic 7nm' => 115543,
    'what is smic 7nm' => 115543,
    'huawei-kirin-9000s' => 115544,
    'huawei kirin 9000s' => 115544,
    'what is huawei kirin 9000s' => 115544,
    'chip-shortage-2021' => 115545,
    '2021 chip shortage' => 115545,
    'what is 2021 chip shortage' => 115545,
    'tsmc-arizona' => 115546,
    'tsmc arizona' => 115546,
    'what is tsmc arizona' => 115546,
    'rapidus' => 115547,
    'what is rapidus' => 115547,
    'rapidus definition' => 115547,
    'japan-chip-revival' => 115548,
    'japan chip revival' => 115548,
    'what is japan chip revival' => 115548,
    'india-semiconductor-mission' => 115549,
    'india semiconductor mission' => 115549,
    'what is india semiconductor mission' => 115549,
    'intel-foundry' => 115551,
    // Angstrom-era glossary: future-of-the-transistor / beyond-CMOS / CFET family,
    // canonicalized to match api.php's live resolution (exact-match wins over the
    // keywords-LIKE fallback landing on unrelated legacy rows 7851 / 13079 / 11778)
    'future-of-the-transistor' => 7850,
    'future of the transistor' => 7850,
    'what is future of the transistor' => 7850,
    'beyond cmos' => 7850,
    'what is beyond cmos' => 7850,
    'beyond-cmos' => 7850,
    'future transistor' => 7850,
    'future transistors' => 7850,
    'future of transistors' => 7850,
    'post cmos' => 7850,
    'post-cmos' => 7850,
    'cfet' => 7850,
    'complementary fet' => 7850,
    'what is cfet' => 7850,
    'angstrom era transistors' => 7850,
    'intel foundry' => 115551,
    'what is intel foundry' => 115551,
    ];
    if (isset($canonicalExactIds[$q_norm])) {
        $stmtC = $pdo->prepare("SELECT id, keywords, response FROM qa_responses WHERE id = ? LIMIT 1");
        $stmtC->execute([$canonicalExactIds[$q_norm]]);
        $resC = $stmtC->fetch(PDO::FETCH_ASSOC);
        if ($resC) {
            echo json_encode([
                'success' => true,
                'response' => $resC['response'],
                'keywords' => $resC['keywords'],
                'id' => $resC['id']
            ]);
            exit;
        }
    }

    // Prefer an exact, comma-delimited keyword match over a bare substring match
    // (e.g. a query for "soic" should match the keyword "soic", not "SoIC" buried
    // inside "Foveros SoIC hybrid bonding" on an unrelated row). Among multiple
    // exact matches, prefer the highest id as the more recently curated entry.
    $termStart = $q . ',%';
    $termMid1  = '%, ' . $q . ',%';
    $termMid2  = '%,' . $q . ',%';
    $termEnd1  = '%, ' . $q;
    $termEnd2  = '%,' . $q;

    $stmt = $pdo->prepare("
    SELECT id, keywords FROM qa_responses
    WHERE keywords = :exact
       OR keywords LIKE :start
       OR keywords LIKE :mid1
       OR keywords LIKE :mid2
       OR keywords LIKE :end1
       OR keywords LIKE :end2
    ORDER BY id DESC
    LIMIT 1
    ");
    $stmt->execute([
        ':exact' => $q,
        ':start' => $termStart,
        ':mid1'  => $termMid1,
        ':mid2'  => $termMid2,
        ':end1'  => $termEnd1,
        ':end2'  => $termEnd2,
    ]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$result) {
        // Fall back to the original loose substring match for queries that
        // don't exactly match a standalone keyword.
        $searchTerm = '%' . $q . '%';
        $stmt2 = $pdo->prepare("
        SELECT id, keywords FROM qa_responses WHERE keywords LIKE :search ORDER BY id DESC LIMIT 1
        ");
        $stmt2->execute([':search' => $searchTerm]);
        $result = $stmt2->fetch(PDO::FETCH_ASSOC);
    }
    if ($result) { $rr=$pdo->prepare('SELECT response FROM qa_responses WHERE id = ? LIMIT 1'); $rr->execute([$result['id']]); $result['response']=($rr->fetch(PDO::FETCH_ASSOC)['response'] ?? ''); }
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'response' => $result['response'],
            'keywords' => $result['keywords'],
            'id' => $result['id']
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'response' => 'No results found for "' . htmlspecialchars($q) . '"'
        ]);
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
