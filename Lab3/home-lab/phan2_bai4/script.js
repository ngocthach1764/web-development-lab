$(function () {
  function loadProducts(keyword = "") {
    $("#productContainer").html("<p class='text-center w-full'>Đang tải...</p>");
    $.get("list.php", { ajax: 1, search: keyword }, function (data) {
      let html = "";
      if (data.length > 0) {
        data.forEach(row => {
          html += `
            <div class="h-[350px] w-full sm:w-[48%] md:w-[30%] border rounded-lg shadow-md m-4 sm:mx-0 p-4 text-center">
              <img src="${row.image}" alt="${row.name}" class="w-full h-[200px] object-cover mb-3 rounded-lg">
              <h2 class="text-lg font-semibold mb-1">${row.name}</h2>
              <p class="text-red-500 font-bold mb-3">${Number(row.price).toLocaleString('vi-VN')} VNĐ</p>
              <a href="detail.php?id=${row.id}" class="bg-blue-500 text-white py-1 px-3 rounded hover:bg-blue-600">
                Xem chi tiết
              </a>
            </div>`;
        });
      } else {
        html = "<p class='text-center w-full'>Không tìm thấy sản phẩm nào.</p>";
      }
      $("#productContainer").html(html);
    }, "json").fail(function () {
      $("#productContainer").html("<p class='text-center text-red-500 w-full'>Lỗi khi tải sản phẩm.</p>");
    });
  }

  loadProducts();

  $("#searchForm").on("submit", function (e) {
    e.preventDefault();
    const keyword = $("#searchInput").val().trim();
    loadProducts(keyword);
  });
});

$(document).ready(function () {
  const urlParams = new URLSearchParams(window.location.search);
  const id = urlParams.get("id");

  if (!id) return;

  $.get("detail.php", { ajax: 1, id: id }, function (data) {
    if (data.error) {
      $("#productDetail").html("<p class='text-red-600'>" + data.error + "</p>");
      return;
    }

    const html = `
      <a href="list.php" class="text-blue-700 underline block mb-4">&larr; Quay lại danh sách</a>
      <div class="mt-6 flex flex-col md:flex-row items-center gap-8 border rounded-lg shadow-md p-6 bg-white">
        <div class="w-full md:w-1/2 flex justify-center">
          <img src="${data.image}" alt="${data.name}" class="w-[300px] h-[300px] object-cover rounded-lg shadow">
        </div>
        <div class="w-full md:w-1/2 flex flex-col gap-3 text-center md:text-left">
          <h1 class="text-2xl font-bold">${data.name}</h1>
          <p class="text-red-500 font-bold text-xl">${Number(data.price).toLocaleString('vi-VN')} VNĐ</p>
          <p class="leading-relaxed text-gray-700 border-t pt-3">${data.description ? data.description : ''}</p>
          <button class="bg-green-600 text-white rounded py-2 px-6 mt-4 hover:bg-green-700 w-fit self-center md:self-start">Mua ngay</button>
        </div>
      </div>`;
    $("#productDetail").html(html);
    document.title = data.name;
  }, "json").fail(function () {
    $("#productDetail").html("<p class='text-red-600'>Lỗi khi tải thông tin sản phẩm.</p>");
  });
});
