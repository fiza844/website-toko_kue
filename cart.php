<?php
// cart.php untuk Toko Kue
session_start();

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Data produk kue (biasanya dari database)
$cakes = [
    1 => [
        'name' => 'Red Velvet Cake',
        'price' => 150000,
        'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=150&q=80',
        'category' => 'Kue Ulang Tahun',
        'description' => 'Kue lembut dengan rasa coklat dan cream cheese frosting'
    ],
    2 => [
        'name' => 'Black Forest',
        'price' => 120000,
        'image' => 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=150&q=80',
        'category' => 'Kue Ulang Tahun',
        'description' => 'Kue coklat dengan krim, ceri, dan serutan coklat'
    ],
    3 => [
        'name' => 'Cheesecake Strawberry',
        'price' => 95000,
        'image' => 'https://images.unsplash.com/photo-1578775887804-699de7086ff9?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w-150&q=80',
        'category' => 'Cheesecake',
        'description' => 'Cheesecake lembut dengan topping strawberry segar'
    ],
    4 => [
        'name' => 'Macaroon Assorted',
        'price' => 75000,
        'image' => 'https://images.unsplash.com/photo-1569929238190-869826b1bb05?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=150&q=80',
        'category' => 'Kue Kering',
        'description' => 'Set isi 12 macaroon dengan berbagai rasa'
    ],
    5 => [
        'name' => 'Brownies Coklat',
        'price' => 65000,
        'image' => 'https://images.unsplash.com/photo-1606313564200-75f2d4fa383b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=150&q=80',
        'category' => 'Brownies',
        'description' => 'Brownies coklat pekat dengan taburan choco chips'
    ],
    6 => [
        'name' => 'Tart Buah Segar',
        'price' => 180000,
        'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=150&q=80',
        'category' => 'Tart',
        'description' => 'Tart dengan isi custard dan berbagai buah segar'
    ],
    7 => [
        'name' => 'Cupcake Rainbow',
        'price' => 35000,
        'image' => 'https://images.unsplash.com/photo-1486427944299-d1955d23e34d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=150&q=80',
        'category' => 'Cupcake',
        'description' => 'Cupcake warna-warni dengan buttercream frosting'
    ],
    8 => [
        'name' => 'Donat Glazed',
        'price' => 25000,
        'image' => 'https://images.unsplash.com/photo-1551024506-0bccd828d307?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=150&q=80',
        'category' => 'Donat',
        'description' => 'Donat lembut dengan glaze gula yang manis'
    ]
];

// Fungsi untuk menghapus item dari keranjang
if (isset($_GET['remove'])) {
    $cake_id = $_GET['remove'];
    if (isset($_SESSION['cart'][$cake_id])) {
        unset($_SESSION['cart'][$cake_id]);
        $_SESSION['message'] = "Item berhasil dihapus dari keranjang";
        header('Location: cart.php');
        exit();
    }
}

// Fungsi untuk mengupdate kuantitas
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $cake_id => $quantity) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$cake_id]);
        } else {
            $_SESSION['cart'][$cake_id]['quantity'] = $quantity;
        }
    }
    $_SESSION['message'] = "Keranjang berhasil diperbarui";
    header('Location: cart.php');
    exit();
}

// Tambahkan produk ke keranjang jika ada parameter add
if (isset($_GET['add']) && isset($cakes[$_GET['add']])) {
    $cake_id = $_GET['add'];
    $cake = $cakes[$cake_id];
    
    if (isset($_SESSION['cart'][$cake_id])) {
        $_SESSION['cart'][$cake_id]['quantity'] += 1;
    } else {
        $_SESSION['cart'][$cake_id] = [
            'name' => $cake['name'],
            'price' => $cake['price'],
            'image' => $cake['image'],
            'quantity' => 1,
            'category' => $cake['category']
        ];
    }
    $_SESSION['message'] = "{$cake['name']} berhasil ditambahkan ke keranjang";
    header('Location: cart.php');
    exit();
}

// Kosongkan keranjang
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    $_SESSION['message'] = "Keranjang berhasil dikosongkan";
    header('Location: cart.php');
    exit();
}

// Hitung total keranjang
$total_items = 0;
$total_price = 0;

foreach ($_SESSION['cart'] as $item) {
    $total_items += $item['quantity'];
    $total_price += $item['price'] * $item['quantity'];
}

// Hitung ongkir (contoh: 10% dari total harga, min 15000)
$shipping = max(15000, $total_price * 0.1);

// Hitung total akhir
$final_total = $total_price + $shipping;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Toko Kue Manis</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: #fffaf5;
            color: #5d4037;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .header {
            background-color: #fff;
            box-shadow: 0 2px 15px rgba(237, 185, 185, 0.2);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 3px solid #ffb6c1;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
            font-weight: 700;
            color: #d81b60;
            text-decoration: none;
        }
        
        .logo i {
            color: #ff8a80;
        }
        
        .logo span {
            color: #5d4037;
        }
        
        .nav {
            display: flex;
            gap: 25px;
        }
        
        .nav a {
            text-decoration: none;
            color: #5d4037;
            font-weight: 500;
            transition: color 0.3s;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .nav a:hover {
            color: #d81b60;
        }
        
        .cart-icon {
            position: relative;
        }
        
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #d81b60;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 12px;
            font-weight: bold;
        }
        
        .main-title {
            text-align: center;
            margin: 30px 0;
            color: #5d4037;
            position: relative;
        }
        
        .main-title h1 {
            font-size: 36px;
            margin-bottom: 10px;
            color: #d81b60;
        }
        
        .main-title p {
            color: #8d6e63;
            font-size: 18px;
        }
        
        .main-title:after {
            content: '';
            display: block;
            width: 100px;
            height: 4px;
            background: linear-gradient(to right, #ffb6c1, #d81b60);
            margin: 15px auto;
            border-radius: 2px;
        }
        
        .cart-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .cart-items {
            flex: 1;
            min-width: 300px;
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(237, 185, 185, 0.1);
        }
        
        .cart-summary {
            flex: 0 0 350px;
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(237, 185, 185, 0.1);
            align-self: flex-start;
        }
        
        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px dashed #ffccbc;
        }
        
        .cart-header h2 {
            color: #d81b60;
            font-size: 24px;
        }
        
        .clear-cart {
            background-color: #ffebee;
            color: #d81b60;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: background-color 0.3s;
        }
        
        .clear-cart:hover {
            background-color: #ffcdd2;
        }
        
        .cart-item {
            display: flex;
            padding: 20px 0;
            border-bottom: 1px dashed #ffccbc;
            align-items: center;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .cart-item-image {
            width: 100px;
            height: 100px;
            border-radius: 10px;
            overflow: hidden;
            margin-right: 20px;
            flex-shrink: 0;
        }
        
        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .cart-item-details {
            flex: 1;
        }
        
        .cart-item-name {
            font-weight: 600;
            font-size: 18px;
            color: #5d4037;
            margin-bottom: 5px;
        }
        
        .cart-item-category {
            color: #8d6e63;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .cart-item-price {
            font-weight: 700;
            color: #d81b60;
            font-size: 18px;
        }
        
        .cart-item-actions {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .quantity-control {
            display: flex;
            align-items: center;
            border: 1px solid #ffccbc;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .quantity-btn {
            background-color: #ffebee;
            border: none;
            width: 35px;
            height: 35px;
            cursor: pointer;
            font-size: 18px;
            color: #d81b60;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .quantity-input {
            width: 50px;
            height: 35px;
            text-align: center;
            border: none;
            font-weight: 600;
            color: #5d4037;
        }
        
        .remove-item {
            background-color: transparent;
            border: none;
            color: #d81b60;
            cursor: pointer;
            font-size: 18px;
            transition: color 0.3s;
        }
        
        .remove-item:hover {
            color: #ad1457;
        }
        
        .cart-empty {
            text-align: center;
            padding: 50px 20px;
        }
        
        .cart-empty i {
            font-size: 80px;
            color: #ffccbc;
            margin-bottom: 20px;
        }
        
        .cart-empty h3 {
            color: #8d6e63;
            margin-bottom: 15px;
            font-size: 24px;
        }
        
        .cart-empty p {
            color: #8d6e63;
            margin-bottom: 25px;
        }
        
        .continue-shopping {
            display: inline-block;
            background-color: #ffb6c1;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        
        .continue-shopping:hover {
            background-color: #d81b60;
        }
        
        .summary-title {
            color: #d81b60;
            font-size: 24px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px dashed #ffccbc;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #ffccbc;
        }
        
        .summary-row.total {
            font-weight: 700;
            font-size: 20px;
            color: #5d4037;
            border-bottom: none;
            padding-top: 10px;
            border-top: 2px dashed #ffccbc;
        }
        
        .summary-label {
            color: #8d6e63;
        }
        
        .summary-value {
            font-weight: 600;
            color: #5d4037;
        }
        
        .checkout-btn {
            width: 100%;
            background: linear-gradient(to right, #ffb6c1, #d81b60);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }
        
        .checkout-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(216, 27, 96, 0.3);
        }
        
        .product-recommendation {
            margin-top: 50px;
        }
        
        .recommendation-title {
            text-align: center;
            color: #5d4037;
            margin-bottom: 30px;
            font-size: 28px;
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 50px;
        }
        
        .product-card {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(237, 185, 185, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(237, 185, 185, 0.2);
        }
        
        .product-image {
            height: 180px;
            overflow: hidden;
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
        
        .product-info {
            padding: 20px;
        }
        
        .product-category {
            color: #8d6e63;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .product-name {
            font-weight: 600;
            font-size: 18px;
            color: #5d4037;
            margin-bottom: 10px;
            height: 50px;
        }
        
        .product-price {
            font-weight: 700;
            color: #d81b60;
            font-size: 20px;
            margin-bottom: 15px;
        }
        
        .add-to-cart {
            width: 100%;
            background-color: #ffebee;
            color: #d81b60;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }
        
        .add-to-cart:hover {
            background-color: #ffcdd2;
        }
        
        .footer {
            background-color: #5d4037;
            color: #ffccbc;
            padding: 30px 0;
            margin-top: 50px;
        }
        
        .footer-content {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 30px;
        }
        
        .footer-section h3 {
            color: white;
            margin-bottom: 20px;
            font-size: 20px;
        }
        
        .footer-section p {
            margin-bottom: 10px;
        }
        
        .copyright {
            text-align: center;
            padding-top: 20px;
            margin-top: 20px;
            border-top: 1px solid #8d6e63;
            color: #ffccbc;
            font-size: 14px;
        }
        
        .message {
            padding: 15px;
            background-color: #e8f5e9;
            color: #2e7d32;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .message.error {
            background-color: #ffebee;
            color: #c62828;
        }
        
        @media (max-width: 768px) {
            .cart-container {
                flex-direction: column;
            }
            
            .cart-summary {
                width: 100%;
            }
            
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            .nav {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="index.php" class="logo">
                    <i class="fas fa-birthday-cake"></i>
                    Toko <span>Kue Manis</span>
                </a>
                
                <div class="nav">
                    <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
                    <a href="products.php"><i class="fas fa-cookie-bite"></i> Produk</a>
                    <a href="cart.php" class="cart-icon">
                        <i class="fas fa-shopping-cart"></i> Keranjang
                        <?php if ($total_items > 0): ?>
                            <span class="cart-count"><?php echo $total_items; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="contact.php"><i class="fas fa-phone-alt"></i> Kontak</a>
                </div>
            </div>
        </div>
    </header>
    
    <div class="container">
        <div class="main-title">
            <h1><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h1>
            <p>Lihat dan kelola kue pilihan Anda</p>
        </div>
        
        <?php if (isset($_SESSION['message'])): ?>
            <div class="message">
                <i class="fas fa-check-circle"></i>
                <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (empty($_SESSION['cart'])): ?>
            <div class="cart-empty">
                <i class="fas fa-shopping-basket"></i>
                <h3>Keranjang belanja Anda kosong</h3>
                <p>Tambahkan kue lezat ke keranjang Anda untuk melanjutkan pembelian</p>
                <a href="products.php" class="continue-shopping">
                    <i class="fas fa-cookie-bite"></i> Lanjutkan Belanja
                </a>
            </div>
        <?php else: ?>
        <form action="cart.php" method="POST">
            <div class="cart-container">
                <div class="cart-items">
                    <div class="cart-header">
                        <h2><i class="fas fa-cookie-bite"></i> Kue Pilihan Anda</h2>
                        <a href="cart.php?clear=1" class="clear-cart" onclick="return confirm('Apakah Anda yakin ingin mengosongkan keranjang?')">
                            <i class="fas fa-trash-alt"></i> Kosongkan Keranjang
                        </a>
                    </div>
                    
                    <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-image">
                            <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                        </div>
                        
                        <div class="cart-item-details">
                            <div class="cart-item-name"><?php echo $item['name']; ?></div>
                            <div class="cart-item-category"><?php echo $item['category']; ?></div>
                            <div class="cart-item-price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></div>
                        </div>
                        
                        <div class="cart-item-actions">
                            <div class="quantity-control">
                                <button type="button" class="quantity-btn minus" data-id="<?php echo $id; ?>">-</button>
                                <input type="number" name="quantity[<?php echo $id; ?>]" value="<?php echo $item['quantity']; ?>" min="1" class="quantity-input">
                                <button type="button" class="quantity-btn plus" data-id="<?php echo $id; ?>">+</button>
                            </div>
                            <a href="cart.php?remove=<?php echo $id; ?>" class="remove-item" title="Hapus item">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <div style="text-align: right; margin-top: 20px;">
                        <button type="submit" name="update_cart" class="continue-shopping">
                            <i class="fas fa-sync-alt"></i> Perbarui Keranjang
                        </button>
                    </div>
                </div>
                
                <div class="cart-summary">
                    <h2 class="summary-title"><i class="fas fa-receipt"></i> Ringkasan Belanja</h2>
                    
                    <div class="summary-row">
                        <span class="summary-label">Total Item</span>
                        <span class="summary-value"><?php echo $total_items; ?> item</span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Subtotal</span>
                        <span class="summary-value">Rp <?php echo number_format($total_price, 0, ',', '.'); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Biaya Pengiriman</span>
                        <span class="summary-value">Rp <?php echo number_format($shipping, 0, ',', '.'); ?></span>
                    </div>
                    
                    <div class="summary-row total">
                        <span class="summary-label">Total Pembayaran</span>
                        <span class="summary-value">Rp <?php echo number_format($final_total, 0, ',', '.'); ?></span>
                    </div>
                    
                    <button type="button" class="checkout-btn" onclick="window.location.href='checkout.php'">
                        <i class="fas fa-lock"></i> Lanjut ke Pembayaran
                    </button>
                    
                    <div style="text-align: center; margin-top: 15px;">
                        <a href="products.php" style="color: #d81b60; text-decoration: none;">
                            <i class="fas fa-arrow-left"></i> Lanjutkan Belanja
                        </a>
                    </div>
                </div>
            </div>
        </form>
        <?php endif; ?>
        
        <?php if (!empty($_SESSION['cart'])): ?>
        <div class="product-recommendation">
            <h2 class="recommendation-title">Tambahkan Kue Lainnya</h2>
            <div class="product-grid">
                <?php 
                // Tampilkan produk yang belum ada di keranjang
                $cart_ids = array_keys($_SESSION['cart']);
                $recommended = array_diff_key($cakes, array_flip($cart_ids));
                
                // Ambil maksimal 4 produk
                $recommended = array_slice($recommended, 0, 4, true);
                
                foreach ($recommended as $id => $cake): 
                ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo $cake['image']; ?>" alt="<?php echo $cake['name']; ?>">
                    </div>
                    <div class="product-info">
                        <div class="product-category"><?php echo $cake['category']; ?></div>
                        <div class="product-name"><?php echo $cake['name']; ?></div>
                        <div class="product-price">Rp <?php echo number_format($cake['price'], 0, ',', '.'); ?></div>
                        <a href="cart.php?add=<?php echo $id; ?>" class="add-to-cart">
                            <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Toko Kue Manis</h3>
                    <p><i class="fas fa-map-marker-alt"></i> Jl. Manis No. 123, Jakarta</p>
                    <p><i class="fas fa-phone"></i> (021) 555-1234</p>
                    <p><i class="fas fa-envelope"></i> info@tokokuemanis.com</p>
                </div>
                <div class="footer-section">
                    <h3>Jam Operasional</h3>
                    <p>Senin - Jumat: 08:00 - 20:00</p>
                    <p>Sabtu - Minggu: 09:00 - 22:00</p>
                </div>
                <div class="footer-section">
                    <h3>Ikuti Kami</h3>
                    <p><i class="fab fa-instagram"></i> @tokokuemanis</p>
                    <p><i class="fab fa-facebook"></i> Toko Kue Manis</p>
                    <p><i class="fab fa-whatsapp"></i> +62 812-3456-7890</p>
                </div>
            </div>
            <div class="copyright">
                &copy; <?php echo date('Y'); ?> Toko Kue Manis. Semua hak dilindungi.
            </div>
        </div>
    </footer>
    
    <script>
        // Fungsi untuk mengupdate jumlah item
        document.addEventListener('DOMContentLoaded', function() {
            const minusButtons = document.querySelectorAll('.quantity-btn.minus');
            const plusButtons = document.querySelectorAll('.quantity-btn.plus');
            
            minusButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const input = document.querySelector(`input[name="quantity[${id}]"]`);
                    if (parseInt(input.value) > 1) {
                        input.value = parseInt(input.value) - 1;
                    }
                });
            });
            
            plusButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const input = document.querySelector(`input[name="quantity[${id}]"]`);
                    input.value = parseInt(input.value) + 1;
                });
            });
            
            // Validasi input quantity
            const quantityInputs = document.querySelectorAll('.quantity-input');
            quantityInputs.forEach(input => {
                input.addEventListener('change', function() {
                    if (this.value < 1) {
                        this.value = 1;
                    }
                });
            });
        });
    </script>
</body>
</html>