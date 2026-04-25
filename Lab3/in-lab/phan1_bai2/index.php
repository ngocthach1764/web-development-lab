<!DOCTYPE html> 
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title> My Page </title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-gray-100 flex justify-center items-center">
  <div class="bg-white max-w-sm p-6 rounded-xl shadow-xl">
    <h1 class="text-blue-700 text-2xl font-bold">Enter an integer number</h1>

    <form method="post">
      <input type="number" name="number" class="border border-gray-300 rounded-lg p-2 w-full my-3 focus:ring-2 focus:ring-blue-400">
      <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-800">Submit</button>
    </form>

    <div class="mt-4 text-xl text-red-600 font-semibold"> 
      <?php
        function messageOutput($n) {
          switch ($n % 5) {
            case 0:
              echo "<p>Hello</p>";
              break;
            case 1:
              echo "<p>How are you?</p>";
              break;
            case 2:
              echo "<p>I'm doing well, thank you</p>";
              break;
            case 3:
              echo "<p>See you later</p>";
              break;
            case 4:
              echo "<p>Good-bye</p>";
              break;
          }
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
          $n = $_POST["number"];
          if (is_numeric($n)) {
            messageOutput($n);
          } else {
            echo "<p>Please enter a positive integer</p>";
          }
        }
      ?>
    </div>
  </div>
</body>
</html>
