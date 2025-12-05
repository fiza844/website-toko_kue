<?php
require_once '../config/database.php';
require_once '../includes/auth_check.php';

if ($_SESSION['role'] != 'user') {
    header('Location: ../admin/dashboard.php');
    exit();
}

// Ambil produk terbaru
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC LIMIT 6");

// Hitung item di keranjang
$cart_count = mysqli_fetch_assoc(mysqli_query($conn, 
    "SELECT COUNT(*) as count FROM carts WHERE user_id = {$_SESSION['user_id']}"
))['count'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Toko Kue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="container-fluid mt-4">
        <!-- Hero Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="p-5 bg-primary text-white rounded">
                    <h1 class="display-4">Selamat Datang di Toko Kue Kami!</h1>
                    <p class="lead">Temukan berbagai macam kue lezat dengan kualitas terbaik</p>
                    <a href="products.php" class="btn btn-light btn-lg">Lihat Katalog Kue</a>
                </div>
            </div>
        </div>
        
        <!-- Produk Terbaru -->
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="mb-4">Kue Terbaru</h2>
                <div class="row">
                    <?php while ($product = mysqli_fetch_assoc($products)): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $product['name']; ?></h5>
                                <p class="card-text"><?php echo substr($product['description'], 0, 100); ?>...</p>
                                <h6 class="text-primary">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></h6>
                                <p class="text-muted">Stok: <?php echo $product['stock']; ?></p>
                                
                                <?php if ($product['stock'] > 0): ?>
                                <form method="POST" action="cart.php">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <div class="input-group mb-3">
                                        <input type="number" name="quantity" class="form-control" value="1" min="1" max="<?php echo $product['stock']; ?>">
                                        <button type="submit" name="add_to_cart" class="btn btn-success">
                                            <i class="bi bi-cart-plus"></i> Tambah
                                        </button>
                                    </div>
                                </form>
                                <?php else: ?>
                                    <button class="btn btn-secondary w-100" disabled>Stok Habis</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
        </div>
        
        <!-- Quick Links -->
        <div class="row">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-cart fs-1 text-primary mb-3"></i>
                        <h5>Keranjang Belanja</h5>
                        <p class="card-text"><?php echo $cart_count; ?> item di keranjang</p>
                        <a href="cart.php" class="btn btn-primary">Lihat Keranjang</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-cake fs-1 text-success mb-3"></i>
                        <h5>Katalog Kue</h5>
                        <p class="card-text">Lihat semua produk kue kami</p>
                        <a href="products.php" class="btn btn-success">Lihat Katalog</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-person-circle fs-1 text-warning mb-3"></i>
                        <h5>Profil Saya</h5>
                        <p class="card-text">Kelola akun dan pesanan</p>
                        <a href="profile.php" class="btn btn-warning">Lihat Profil</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include '../includes/footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html>