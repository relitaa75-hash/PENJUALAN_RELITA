<!DOCTYPE html>
<html>
<head>
    <title>Login Sistem Penjualan</title>
</head>
<body>

<h2>LOGIN</h2>

<form action="login.php" method="post">
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">LOGIN</button>
</form>

<?php
if (isset($_GET['pesan'])) {
    if ($_GET['pesan'] == 'gagal') {
        echo "<p style='color:red'>Login gagal!</p>";
    }
}
?>

</body>
</html>

