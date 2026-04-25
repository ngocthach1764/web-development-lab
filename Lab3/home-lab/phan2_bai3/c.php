<?php
include 'db.php';
$id = $_GET['id'] ?? 0;

// Lấy dữ liệu hiện tại
$stmt = $connect->prepare("SELECT * FROM products WHERE id = :id");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) {
  die("Không tìm thấy sản phẩm!");
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = trim($_POST['name']);
  $description = trim($_POST['description']);
  $price = $_POST['price'];
  $image = trim($_POST['image']);

  // Kiểm tra dữ liệu
  if (strlen($name) < 5 || strlen($name) > 40) {
    $errors[] = "Tên phải từ 5–40 ký tự.";
  }
  if (strlen($description) > 5000) {
    $errors[] = "Mô tả tối đa 5000 ký tự.";
  }
  if (!is_numeric($price)) {
    $errors[] = "Giá phải là số.";
  }
  if (strlen($image) > 255) {
    $errors[] = "Đường dẫn ảnh tối đa 255 ký tự.";
  }

  // Cập nhật dữ liệu
  if (empty($errors)) {
    $stmt = $connect->prepare("UPDATE products 
      SET name = :n, description = :d, price = :p, image = :i 
      WHERE id = :id");
    $stmt->execute([
      ':n' => $name,
      ':d' => $description,
      ':p' => $price,
      ':i' => $image,
      ':id' => $id
    ]);
    header("Location: index.php");
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My home</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-50 flex justify-center items-center min-h-screen">
  <div class="bg-white max-w-5xl mx-auto border p-6">
    <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-6 text-center">
      Sửa sản phẩm
    </h1>

    <!-- Hiển thị lỗi -->
    <?php if (!empty($errors)): ?>
      <div class="mb-4 bg-red-50 border border-red-200 text-red-600 p-3 rounded-lg">
        <ul class="list-disc pl-5 space-y-1">
          <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <!-- Form chỉnh sửa sản phẩm -->
    <form method="post" class="space-y-4">
      <div>
        <label class="block font-medium text-gray-700 mb-1">Tên sản phẩm</label>
        <input
          type="text"
          name="name"
          value="<?= htmlspecialchars($product['name']) ?>"
          required
          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block font-medium text-gray-700 mb-1">Mô tả</label>
        <textarea
          name="description"
          rows="4"
          class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none"><?= htmlspecialchars($product['description']) ?></textarea>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block font-medium text-gray-700 mb-1">Giá (VND)</label>
          <input
            type="number"
            name="price"
            value="<?= htmlspecialchars($product['price']) ?>"
            required
            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
          <label class="block font-medium text-gray-700 mb-1">Ảnh (URL)</label>
          <input
            type="text"
            name="image"
            value="<?= htmlspecialchars($product['image']) ?>"
            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
      </div>

      <!-- Nút hành động -->
      <div class="flex justify-between items-center mt-6">
        <a href="index.php"
          class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg px-4 py-2">
          Quay lại
        </a>

        <button
          type="submit"
          class="bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg px-4 py-2">
          Cập nhật
        </button>
      </div>
    </form>
  </div>
</body>

</html>