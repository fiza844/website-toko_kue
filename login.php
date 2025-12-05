<?php
session_start();
require_once '../config/database.php';

// Inisialisasi variabel
$username = $password = '';
$username_err = $password_err = '';
$remember_me = false;

// Proses form login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Login sebagai user/admin
    if (isset($_POST['login'])) {
        // Validasi username
        if (empty(trim($_POST['username']))) {
            $username_err = 'Silakan masukkan username';
        } else {
            $username = clean_input($_POST['username']);
        }
        
        // Validasi password
        if (empty(trim($_POST['password']))) {
            $password_err = 'Silakan masukkan password';
        } else {
            $password = trim($_POST['password']);
        }
        
        // Remember me
        $remember_me = isset($_POST['remember_me']) ? true : false;
        
        // Jika tidak ada error, proses login
        if (empty($username_err) && empty($password_err)) {
            // Query untuk mencari user di database
            $query = "SELECT id, username, email, password, role, created_at FROM users 
                     WHERE username = ? OR email = ? LIMIT 1";
            
            $stmt = mysqli_prepare($conn, $query);
            mysqli_stmt_bind_param($stmt, "ss", $username, $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if (mysqli_num_rows($result) == 1) {
                $user = mysqli_fetch_assoc($result);
                
                // Verifikasi password
                if (password_verify($password, $user['password'])) {
                    // Set session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];
                    $_SESSION['logged_in'] = true;
                    $_SESSION['login_time'] = time();
                    
                    // Update last login (opsional - tambahkan kolom last_login di tabel users)
                    // $update_query = "UPDATE users SET last_login = NOW() WHERE id = ?";
                    // $update_stmt = mysqli_prepare($conn, $update_query);
                    // mysqli_stmt_bind_param($update_stmt, "i", $user['id']);
                    // mysqli_stmt_execute($update_stmt);
                    
                    // Remember me cookie (30 hari)
                    if ($remember_me) {
                        $token = bin2hex(random_bytes(32)); // Generate secure token
                        $expiry = time() + (30 * 24 * 60 * 60); // 30 hari
                        
                        // Simpan token di database (opsional - butuh tabel remember_tokens)
                        // setcookie('remember_token', $token, $expiry, "/");
                    }
                    
                    // Redirect berdasarkan role
                    if ($user['role'] == 'admin') {
                        header('Location: ../admin/dashboard.php');
                    } else {
                        header('Location: ../user/dashboard.php');
                    }
                    exit();
                } else {
                    $password_err = 'Password salah';
                }
            } else {
                $username_err = 'Username/Email tidak ditemukan';
            }
            
            mysqli_stmt_close($stmt);
        }
    }
    
    // Login sebagai guest
    elseif (isset($_POST['guest_login'])) {
        $_SESSION['guest'] = true;
        $_SESSION['guest_id'] = 'guest_' . uniqid();
        $_SESSION['guest_name'] = 'Tamu';
        header('Location: ../index.php');
        exit();
    }
}

// Check for demo login - Dihapus karena tidak menggunakan database
// User demo harus didaftarkan dulu di database
?>
<!DOCTYPE html>
<html lang="id" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SweetBake Toko Kue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/auth.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }
        
        .login-bg {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
    </style>
</head>
<body class="d-flex flex-column h-100 login-bg">
    <!-- Header -->
    <header class="login-header">
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
                <a class="navbar-brand" href="../index.php">
                    <div class="brand-logo">
                        <i class="fas fa-birthday-cake text-warning"></i>
                        <span class="brand-name">Sweet<span class="text-warning">Bake</span></span>
                    </div>
                </a>
                <div class="navbar-text">
                    <a href="../index.php" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-home"></i> Kembali ke Home
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-shrink-0">
        <div class="container py-5">
            <div class="row justify-content-center align-items-center min-vh-80">
                <!-- Left Column - Welcome & Guest Access -->
                <div class="col-lg-5 mb-5 mb-lg-0">
                    <div class="welcome-card card border-0 shadow-lg">
                        <div class="card-body p-4 p-md-5">
                            <h1 class="display-5 fw-bold text-white mb-4">Selamat Datang di SweetBake</h1>
                            <p class="lead text-light mb-4">Toko kue premium dengan rasa yang tak terlupakan. Masuk untuk pengalaman belanja terbaik atau jelajahi sebagai tamu.</p>
                            
                            <!-- Guest Login Card -->
                            <div class="guest-card card border-0 bg-dark bg-opacity-50 text-white mb-4">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="guest-icon me-3">
                                            <i class="fas fa-user-clock fa-2x text-warning"></i>
                                        </div>
                                        <div>
                                            <h5 class="card-title mb-0">Akses sebagai Tamu</h5>
                                            <p class="card-text small">Jelajahi katalog tanpa akun</p>
                                        </div>
                                    </div>
                                    <p class="card-text small mb-3">Sebagai tamu, Anda dapat:</p>
                                    <ul class="guest-features">
                                        <li><i class="fas fa-check-circle text-success me-2"></i>Lihat semua produk</li>
                                        <li><i class="fas fa-check-circle text-success me-2"></i>Lihat detail produk</li>
                                        <li><i class="fas fa-check-circle text-success me-2"></i>Baca testimoni</li>
                                        <li><i class="fas fa-info-circle text-warning me-2"></i>Tidak dapat berbelanja</li>
                                    </ul>
                                    <form method="POST" action="">
                                        <button type="submit" name="guest_login" class="btn btn-outline-warning w-100">
                                            <i class="fas fa-sign-in-alt me-2"></i>Masuk sebagai Tamu
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            <!-- Quick Stats -->
                            <div class="stats-grid">
                                <?php
                                // Ambil statistik dari database
                                $total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role='user'"))['count'];
                                $total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products"))['count'];
                                $total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'];
                                ?>
                                <div class="stat-item">
                                    <div class="stat-number"><?php echo $total_users; ?>+</div>
                                    <div class="stat-label">Pengguna</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number"><?php echo $total_products; ?>+</div>
                                    <div class="stat-label">Produk</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number"><?php echo $total_orders; ?>+</div>
                                    <div class="stat-label">Pesanan</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Right Column - Login Form -->
                <div class="col-lg-5">
                    <div class="login-card card border-0 shadow-lg">
                        <div class="card-header bg-transparent border-0 pt-4">
                            <h2 class="text-center mb-0">
                                <i class="fas fa-sign-in-alt text-primary me-2"></i>
                                <span class="text-gradient">Masuk ke Akun</span>
                            </h2>
                            <p class="text-center text-muted mb-0">Gunakan akun yang sudah terdaftar di database</p>
                        </div>
                        
                        <div class="card-body p-4 p-md-5">
                            <?php if (isset($_GET['registered'])): ?>
                                <div class="alert alert-success alert-dismissible fade show">
                                    <i class="fas fa-check-circle me-2"></i>
                                    Pendaftaran berhasil! Silakan login.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (isset($_GET['logout'])): ?>
                                <div class="alert alert-info alert-dismissible fade show">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Anda telah berhasil logout.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (isset($_GET['error'])): ?>
                                <div class="alert alert-danger alert-dismissible fade show">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <?php 
                                    $error_msg = clean_input($_GET['error']);
                                    switch($error_msg) {
                                        case 'login_required':
                                            echo 'Silakan login terlebih dahulu';
                                            break;
                                        case 'invalid_credentials':
                                            echo 'Username atau password salah';
                                            break;
                                        default:
                                            echo 'Terjadi kesalahan. Silakan coba lagi';
                                    }
                                    ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (isset($_GET['password_reset'])): ?>
                                <div class="alert alert-success alert-dismissible fade show">
                                    <i class="fas fa-check-circle me-2"></i>
                                    Password berhasil direset! Silakan login dengan password baru.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST" action="" id="loginForm">
                                <!-- Username/Email -->
                                <div class="mb-4">
                                    <label for="username" class="form-label">
                                        <i class="fas fa-user-circle me-2 text-primary"></i>Username atau Email
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-user text-muted"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control <?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?> border-start-0" 
                                               id="username" 
                                               name="username" 
                                               value="<?php echo htmlspecialchars($username); ?>"
                                               placeholder="Masukkan username atau email"
                                               required>
                                        <div class="invalid-feedback">
                                            <?php echo $username_err; ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Password -->
                                <div class="mb-4">
                                    <label for="password" class="form-label">
                                        <i class="fas fa-lock me-2 text-primary"></i>Password
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-key text-muted"></i>
                                        </span>
                                        <input type="password" 
                                               class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?> border-start-0 password-input" 
                                               id="password" 
                                               name="password" 
                                               placeholder="Masukkan password"
                                               required>
                                        <button class="btn btn-outline-secondary border-start-0" type="button" id="togglePassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <div class="invalid-feedback">
                                            <?php echo $password_err; ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Remember Me & Forgot Password -->
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="remember_me" name="remember_me" <?php echo $remember_me ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="remember_me">
                                            Ingat Saya
                                        </label>
                                    </div>
                                    <a href="forgot_password.php" class="text-decoration-none">
                                        <i class="fas fa-key me-1"></i> Lupa Password?
                                    </a>
                                </div>
                                
                                <!-- Submit Button -->
                                <div class="d-grid mb-4">
                                    <button type="submit" name="login" class="btn btn-primary btn-lg btn-gradient">
                                        <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Akun
                                    </button>
                                </div>
                                
                                <!-- Divider -->
                                <div class="divider my-4">
                                    <span class="px-3 bg-white">atau</span>
                                </div>
                                
                                <!-- Register Link -->
                                <div class="text-center">
                                    <p class="mb-0">Belum punya akun? 
                                        <a href="register.php" class="text-decoration-none fw-bold">
                                            <i class="fas fa-user-plus me-1"></i>Daftar Sekarang
                                        </a>
                                    </p>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Login Types Info -->
                        <div class="card-footer bg-transparent border-0 pb-4">
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="login-type">
                                        <i class="fas fa-user-shield fa-2x text-primary mb-2"></i>
                                        <h6>Admin</h6>
                                        <p class="small mb-0">Kelola produk & pesanan</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="login-type">
                                        <i class="fas fa-user fa-2x text-success mb-2"></i>
                                        <h6>User</h6>
                                        <p class="small mb-0">Beli & lihat pesanan</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="login-footer mt-auto">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-light">
                        &copy; <?php echo date('Y'); ?> SweetBake. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-light me-3"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-light me-3"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-light"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../assets/js/login.js"></script>
</body>
</html>