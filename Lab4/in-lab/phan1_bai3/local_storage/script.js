function getCookies() {
  const cookies = JSON.parse(localStorage.getItem("cookies") || "[]");
  return cookies;
}

function saveCookies(cookies) {
  localStorage.setItem("cookies", JSON.stringify(cookies));
}

function addCookie() {
  const name = document.getElementsByName("cookieName")[0].value.trim();
  const value = document.getElementsByName("cookieValue")[0].value.trim();

  if (!name) {
    alert("Vui lòng nhập tên cookie!");
    return;
  }

  let cookies = getCookies();
  const existingIndex = cookies.findIndex(c => c.name === name);

  if (existingIndex >= 0) {
    cookies[existingIndex].value = value;
  } else {
    cookies.push({ name, value });
  }

  saveCookies(cookies);
  renderCookies();

  document.getElementsByName("cookieName")[0].value = "";
  document.getElementsByName("cookieValue")[0].value = "";
}

function deleteCookie(name) {
  let cookies = getCookies().filter(c => c.name !== name);
  saveCookies(cookies);
  renderCookies();
}

function editCookie(name) {
  let cookies = getCookies();
  const cookie = cookies.find(c => c.name === name);
  if (!cookie) return;

  const newValue = prompt(`Nhập giá trị mới cho '${name}':`, cookie.value);
  if (newValue === null) return;

  cookie.value = newValue;
  saveCookies(cookies);
  renderCookies();
}

function renderCookies() {
  const tbody = document.getElementById("cookieBody");
  tbody.innerHTML = "";
  const cookies = getCookies();

  cookies.forEach(c => {
    const row = `
      <tr>
        <td class="border px-3 py-2">${c.name}</td>
        <td class="border px-3 py-2">${c.value}</td>
        <td class="border px-3 py-2">
          <button onclick="editCookie('${c.name}')" class="px-2 py-1 bg-yellow-500 text-white rounded">Sửa</button>
          <button onclick="deleteCookie('${c.name}')" class="px-2 py-1 bg-red-600 text-white rounded">Xóa</button>
        </td>
      </tr>
    `;
    tbody.innerHTML += row;
  });
}

// Khởi tạo khi load trang
renderCookies();
