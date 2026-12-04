<?php
// Fungsi untuk menampilkan pesan alert
function displayAlert(){
    if (isset($_SESSION['message'])) {
        echo '<div class="alert alert-success">'. $_SESSION['message'] .'</div>';
        unset($_SESSION['message']);
    }

    if (isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger">'. $_SESSION['error'] .'</div>';
        unset($_SESSION['error']);
    }
}

// Fungsi untuk memvalidasi input
function validateInput($data){
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Fungsi untuk mendapatkan label prioritas
function getPriorityLabel($priority){
    switch ($priority) {
        case 'rendah':
            return 'Rendah';
        case 'sedang':
            return 'Sedang';
        case 'tinggi':
            return 'Tinggi';
        default:
            return 'Tidak Diketahui';
    }
}

// Fungsi untuk memeriksa apakah task sudah selesai
function isTaskCompleted($completed) {
    return $completed ? 'completed' : '';
}

// Fungsi untuk memeriksa apakah request adalah POST
function isPostRequest(){
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

// Fungsi untuk redirect ke halaman tertentu
function redirect($location){
    header("Location: $location");
    exit();
}
?>
