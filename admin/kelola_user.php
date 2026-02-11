<?php
session_start();
include "../config/config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM user ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola User</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', sans-serif;
}

body{
    background: linear-gradient(135deg,#020617,#0f172a);
    color:#e5e7eb;
    display:flex;
}

/* ===== SIDEBAR ===== */
.sidebar{
    width:240px;
    background:#020617;
    padding:25px;
    min-height:100vh;
}

.sidebar h2{
    color:#38bdf8;
    margin-bottom:30px;
}

.menu a{
    display:block;
    padding:12px 16px;
    color:#cbd5f5;
    text-decoration:none;
    border-radius:10px;
    margin-bottom:10px;
}

.menu a.active,
.menu a:hover{
    background:#38bdf8;
    color:#020617;
    font-weight:bold;
}

.sidebar-footer{
    position:absolute;
    bottom:25px;
    left:25px;
}

.logout{
    background:#ef4444;
    padding:10px 20px;
    color:#fff;
    border-radius:10px;
    text-decoration:none;
    display:inline-block;
}

/* ===== CONTENT ===== */
.content{
    flex:1;
    padding:40px;
}

.content h1{
    color:#38bdf8;
    margin-bottom:25px;
}

/* ===== TABLE CARD ===== */
.card{
    background:rgba(2,6,23,.7);
    border-radius:16px;
    padding:25px;
    max-width:720px;
    box-shadow:0 15px 40px rgba(0,0,0,.6);
}

table{
    width:100%;
    border-collapse:collapse;
}

thead th{
    text-align:left;
    padding:14px;
    color:#94a3b8;
    font-size:14px;
}

tbody td{
    padding:14px;
    border-top:1px solid #1e293b;
}

/* ===== BADGE ===== */
.badge{
    padding:6px 14px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
    display:inline-block;
}

.admin{
    background:#22c55e;
    color:#022c22;
}

.user{
    background:#facc15;
    color:#422006;
}

/* ===== BUTTON ===== */
.btn{
    padding:8px 16px;
    border-radius:10px;
    background:#38bdf8;
    color:#020617;
    text-decoration:none;
    font-size:13px;
    font-weight:bold;
}

.disabled{
    color:#64748b;
}
</style>
</head>

<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <h2>Online <span style="color:white">Library</span></h2>

    <div class="menu">
        <a href="dashboard.php">Home</a>
        <a href="kelola_user.php" class="active">Kelola User</a>
        <a href="kelola_buku.php">Kelola Buku</a>
        <a href="#">Data Transaksi</a>
    </div>

    <div class="sidebar-footer">
        <p><b><?= $_SESSION['username']; ?></b><br>Admin</p><br>
        <a href="../logout.php" class="logout">Logout</a>
    </div>
</div>

<!-- ===== CONTENT ===== -->
<div class="content">
    <h1>Kelola User</h1>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no=1; while($row=mysqli_fetch_assoc($query)){ ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['username']); ?></td>
                    <td>
                        <span class="badge <?= $row['role']; ?>">
                            <?= strtoupper($row['role']); ?>
                        </span>
                    </td>
                    <td>
                        <?php if($row['username']==$_SESSION['username']){ ?>
                            <span class="disabled">Tidak bisa</span>
                        <?php } else { ?>
                            <a class="btn" href="ubah_role.php?id=<?= $row['id']; ?>">Ubah Role</a>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
