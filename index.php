<?php
require 'koneksi.php';
require 'config.php';

//jika sudah login
if(isset($_SESSION['username'])){
    header("Location: dashboard.php");
    exit;
}
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    // Query cek user
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
       
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];
        
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Login gagal";
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Login Session + Database</title>
    </head>
    <body>
        <h2>Login Sistem</h2>
        <?php if($error): ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <username>username:<input type="text" name="username" required></username><br><br>
            <password>password:<input type="password" name="password" required></password><br><br>
            <button type="submit">Login</button>
        </form>
    </body>
</html>