<?php
session_start();
require '../includes/db.php';
require '../includes/auth.php';
require '../includes/functions.php';

if (isPostRequest()) {
    $username = validateInput($_POST['username']);
    $password = validateInput($_POST['password']);

    $stmt = $pdo->prepare('SELECT * FROM user WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['message'] = 'Login berhasil!'; // Corrected typo here
        redirect('dashboard.php');
    } else {
        $_SESSION['error'] = 'Username atau password salah!';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="container">
        <h2>Welcome in TODO APP</h2>
        <?php displayAlert(); ?>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p>Belum punya akun? <a href="register.php">Register disini</a></p>
    </div>
</body>

</html>