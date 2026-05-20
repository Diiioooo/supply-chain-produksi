<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>jamuuu - Supply Chain Jamu Madura</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: url("assets/bg_jamu.png") no-repeat center center fixed;
            background-size: cover;
            font-family: 'Segoe UI', sans-serif;
            color: #2c3e50;
        }
        .overlay {
            background-color: rgba(120, 90, 60, 0.1);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px;
        }
        .description-box {
            background-color: rgba(90, 60, 30, 0.6); /* coklat soft semi transparan */
            padding: 30px 40px;
            border-radius: 15px;
            max-width: 800px;
            color: white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }

        h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }
        p {
            font-size: 18px;
            max-width: 700px;
        }
        .button {
            margin-top: 30px;
            padding: 14px 30px;
            background-color: #38a169;
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        .button:hover {
            background-color: #2f855a;
        }
        footer {
            margin-top: 50px;
            font-size: 14px;
            color: white;
        }
    </style>
</head>
<body>

<div class="overlay">
    <div class="description-box">
        <h1>Supply Chain Jamu Madura</h1>
        <p>
            Selamat datang di sistem manajemen rantai pasok Jamu Madura. Aplikasi ini mengelola distribusi jamu dari proses produksi hingga ke tangan konsumen melalui peran: Admin, Produksi, Pemasok, Distributor, dan Retailer.
        </p>
        <a href="login_project/login.php" class="button">Masuk Sistem</a>
        <footer>
            <br><br>&copy; 2025 jamuuu - Supply Chain Jamu Madura
        </footer>
</div>
</body>
</html>
