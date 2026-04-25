<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Máy tính cơ bản</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
  <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-md text-center">
    <h1 class="text-2xl font-bold mb-6 text-blue-600">Máy tính cơ bản</h1>
    <?php
    $result = $result1 = $result2 = $error = $op = "";
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $num1 = isset($_POST['num1']) ? (float)$_POST['num1'] : null;
      $num2 = isset($_POST['num2']) ? (float)$_POST['num2'] : null;
      $op = isset($_POST['operator']) ? $_POST['operator'] : '';
      if ($op === "inv") {
        if ($num1 == 0 || $num2 == 0) {
          $error = "Không thể lấy nghịch đảo của số 0!";
        } else {
          $result1 = 1 / $num1;
          $result2 = 1 / $num2;
        }
      } else {
        switch ($op) {
          case '+':
            $result = $num1 + $num2;
            break;
          case '-':
            $result = $num1 - $num2;
            break;
          case '*':
            $result = $num1 * $num2;
            break;
          case '/':
            if ($num2 == 0) {
              $error = "Không thể chia cho 0!";
            } else {
              $result = $num1 / $num2;
            }
            break;
          case '^':
            $result = pow($num1, $num2);
            break;
          default:
            $error = "Phép tính không hợp lệ!";
        }
      }
    }
    ?>

    <form method="POST" class="space-y-4">
      <div class="flex items-center justify-between">
        <label for="num1" class="font-medium mr-2">Số thứ nhất: </label>
        <input id="num1" name="num1" type="number" step="any"
          value="<?= isset($_POST['num1']) ? htmlspecialchars($_POST['num1']) : '' ?>"
          class="w-[70%] border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
      </div>

      <div class="flex items-center justify-between">
        <label for="num2" class="font-medium mr-5">Số thứ hai: </label>
        <input id="num2" name="num2" type="number" step="any"
          value="<?= isset($_POST['num2']) ? htmlspecialchars($_POST['num2']) : '' ?>"
          class="w-[70%] border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500">
      </div>

      <div class="flex gap-2 flex-wrap justify-center text-white">
        <button type="submit" name="operator" value="+" class="w-[30%] bg-blue-500 py-2 px-4 rounded-lg hover:bg-blue-700">+</button>
        <button type="submit" name="operator" value="-" class="w-[30%] bg-blue-500 py-2 px-4 rounded-lg hover:bg-blue-700">−</button>
        <button type="submit" name="operator" value="*" class="w-[30%] bg-blue-500 py-2 px-4 rounded-lg hover:bg-blue-700">×</button>
        <button type="submit" name="operator" value="/" class="w-[30%] bg-blue-500 py-2 px-4 rounded-lg hover:bg-blue-700">÷</button>
        <button type="submit" name="operator" value="^" class="w-[30%] bg-blue-500 py-2 px-4 rounded-lg hover:bg-blue-700">Lũy thừa</button>
        <button type="submit" name="operator" value="inv" class="w-[30%] bg-red-500 py-2 px-4 rounded-lg hover:bg-red-700">Nghịch đảo</button>
      </div>
    </form>

    <?php if ($error !== ""): ?>
      <div class="mt-2 font-medium text-red-500"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($op === "inv" && $error === ""): ?>
      <div class="mt-6 text-xl font-medium text-green-600">
        Số thứ nhất: <?= $result1 ?><br>
        Số thứ hai: <?= $result2 ?>
      </div>
    <?php elseif ($result !== ""): ?>
      <div class="mt-6 text-xl font-medium text-green-600">Kết quả: <?= $result ?></div>
    <?php endif; ?>
  </div>
</body>
</html>