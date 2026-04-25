<?php
include 'db.php';
$id = $_GET['id'] ?? 0;

if ($id) {
    $stmt = $connect->prepare("DELETE FROM products WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

header("Location: a.php");
exit;
?>
