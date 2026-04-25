<?php
include 'db.php';
$id = $_GET['id'] ?? 0;
$stmt = $connect->prepare("SELECT * FROM products WHERE id=:id");
$stmt->execute([':id'=>$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if(!$product) die("Không tìm thấy sản phẩm!");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sửa sản phẩm</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50">
<form id="editProductForm" data-id="<?=$id?>" class="space-y-4 max-w-md mx-auto bg-white p-6 rounded shadow mt-10">
  <h1 class="text-2xl font-bold mb-4 text-center">Sửa sản phẩm</h1>
  <input type="text" name="name" value="<?=htmlspecialchars($product['name'])?>" class="w-full border px-3 py-2 rounded" required>
  <textarea name="description" class="w-full border px-3 py-2 rounded"><?=htmlspecialchars($product['description'])?></textarea>
  <input type="number" name="price" value="<?=htmlspecialchars($product['price'])?>" class="w-full border px-3 py-2 rounded" required>
  <input type="text" name="image" value="<?=htmlspecialchars($product['image'])?>" class="w-full border px-3 py-2 rounded">
  <div class="flex justify-between mt-4">
    <a href="index.php" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Quay lại</a>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Cập nhật</button>
  </div>
</form>
<script src="script.js"></script>
</body>
</html>
