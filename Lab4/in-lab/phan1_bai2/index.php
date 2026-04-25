<!DOCTYPE html>
<html lang="vn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Page</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="min-h-screen bg-gray-100 p-6">
  <div class="bg-white shadow p-6 max-w-4xl mx-auto rounded">
    <h1 class="text-3xl font-bold mb-4">Quản lý cookie của website</h1>

    <div class="bg-gray-200 p-4 rounded mb-6">
      <h2 class="text-2xl font-semibold mb-2">Thêm cookie mới</h2>
      <form class="flex flex-col space-y-4">

        <label class="flex items-center space-x-4">
          <span class="w-40">Tên cookie:</span>
          <input type="text" name="cookieName" class="border p-2 rounded flex-1" />
        </label>

        <label class="flex items-center space-x-4">
          <span class="w-40">Giá trị cookie:</span>
          <input type="text" name="cookieValue" class="border p-2 rounded flex-1" />
        </label>

        <label class="flex items-center space-x-4">
          <span class="w-40">Số ngày tồn tại:</span>
          <input type="number" name="cookieDays" value="1" min="1" class="border p-2 rounded flex-1" />
        </label>

        <button type="button" onclick="addCookie()" class="bg-blue-600 text-white px-4 py-2 rounded w-fit">
          Thêm cookie
        </button>
      </form>
    </div>

    <div class="bg-gray-200 p-4 rounded mb-6">
      <h2 class="text-2xl font-semibold mb-2">Danh sách cookie hiện tại</h2>
      <table class="w-full border mt-4">
        <thead>
          <tr class="bg-gray-300">
            <th class="border px-3 py-2">Tên</th>
            <th class="border px-3 py-2">Giá trị</th>
            <th class="border px-3 py-2">Hạn</th>
            <th class="border px-3 py-2">Hành động</th>
          </tr>
        </thead>
        <tbody id="cookieBody"></tbody>
      </table>
    </div>
  </div>

  <script src="script.js"></script>
</body>
</html>
