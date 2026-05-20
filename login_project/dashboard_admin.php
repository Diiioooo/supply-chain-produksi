<?php
session_start();
if ($_SESSION['level'] != 'Admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <style>
        body { background: #e0f7f4; font-family: sans-serif; text-align: center; padding: 50px; }
        a { display: inline-block; margin-top: 20px; background: #f66; color: #fff; padding: 10px; border-radius: 5px; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Selamat datang, Admin!</h1>
    <p>Ini adalah halaman dashboard khusus admin.</p>
    <a href="logout.php">Logout</a>
</body>
</html>
