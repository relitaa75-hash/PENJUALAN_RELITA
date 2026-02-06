<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] != 'kasir') {
    header("location:../index.php");
}
?>

<h2>Dashboard Kasir</h2>
<p>Selamat datang, <?= $_SESSION['username']; ?></p>

<a href="../logout.php">Logout</a>
