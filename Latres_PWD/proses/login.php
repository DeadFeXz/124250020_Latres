<?php
session_start();
include __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: ../index.php");
    exit();
}

$username = $_POST['username'];
$password = $_POST['password'];

if (empty($username) || empty($password)) {
    header("Location: ../index.php?error=empty");
    exit();
}

// Gunakan mysqli_real_escape_string untuk keamanan
$username = mysqli_real_escape_string($conn, $username);

$query = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $query);

// Cek apakah query berhasil
if (!$result) {
    // Ada error di query
    die("Error query: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) != 1) {
    header("Location: ../index.php?error=wrong");
    exit();
}

$user = mysqli_fetch_assoc($result);

// Cek password (plain text)
if ($password != $user['password']) {
    header("Location: ../index.php?error=wrong");
    exit();
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role'] = $user['role'];

header("Location: ../dashboard.php");
exit();
?>