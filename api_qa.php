<?php
header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");

$keyword = trim($_GET["keyword"] ?? "");
if ($keyword === "") {
    echo json_encode(["error" => "Missing keyword parameter"], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit;
}

require_once "/opt/bitnami/nginx/html/db_app_config.php";

try {
    $pdo = new PDO("mysql:host=" . APP_DB_HOST . ";dbname=" . APP_DB_NAME . ";charset=utf8mb4", APP_DB_USER, APP_DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    $stmt = $pdo->prepare("SELECT book_number, keyword, book_title, section, canonical_url, summary FROM qa_responses WHERE LOWER(keyword) = LOWER(?) AND book_number IS NOT NULL ORDER BY id DESC LIMIT 1");
    $stmt->execute([$keyword]);
    $row = $stmt->fetch();
    
    if (!$row) {
        $stmt = $pdo->prepare("SELECT book_number, keyword, book_title, section, canonical_url, summary FROM qa_responses WHERE (keyword LIKE ? OR keywords LIKE ?) AND book_number IS NOT NULL ORDER BY id DESC LIMIT 1");
        $stmt->execute(["%$keyword%", "%$keyword%"]);
        $row = $stmt->fetch();
    }
    
    if ($row) {
        $row["book_number"] = (int)$row["book_number"];
        echo json_encode($row, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    } else {
        echo json_encode([
            "error" => "No QA entry found for keyword",
            "keyword" => $keyword
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => $e->getMessage()], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
}
