<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if (!isset($_SESSION['cfs_csrf'])) {
    $_SESSION['cfs_csrf'] = bin2hex(random_bytes(32));
}
echo json_encode(['csrf_token' => $_SESSION['cfs_csrf']]);
