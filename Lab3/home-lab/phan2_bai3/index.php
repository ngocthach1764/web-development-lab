<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Shop</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-50">
  <div class="bg-white min-h-screen max-w-5xl mx-auto p-6">
    <h1 class="text-3xl font-bold tracking-tight mb-4">Danh sách sản phẩm</h1>
    <a href="b.php" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Thêm sản phẩm mới </a>
    <?php include 'a.php'; ?>
  </div>

  <script>
    document.getElementById("search").addEventListener("submit", function() {
      const url = new URL(window.location.href);
      url.searchParams.delete("page");
      windown.history.replaceState({}, '', url);
    });
  </script>
</body>

</html>