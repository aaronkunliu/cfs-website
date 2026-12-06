<?php
require __DIR__ . '/db_app_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /blog.php');
    exit;
}

$slug = isset($_POST['slug']) ? preg_replace('/[^a-z0-9\-]/', '', (string)$_POST['slug']) : '';
$name = trim((string)($_POST['name'] ?? ''));
$comment = trim((string)($_POST['comment'] ?? ''));
$honeypot = trim((string)($_POST['website'] ?? ''));

$redirect = $slug !== '' ? '/blog/' . $slug . '.php#comments' : '/blog.php';

if ($honeypot !== '' || $slug === '' || $name === '' || $comment === '') {
    header('Location: ' . $redirect);
    exit;
}

$name = mb_substr($name, 0, 100);
$comment = mb_substr($comment, 0, 3000);

$dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', APP_DB_HOST, APP_DB_NAME);
$pdo = new PDO($dsn, APP_DB_USER, APP_DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$stmt = $pdo->prepare('INSERT INTO blog_comments (slug, name, comment, approved) VALUES (?, ?, ?, 0)');
$stmt->execute([$slug, $name, $comment]);

$submittedRedirect = $slug !== '' ? '/blog/' . $slug . '.php?comment_submitted=1#comments' : '/blog.php';
header('Location: ' . $submittedRedirect);
exit;
