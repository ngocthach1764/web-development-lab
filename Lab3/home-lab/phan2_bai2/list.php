<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="vn">

<head>
  <title>My Shope</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

    <div class="border flex flex-1 flex-wrap gap-6 justify-center md:justify-evenly">
      <?php
      $keyword = isset($_GET['search']) ? $_GET['search'] : '';
      $keyword_safe = mysqli_real_escape_string($connect, $keyword);

      $sql = "SELECT * FROM products WHERE name LIKE '%$keyword_safe%'";
      $result = mysqli_query($connect, $sql);

      if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
          echo '
            <div class="h-[350px] w-full sm:w-[48%] md:w-[30%] border rounded-lg shadow-md m-4 sm:mx-0 p-4 text-center">
              <img src="' . htmlspecialchars($row['image']) . '" 
                  alt="' . htmlspecialchars($row['name']) . '" 
                  class="w-full h-[200px] object-cover mb-3 rounded-lg">
              <h2 class="text-lg font-semibold mb-1">' . htmlspecialchars($row['name']) . '</h2>
              <p class="text-red-500 font-bold mb-3">' . number_format($row['price'], 0, ",", ".") . ' VNĐ</p>
              <a href="detail.php?id=' . $row['id'] . '" 
                class="bg-blue-500 text-white py-1 px-3 rounded hover:bg-blue-600">
                Xem chi tiết
              </a>
            </div>';
        }
      } else {
        echo "<p class='text-center w-full'>Không tìm thấy sản phẩm nào.</p>";
      }
      ?>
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