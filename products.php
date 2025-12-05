[file name]: user/products.php
[file content begin]
<?php
session_start();
require_once '../config/database.php';

// Inisialisasi variabel filter
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$search_query = isset($_GET['search']) ? $_GET['search'] : '';
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 12; // Produk per halaman
$offset = ($page - 1) * $limit;

// Query dasar dengan filter
$query = "SELECT * FROM products WHERE 1=1";
$count_query = "SELECT COUNT(*) as total FROM products WHERE 1=1";

// Filter kategori
if (!empty($category_filter)) {
    $query .= " AND category = '" . mysqli_real_escape_string($conn, $category_filter) . "'";
    $count_query .= " AND category = '" . mysqli_real_escape_string($conn, $category_filter) . "'";
}

// Filter pencarian
if (!empty($search_query)) {
    $query .= " AND (name LIKE '%" . mysqli_real_escape_string($conn, $search_query) . "%' 
                  OR description LIKE '%" . mysqli_real_escape_string($conn, $search_query) . "%'
                  OR category LIKE '%" . mysqli_real_escape_string($conn, $search_query) . "%')";
    $count_query .= " AND (name LIKE '%" . mysqli_real_escape_string($conn, $search_query) . "%' 
                  OR description LIKE '%" . mysqli_real_escape_string($conn, $search_query) . "%'
                  OR category LIKE '%" . mysqli_real_escape_string($conn, $search_query) . "%')";
}

// Filter stok (opsional - hanya tampilkan yang ada stok)
if (isset($_GET['in_stock']) && $_GET['in_stock'] == '1') {
    $query .= " AND stock > 0";
    $count_query .= " AND stock > 0";
}

// Sorting
switch ($sort_by) {
    case 'price_low':
        $query .= " ORDER BY price ASC";
        break;
    case 'price_high':
        $query .= " ORDER BY price DESC";
        break;
    case 'name':
        $query .= " ORDER BY name ASC";
        break;
    case 'popular':
        // Jika tidak ada kolom sold, gunakan yang lain
        $query .= " ORDER BY id DESC";
        break;
    default:
        $query .= " ORDER BY created_at DESC";
        break;
}

// Tambahkan limit dan offset untuk pagination
$query .= " LIMIT $limit OFFSET $offset";

// Eksekusi query
$products = mysqli_query($conn, $query);
$count_result = mysqli_query($conn, $count_query);
$total_row = mysqli_fetch_assoc($count_result);
$total_products = $total_row['total'];
$total_pages = ceil($total_products / $limit);

// Ambil kategori unik untuk filter
$categories = mysqli_query($conn, "SELECT DISTINCT category FROM products ORDER BY category");

// Ambil parameter view untuk detail produk
$product_id = isset($_GET['view']) ? (int)$_GET['view'] : 0;
$product_detail = null;
if ($product_id > 0) {
    $product_detail_query = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id");
    $product_detail = mysqli_fetch_assoc($product_detail_query);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - SweetBake</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .products-container {
            padding: 40px 0;
            background-color: #f8f9fa;
            min-height: 70vh;
        }
        
        .filter-sidebar {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            position: sticky;
            top: 100px;
        }
        
        .filter-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }
        
        .category-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .category-list li {
            margin-bottom: 10px;
        }
        
        .category-list a {
            color: #555;
            text-decoration: none;
            display: flex;
            justify-content: space-between;
            padding: 8px 12px;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .category-list a:hover, .category-list a.active {
            background-color: #e9f5ff;
            color: #007bff;
        }
        
        .category-count {
            background-color: #f0f0f0;
            border-radius: 20px;
            padding: 2px 8px;
            font-size: 0.8rem;
        }
        
        .products-header {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        
        .sort-dropdown .btn {
            border: 1px solid #dee2e6;
        }
        
        .product-card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s, box-shadow 0.3s;
            margin-bottom: 30px;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .product-image {
            height: 200px;
            overflow: hidden;
            position: relative;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .product-card:hover .product-image img {
            transform: scale(1.05);
        }
        
        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .badge-new {
            background-color: #28a745;
            color: white;
        }
        
        .badge-sale {
            background-color: #dc3545;
            color: white;
        }
        
        .badge-popular {
            background-color: #ffc107;
            color: #212529;
        }
        
        .product-content {
            padding: 20px;
        }
        
        .product-category {
            color: #6c757d;
            font-size: 0.85rem;
            margin-bottom: 5px;
        }
        
        .product-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
            height: 50px;
            overflow: hidden;
        }
        
        .product-price {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .current-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: #007bff;
        }
        
        .original-price {
            font-size: 0.9rem;
            color: #6c757d;
            text-decoration: line-through;
            margin-left: 10px;
        }
        
        .product-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            color: #6c757d;
            border-top: 1px solid #f0f0f0;
            padding-top: 15px;
        }
        
        .product-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        
        .btn-add-cart {
            flex: 1;
            background-color: #007bff;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 0.9rem;
            transition: background-color 0.3s;
        }
        
        .btn-add-cart:hover {
            background-color: #0056b3;
        }
        
        .btn-detail {
            flex: 1;
            background-color: #f8f9fa;
            color: #333;
            border: 1px solid #dee2e6;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 0.9rem;
            transition: all 0.3s;
        }
        
        .btn-detail:hover {
            background-color: #e9ecef;
        }
        
        .pagination-container {
            margin-top: 50px;
        }
        
        .page-item.active .page-link {
            background-color: #007bff;
            border-color: #007bff;
        }
        
        .no-products {
            text-align: center;
            padding: 60px 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .no-products i {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 20px;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-box input {
            padding-right: 45px;
        }
        
        .search-box button {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            border: none;
            background: transparent;
            color: #6c757d;
        }
        
        .product-detail-modal .modal-content {
            border-radius: 15px;
            overflow: hidden;
        }
        
        .product-detail-image {
            height: 400px;
            overflow: hidden;
        }
        
        .product-detail-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-detail-content {
            padding: 30px;
        }
        
        .product-detail-price {
            font-size: 1.8rem;
            font-weight: 700;
            color: #007bff;
        }
        
        .product-detail-meta {
            display: flex;
            gap: 20px;
            margin: 20px 0;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #6c757d;
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
        }
        
        .quantity-btn {
            width: 40px;
            height: 40px;
            border: 1px solid #dee2e6;
            background-color: white;
            border-radius: 5px;
            font-size: 1.2rem;
        }
        
        .quantity-input {
            width: 70px;
            height: 40px;
            text-align: center;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }
        
        @media (max-width: 768px) {
            .filter-sidebar {
                position: static;
                margin-bottom: 20px;
            }
            
            .product-detail-image {
                height: 250px;
            }
        }
        
        /* Error message styling */
        .error-message {
            color: #dc3545;
            font-size: 0.9rem;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header class="header sticky-top">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="../index.php">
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
                            <a class="nav-link" href="../index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="products.php">Produk</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../index.php#kategori">Kategori</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../index.php#tentang">Tentang Kami</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../index.php#kontak">Kontak</a></li>
                    </ul>
                    
                    <div class="navbar-actions">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="cart.php" class="btn btn-outline-primary me-2 cart-btn">
                                <i class="fas fa-shopping-cart"></i>
                                <span class="cart-count">0</span>
                            </a>
                            <div class="dropdown d-inline">
                                <button class="btn btn-primary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                                </button>
                                <ul class="dropdown-menu">
                                    <?php if ($_SESSION['role'] == 'admin'): ?>
                                        <li><a class="dropdown-item" href="../admin/dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard Admin</a></li>
                                    <?php else: ?>
                                        <li><a class="dropdown-item" href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                                        <li><a class="dropdown-item" href="cart.php"><i class="fas fa-shopping-cart"></i> Keranjang</a></li>
                                    <?php endif; ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a href="../auth/login.php" class="btn btn-outline-primary me-2">Login</a>
                            <a href="../auth/register.php" class="btn btn-primary">Daftar</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Breadcrumb -->
    <div class="container mt-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Produk</li>
            </ol>
        </nav>
    </div>

    <!-- Products Section -->
    <section class="products-container">
        <div class="container">
            <div class="row">
                <!-- Sidebar Filter -->
                <div class="col-lg-3">
                    <div class="filter-sidebar">
                        <h4 class="filter-title">Filter Produk</h4>
                        
                        <!-- Search Form -->
                        <form method="GET" action="" class="mb-4">
                            <div class="search-box">
                                <input type="text" class="form-control" name="search" placeholder="Cari produk..." value="<?php echo htmlspecialchars($search_query); ?>">
                                <button type="submit"><i class="fas fa-search"></i></button>
                            </div>
                        </form>
                        
                        <!-- Categories -->
                        <h5 class="filter-title">Kategori</h5>
                        <ul class="category-list">
                            <li>
                                <a href="products.php" class="<?php echo empty($category_filter) ? 'active' : ''; ?>">
                                    Semua Kategori
                                    <span class="category-count"><?php echo $total_products; ?></span>
                                </a>
                            </li>
                            <?php while ($cat = mysqli_fetch_assoc($categories)): 
                                // Hitung jumlah produk per kategori
                                $cat_count_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM products WHERE category = '" . mysqli_real_escape_string($conn, $cat['category']) . "'");
                                $cat_count_result = mysqli_fetch_assoc($cat_count_query);
                                $cat_count = isset($cat_count_result['count']) ? $cat_count_result['count'] : 0;
                            ?>
                            <li>
                                <a href="products.php?category=<?php echo urlencode($cat['category']); ?>" 
                                   class="<?php echo $category_filter == $cat['category'] ? 'active' : ''; ?>">
                                    <?php echo htmlspecialchars($cat['category']); ?>
                                    <span class="category-count"><?php echo $cat_count; ?></span>
                                </a>
                            </li>
                            <?php endwhile; ?>
                        </ul>
                        
                        <!-- Stock Filter -->
                        <h5 class="filter-title mt-4">Stok</h5>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="inStockFilter" <?php echo isset($_GET['in_stock']) && $_GET['in_stock'] == '1' ? 'checked' : ''; ?> 
                                   onchange="window.location.href='products.php?<?php echo !empty($category_filter) ? 'category=' . urlencode($category_filter) . '&' : ''; ?>in_stock=' + (this.checked ? '1' : '0')">
                            <label class="form-check-label" for="inStockFilter">
                                Tampilkan hanya produk tersedia
                            </label>
                        </div>
                        
                        <!-- Reset Filter -->
                        <a href="products.php" class="btn btn-outline-secondary btn-sm mt-4 w-100">Reset Filter</a>
                    </div>
                </div>
                
                <!-- Products Grid -->
                <div class="col-lg-9">
                    <!-- Products Header -->
                    <div class="products-header">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h3 class="mb-0">Katalog Produk</h3>
                                <p class="text-muted mb-0">Menampilkan <?php echo $total_products; ?> produk</p>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <div class="sort-dropdown">
                                    <form method="GET" action="" class="d-inline">
                                        <?php if (!empty($category_filter)): ?>
                                            <input type="hidden" name="category" value="<?php echo htmlspecialchars($category_filter); ?>">
                                        <?php endif; ?>
                                        <?php if (!empty($search_query)): ?>
                                            <input type="hidden" name="search" value="<?php echo htmlspecialchars($search_query); ?>">
                                        <?php endif; ?>
                                        <label for="sort" class="me-2">Urutkan:</label>
                                        <select class="form-select d-inline-block w-auto" name="sort" id="sort" onchange="this.form.submit()">
                                            <option value="newest" <?php echo $sort_by == 'newest' ? 'selected' : ''; ?>>Terbaru</option>
                                            <option value="price_low" <?php echo $sort_by == 'price_low' ? 'selected' : ''; ?>>Harga: Rendah ke Tinggi</option>
                                            <option value="price_high" <?php echo $sort_by == 'price_high' ? 'selected' : ''; ?>>Harga: Tinggi ke Rendah</option>
                                            <option value="name" <?php echo $sort_by == 'name' ? 'selected' : ''; ?>>Nama: A-Z</option>
                                        </select>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Products Grid -->
                    <?php if (mysqli_num_rows($products) > 0): ?>
                        <div class="row">
                            <?php while ($product = mysqli_fetch_assoc($products)): 
                                // Gunakan isset() untuk menghindari undefined array key
                                $stock = isset($product['stock']) ? $product['stock'] : 0;
                                $stock_class = $stock > 10 ? 'badge-success' : ($stock > 0 ? 'badge-warning' : 'badge-danger');
                                
                                // Tentukan badge produk
                                $badge = '';
                                if (isset($product['created_at'])) {
                                    $created_date = strtotime($product['created_at']);
                                    $now = time();
                                    $days_diff = ($now - $created_date) / (60 * 60 * 24);
                                    
                                    if ($days_diff < 30) {
                                        $badge = '<span class="product-badge badge-new">Baru</span>';
                                    }
                                }
                            ?>
                            <div class="col-lg-4 col-md-6">
                                <div class="product-card">
                                    <div class="product-image">
                                        <img src="<?php echo !empty($product['image']) ? '../assets/images/products/' . htmlspecialchars($product['image']) : 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'; ?>" 
                                             alt="<?php echo htmlspecialchars($product['name']); ?>">
                                        <?php echo $badge; ?>
                                    </div>
                                    <div class="product-content">
                                        <div class="product-category"><?php echo isset($product['category']) ? htmlspecialchars($product['category']) : 'Tanpa Kategori'; ?></div>
                                        <h3 class="product-title"><?php echo isset($product['name']) ? htmlspecialchars($product['name']) : 'Produk Tanpa Nama'; ?></h3>
                                        <div class="product-price">
                                            <span class="current-price">Rp <?php echo isset($product['price']) ? number_format($product['price'], 0, ',', '.') : '0'; ?></span>
                                            <?php if (isset($product['discount']) && $product['discount'] > 0): ?>
                                                <span class="original-price">Rp <?php echo number_format($product['price'] + ($product['price'] * $product['discount'] / 100), 0, ',', '.'); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="text-muted small"><?php echo isset($product['description']) ? substr(htmlspecialchars($product['description']), 0, 80) . '...' : 'Tidak ada deskripsi'; ?></p>
                                        
                                        <div class="product-meta">
                                            <span><i class="fas fa-box"></i> Stok: <?php echo $stock; ?></span>
                                            <span><i class="fas fa-star text-warning"></i> 4.8</span>
                                            <?php if (isset($product['sold'])): ?>
                                            <span><i class="fas fa-shopping-bag"></i> <?php echo $product['sold']; ?> terjual</span>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="product-actions">
                                            <?php if ($stock > 0): ?>
                                                <form method="POST" action="cart.php" class="w-100">
                                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                    <button type="submit" name="add_to_cart" class="btn-add-cart w-100">
                                                        <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <button class="btn-add-cart w-100" disabled>
                                                    <i class="fas fa-times-circle"></i> Stok Habis
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                        
                        <!-- Pagination -->
                        <?php if ($total_pages > 1): ?>
                        <div class="pagination-container">
                            <nav aria-label="Product pagination">
                                <ul class="pagination justify-content-center">
                                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                        <a class="page-link" href="products.php?page=<?php echo $page-1; ?><?php echo !empty($category_filter) ? '&category=' . urlencode($category_filter) : ''; ?><?php echo !empty($search_query) ? '&search=' . urlencode($search_query) : ''; ?><?php echo !empty($sort_by) ? '&sort=' . $sort_by : ''; ?>" aria-label="Previous">
                                            <span aria-hidden="true">&laquo;</span>
                                        </a>
                                    </li>
                                    
                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                            <a class="page-link" href="products.php?page=<?php echo $i; ?><?php echo !empty($category_filter) ? '&category=' . urlencode($category_filter) : ''; ?><?php echo !empty($search_query) ? '&search=' . urlencode($search_query) : ''; ?><?php echo !empty($sort_by) ? '&sort=' . $sort_by : ''; ?>"><?php echo $i; ?></a>
                                        </li>
                                    <?php endfor; ?>
                                    
                                    <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                        <a class="page-link" href="products.php?page=<?php echo $page+1; ?><?php echo !empty($category_filter) ? '&category=' . urlencode($category_filter) : ''; ?><?php echo !empty($search_query) ? '&search=' . urlencode($search_query) : ''; ?><?php echo !empty($sort_by) ? '&sort=' . $sort_by : ''; ?>" aria-label="Next">
                                            <span aria-hidden="true">&raquo;</span>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="no-products">
                            <i class="fas fa-search"></i>
                            <h4>Produk tidak ditemukan</h4>
                            <p class="text-muted">Tidak ada produk yang sesuai dengan filter yang Anda pilih.</p>
                            <a href="products.php" class="btn btn-primary mt-3">Lihat Semua Produk</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Detail Modal -->
    <?php if ($product_detail): ?>
    <div class="modal fade product-detail-modal" id="productDetailModal" tabindex="-1" aria-labelledby="productDetailModalLabel" aria-hidden="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productDetailModalLabel">Detail Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="window.location.href='products.php'"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="row">
                        <div class="col-md-6 p-0">
                            <div class="product-detail-image">
                                <img src="<?php echo !empty($product_detail['image']) ? '../assets/images/products/' . htmlspecialchars($product_detail['image']) : 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'; ?>" 
                                     alt="<?php echo htmlspecialchars($product_detail['name']); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="product-detail-content">
                                <div class="product-category"><?php echo isset($product_detail['category']) ? htmlspecialchars($product_detail['category']) : 'Tanpa Kategori'; ?></div>
                                <h2 class="product-detail-title"><?php echo isset($product_detail['name']) ? htmlspecialchars($product_detail['name']) : 'Produk Tanpa Nama'; ?></h2>
                                
                                <div class="product-detail-price">
                                    Rp <?php echo isset($product_detail['price']) ? number_format($product_detail['price'], 0, ',', '.') : '0'; ?>
                                    <?php if (isset($product_detail['discount']) && $product_detail['discount'] > 0): ?>
                                        <span class="text-danger fs-6">(<?php echo $product_detail['discount']; ?>% OFF)</span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="product-detail-meta">
                                    <div class="meta-item">
                                        <i class="fas fa-box"></i>
                                        <span>Stok: <?php echo isset($product_detail['stock']) ? $product_detail['stock'] : 0; ?></span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-star text-warning"></i>
                                        <span>Rating: 4.8/5</span>
                                    </div>
                                    <?php if (isset($product_detail['sold'])): ?>
                                    <div class="meta-item">
                                        <i class="fas fa-shopping-bag"></i>
                                        <span><?php echo $product_detail['sold']; ?> Terjual</span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                
                                <p><?php echo isset($product_detail['description']) ? htmlspecialchars($product_detail['description']) : 'Tidak ada deskripsi'; ?></p>
                                
                                <?php if (isset($product_detail['stock']) && $product_detail['stock'] > 0): ?>
                                    <div class="quantity-selector">
                                        <label for="quantity" class="form-label">Jumlah:</label>
                                        <button type="button" class="quantity-btn" onclick="changeQuantity(-1)">-</button>
                                        <input type="number" id="quantity" class="quantity-input" value="1" min="1" max="<?php echo $product_detail['stock']; ?>">
                                        <button type="button" class="quantity-btn" onclick="changeQuantity(1)">+</button>
                                        <span class="ms-3 text-muted">Max: <?php echo $product_detail['stock']; ?> pcs</span>
                                    </div>
                                    
                                    <div class="d-grid gap-2">
                                        <form method="POST" action="cart.php">
                                            <input type="hidden" name="product_id" value="<?php echo $product_detail['id']; ?>">
                                            <input type="hidden" name="quantity" id="form-quantity" value="1">
                                            <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg">
                                                <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                                            </button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle"></i> Maaf, produk ini sedang habis stok.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Tampilkan modal saat halaman dimuat jika ada parameter view
        document.addEventListener('DOMContentLoaded', function() {
            var productModal = new bootstrap.Modal(document.getElementById('productDetailModal'));
            productModal.show();
        });
        
        function changeQuantity(change) {
            var quantityInput = document.getElementById('quantity');
            var formQuantity = document.getElementById('form-quantity');
            var currentValue = parseInt(quantityInput.value);
            var maxStock = parseInt(quantityInput.max);
            var newValue = currentValue + change;
            
            if (newValue >= 1 && newValue <= maxStock) {
                quantityInput.value = newValue;
                formQuantity.value = newValue;
            }
        }
    </script>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="footer-about">
                        <a class="navbar-brand" href="../index.php">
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
                        <li><a href="../index.php">Home</a></li>
                        <li><a href="products.php">Produk</a></li>
                        <li><a href="../index.php#kategori">Kategori</a></li>
                        <li><a href="../index.php#tentang">Tentang Kami</a></li>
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
    <script>
        // Back to top button
        $(document).ready(function(){
            $(window).scroll(function(){
                if ($(this).scrollTop() > 100) {
                    $('.back-to-top').fadeIn();
                } else {
                    $('.back-to-top').fadeOut();
                }
            });
            
            $('.back-to-top').click(function(){
                $("html, body").animate({ scrollTop: 0 }, 600);
                return false;
            });
        });
    </script>
</body>
</html>