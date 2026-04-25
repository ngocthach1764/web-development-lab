<form id="searchForm" class="my-4 flex flex-col sm:flex-row gap-2 w-full max-w-lg">
  <input type="text" name="keyword" placeholder="Tìm theo tên hoặc mô tả"
    class="border border-gray-300 rounded-lg px-3 py-2 flex-grow focus:outline-none focus:ring-2 focus:ring-blue-400">
  <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Tìm kiếm</button>
</form>

<div class="hidden md:block w-full overflow-x-auto">
  <table id="productTable" class="min-w-full border border-collapse bg-white shadow-sm overflow-hidden">
    <thead class="bg-gray-100">
      <tr class="border">
        <th class="p-2 border">Tên</th>
        <th class="p-2 border">Mô tả</th>
        <th class="p-2 border">Giá</th>
        <th class="p-2 border">Ảnh</th>
        <th class="p-2 w-28 border">Hành động</th>
      </tr>
    </thead>
    <tbody></tbody>
  </table>
</div>

<div id="mobileCard" class="md:hidden flex flex-col gap-5 w-full"></div>
<div id="pagination" class="mt-6 flex flex-wrap justify-center gap-2"></div>
<script src="script.js"></script>
