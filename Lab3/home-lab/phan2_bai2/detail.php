<?php
  include 'db.php';

  if (!isset($_GET['id'])) {
    die("Thiếu ID sản phẩm.");
  }

  $id = intval($_GET['id']);
  $sql = "SELECT * FROM products WHERE id = $id";
  $result = mysqli_query($connect, $sql);

  if (mysqli_num_rows($result) == 0) {
    die("Sản phẩm không tồn tại.");
  }
  $product = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($product['name']); ?></title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="max-w-[1200px] mx-auto p-8 text-sm">
  <header class="flex flex-col md:flex-row gap-[10px] p-4 justify-center items-center border-2">
    <div class="w-full md:w-[160px]">
      <h1 class="text-xl">ZZZ Shop</h1>
    </div>
    <div class="w-full md:flex-1 flex flex-wrap gap-2">
      <a href="#" class="text-blue-700 underline">Categories</a>
      <span>|</span>
      <a href="#" class="text-blue-700 underline">Contact us</a>
      <span>|</span>
      <a href="#" class="text-blue-700 underline">Follow us</a>
    </div>
    <form action="" method="get" class="w-full flex flex-wrap md:w-auto md:ml-auto">
      <input type="text" name="search" placeholder="Enter..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" class="border rounded p-1 pl-2">
      <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded ml-2">Search</button>
    </form>
  </header>

  <main class="flex flex-col justify-center md:flex-row border-2">
    <div class="flex flex-col w-full md:w-[160px]">
      <div class="border text-center">
        <h2 class="text-sm my-1">Category</h2>
      </div>
      <div class="px-4 py-1 border">
        <ul class="flex flex-col gap-2 list-none">
          <li>Item 1...</li>
          <li>Item 2...</li>
          <li>Item 3...</li>
          <li>Item 4...</li>
          <li>Item 5...</li>
        </ul>
      </div>
      <div class="border text-center">
        <h2 class="text-sm my-1">Top Products</h2>
      </div>
      <div class="px-4 py-1 border">
        <ul class="flex flex-col gap-2 list-none">
          <li>Item 1...</li>
          <li>Item 2...</li>
          <li>Item 3...</li>
          <li>Item 4...</li>
          <li>Item 5...</li>
        </ul>
      </div>
      <div class="border w-full h-[200px] md:h-auto">
      </div>
    </div>

    <div class="flex-1 border p-4">
      <a href="list.php" class="text-blue-700 underline">&larr; Quay lại danh sách</a>
      <div class="mt-6 flex flex-col md:flex-row items-center gap-8 border rounded-lg shadow-md p-6 bg-white">
        <div class="w-full md:w-1/2 flex justify-center">
          <img src="<?php echo htmlspecialchars($product['image']); ?>"
            alt="<?php echo htmlspecialchars($product['name']); ?>"
            class="w-[300px] h-[300px] object-cover rounded-lg shadow">
        </div>
        <div class="w-full md:w-1/2 flex flex-col gap-3 text-center md:text-left">
          <h1 class="text-2xl font-bold"><?php echo htmlspecialchars($product['name']); ?></h1>
          <p class="text-red-500 font-bold text-xl">
            <?php echo number_format($product['price'], 0, ",", "."); ?> VNĐ
          </p>
          <p class="leading-relaxed text-gray-700 border-t pt-3">
            <?php echo nl2br(htmlspecialchars($product['description'])); ?>
          </p>
          <button class="bg-green-600 text-white rounded py-2 px-6 mt-4 hover:bg-green-700 w-fit self-center md:self-start">
            Mua ngay
          </button>
        </div>
      </div>
    </div>

    <div class="border w-full flex md:flex-col md:w-[160px]">
      <div class="w-[60%] h-[150px] md:w-full md:h-[600px] border flex justify-center items-center ">
        <p>160 x 600</p>
      </div>
      <div class="w-[40%] h-[150px] md:w-full md:h-[100px] border">
      </div>
    </div>
  </main>

  <footer class="border-2 text-center py-4 leading-[1.5]">
    <div>ZZZ Shop</div>
    <div>
      <a href="#" class="text-blue-700 underline">Home</a> |
      <a href="#" class="text-black">List</a> |
      <a href="#" class="text-blue-700 underline">Contact us</a>
    </div>
  </footer>
</body>

</html>