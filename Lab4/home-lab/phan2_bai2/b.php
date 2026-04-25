<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Thêm sản phẩm</title>
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-50">
<form id="addProductForm" class="space-y-4 max-w-md mx-auto bg-white p-6 rounded shadow mt-10">
  <h1 class="text-2xl font-bold mb-4 text-center">Thêm sản phẩm</h1>
  <input type="text" name="name" placeholder="Tên sản phẩm" class="w-full border px-3 py-2 rounded" required>
  <textarea name="description" placeholder="Mô tả sản phẩm" class="w-full border px-3 py-2 rounded"></textarea>
  <input type="number" name="price" placeholder="Giá" class="w-full border px-3 py-2 rounded" required>
  <input type="text" name="image" placeholder="URL ảnh" class="w-full border px-3 py-2 rounded">
  <div class="flex justify-between mt-4">
    <a href="index.php" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Quay lại</a>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Thêm</button>
  </div>
</form>
<script src="script.js"></script>
</body>
</html>
