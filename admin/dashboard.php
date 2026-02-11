<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../css/dashboard_admin.css">
</head>
<body>

<!-- HEADER -->
<div class="navbar">
    <div class="logo">
        Online <span>Library</span>
    </div>

    <ul class="menu">
        <li class="active">Home</li>
        <li><a href="./kelola_user.php">Kelola User</a></li>
        <li><a href="./kelola_buku.php    ">Kelola Buku</a></li>
        <li><a href="#">Data Transaksi</a></li>
    </ul>

    <div class="user-info">
        <div class="user-text">
            <strong><?= $_SESSION['username']; ?></strong><br>
            <small>Admin</small>
        </div>
        <a href="../logout.php" class="logout">Logout</a>
    </div>
</div>

<div class="content">
    <h2>Dashboard</h2>
    <p>Selamat datang di sistem informasi perpustakaan.</p>
</div>



</body>
</html>
