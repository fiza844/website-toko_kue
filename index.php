<?php
session_start();
require_once 'config/database.php';

// Ambil produk populer
$featured_products = mysqli_query($conn, "SELECT * FROM products WHERE category IN ('Kue Ulang Tahun', 'Kue Modern') ORDER BY RAND() LIMIT 4");
$new_products = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC LIMIT 6");

// Ambil kategori unik
$categories = mysqli_query($conn, "SELECT DISTINCT category FROM products LIMIT 6");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Kue Lezat - Kue Segar Setiap Hari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/homepage.css">
</head>
<body>
    <!-- Header & Navigation -->
    <header class="header sticky-top">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <div class="brand-logo">
                        <i class="fas fa-birthday-cake text-primary"></i>
                        <span class="brand-name">Sweet<span class="text-primary">Bake</span></span>
                    </div>
                    <small class="brand-tagline d-block">Toko Kue Premium</small>
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#produk">Produk</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#kategori">Kategori</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#tentang">Tentang Kami</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#kontak">Kontak</a>
                        </li>
                    </ul>
                    
                    <div class="navbar-actions">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="user/cart.php" class="btn btn-outline-primary me-2 cart-btn">
                                <i class="fas fa-shopping-cart"></i>
                                <span class="cart-count">0</span>
                            </a>
                            <div class="dropdown d-inline">
                                <button class="btn btn-primary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                                    <i class="fas fa-user"></i> <?php echo $_SESSION['username']; ?>
                                </button>
                                <ul class="dropdown-menu">
                                    <?php if ($_SESSION['role'] == 'admin'): ?>
                                        <li><a class="dropdown-item" href="admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard Admin</a></li>
                                    <?php else: ?>
                                        <li><a class="dropdown-item" href="user/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                                        <li><a class="dropdown-item" href="user/cart.php"><i class="fas fa-shopping-cart"></i> Keranjang</a></li>
                                    <?php endif; ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a href="auth/login.php" class="btn btn-outline-primary me-2">Login</a>
                            <a href="auth/register.php" class="btn btn-primary">Daftar</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h6 class="hero-subtitle">Selamat Datang di SweetBake</h6>
                        <h1 class="hero-title">Kue Lezat untuk Setiap Momen Bahagia</h1>
                        <p class="hero-description">Dibuat dengan bahan premium dan cinta, setiap gigitan membawa kebahagiaan. Pesan kue custom untuk acara spesial Anda.</p>
                        <div class="hero-buttons">
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="user/products.php" class="btn btn-primary btn-lg">Pesan Sekarang</a>
                            <?php else: ?>
                                <a href="auth/register.php" class="btn btn-primary btn-lg">Mulai Berbelanja</a>
                            <?php endif; ?>
                            <a href="#produk" class="btn btn-outline-primary btn-lg">Lihat Katalog</a>
                        </div>
                        <div class="hero-stats mt-5">
                            <div class="row">
                                <div class="col-4">
                                    <div class="stat-item">
                                        <h3>500+</h3>
                                        <p>Pelanggan Puas</p>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-item">
                                        <h3>50+</h3>
                                        <p>Varian Kue</p>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-item">
                                        <h3>5 Tahun</h3>
                                        <p>Pengalaman</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image">
                        <div class="cake-main">
                            <img src="https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80" alt="Kue Ulang Tahun" class="img-fluid rounded shadow">
                            
                        </div>
                        <div class="cake-secondary">
                            <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1089&q=80" alt="Kue Coklat" class="img-fluid rounded shadow">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="section-products" id="produk">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Produk Unggulan Kami</h2>
                <p class="section-subtitle">Kue terbaik yang selalu dinanti pelanggan</p>
            </div>
            
            <div class="row">
                <?php while ($product = mysqli_fetch_assoc($featured_products)): 
                    $stock_class = $product['stock'] > 10 ? 'in-stock' : ($product['stock'] > 0 ? 'low-stock' : 'out-stock');
                    $stock_text = $product['stock'] > 10 ? 'Tersedia' : ($product['stock'] > 0 ? 'Hampir Habis' : 'Stok Habis');
                ?>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="product-card">
                        <div class="product-badge <?php echo $stock_class; ?>"><?php echo $stock_text; ?></div>
                        <div class="product-image">
                            <img src="<?php echo !empty($product['image']) ? 'assets/images/products/' . $product['image'] : 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'; ?>" 
                                 alt="<?php echo $product['name']; ?>">
                            <div class="product-overlay">
                                <?php if ($product['stock'] > 0 && isset($_SESSION['user_id'])): ?>
                                <form method="POST" action="user/cart.php">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <button type="submit" name="add_to_cart" class="btn-add-to-cart">
                                        <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                                    </button>
                                </form>
                                <?php endif; ?>
                                <a href="user/products.php?view=<?php echo $product['id']; ?>" class="btn-view-details">
                                    <i class="fas fa-eye"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                        <div class="product-content">
                            <div class="product-category"><?php echo $product['category']; ?></div>
                            <h3 class="product-title"><?php echo $product['name']; ?></h3>
                            <p class="product-description"><?php echo substr($product['description'], 0, 60) . '...'; ?></p>
                            <div class="product-price">
                                <span class="price">Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></span>
                                <span class="price-unit">/ pcs</span>
                            </div>
                            <div class="product-meta">
                                <span><i class="fas fa-box"></i> Stok: <?php echo $product['stock']; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            
            <div class="text-center mt-5">
                <a href="user/products.php" class="btn btn-outline-primary btn-lg">Lihat Semua Produk</a>
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section class="section-categories bg-light" id="kategori">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Kategori Kue</h2>
                <p class="section-subtitle">Temukan kue favorit Anda berdasarkan kategori</p>
            </div>
            
            <div class="row">
                <?php 
                $category_data = [
                    ['icon' => 'fas fa-birthday-cake', 'name' => 'Kue Ulang Tahun', 'color' => 'primary', 'count' => 8],
                    ['icon' => 'fas fa-cookie-bite', 'name' => 'Kue Tradisional', 'color' => 'success', 'count' => 12],
                    ['icon' => 'fas fa-utensils', 'name' => 'Kue Modern', 'color' => 'warning', 'count' => 10],
                    ['icon' => 'fas fa-bread-slice', 'name' => 'Roti & Pastry', 'color' => 'info', 'count' => 15],
                    ['icon' => 'fas fa-doughnut', 'name' => 'Donat', 'color' => 'danger', 'count' => 20],
                    ['icon' => 'fas fa-cupcake', 'name' => 'Cupcake', 'color' => 'purple', 'count' => 18]
                ];
                
                foreach ($category_data as $category): 
                ?>
                <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                    <a href="user/products.php?category=<?php echo urlencode($category['name']); ?>" class="category-card">
                        <div class="category-icon bg-<?php echo $category['color']; ?>">
                            <i class="<?php echo $category['icon']; ?>"></i>
                        </div>
                        <h4><?php echo $category['name']; ?></h4>
                        <p><?php echo $category['count']; ?> produk</p>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- New Arrivals -->
    <section class="section-new-arrivals">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Produk Terbaru</h2>
                <p class="section-subtitle">Kue fresh dari dapur kami</p>
            </div>
            
            <div class="row">
                <?php while ($product = mysqli_fetch_assoc($new_products)): 
                    $stock_class = $product['stock'] > 10 ? 'in-stock' : ($product['stock'] > 0 ? 'low-stock' : 'out-stock');
                    $stock_text = $product['stock'] > 10 ? 'Baru' : 'Limited';
                ?>
                <div class="col-lg-2 col-md-4 col-sm-6 mb-4">
                    <div class="new-product-card">
                        <div class="new-product-badge">Baru</div>
                        <div class="new-product-image">
                            <img src="<?php echo !empty($product['image']) ? 'assets/images/products/' . $product['image'] : 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'; ?>" 
                                 alt="<?php echo $product['name']; ?>">
                        </div>
                        <div class="new-product-content">
                            <h4><?php echo substr($product['name'], 0, 20); ?>...</h4>
                            <div class="new-product-price">
                                Rp <?php echo number_format($product['price'], 0, ',', '.'); ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>

    <!-- About Us -->
    <section class="section-about bg-light" id="tentang">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="about-image">
                        <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" 
                             alt="Dapur SweetBake" class="img-fluid rounded shadow">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-content">
                        <h2 class="section-title">Kenapa Memilih SweetBake?</h2>
                        <p>Sejak 2018, SweetBake telah menjadi pilihan utama bagi pencinta kue di seluruh kota. Kami mengutamakan kualitas, rasa, dan kepuasan pelanggan.</p>
                        
                        <div class="about-features mt-4">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-award"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>Bahan Premium</h4>
                                    <p>Menggunakan bahan-bahan terbaik tanpa bahan pengawet</p>
                                </div>
                            </div>
                            
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-leaf"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>Fresh Setiap Hari</h4>
                                    <p>Diproduksi setiap pagi untuk menjaga kesegaran</p>
                                </div>
                            </div>
                            
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-truck"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>Gratis Pengiriman</h4>
                                    <p>Gratis ongkir untuk pemesanan di atas Rp 200.000</p>
                                </div>
                            </div>
                            
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="feature-content">
                                    <h4>Pesan 24 Jam</h4>
                                    <p>Terima pesanan kapan saja melalui website kami</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-about">
                        <a class="navbar-brand" href="index.php">
                            <div class="brand-logo">
                                <i class="fas fa-birthday-cake text-primary"></i>
                                <span class="brand-name">Sweet<span class="text-primary">Bake</span></span>
                            </div>
                        </a>
                        <p>Toko kue premium dengan bahan berkualitas, dibuat dengan penuh cinta untuk setiap momen spesial Anda.</p>
                        <div class="social-links">
                            <a href="#"><i class="fab fa-facebook"></i></a>
                            <a href="#"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-tiktok"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5>Menu</h5>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="#produk">Produk</a></li>
                        <li><a href="#kategori">Kategori</a></li>
                        <li><a href="#tentang">Tentang Kami</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Kontak Kami</h5>
                    <ul class="footer-contact">
                        <li><i class="fas fa-map-marker-alt"></i> Jl. Kue Lezat No. 123, Jakarta</li>
                        <li><i class="fas fa-phone"></i> (021) 1234-5678</li>
                        <li><i class="fas fa-envelope"></i> info@sweetbake.com</li>
                        <li><i class="fab fa-whatsapp"></i> 0812-3456-7890</li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Jam Operasional</h5>
                    <ul class="footer-hours">
                        <li>Senin - Jumat: 08:00 - 20:00</li>
                        <li>Sabtu: 08:00 - 22:00</li>
                        <li>Minggu: 08:00 - 18:00</li>
                    </ul>
                    <div class="payment-methods mt-3">
                        <h6>Metode Pembayaran:</h6>
                        <div class="payment-icons">
                            <i class="fab fa-cc-visa"></i>
                            <i class="fab fa-cc-mastercard"></i>
                            <i class="fab fa-cc-paypal"></i>
                            <i class="fas fa-university"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-0">&copy; <?php echo date('Y'); ?> SweetBake. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-0">Made with <i class="fas fa-heart text-danger"></i> for cake lovers</p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top -->
    <a href="#" class="back-to-top">
        <i class="fas fa-chevron-up"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/homepage.js"></script>
</body>
</html>