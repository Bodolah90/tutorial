<?php
session_start();
if ($_SESSION['role'] != 'user') {
    header("Location: ../index.php");
}
?>

<h2>Dashboard User</h2>
<p>Selamat datang, <?php echo $_SESSION['username']; ?></p>
<a href="../logout.php">Logout</a>
