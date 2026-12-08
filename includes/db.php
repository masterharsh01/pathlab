<?php
session_start();
$pdo = new PDO('mysql:host=localhost;dbname=pathology;charset=utf8mb4', 'root', '', [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
function auth() { if (empty($_SESSION['uid'])) { header('Location: index.php'); exit; } }
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES); }
function money($n) { return '₹' . number_format((float)$n, 2); }
function flash($m = null) { if ($m) { $_SESSION['flash'] = $m; return; } $x = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']); return $x; }
