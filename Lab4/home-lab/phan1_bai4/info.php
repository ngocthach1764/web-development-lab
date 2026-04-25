<?php
session_start();

// Chưa login 
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION["username"];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thông tin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100 flex justify-center items-center min-h-screen">

<div class="bg-white p-6 rounded shadow-md w-full max-w-sm text-center">
    <h2 class="text-2xl font-bold mb-4">Xin chào, <?= htmlspecialchars($username) ?>!</h2>

    <a href="logout.php" 
       class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
       Đăng xuất
    </a>
</div>

</body>
</html>
