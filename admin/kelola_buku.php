<?php
session_start();
include "../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM buku ORDER BY id_buku DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Buku</title>

<style>
/* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: "Segoe UI", sans-serif;
}

body {
    background: linear-gradient(135deg, #020617, #0f172a);
    color: #e5e7eb;
    min-height: 100vh;
    display: flex;
}

/* ===== SIDEBAR ===== */
.sidebar {
    width: 260px;
    background: #020617;
    padding: 25px 20px;
    display: flex;
    flex-direction: column;
}

.sidebar h1 {
    font-size: 22px;
    margin-bottom: 40px;
}

.sidebar h1 span {
    color: #38bdf8;
}

.sidebar a {
    text-decoration: none;
    color: #cbd5f5;
    padding: 12px 15px;
    border-radius: 10px;
    margin-bottom: 10px;
    transition: 0.3s;
}

.sidebar a:hover {
    background: rgba(56,189,248,0.15);
}

.sidebar a.active {
    background: #38bdf8;
    color: #020617;
    font-weight: bold;
}

/* USER */
.sidebar .user {
    margin-top: auto;
}

.sidebar .user p {
    font-size: 14px;
    margin-bottom: 10px;
}

.sidebar .logout {
    display: block;
    background: #ef4444;
    text-align: center;
    padding: 10px;
    border-radius: 10px;
    color: #fff;
    font-weight: bold;
}

/* ===== MAIN CONTENT ===== */
.main {
    flex: 1;
    padding: 40px;
}

/* ===== CARD ===== */
.card {
    max-width: 950px;
    background: linear-gradient(145deg, #020617, #020617dd);
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 0 40px rgba(56,189,248,0.15);
}

.card h2 {
    color: #38bdf8;
    margin-bottom: 15px;
}

/* BUTTON */
.btn {
    padding: 7px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: bold;
    text-decoration: none;
}

.btn.tambah {
    background: #22c55e;
    color: #020617;
    display: inline-block;
    margin-bottom: 15px;
}

.btn.edit {
    background: #38bdf8;
    color: #020617;
}

.btn.hapus {
    background: #ef4444;
    color: #fff;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
}

th {
    color: #94a3b8;
    text-align: left;
    padding-bottom: 12px;
}

td {
    padding: 14px 0;
    border-top: 1px solid rgba(255,255,255,0.06);
}

/* BADGE */
.badge {
    padding: 5px 14px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: bold;
}

.badge.tersedia {
    background: #22c55e;
    color: #020617;
}

.badge.dipinjam {
    background: #facc15;
    color: #020617;
}

</style>

</head>


<body>

<!-- HEADER -->
<body>

<div class="sidebar">
    <h1>Online <span>Library</span></h1>

    <a href="dashboard.php">Home</a>
    <a href="kelola_user.php">Kelola User</a>
    <a href="kelola_buku.php" class="active">Kelola Buku</a>
    <a href="#">Data Transaksi</a>

    <div class="user">
        <p>
            <strong><?= $_SESSION['username']; ?></strong><br>
            <small>Admin</small>
        </p>
        <a href="../logout.php" class="logout">Logout</a>
    </div>
</div>

<div class="main">
    <div class="card">
        <!-- ISI TABEL KAMU -->

    <h2>Kelola Buku</h2>

    <a class="btn tambah" href="tambah_buku.php">+ Tambah Buku</a>

    <table>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Pengarang</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($b=mysqli_fetch_assoc($query)){ ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($b['judul_buku']); ?></td>
            <td><?= htmlspecialchars($b['pengarang']); ?></td>
            <td><?= htmlspecialchars($b['penerbit']); ?></td>
            <td><?= $b['tahun_terbit']; ?></td>
            <td>
                <span class="badge <?= $b['status']; ?>">
                    <?= strtoupper($b['status']); ?>
                </span>
            </td>
            <td>
                <a class="btn edit" href="edit_buku.php?id=<?= $b['id_buku']; ?>">Edit</a>
                <a class="btn hapus" href="hapus_buku.php?id=<?= $b['id_buku']; ?>"
                   onclick="return confirm('Yakin hapus buku?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
