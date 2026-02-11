<?php
session_start();
include "../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT * FROM buku WHERE id_buku='$id'"));

if(isset($_POST['update'])){
    mysqli_query($koneksi,"UPDATE buku SET
        judul_buku='$_POST[judul]',
        pengarang='$_POST[pengarang]',
        penerbit='$_POST[penerbit]',
        tahun_terbit='$_POST[tahun]',
        status='$_POST[status]'
        WHERE id_buku='$id'");
    header("Location: kelola_buku.php");
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit Buku</title></head>
<body style="background:#0f172a;color:white;font-family:Segoe UI;padding:40px;">

<h2>Edit Buku</h2>

<form method="POST">
    Judul<br>
    <input name="judul" value="<?= $data['judul_buku']; ?>"><br><br>

    Pengarang<br>
    <input name="pengarang" value="<?= $data['pengarang']; ?>"><br><br>

    Penerbit<br>
    <input name="penerbit" value="<?= $data['penerbit']; ?>"><br><br>

    Tahun<br>
    <input name="tahun" value="<?= $data['tahun_terbit']; ?>"><br><br>

    Status<br>
    <select name="status">
        <option value="tersedia" <?= $data['status']=='tersedia'?'selected':''; ?>>Tersedia</option>
        <option value="tidak" <?= $data['status']=='tidak'?'selected':''; ?>>Tidak</option>
    </select><br><br>

    <button name="update">Update</button>
</form>

</body>
</html>
