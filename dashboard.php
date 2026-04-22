<?php
require 'config.php';
// Proteksi halaman
if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit;
}
?>
<html>
    <head>
        <title>Dashboard</title>
    </head>
<body>
    <h2>Dashboard</h2>
    <p>Selamat datang, <b><?php echo $_SESSION['username']; ?></b></p>
    <p>Role: <?php echo $_SESSION['role']; ?></p>
    <a href="logout.php">Logout</a>
</body>
</html>