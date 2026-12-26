<?php
declare(strict_types=1);

/**
 * Shared content-focus & quality policy helpers for sitemaps, glossary, and markdown topics.
 * Excludes non-core, conversational, off-topic, keyword-stuffed, and low-prose pages
 * from search indexing, sitemaps, and ad serving.
 */

const CFS_OFFTOPIC_TOPIC_SLUGS = [
    'amazon-q' => true,
    'anime-generation' => true,
    'avatar-generation' => true,
    'brdf-estimation-bidirectional-reflectance-distribution-function' => true,
    'character-design' => true,
    'clinical-note-generation' => true,
    'clinical-text-de-identification' => true,
    'digital-twin-for-robotics' => true,
    'emoji-generation' => true,
    'fashion-design' => true,
    'github-actions' => true,
    'icon-generation' => true,
    'instruction-following-for-robots' => true,
    'interior-design' => true,
    'level-design' => true,
    'logo-generation' => true,
    'manipulation-planning' => true,
    'medical-report-generation' => true,
    'mesh-generation-from-images' => true,
    'neon' => true,
    'novel-view-synthesis' => true,
    'object-affordances' => true,
    'planetscale' => true,
    'poetry-generation' => true,
    'prodigy' => true,
    'product-design' => true,
    'radiology-report-generation' => true,
    'relighting' => true,
    'scene-understanding' => true,
    'semantic-slam' => true,
    'slam-with-learning-simultaneous-localization-and-mapping' => true,
    'song-lyrics-generation' => true,
    'stripe' => true,
    'structure-from-motion-sfm' => true,
    'style-based-generation' => true,
    'task-and-motion-planning-tamp' => true,
    'texture-synthesis' => true,
    'treatment-recommendation' => true,
    'visual-navigation' => true,
    'volumetric-rendering' => true,
    'weaviate' => true,
];

const CFS_CONVERSATIONAL_GLOSSARY_SLUGS = [
    'hi' => true,
    'hello' => true,
    'hey' => true,
    'default' => true,
    'welcome' => true,
    'help' => true,
    'need-help' => true,
    'thanks' => true,
    'thank-you' => true,
    'bye' => true,
];

const CFS_OFFTOPIC_EXACT_GLOSSARY_SLUGS = [
    'abstract-algebra' => true,
    'umc' => true,
    'address-a' => true,
    'address-b' => true,
    'address-c' => true,
    'address-d' => true,
    'address-e' => true,
    'address-f' => true,
    'address-g' => true,
    'address-h' => true,
    'address-i' => true,
    'address-j' => true,
    'address-k' => true,
    'address-l' => true,
    'address-m' => true,
    'address-n' => true,
    'address-o' => true,
    'address-p' => true,
    'address-q' => true,
    'address-r' => true,
    'address-s' => true,
    'address-t' => true,
    'address-u' => true,
    'calculus' => true,
    'calculus-and-pdes' => true,
    'real-analysis' => true,
    'complex-analysis' => true,
    'differential-geometry' => true,
    'map-of-math' => true,
    'classical-mechanics' => true,
    'relativistic-mechanics' => true,
    'lagrangian-mechanics' => true,
    'hamiltonian-mechanics' => true,
    'bayesian-statistics' => true,
    'inference-statistics' => true,
    'multivariate-statistics' => true,
    'nonparametric-statistics' => true,
    'probability-distributions' => true,
    'probability-stats' => true,
    'statistics-basics' => true,
    'experimental-design' => true,
    'mutation-testing' => true,
    'quantum-chromodynamics-quark-gluon-plasma-running-coupling-asymptotic-freedom-lattice-qcd' => true,
    // off-focus for a semiconductor/AI-infrastructure site (added 2026-12-20)
    'fourier-analysis' => true,
    'linear-algebra' => true,
    'hilbert-space' => true,
    'measure-theory' => true,
    'markov-chains' => true,
    'graph-theory' => true,
    'numerical-analysis' => true,
    'ordinary-differential-equations' => true,
    'stochastic-processes' => true,
    'statistics-mechanics' => true,
    'electromagnetism' => true,
    'quantum-mechanics' => true,
    'quantum-hamiltonian' => true,
    'quantum-liouville-von-neumann-density-matrix' => true,
    'quantum-electrodynamics-cavity-qed-jaynes-cummings-dressed-states-purcell-effect' => true,
    'quantum-electrodynamics-lamb-shift-radiative-corrections-self-energy-vacuum-polarization' => true,
    'quantum-hall-effect-edge-channels-landauer-buttiker-resistance-quantization-landau-levels' => true,
    'quantum-dots-charge-sensing-radio-frequency-set-rf-reflectometry-dispersive-readout' => true,
    'nonlinear-optics-second-harmonic-generation-shg-susceptibility-pockels-kerr-phase-matching' => true,
    'photonic-crystal-waveguides-slow-light-dispersion-band-gap-structural-dispersion' => true,
    'photonic-topological-insulators-floquet-topological-insulator-chiral-edge-states-ssh-model' => true,
    'valleytronics-transition-metal-dichalcogenides-tmdc-berry-curvature-valley-hall-effect' => true,
    'bcs-superconductivity-eliashberg-theory-gap-equation-phonon-mediated-pairing-energy-gap' => true,
    'magneto-optical-kerr-effect-moke-faraday-rotation-ellipsometry' => true,
    'spin-orbit-torque-switching-sot-mtj-heavy-metal-ferromagnet-macrospin-llgs-numerical-solver' => true,
    'spintronics-spin-orbit-torque-magnetic-domain-wall-llgs-dmi-skyrmion-racetrack' => true,
    'neuromorphic-spintronics-magnetic-tunnel-junction-memristor-stt-sot-synaptic-weight' => true,
    'multi-armed-bandits-contextual-bandits-sequential-decision-making-under-uncertainty' => true,
    'sequence-to-sequence-models-in-nlp-encoder-decoder-architectures-and-attention' => true,
    'k-means-clustering-unsupervised-learning' => true,
    'hidden-markov-models-viterbi-baum-welch-sequential-inference' => true,
    'causal-inference-causal-discovery-from-association-to-causation' => true,
    'differential-privacy-in-machine-learning-formal-guarantees-for-data-driven-models' => true,
    'federated-learning-distributed-training-privacy-and-communication-efficiency' => true,
    'speech-recognition-audio-representation-learning' => true,
    'neural-radiance-fields-novel-view-synthesis' => true,
    'object-detection-semantic-segmentation' => true,
    'offline-reinforcement-learning-imitation-learning' => true,
    'multi-agent-reinforcement-learning-game-theoretic-learning' => true,
    'world-models-model-based-reinforcement-learning' => true,
    'ensemble-learning-boosting-combining-weak-learners-into-strong-predictors' => true,
    'dimensionality-reduction-manifold-learning' => true,
    'equivariant-neural-networks-geometric-deep-learning' => true,
    'self-supervised-learning-contrastive-methods-learning-from-unlabeled-data' => true,
    'automl-hyperparameter-optimization-bayesian-search' => true,
    'weight-initialization-strategies-101256' => true,
    'lstm-and-recurrent-neural-networks-capturing-sequential-dependencies' => true,
    'model-merging-task-arithmetic-combining-fine-tuned-models-without-retraining' => true,
    'model-editing-knowledge-editing-in-large-language-models' => true,
];

/**
 * Return true if a /topics/{slug} page is outside semiconductor/AI chip focus.
 */
function cfs_is_offtopic_topic_slug(string $slug): bool {
    $norm = strtolower(trim($slug));
    return isset(CFS_OFFTOPIC_TOPIC_SLUGS[$norm]);
}

/**
 * Return true if a /topics/{slug} page is thin (<400 words) or a numeric-suffix duplicate.
 */
function cfs_is_low_value_topic(string $slug, string $mdContent, string $topicsDir): bool {
    $norm = strtolower(trim($slug));
    if (cfs_is_offtopic_topic_slug($norm)) {
        return true;
    }
    if ($norm === 'mixed-precision-training-13372') {
        return true;
    }
    // Exclude numeric-suffix duplicate if clean base markdown exists (e.g. metrology-2320 vs metrology)
    if (preg_match('/^(.+)-(\d{3,6})$/', $norm, $m)) {
        if (file_exists(rtrim($topicsDir, '/') . '/' . $m[1] . '.md')) {
            return true;
        }
    }
    $plain = preg_replace('/```.*?```/s', ' ', $mdContent);
    $plain = preg_replace('/\s+/', ' ', trim(strip_tags((string)$plain)));
    if ($plain === '' || str_word_count($plain) < 400) {
        return true;
    }
    return false;
}

/**
 * Return true if a glossary term slug is conversational noise or off-topic
 * (biology, zoology, botany, medicine, finance, Ubuntu setup tutorials, pure math).
 */
function cfs_is_offtopic_glossary_slug(string $slug): bool {
    $norm = strtolower(trim($slug));
    if ($norm === '') {
        return true;
    }
    if (isset(CFS_CONVERSATIONAL_GLOSSARY_SLUGS[$norm])
        || isset(CFS_OFFTOPIC_TOPIC_SLUGS[$norm])
        || isset(CFS_OFFTOPIC_EXACT_GLOSSARY_SLUGS[$norm])) {
        return true;
    }
    if (preg_match(
        '/^(?:windows-|macos-|ubuntu-|clinical-|radiology-|medical-report-|fashion-|song-lyrics-|bitcoin-utxo|excel(?:-|$)|clinical$|'
        . 'ornithology-|herpetology-|mammalogy-|entomology-|parasitology-|paleontology-|marine-biology-|plant-biology-|plant-physiology-|'
        . 'ethology-|biogeography-|comparative-physiology-|molecular-biology-|molecular-genetics-|neurobiology-|biochemistry-|'
        . 'developmental-biology-|microbiology-|cell-biology-|evolution-natural-selection|human-anatomy-|population-genetics-|'
        . 'pathology-|immunolog|biotechnology-|behavioral-neuroscience-|medicinal-chemistry-|microbial-ecology-|bioinformatics-|'
        . 'systems-biology-|data-science-epidemiology-|structural-biology-|synthetic-biology-|ecosystem-ecology-|'
        . 'mathematical-finance-|inorganic-chemistry-|abstract-algebra-|taylor-series-multivariable-calculus)/',
        $norm
    )) {
        return true;
    }
    return false;
}

/**
 * Return true if a glossary slug is excessively long / keyword-stuffed (>95 chars).
 */
function cfs_is_keyword_stuffed_glossary_slug(string $slug): bool {
    return strlen(trim($slug)) > 95;
}

/**
 * Count readable prose words in a glossary response after stripping SVGs and fenced code blocks.
 */
function cfs_glossary_prose_words(string $response): int {
    $s = $response;
    while (($p1 = strpos($s, '```')) !== false) {
        $p2 = strpos($s, '```', $p1 + 3);
        if ($p2 === false) { $s = substr($s, 0, $p1); break; }
        $s = substr($s, 0, $p1) . ' ' . substr($s, $p2 + 3);
    }
    while (($p1 = stripos($s, '<svg')) !== false) {
        $p2 = stripos($s, '</svg>', $p1);
        if ($p2 === false) { $s = substr($s, 0, $p1); break; }
        $s = substr($s, 0, $p1) . ' ' . substr($s, $p2 + 6);
    }
    // Strip only well-formed tags: strip_tags() treats a bare '<' in math/comparisons (e.g. "<5 nm") as a tag start
    // and swallows large spans of real prose, producing false "thin" counts.
    $s = preg_replace('#</?[a-zA-Z][a-zA-Z0-9]*(\\s[^<>]*)?/?>#', ' ', $s);
    $s = trim($s);
    if ($s === '') return 0;
    return preg_match_all("/[A-Za-z]+(?:['\\x{2019}-][A-Za-z]+)*/u", $s);
}

/**
 * Unified quality gate used by BOTH glossary.php and glossary-sitemap.php.
 */
function cfs_is_low_value_glossary_row(string $slug, string $response): bool {
    if (cfs_is_offtopic_glossary_slug($slug)) {
        return true;
    }
    if (cfs_is_keyword_stuffed_glossary_slug($slug)) {
        return true;
    }
    if (mb_strlen(trim($response), 'UTF-8') < 25000) {
        return true;
    }
    if (cfs_glossary_prose_words($response) < 500) {
        return true;
    }
    return false;
}
