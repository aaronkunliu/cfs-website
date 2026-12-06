<?php
declare(strict_types=1);
[$script, $engine, $configPath, $id] = $argv;
require $configPath;
$dsn = $engine === 'mysql'
    ? sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', APP_DB_HOST, APP_DB_NAME)
    : sprintf('pgsql:host=%s;dbname=%s', APP_DB_HOST, APP_DB_NAME);
$pdo = new PDO($dsn, APP_DB_USER, APP_DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$row = $pdo->query("SELECT id, slug, keywords, response FROM qa_responses WHERE id = {$id}")->fetch();
if (!$row) { fwrite(STDERR, "NOT FOUND\n"); exit(1); }
fwrite(STDERR, sprintf("id=%s slug=%s keywords_len=%d response_len=%d\n", $row['id'], $row['slug'], strlen((string)$row['keywords']), strlen((string)$row['response'])));
echo $row['response'];
