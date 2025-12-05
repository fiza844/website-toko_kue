<?php
// logout.php - Versi sederhana
session_start();

// Catat aktivitas logout (untuk log)
$log_message = "User " . ($_SESSION['user_name'] ?? $_SESSION['customer_name'] ?? 'Unknown') . " logged out";
error_log(date('[Y-m-d H:i:s]') . " " . $log_message . "\n", 3, "activity.log");

// Hapus semua data session
$_SESSION = array();

// Hapus cookie session jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hancurkan session
session_destroy();

// Redirect ke halaman login dengan pesan sukses
session_start();
$_SESSION['message'] = "Anda berhasil logout. Sampai jumpa kembali!";
header('Location: login.php');
exit();
?>