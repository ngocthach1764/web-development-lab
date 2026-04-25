function setCookie(name, value, days) {
  const d = new Date();
  d.setTime(d.getTime() + days * 24 * 60 * 60 * 1000);
  const expiresStr = "expires=" + d.toUTCString();
  document.cookie = name + "=" + encodeURIComponent(value) + ";" + expiresStr + ";path=/";
  // Tạo cookie phụ lưu hạn để hiển thị
  document.cookie = name + "_expires=" + d.toISOString() + ";" + expiresStr + ";path=/";
}

function getCookie(name) {
  const cname = name + "=";
  const cookies = decodeURIComponent(document.cookie).split(';');
  for (let c of cookies) {
    c = c.trim();
    if (c.indexOf(cname) === 0) return c.substring(cname.length);
  }
  return "";
}

function deleteCookie(name) {
  document.cookie = name + "=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
  document.cookie = name + "_expires=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
  renderCookies();
}

function editCookie(name) {
  const currentValue = getCookie(name);
  const newValue = prompt(`Nhập giá trị mới cho cookie '${name}':`, currentValue);
  if (newValue !== null) {
    const days = parseInt(prompt("Nhập số ngày tồn tại mới:", "1")) || 1;
    setCookie(name, newValue, days);
    renderCookies();
  }
}

function renderCookies() {
  const tbody = document.getElementById("cookieBody");
  tbody.innerHTML = "";

  const cookies = document.cookie.split(';');

  cookies.forEach(c => {
    let [name, value] = c.trim().split("=");

    if (!name || name.endsWith("_expires")) return;

    const expires = getCookie(name + "_expires") || "Không rõ";

    const row = `
      <tr>
        <td class="border px-3 py-2">${name}</td>
        <td class="border px-3 py-2">${decodeURIComponent(value)}</td>
        <td class="border px-3 py-2">${expires}</td>
        <td class="border px-3 py-2">
          <button onclick="editCookie('${name}')" class="px-2 py-1 bg-yellow-500 text-white rounded">Sửa</button>
          <button onclick="deleteCookie('${name}')" class="px-2 py-1 bg-red-600 text-white rounded">Xóa</button>
        </td>
      </tr>
    `;
    tbody.innerHTML += row;
  });
}

function addCookie() {
  const name = document.getElementsByName("cookieName")[0].value.trim();
  const value = document.getElementsByName("cookieValue")[0].value.trim();
  let days = parseInt(document.getElementsByName("cookieDays")[0].value);

  if (!name) {
    alert("Vui lòng nhập tên cookie!");
    return;
  }

  if (isNaN(days) || days < 1) days = 1; // mặc định 1 ngày nếu trống

  setCookie(name, value, days);
  renderCookies();

  document.getElementsByName("cookieName")[0].value = "";
  document.getElementsByName("cookieValue")[0].value = "";
  document.getElementsByName("cookieDays")[0].value = 1;
}

renderCookies();