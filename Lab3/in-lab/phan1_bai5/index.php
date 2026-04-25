<?php
  $fileName = "tasks.txt";
  if (!file_exists($fileName)) {
    touch($fileName);
  } 
  $content = file_get_contents($fileName);
  $tasks = $content ? explode("\n", $content) : [];

  // Add task
  if ($_SERVER["REQUEST_METHOD"] === "POST" 
      && isset($_POST["new_task"]) 
      && !empty($_POST["new_task"])) {
    $new_task = htmlspecialchars(trim($_POST["new_task"]));
    array_push($tasks, $new_task);
    file_put_contents($fileName, implode("\n", $tasks));
    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
  }

  // Remove task
  if (isset($_GET["action"]) 
      && $_GET["action"] === "delete" 
      && isset($_GET["id"]) 
      && is_numeric($_GET["id"])) {
    $id = (int)$_GET["id"];
    if (isset($tasks[$id])) {
      array_splice($tasks, $id, 1);
      file_put_contents($fileName, implode("\n", $tasks));
    }
    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
  } 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Management tasks list</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-gray-200 flex justify-center items-center">
  <div class="w-max-sm rounded-lg bg-white shadow p-4">
    <h1 class="text-2xl text-blue-700 font-bold">Management Tasks List</h1>

    <form method="POST" class="flex my-4">
      <input type="text" name="new_task" placeholder="Enter a new task" class="border rounded-lg p-2 focus:ring-2 focus:ring-blue-400">
      <button type="submit" class="ml-2 bg-blue-500 text-white px-4 rounded-lg hover:bg-blue-700">Add</button>
    </form>

    <ul class="space-y-2">
    <?php foreach ($tasks as $index => $task): ?>
      <li class="flex justify-between items-center bg-gray-100 p-2 rounded-lg shadow-sm">
        <span class="flex-1"><?php echo htmlspecialchars($task); ?></span>

        <form method="GET" class="ml-2">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?php echo $index; ?>">
          <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-700">Delete</button>
        </form>
      </li>
    <?php endforeach; ?>
    </ul>
  </div>
</body>
</html>