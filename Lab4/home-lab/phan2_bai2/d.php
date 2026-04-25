<?php
header("Content-Type: application/json");
include 'db.php';

$id = $_GET['id'] ?? 0;

if(!$id) { echo json_encode(['success'=>false,'message'=>'ID không hợp lệ']); exit; }

try {
    $stmt = $connect->prepare("DELETE FROM products WHERE id=:id");
    $stmt->execute([':id'=>$id]);
    echo json_encode(['success'=>true]);
} catch(Exception $e) {
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
