<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register User</title>
</head>
<body>

<h2>Daftar Akun User</h2>

<form action="proses_register.php" method="POST">
    <table>
        <tr>
            <td>Username</td>
            <td><input type="text" name="username" required></td>
        </tr>
        <tr>
            <td>Password</td>
            <td><input type="password" name="password" required></td>
        </tr>
        <tr>
            <td></td>
            <td>
                <button type="submit" name="daftar">Daftar</button>
                <a href="login/login.php">Kembali</a>
            </td>
        </tr>
    </table>
</form>

</body>
</html>
