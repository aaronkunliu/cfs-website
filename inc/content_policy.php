<?php
declare(strict_types=1);

/**
 * Shared content-focus policy helpers for sitemaps, glossary, and markdown topics.
 * Excludes non-core, conversational, and off-topic pages from search indexing and sitemaps.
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
    'thanks' => true,
    'thank-you' => true,
    'bye' => true,
];

/**
 * Return true if a /topics/{slug} page is outside semiconductor/AI chip focus.
 */
function cfs_is_offtopic_topic_slug(string $slug): bool {
    $norm = strtolower(trim($slug));
    return isset(CFS_OFFTOPIC_TOPIC_SLUGS[$norm]);
}

/**
 * Return true if a glossary term slug is conversational noise or off-topic.
 */
function cfs_is_offtopic_glossary_slug(string $slug): bool {
    $norm = strtolower(trim($slug));
    if ($norm === '') {
        return true;
    }
    if (isset(CFS_CONVERSATIONAL_GLOSSARY_SLUGS[$norm]) || isset(CFS_OFFTOPIC_TOPIC_SLUGS[$norm])) {
        return true;
    }
    if (preg_match('/^(?:windows-|macos-|clinical-|radiology-|medical-report-|fashion-|song-lyrics-|bitcoin-utxo|excel(?:-|$)|clinical$)/', $norm)) {
        return true;
    }
    return false;
}
