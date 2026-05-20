<?php
session_start();
include 'config.php'; // sesuaikan path jika file config.php tidak satu folder
?>

<!DOCTYPE html>
<html lang="id">
<head> 
    <meta charset="UTF-8">
    <title>Registrasi</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: url("../assets/bg_jamu.png") no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', sans-serif;
        }
        .overlay {
            background-color: rgba(120, 90, 60, 0.4); /* coklat soft semi transparan */
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
        }
        .login-box {
            position: relative;
            max-width: 350px;
            margin: 100px auto;
            background-color: rgba(255, 255, 255, 0.5); /* lebih transparan */
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
        .login-box img {
            width: 60px;
            margin-bottom: 10px;
        }
        h2 {
            margin-bottom: 5px;
            color: #2c3e50;
        }
        p {
            color: #555;
            margin-bottom: 25px;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: #333;
        }
        .actions input[type="checkbox"] {
            margin-right: 5px;
        }
        .btn {
            width: 100%;
            padding: 12px;
            background-color: #388e3c;
            color: white;
            border: none;
            border-radius: 6px;
            margin-top: 10px;
            font-size: 15px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #2e7d32;
        }
        a {
            color: #0077cc;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: 1px solid #ddd; }
        button { background: #7dbbc3; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; }
    </style>
</head>
<body>
<div class="overlay"></div>
<div class="login-box">
<img src="../assets/logo_jamu.png" alt="Logo jamuuu"> <!-- opsional -->
    <h2>Registrasi</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="level">
            <option value="Produksi">Produksi</option>
            <option value="Distributor">Distributor</option>
            <option value="Retailer">Retailer</option>
            <option value="Pemasok">Pemasok</option>
        </select>
        <button type="submit" name="register">Daftar</button>
    </form>
</div>


<?php
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $level = $_POST['level'];

    $sql = "INSERT INTO users (username, password, level) VALUES ('$username', '$password', '$level')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registrasi berhasil'); location.href='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

</body>
</html>
