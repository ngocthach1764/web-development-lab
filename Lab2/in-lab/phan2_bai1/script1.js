const input = document.getElementById('new-task');
const addBtn = document.getElementById('add-btn');
const taskList = document.getElementById('task-list');

addBtn.addEventListener('click', addTask);
input.addEventListener('keypress', function (event) {
  if (event.key === 'Enter') addTask();
});

function addTask() {
  const taskText = input.value.trim();
  if (taskText === '') return;

  const li = document.createElement('li');
  li.className = 'list-group-item d-flex justify-content-between align-items-center';

  const textNode = document.createElement('span');
  textNode.textContent = taskText;

  li.addEventListener('click', function () {
    li.classList.toggle('completed');
  });

  const deleteBtn = document.createElement('button');
  deleteBtn.textContent = 'Delete';
  deleteBtn.className = 'btn btn-danger btn-sm';
  deleteBtn.addEventListener('click', function (event) {
    event.stopPropagation();
    li.remove();
  });

  li.appendChild(textNode);
  li.appendChild(deleteBtn);
  taskList.appendChild(li);

  input.value = '';
  input.focus();
}