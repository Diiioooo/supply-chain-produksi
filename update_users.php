<?php
include 'login_project/config.php';

if (isset($_GET['id_pengguna'])) {
    $id_pengguna = $_GET['id_pengguna'];
    $query = mysqli_query($conn, "SELECT * FROM users WHERE id_pengguna='$id_pengguna'");
    // $query = "SELECT users.*, users_lvl.level
    //           FROM users 
    //           INNER JOIN users_lvl ON users.level = users_lvl.level 
    //           WHERE id_pengguna='$id_pengguna'";


    if ($query) {
        $q_user = mysqli_fetch_array($query);

        if (isset($_POST['submit'])) {
            $username = $_POST['username'];
            $level = $_POST['level'];
            $old_password = $_POST['old_password'];
            $new_password = ($_POST['new_password']);
            $konf_password = ($_POST['konf_password']);

            // Validasi old password
            if ($old_password != $q_user['password']) {
                echo "
                    <script>
                        alert('Old Password Salah');
                        window.location.href = 'update_users.php?id_pengguna=$id_pengguna';
                    </script>
                ";
                exit();
            }

            // Validasi new password dan konfirmasi password
            if ($new_password != $konf_password) {
                echo "
                    <script>
                        alert('Konfirmasi Password Tidak Cocok');
                        window.location.href = 'update_users.php?id_pengguna=$id_pengguna';
                    </script>
                ";
                exit();
            }
            // Validasi password baru
            if (!preg_match('/^(?=.*\d)(?=.*[A-Za-z])[0-9A-Za-z]{8,16}$/', $new_password)) {
                echo "
                    <script>
                        alert('Password Baru anda belum memenuhi kriteria !');
                        window.location.href = 'update_users.php?id_pengguna=$id_pengguna';
                    </script>
                ";
                exit();
            }

            if ($new_password == $old_password) {
                echo "
                    <script>
                        alert('Password Baru Tidak Boleh Sama Dengan Password Lama');
                        window.location.href = 'update_users.php?id_pengguna=$id_pengguna';
                    </script>
                ";
                exit();
            }

            $hash_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_query = "UPDATE users SET username='$username', level='$level', password='$hash_password' WHERE id_pengguna='$id_pengguna'";

            $result = mysqli_query($conn, $update_query);

            if ($result) {
                echo "
                    <script>
                        alert('Data Berhasil Diubah');
                        window.location.href = 'users.php';
                    </script>
                ";
                exit();
            } else {
                echo "Gagal mengupdate data: " . mysqli_error($conn);
            }
        }
    } else {
        echo "Query error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Train Checker - information and Checklist Device on Train">
    <meta name="author" content="Developed by Denys Wiyadas - wiyadase@gmail.com">
    <link rel="icon" type="image" href="img/logos.png">

    <title>Update - User jamuuu</title>

    <link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
    <link rel="icon" href="img/favicon.ico" type="image/x-icon">

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        /* .bgimg {
            background-image: url("https://wallpaperaccess.com/full/2098486.jpg");
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            width: 100%;
            height: 100vh; */
        /* responsive height */
        /* } */
    </style>

</head>

<body class="bgimg">
    <div class="container d-flex align-items-center justify-content-center">
        <!-- Outer Row -->

        <div class="col-md-6">
            <div class="card o-hidden border-0 shadow-lg my-5 ">
                <div class="card-body p-0 ">

                    <div class=" row">
                        <!-- <div class="col-lg-12 text-center"><img style="max-width:25%; margin-top:50px;" src="img/logos.png"></div> -->
                        <div class="col-lg-12">
                            <div class="p-3 pb-4 pt-4">
                                <div class="col-lg-12 text-center" style="padding-top:20px;">
                                  <img src="assets/logo_jamu.png" alt="Logo jamuuu" width="150" height="auto">

                                </div><br>
                                <div class="text-center">
                                    <h2 class="h4 text-gray-900 mb-4">Update Data User</h2>
                                </div>
                                <form method="POST">
                                    <div class=" mb-3 mt-3">
                                        <label>Nama User</label>
                                        <input type="text" name="username" class="form-control" value="<?php echo $q_user['username'] ?>" />
                                        <br>
                                        <!-- <label>Level</label>
                                    <input type="text" name="level" class="form-control" value="<?php echo $q_user['level']; ?>" readonly /> -->
                                        <label>Level</label>
                                        <select name="level" class="form-control">
                                            <option value="<?php echo $q_user['level']; ?>"><?php echo $q_user['level']; ?></option>
                                            <!-- Masukkan pilihan level dari database di sini -->
                                        </select>
                                        <br>
                                        <label>Old Password</label>
                                        <input type="text" name="old_password" class="form-control" value="<?php echo $q_user['password'] ?>" readonly />
                                        <br>
                                        <label>New Password</label>
                                        <input type="password" name="new_password" class="form-control" />
                                        <p style="color: red;">*valid password range [8-16]<br>
                                            You can use numbers, lowercase letters, <br>uppercase letters and consist of at least <br> one digit and one letter. </p>
                                        <label>Konfirmasi Password</label>
                                        <input type="password" name="konf_password" class="form-control" />
                                        <br>
                                    </div>
                                    <a <button href="users.php" type="submit" class="btn btn-danger">Kembali</button> </a>
                                    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    </div>
    <!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
    <script type="text/javascript" src="<script src=" https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>"></script> -->
</body>

</html>