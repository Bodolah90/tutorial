<?php
session_start();
include "../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if (!isset($_POST['ubah_role'])) {
    header("Location: kelola_user.php");
    exit;
}

$id   = mysqli_real_escape_string($koneksi, $_POST['id']);
$role = mysqli_real_escape_string($koneksi, $_POST['role']);

// Update role
$query = mysqli_query(
    $koneksi,
    "UPDATE user SET role='$role' WHERE id='$id'"
);

if ($query) {
    header("Location: kelola_user.php");
} else {
    echo "Gagal mengubah role!";
}
