<?php
session_start(); // Mulai session
require 'includes/auth.php'; // Memuat fungsi autentikasi
require 'includes/functions.php'; // Memuat fungsi utilitas
// Redirect pengguna berdasarkan status login
if (isLoggedIn()) {
    // Jika pengguna sudah login, arahkan ke dashboard
    redirect('pages/dashboard.php');
} else {
    // Jika pengguna belum login, arahkan ke halaman login
    redirect('pages/login.php');
}
?>
