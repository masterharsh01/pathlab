<?php require '../includes/db.php'; if (empty($_SESSION['uid'])) { http_response_code(403); exit; }
$q = '%' . ($_GET['q'] ?? '') . '%';
$s = $pdo->prepare('SELECT patient_id,name,gender,dob,phone FROM patient WHERE name LIKE ? OR phone LIKE ? ORDER BY name LIMIT 20');
$s->execute([$q, $q]); header('Content-Type: application/json'); echo json_encode($s->fetchAll());
