<?php
include 'db.php';

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : "";

// Phân trang
$limit = 3;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if (!empty($keyword) && !isset($_GET['page'])) {
  $page = 1;
}
$start = ($page - 1) * $limit;

// Tìm kiếm theo tên hoặc mô tả
if ($keyword) {
  $stmt = $connect->prepare("SELECT * FROM products 
                            WHERE name LIKE :keyword OR description LIKE :keyword 
                            LIMIT :start, :limit");
  $stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
} else {
  $stmt = $connect->prepare("SELECT * FROM products LIMIT :start, :limit");
}
$stmt->bindValue(':start', $start, PDO::PARAM_INT);
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Đếm tổng số record
if ($keyword) {
  $countStmt = $connect->prepare("SELECT COUNT(*) FROM products WHERE name LIKE :keyword OR description LIKE :keyword");
  $countStmt->execute([':keyword' => "%$keyword%"]);
} else {
  $countStmt = $connect->query("SELECT COUNT(*) FROM products");
}
$total = $countStmt->fetchColumn();
$pages = ceil($total / $limit);
?>

<!-- Ô tìm kiếm -->
<form id="search" method="get" class="my-4 flex flex-col sm:flex-row gap-2 w-full max-w-lg">
  <input
    type="text"
    name="keyword"
    placeholder="Tìm theo tên hoặc mô tả"
    value="<?= htmlspecialchars($keyword) ?>"
    class="border border-gray-300 rounded-lg px-3 py-2 flex-grow focus:outline-none focus:ring-2 focus:ring-blue-400">
  <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
    Tìm kiếm
  </button>
</form>

<!-- Dạng bảng cho desktop -->
<div class="hidden md:block w-full overflow-x-auto">
  <table class="min-w-full border border-collapse bg-white shadow-sm overflow-hidden">
    <thead class="bg-gray-100">
      <tr class= "border">
        <th class="p-2 border">Tên</th>
        <th class="p-2 border">Mô tả</th>
        <th class="p-2 border">Giá</th>
        <th class="p-2 border">Ảnh</th>
        <th class="p-2 w-28 border">Hành động</th>
      </tr>
    </thead>

    <tbody>
      <?php foreach ($products as $p): ?>
        <tr class="hover:bg-gray-50 border">
          <td class="p-2 border font-medium"><?= htmlspecialchars($p['name']) ?></td>
          <td class="p-2 border"><?= htmlspecialchars($p['description']) ?></td>
          <td class="p-2 border text-center font-semibold"><p class="text-blue-500"><?= number_format($p['price'], 0) ?>₫</p></td>
          <td class="p-2 border text-center">
            <img src="<?= htmlspecialchars($p['image']) ?>" alt="Ảnh sản phẩm" class="object-cover rounded mx-auto">
          </td>
          <td class="p-2 border text-center">
            <div class="flex justify-center gap-2">
              <a href="c.php?id=<?= $p['id'] ?>" class="bg-blue-600 hover:bg-blue-700 font-medium px-3 py-1"> Sửa </a>
              <a href="d.php?id=<?= $p['id'] ?>" onclick="return confirm('Xóa sản phẩm này?');" 
                class="bg-red-600 hover:bg-red-700 font-medium px-3 py-1">
                Xóa
              </a>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- Dạng card cho mobile -->
<div class="md:hidden flex flex-col gap-5 w-full"> 
  <?php foreach ($products as $p): ?>
    <div class="flex flex-col gap-2 border rounded-xl bg-white p-4 shadow-sm">
      <img src="<?=htmlspecialchars($p['image'])?>" alt="Ảnh sản phẩm" class="object-cover w-full rounded">

      <h2 class="font-semibold text-lg"><?= htmlspecialchars($p['name']) ?></h2>
      <p class="text-gray-500 text-sm"><?= htmlspecialchars($p['description']) ?></p>

      <div class="mt-3 flex justify-between items-center">
        <span class="font-bold text-blue-600"><?= number_format($p['price'], 0) ?>₫</span>
        <div class="space-x-2">
          <a href="c.php?id=<?= $p['id'] ?>" class="bg-blue-600 hover:bg-blue-700 font-medium px-3 py-1"> Sửa </a>
          <a href="d.php?id=<?= $p['id'] ?>" onclick="return confirm('Xóa sản phẩm này?');"
            class="bg-red-600 hover:bg-red-700 font-medium px-3 py-1">
            Xóa
          </a>
        </div>
      </div>
    </div>
  <?php endforeach ?>
</div>

<!-- Phân trang -->
<div class="mt-6 flex flex-wrap justify-center gap-2">
  <?php for ($i = 1; $i <= $pages; $i++): ?>
    <a href="?page=<?= $i ?>&keyword=<?= urlencode($keyword) ?>"
      class="px-3 py-1 border rounded-lg <?= $i == $page ? 'bg-blue-500 text-white border-blue-500' : 'bg-white border-gray-300 hover:bg-gray-100' ?>">
      <?= $i ?>
    </a>
  <?php endfor; ?>
</div>