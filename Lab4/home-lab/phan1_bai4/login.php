<?php
session_start();
require "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $remember = isset($_POST["remember"]);

    // Lấy user từ DB
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u");
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // So sánh password plain
    if ($user && $password === $user["password"]) {
        $_SESSION["username"] = $user["username"];

        if ($remember) {
            setcookie("remember_me", $user["username"], time() + (7 * 24 * 60 * 60), "/");
        }

        header("Location: info.php");
        exit;

    } else {
        $error = "Sai tên đăng nhập hoặc mật khẩu.";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 flex justify-center items-center min-h-screen">

<div class="bg-white p-6 rounded-lg shadow-md w-full max-w-sm">

    <h2 class="text-2xl font-bold text-center mb-4">Đăng nhập</h2>

    <?php if ($error): ?>
        <div class="bg-red-100 text-red-600 p-2 rounded mb-3">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <label class="block mb-2">Tên đăng nhập</label>
        <input type="text" name="username" class="w-full border rounded px-3 py-2 mb-3" required>

        <label class="block mb-2">Mật khẩu</label>
        <input type="password" name="password" class="w-full border rounded px-3 py-2 mb-3" required>

        <div class="flex items-center mb-3">
            <input type="checkbox" name="remember" id="remember" class="mr-2">
            <label for="remember">Ghi nhớ đăng nhập</label>
        </div>

        <button class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
            Đăng nhập
        </button>
    </form>
</div>

</body>
</html>
