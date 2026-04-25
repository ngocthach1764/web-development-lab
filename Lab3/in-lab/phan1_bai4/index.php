<!DOCTYPE html>
<html lang="en">
<head>
  <title>My table</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen flex justify-center items-center">
  <div class="max-w-sm bg-yellow-200">
    <table class="border-2">
      <tbody>
        <?php
          for ($i = 1; $i < 8; ++$i) {
            echo "<tr>";
            for ($j = 1; $j < 8; ++$j) {
              $value = $i * $j;
              echo "<td class='border px-4 py-2 text-center'>$value</td>";
            }
            echo "</tr>";
          }
        ?>
      </tbody>
    </table>
  </div>
</body>
</html>