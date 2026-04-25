let db;
const request = indexedDB.open("CookieDB", 1);
request.onerror = () => console.error("Không mở được IndexedDB!");
request.onsuccess = (e) => {
  db = e.target.result;
  renderCookies();
};

request.onupgradeneeded = (e) => {
  db = e.target.result;
  // Tạo object store "cookies" với key là "name"
  const store = db.createObjectStore("cookies", { keyPath: "name" });
};

function addCookie() {
  const name = document.getElementsByName("cookieName")[0].value.trim();
  const value = document.getElementsByName("cookieValue")[0].value.trim();

  if (!name) {
    alert("Vui lòng nhập tên cookie!");
    return;
  }

  const transaction = db.transaction(["cookies"], "readwrite");
  const store = transaction.objectStore("cookies");
  store.put({ name, value });

  transaction.oncomplete = () => renderCookies();

  document.getElementsByName("cookieName")[0].value = "";
  document.getElementsByName("cookieValue")[0].value = "";
}

function deleteCookie(name) {
  const transaction = db.transaction(["cookies"], "readwrite");
  const store = transaction.objectStore("cookies");
  store.delete(name);
  transaction.oncomplete = () => renderCookies();
}

function editCookie(name) {
  const transaction = db.transaction(["cookies"], "readwrite");
  const store = transaction.objectStore("cookies");
  const request = store.get(name);

  request.onsuccess = () => {
    const cookie = request.result;
    if (!cookie) return;

    const newValue = prompt(`Nhập giá trị mới cho '${name}':`, cookie.value);
    if (newValue === null) return;

    cookie.value = newValue;
    store.put(cookie);
    transaction.oncomplete = () => renderCookies();
  };
}

function renderCookies() {
  const tbody = document.getElementById("cookieBody");
  tbody.innerHTML = "";

  const transaction = db.transaction(["cookies"], "readonly");
  const store = transaction.objectStore("cookies");
  const request = store.openCursor();

  request.onsuccess = (e) => {
    const cursor = e.target.result;
    if (cursor) {
      const c = cursor.value;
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
      cursor.continue();
    }
  };
}
