<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: info.php");
    exit;
}

if (isset($_COOKIE['remember_me'])) {
    $_SESSION['username'] = $_COOKIE['remember_me'];
    header("Location: info.php");
    exit;
}

header("Location: login.php");
exit;
