<?php
session_start();
include "../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: kelola_user.php");
    exit;
}

$id = mysqli_real_escape_string($koneksi, $_GET['id']);

$query = mysqli_query($koneksi, "SELECT * FROM user WHERE id='$id'");
$data  = mysqli_fetch_assoc($query);

if (!$data) {
    echo "User tidak ditemukan!";
    exit;
}

// Admin tidak boleh ubah dirinya sendiri
if ($data['username'] == $_SESSION['username']) {
    header("Location: kelola_user.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Ubah Role</title>

<style>
body{
    background:#020617;
    color:#e5e7eb;
    font-family:Segoe UI,sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.card{
    background:#0f172a;
    padding:30px;
    border-radius:14px;
    width:320px;
    box-shadow:0 15px 40px rgba(0,0,0,.6);
}

h2{
    color:#38bdf8;
    margin-bottom:20px;
}

label{
    display:block;
    margin-bottom:8px;
}

select{
    width:100%;
    padding:10px;
    border-radius:8px;
    border:none;
    margin-bottom:20px;
}

button{
    width:100%;
    padding:10px;
    background:#38bdf8;
    border:none;
    border-radius:10px;
    font-weight:bold;
    cursor:pointer;
}

a{
    display:block;
    text-align:center;
    margin-top:15px;
    color:#94a3b8;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="card">
    <h2>Ubah Role</h2>

    <form action="proses_ubah_role.php" method="POST">
        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <label>Username</label>
        <input type="text" value="<?= $data['username']; ?>" readonly style="width:100%;padding:10px;border-radius:8px;border:none;margin-bottom:15px;">

        <label>Role</label>
        <select name="role" required>
            <option value="user" <?= $data['role']=='user'?'selected':''; ?>>User</option>
            <option value="admin" <?= $data['role']=='admin'?'selected':''; ?>>Admin</option>
        </select>

        <button type="submit" name="ubah_role">Simpan</button>
        <a href="kelola_user.php">Batal</a>
    </form>
</div>

</body>
</html>
