<?php
include "config/config.php";

if (isset($_POST['daftar'])) {

    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cek username
    $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username'");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
            alert('Username sudah digunakan!');
            window.location='register.php';
        </script>";
        exit;
    }

    // Role otomatis USER
    $role = 'user';

    $query = mysqli_query($koneksi,
        "INSERT INTO user (username, password, role)
         VALUES ('$username', '$password', '$role')"
    );

    if ($query) {
        echo "<script>
            alert('Registrasi berhasil, silakan login!');
            window.location='login/login.php';
        </script>";
    } else {
        echo "Registrasi gagal!";
    }
}
?>
