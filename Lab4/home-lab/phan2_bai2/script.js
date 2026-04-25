document.addEventListener("DOMContentLoaded", () => {
  const productTable = document.getElementById("productTable");
  const mobileCard = document.getElementById("mobileCard");
  const pagination = document.getElementById("pagination");
  const searchForm = document.getElementById("searchForm");
  let currentPage = 1, currentKeyword = '';

  async function fetchProducts(page=1, keyword='') {
    const res = await fetch(`api.php?action=list&page=${page}&keyword=${encodeURIComponent(keyword)}`);
    const data = await res.json();

    if(productTable){
      productTable.querySelector("tbody").innerHTML = data.data.map(p=>`
        <tr class="hover:bg-gray-50 border">
          <td class="p-2 border font-medium">${p.name}</td>
          <td class="p-2 border">${p.description}</td>
          <td class="p-2 border text-center font-semibold"><p class="text-blue-500">${Number(p.price).toLocaleString()}₫</p></td>
          <td class="p-2 border text-center"><img src="${p.image}" class="object-cover rounded mx-auto"></td>
          <td class="p-2 border text-center">
            <div class="flex justify-center gap-2">
              <button class="edit-btn bg-blue-600 hover:bg-blue-700 px-3 py-1 text-white" data-id="${p.id}">Sửa</button>
              <button class="delete-btn bg-red-600 hover:bg-red-700 px-3 py-1 text-white" data-id="${p.id}">Xóa</button>
            </div>
          </td>
        </tr>
      `).join('');
    }

    if(mobileCard){
      mobileCard.innerHTML = data.data.map(p=>`
        <div class="flex flex-col gap-2 border rounded-xl bg-white p-4 shadow-sm">
          <img src="${p.image}" class="object-cover w-full rounded">
          <h2 class="font-semibold text-lg">${p.name}</h2>
          <p class="text-gray-500 text-sm">${p.description}</p>
          <div class="mt-3 flex justify-between items-center">
            <span class="font-bold text-blue-600">${Number(p.price).toLocaleString()}₫</span>
            <div class="space-x-2">
              <button class="edit-btn bg-blue-600 hover:bg-blue-700 px-3 py-1 text-white" data-id="${p.id}">Sửa</button>
              <button class="delete-btn bg-red-600 hover:bg-red-700 px-3 py-1 text-white" data-id="${p.id}">Xóa</button>
            </div>
          </div>
        </div>
      `).join('');
    }

    if(pagination){
      let pagHtml='';
      for(let i = 1; i <= data.pages; i++){
        pagHtml+=`<button class="page-btn px-3 py-1 border rounded-lg ${i===page?'bg-blue-500 text-white':'bg-white border-gray-300 hover:bg-gray-100'}" data-page="${i}">${i}</button>`;
      }
      pagination.innerHTML=pagHtml;
    }
  }

  if(searchForm){
    searchForm.addEventListener("submit", e=>{
      e.preventDefault();
      currentKeyword=searchForm.keyword.value.trim();
      fetchProducts(1, currentKeyword);
    });
  }

  if(pagination){
    pagination.addEventListener("click", e=>{
      if(e.target.classList.contains("page-btn")){
        currentPage=parseInt(e.target.dataset.page);
        fetchProducts(currentPage,currentKeyword);
      }
    });
  }

  document.addEventListener("click", async e=>{
    if(e.target.classList.contains("delete-btn")){
      if(confirm("Xóa sản phẩm này?")){
        const id=e.target.dataset.id;
        const res=await fetch(`d.php?id=${id}`, {method:'DELETE'});
        const result=await res.json();
        if(result.success){
          alert("Xóa thành công");
          fetchProducts(currentPage,currentKeyword);
        } else {
          alert("Lỗi xóa: "+result.message);
        }
      }
    }
    if(e.target.classList.contains("edit-btn")){
      window.location.href=`c.php?id=${e.target.dataset.id}`;
    }
  });

  const addForm=document.getElementById("addProductForm");
  if(addForm){
    addForm.addEventListener("submit", async e=>{
      e.preventDefault();
      const data={
        name:addForm.name.value,
        description:addForm.description.value,
        price:parseFloat(addForm.price.value),
        image:addForm.image.value
      };
      const res=await fetch('api.php?action=create',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body:JSON.stringify(data)
      });
      const result=await res.json();
      if(result.success){
        alert("Thêm thành công");
        window.location.href='index.php';
      } else alert(result.errors.join("\n"));
    });
  }

  const editForm=document.getElementById("editProductForm");
  if(editForm){
    const id=editForm.dataset.id;
    editForm.addEventListener("submit", async e=>{
      e.preventDefault();
      const data={
        name:editForm.name.value,
        description:editForm.description.value,
        price:parseFloat(editForm.price.value),
        image:editForm.image.value
      };
      const res=await fetch(`api.php?action=update&id=${id}`,{
        method:'PUT',
        headers:{'Content-Type':'application/json'},
        body:JSON.stringify(data)
      });
      const result=await res.json();
      if(result.success){
        alert("Cập nhật thành công");
        window.location.href='index.php';
      } else alert(result.errors.join("\n"));
    });
  }

  fetchProducts();
});
