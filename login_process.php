<?php
ob_start();
session_start();
include('db_connect.php');

if (isset($_POST['login'])) {
$user_id = trim($_POST['user_id']);
$password = trim($_POST['password']);
$role = $_POST['role'];

if ($role === "Admin" && $user_id === "admin" && $password === "12345") {
$_SESSION['user'] = "Admin";
header("Location: dashboard.php");
exit();
} elseif ($role === "Manager" && $user_id === "manager" && $password === "mgr123") {
$_SESSION['user'] = "Manager";
header("Location: dashboard.php");
exit();
} else {
echo "<script>alert('Invalid Credentials!'); window.location.href='login.php';</script>";
exit();
}
} else {
header("Location: login.php");
exit();
}
ob_end_flush();
?>