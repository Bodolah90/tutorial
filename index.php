<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Perpustakaan</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="login-box">
    <h2>Login Perpustakaan</h2>

    <form action="login/proses_login.php" method="POST">
        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" name="login">Login</button>
    </form>

    <!-- LINK REGISTER -->
    <div class="register-link">
        <p>Belum punya akun?</p>
        <a href="register.php">Daftar sebagai User</a>
    </div>
</div>

</body>
</html>
