<?php
require_once '../config.php';
header('Content-Type: application/json');
$year = isset($_GET['year']) ? (int)$_GET['year'] : 0;
if ($year <= 0) { echo json_encode([]); exit; }
$stmt = $pdo->prepare("
  SELECT b.block_id, b.block_name, b.capacity
  FROM blocks b
  JOIN year_levels y ON b.year_id = y.year_id
  WHERE y.year_level = ?
");
$stmt->execute([$year]);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
