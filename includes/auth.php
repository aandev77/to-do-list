<?php
// Fungsi untuk memeriksa apakah pengguna sudah login
function isLoggedIn(){
    return isset($_SESSION['user_id']);
}

// Fungsi untuk memeriksa apakah pengguna adalah pemilik task
function isTaskOwner($task_id, $pdo) {
    if (!isLoggedIn()) { // Jika user belum login, tidak bisa memiliki task
        return false;
    }

    $user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare('SELECT user_id FROM task WHERE id = ?');
    $stmt->execute([$task_id]);
    $task = $stmt->fetch();

    return $task && $task['user_id'] == $user_id;
}


// Redirect pengguna ke halaman login jika belum login
function requireLogin(){
    if (!isLoggedIn()) {
        header('Location: ../pages/login.php');
        exit();
    }
}

// Redirect pengguna ke halaman dashboard jika sudah login
function requireGuest(){
    if (isLoggedIn()) {
        header('Location: ../pages/dashboard.php');
        exit();
    }
}
?>
