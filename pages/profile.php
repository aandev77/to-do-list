<?php

session_start();

require '../includes/db.php';
require '../includes/auth.php';
require '../includes/functions.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$error = "";
$message = "";

if (isPostRequest()) {
    if (isset($_POST['update_username'])) {
        $new_username = validateInput($_POST['new_username']);

        // Check if the new username is already in use
        $stmt = $pdo->prepare('SELECT id FROM user WHERE username = ? AND id != ?');
        $stmt->execute([$new_username, $user_id]);

        if ($stmt->fetch()) {
            $error = "Username sudah digunakan!";
        } else {
            // Update username
            $stmt = $pdo->prepare('UPDATE user SET username = ? WHERE id = ?');
            if ($stmt->execute([$new_username, $user_id])) {
                $_SESSION['username'] = $new_username;
                $message = "Username berhasil diubah!";
            } else {
                $error = "Gagal mengubah username!";
            }
        }
    } elseif (isset($_POST['update_password'])) {
        $current_password = validateInput($_POST['current_password']);
        $new_password = validateInput($_POST['new_password']);
        $confirm_password = validateInput($_POST['confirm_password']);

        // Check current password
        $stmt = $pdo->prepare('SELECT password FROM user WHERE id = ?');
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();

        if (!password_verify($current_password, $user['password'])) {
            $error = "Password saat ini salah!";
        } elseif ($new_password !== $confirm_password) {
            $error = "Password baru dan konfirmasi password tidak cocok!";
        } else {
            // Update password
            $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare('UPDATE user SET password = ? WHERE id = ?');
            if ($stmt->execute([$hashed_password, $user_id])) {
                $message = "Password berhasil diubah!";
            } else {
                $error = "Gagal mengubah password!";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <link rel="stylesheet" href="../css/style.css">
    <script>
        function togglePassword(id) {
            var input = document.getElementById(id);
            if (input.type === "password") {
                input.type = "text";
            } else {
                input.type = "password";
            }
        }
    </script>
    <style>
        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-wrapper input {
            flex: 1;
            padding-right: 40px;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            cursor: pointer;
            color: #555;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Profil</h2>
        <a href="dashboard.php">Kembali ke Dashboard</a>

        <?php if ($error) : ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

<?php if ($message) : ?>
    <div class="alert alert-success"><?= $message ?></div>

<?php endif; ?>

<h3>Ubah Username</h3>
<form method="POST">
    <label for="new_username">Username Baru:</label>
    <input type="text" name="new_username" value="<?= htmlspecialchars($username) ?>" required>
    <button type="submit" name="update_username">Update Username</button>
</form>

<h3>Ubah Password</h3>
<form method="POST">
    <label for="current_password">Password Saat Ini:</label>
    <div class="password-wrapper">
        <input type="password" id="current_password" name="current_password" required>
        <span class="toggle-password" onclick="togglePassword('current_password')">Show</span>
    </div>

    <label for="new_password">Password Baru:</label>
    <div class="password-wrapper">
        <input type="password" id="new_password" name="new_password" required>
        <span class="toggle-password" onclick="togglePassword('new_password')">Show</span>
    </div>

    <label for="confirm_password">Konfirmasi Password Baru:</label>
    <div class="password-wrapper">
        <input type="password" id="confirm_password" name="confirm_password" required>
        <span class="toggle-password" onclick="togglePassword('confirm_password')">Show</span>
    </div>

    <button type="submit" name="update_password">Update Password</button>
</form>