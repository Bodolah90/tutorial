<?php
session_start();
include "../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if(isset($_POST['simpan'])){
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];
    $tahun = $_POST['tahun'];
    $status = $_POST['status'];

    mysqli_query($koneksi,"INSERT INTO buku 
    (judul_buku,pengarang,penerbit,tahun_terbit,status)
    VALUES('$judul','$pengarang','$penerbit','$tahun','$status')");

    header("Location: kelola_buku.php");
}
?>

<!DOCTYPE html>
<html>
<head><title>Tambah Buku</title></head>
<body style="background:#0f172a;color:white;font-family:Segoe UI;padding:40px;">

<h2>Tambah Buku</h2>

<form method="POST">
    Judul Buku<br>
    <input name="judul" required><br><br>

    Pengarang<br>
    <input name="pengarang" required><br><br>

    Penerbit<br>
    <input name="penerbit" required><br><br>

    Tahun Terbit<br>
    <input type="number" name="tahun" required><br><br>

    Status<br>
    <select name="status">
        <option value="tersedia">Tersedia</option>
        <option value="tidak">Tidak</option>
    </select><br><br>

    <button name="simpan">Simpan</button>
</form>

</body>
</html>
