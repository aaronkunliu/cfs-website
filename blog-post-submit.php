<?php
require __DIR__ . '/db_app_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /write-blog.php');
    exit;
}

$honeypot = trim((string)($_POST['website'] ?? ''));
$title    = trim((string)($_POST['title'] ?? ''));
$category = trim((string)($_POST['category'] ?? 'Chip Design & Architecture'));
$author   = trim((string)($_POST['author'] ?? ''));
$excerpt  = trim((string)($_POST['excerpt'] ?? ''));
$body     = trim((string)($_POST['body'] ?? ''));

if ($honeypot !== '') {
    header('Location: /write-blog.php?err=spam');
    exit;
}

if ($title === '' || $author === '' || $excerpt === '' || $body === '') {
    header('Location: /write-blog.php?err=fields');
    exit;
}

if (mb_strlen($body) < 200) {
    header('Location: /write-blog.php?err=short');
    exit;
}

$allowedCategories = [
    'Chip Design & Architecture',
    'Fab & Process',
    'Industry & Supply Chain',
    'Packaging & Interconnects',
    'AI & Compute',
    'Memory & Storage',
];
if (!in_array($category, $allowedCategories, true)) {
    $category = 'Chip Design & Architecture';
}

$title   = mb_substr($title, 0, 150);
$author  = mb_substr($author, 0, 100);
$excerpt = mb_substr($excerpt, 0, 280);
$body    = mb_substr($body, 0, 20000);

// Build a URL-safe slug from the title; strip anything that isn't alphanumeric or a hyphen.
$base = strtolower(trim($title));
$base = preg_replace('/[^a-z0-9]+/', '-', $base);
$base = trim($base, '-');
if ($base === '') {
    $base = 'post';
}
$base = mb_substr($base, 0, 160);

$dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', APP_DB_HOST, APP_DB_NAME);
$pdo = new PDO($dsn, APP_DB_USER, APP_DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// Ensure slug uniqueness by appending a numeric suffix if the base slug is already taken.
$slug = $base;
$suffix = 1;
$check = $pdo->prepare('SELECT 1 FROM blog_posts WHERE slug = ?');
while (true) {
    $check->execute([$slug]);
    if (!$check->fetch()) {
        break;
    }
    $suffix++;
    $slug = $base . '-' . $suffix;
    if ($suffix > 500) {
        header('Location: /write-blog.php?err=slug');
        exit;
    }
}

$stmt = $pdo->prepare('INSERT INTO blog_posts (slug, title, category, author_name, excerpt, body, approved) VALUES (?, ?, ?, ?, ?, ?, 0)');
$stmt->execute([$slug, $title, $category, $author, $excerpt, $body]);

header('Location: /write-blog.php?submitted=1');
exit;
