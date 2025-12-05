<?php
// checkout.php untuk Toko Kue
session_start();

// Jika keranjang kosong, redirect ke cart.php
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}

// Data produk kue (sama seperti di cart.php)
$cakes = [
    1 => [
        'name' => 'Red Velvet Cake',
        'price' => 150000,
        'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=150&q=80',
        'category' => 'Kue Ulang Tahun'
    ],
    2 => [
        'name' => 'Black Forest',
        'price' => 120000,
        'image' => 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=150&q=80',
        'category' => 'Kue Ulang Tahun'
    ],
    3 => [
        'name' => 'Cheesecake Strawberry',
        'price' => 95000,
        'image' => 'https://images.unsplash.com/photo-1578775887804-699de7086ff9?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=150&q=80',
        'category' => 'Cheesecake'
    ],
    4 => [
        'name' => 'Macaroon Assorted',
        'price' => 75000,
        'image' => 'https://images.unsplash.com/photo-1569929238190-869826b1bb05?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=150&q=80',
        'category' => 'Kue Kering'
    ],
    5 => [
        'name' => 'Brownies Coklat',
        'price' => 65000,
        'image' => 'https://images.unsplash.com/photo-1606313564200-75f2d4fa383b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=150&q=80',
        'category' => 'Brownies'
    ],
    6 => [
        'name' => 'Tart Buah Segar',
        'price' => 180000,
        'image' => 'https://images.unsplash.com/photo-1565958011703-44f9829ba187?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=150&q=80',
        'category' => 'Tart'
    ],
    7 => [
        'name' => 'Cupcake Rainbow',
        'price' => 35000,
        'image' => 'https://images.unsplash.com/photo-1486427944299-d1955d23e34d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=150&q=80',
        'category' => 'Cupcake'
    ],
    8 => [
        'name' => 'Donat Glazed',
        'price' => 25000,
        'image' => 'https://images.unsplash.com/photo-1551024506-0bccd828d307?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=150&q=80',
        'category' => 'Donat'
    ]
];

// Hitung total keranjang
$total_items = 0;
$total_price = 0;

foreach ($_SESSION['cart'] as $item) {
    $total_items += $item['quantity'];
    $total_price += $item['price'] * $item['quantity'];
}

// Hitung ongkir
$shipping = max(15000, $total_price * 0.1);

// Hitung total akhir
$final_total = $total_price + $shipping;

// Data provinsi untuk dropdown (contoh)
$provinces = [
    'DKI Jakarta',
    'Jawa Barat',
    'Jawa Tengah',
    'Jawa Timur',
    'Banten',
    'Yogyakarta',
    'Bali',
    'Sumatera Utara',
    'Sumatera Barat',
    'Lainnya'
];

// Data metode pembayaran
$payment_methods = [
    'bank_transfer' => [
        'name' => 'Transfer Bank',
        'description' => 'Transfer ke rekening BCA, Mandiri, atau BRI',
        'icon' => 'fas fa-university'
    ],
    'ewallet' => [
        'name' => 'E-Wallet',
        'description' => 'OVO, GoPay, Dana, atau ShopeePay',
        'icon' => 'fas fa-wallet'
    ],
    'cod' => [
        'name' => 'Bayar di Tempat',
        'description' => 'Bayar saat kue diantar (COD)',
        'icon' => 'fas fa-money-bill-wave'
    ],
    'credit_card' => [
        'name' => 'Kartu Kredit',
        'description' => 'Visa, MasterCard, atau JCB',
        'icon' => 'fas fa-credit-card'
    ]
];

// Proses form checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi dan simpan data checkout
    $errors = [];
    
    // Validasi data pelanggan
    if (empty($_POST['full_name'])) {
        $errors[] = 'Nama lengkap harus diisi';
    }
    
    if (empty($_POST['email'])) {
        $errors[] = 'Email harus diisi';
    } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid';
    }
    
    if (empty($_POST['phone'])) {
        $errors[] = 'Nomor telepon harus diisi';
    }
    
    if (empty($_POST['address'])) {
        $errors[] = 'Alamat lengkap harus diisi';
    }
    
    if (empty($_POST['city'])) {
        $errors[] = 'Kota harus diisi';
    }
    
    if (empty($_POST['province'])) {
        $errors[] = 'Provinsi harus dipilih';
    }
    
    if (empty($_POST['postal_code'])) {
        $errors[] = 'Kode pos harus diisi';
    }
    
    if (empty($_POST['payment_method'])) {
        $errors[] = 'Metode pembayaran harus dipilih';
    }
    
    // Jika tidak ada error, proses checkout
    if (empty($errors)) {
        // Simpan data checkout ke session
        $_SESSION['checkout_data'] = [
            'customer' => [
                'full_name' => htmlspecialchars($_POST['full_name']),
                'email' => htmlspecialchars($_POST['email']),
                'phone' => htmlspecialchars($_POST['phone']),
                'address' => htmlspecialchars($_POST['address']),
                'city' => htmlspecialchars($_POST['city']),
                'province' => htmlspecialchars($_POST['province']),
                'postal_code' => htmlspecialchars($_POST['postal_code']),
                'notes' => htmlspecialchars($_POST['notes'] ?? '')
            ],
            'payment_method' => htmlspecialchars($_POST['payment_method']),
            'order_total' => $final_total,
            'order_date' => date('Y-m-d H:i:s'),
            'order_id' => 'ORD-' . date('Ymd') . '-' . rand(1000, 9999)
        ];
        
        // Redirect ke halaman konfirmasi
        header('Location: order_confirmation.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Toko Kue Manis</title>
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
        
        .checkout-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin: 40px 0;
        }
        
        .checkout-form {
            flex: 1;
            min-width: 300px;
        }
        
        .order-summary {
            flex: 0 0 400px;
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(237, 185, 185, 0.1);
            align-self: flex-start;
            position: sticky;
            top: 100px;
        }
        
        .section-title {
            color: #d81b60;
            font-size: 24px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #ffccbc;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .form-section {
            background-color: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(237, 185, 185, 0.1);
            margin-bottom: 25px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #5d4037;
        }
        
        .form-label.required:after {
            content: ' *';
            color: #d81b60;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ffccbc;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s, box-shadow 0.3s;
            background-color: #fffaf5;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #d81b60;
            box-shadow: 0 0 0 3px rgba(216, 27, 96, 0.1);
        }
        
        .form-row {
            display: flex;
            gap: 20px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }
        
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .payment-method {
            position: relative;
        }
        
        .payment-method input {
            display: none;
        }
        
        .payment-method label {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 15px;
            border: 2px solid #ffccbc;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            background-color: #fffaf5;
        }
        
        .payment-method input:checked + label {
            border-color: #d81b60;
            background-color: #ffebee;
            box-shadow: 0 5px 15px rgba(216, 27, 96, 0.1);
        }
        
        .payment-icon {
            font-size: 30px;
            color: #d81b60;
            margin-bottom: 10px;
        }
        
        .payment-name {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .payment-desc {
            font-size: 12px;
            color: #8d6e63;
        }
        
        .order-items {
            margin-bottom: 25px;
        }
        
        .order-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px dashed #ffccbc;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .item-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            overflow: hidden;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .item-details {
            flex: 1;
        }
        
        .item-name {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .item-price {
            color: #d81b60;
            font-weight: 600;
        }
        
        .item-quantity {
            color: #8d6e63;
            font-size: 14px;
        }
        
        .order-total {
            background-color: #fffaf5;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .total-row.grand-total {
            font-weight: 700;
            font-size: 20px;
            padding-top: 15px;
            border-top: 2px dashed #ffccbc;
            margin-top: 15px;
        }
        
        .error-message {
            background-color: #ffebee;
            color: #c62828;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #d81b60;
        }
        
        .error-message ul {
            margin-left: 20px;
        }
        
        .submit-btn {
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
        
        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(216, 27, 96, 0.3);
        }
        
        .back-to-cart {
            display: inline-block;
            color: #d81b60;
            text-decoration: none;
            font-weight: 600;
            margin-top: 15px;
            display: flex;
            align-items: center;
            gap: 5px;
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
        
        .checkout-steps {
            display: flex;
            justify-content: center;
            margin: 30px 0;
            position: relative;
        }
        
        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            z-index: 2;
            flex: 1;
            max-width: 200px;
        }
        
        .step-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #ffccbc;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #8d6e63;
            margin-bottom: 10px;
            border: 3px solid white;
            transition: all 0.3s;
        }
        
        .step.active .step-icon {
            background-color: #d81b60;
            color: white;
        }
        
        .step-title {
            font-weight: 600;
            color: #8d6e63;
            text-align: center;
            font-size: 14px;
        }
        
        .step.active .step-title {
            color: #d81b60;
        }
        
        .checkout-steps:before {
            content: '';
            position: absolute;
            top: 25px;
            left: 100px;
            right: 100px;
            height: 3px;
            background-color: #ffccbc;
            z-index: 1;
        }
        
        @media (max-width: 768px) {
            .checkout-container {
                flex-direction: column;
            }
            
            .order-summary {
                width: 100%;
                position: static;
            }
            
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .checkout-steps:before {
                left: 50px;
                right: 50px;
            }
            
            .payment-methods {
                grid-template-columns: 1fr;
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
        <!-- Checkout Steps -->
        <div class="checkout-steps">
            <div class="step">
                <div class="step-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="step-title">Keranjang</div>
            </div>
            <div class="step active">
                <div class="step-icon">
                    <i class="fas fa-clipboard-check"></i>
                </div>
                <div class="step-title">Checkout</div>
            </div>
            <div class="step">
                <div class="step-icon">
                    <i class="fas fa-credit-card"></i>
                </div>
                <div class="step-title">Pembayaran</div>
            </div>
            <div class="step">
                <div class="step-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="step-title">Selesai</div>
            </div>
        </div>
        
        <h1 style="text-align: center; color: #d81b60; margin-bottom: 30px;">
            <i class="fas fa-clipboard-check"></i> Checkout Pesanan
        </h1>
        
        <?php if (!empty($errors)): ?>
            <div class="error-message">
                <p><strong>Terjadi kesalahan:</strong></p>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form action="checkout.php" method="POST" id="checkout-form">
            <div class="checkout-container">
                <div class="checkout-form">
                    <!-- Data Pelanggan -->
                    <div class="form-section">
                        <h2 class="section-title">
                            <i class="fas fa-user-circle"></i> Data Pelanggan
                        </h2>
                        
                        <div class="form-group">
                            <label class="form-label required" for="full_name">Nama Lengkap</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" 
                                   value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>"
                                   required>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label required" for="email">Email</label>
                                <input type="email" id="email" name="email" class="form-control"
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                                       required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label required" for="phone">Nomor Telepon</label>
                                <input type="tel" id="phone" name="phone" class="form-control"
                                       value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                                       required>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Alamat Pengiriman -->
                    <div class="form-section">
                        <h2 class="section-title">
                            <i class="fas fa-truck"></i> Alamat Pengiriman
                        </h2>
                        
                        <div class="form-group">
                            <label class="form-label required" for="address">Alamat Lengkap</label>
                            <textarea id="address" name="address" class="form-control" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label required" for="city">Kota</label>
                                <input type="text" id="city" name="city" class="form-control"
                                       value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>"
                                       required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label required" for="province">Provinsi</label>
                                <select id="province" name="province" class="form-control" required>
                                    <option value="">Pilih Provinsi</option>
                                    <?php foreach ($provinces as $province): ?>
                                        <option value="<?php echo $province; ?>" 
                                            <?php echo (isset($_POST['province']) && $_POST['province'] === $province) ? 'selected' : ''; ?>>
                                            <?php echo $province; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label required" for="postal_code">Kode Pos</label>
                            <input type="text" id="postal_code" name="postal_code" class="form-control"
                                   value="<?php echo isset($_POST['postal_code']) ? htmlspecialchars($_POST['postal_code']) : ''; ?>"
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="notes">Catatan Pengiriman (Opsional)</label>
                            <textarea id="notes" name="notes" class="form-control" placeholder="Contoh: Tinggalkan di depan pintu, hubungi sebelum datang, dll."><?php echo isset($_POST['notes']) ? htmlspecialchars($_POST['notes']) : ''; ?></textarea>
                        </div>
                    </div>
                    
                    <!-- Metode Pembayaran -->
                    <div class="form-section">
                        <h2 class="section-title">
                            <i class="fas fa-credit-card"></i> Metode Pembayaran
                        </h2>
                        
                        <p style="margin-bottom: 15px; color: #8d6e63;">
                            Pilih metode pembayaran yang Anda inginkan:
                        </p>
                        
                        <div class="payment-methods">
                            <?php foreach ($payment_methods as $key => $method): ?>
                                <div class="payment-method">
                                    <input type="radio" id="payment_<?php echo $key; ?>" 
                                           name="payment_method" value="<?php echo $key; ?>"
                                           <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === $key) ? 'checked' : ''; ?>
                                           <?php echo $key === 'cod' ? '' : 'required'; ?>>
                                    <label for="payment_<?php echo $key; ?>">
                                        <div class="payment-icon">
                                            <i class="<?php echo $method['icon']; ?>"></i>
                                        </div>
                                        <div class="payment-name"><?php echo $method['name']; ?></div>
                                        <div class="payment-desc"><?php echo $method['description']; ?></div>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div style="margin-top: 20px; padding: 15px; background-color: #fffaf5; border-radius: 8px; border-left: 4px solid #d81b60;">
                            <p style="margin: 0; font-size: 14px; color: #5d4037;">
                                <i class="fas fa-info-circle" style="color: #d81b60;"></i>
                                <strong>Catatan:</strong> Untuk pembayaran via transfer bank, kami akan mengirimkan detail rekening via email setelah Anda menyelesaikan checkout.
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Ringkasan Pesanan -->
                <div class="order-summary">
                    <h2 class="section-title">
                        <i class="fas fa-receipt"></i> Ringkasan Pesanan
                    </h2>
                    
                    <div class="order-items">
                        <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                        <div class="order-item">
                            <div class="item-image">
                                <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                            </div>
                            <div class="item-details">
                                <div class="item-name"><?php echo $item['name']; ?></div>
                                <div class="item-price">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></div>
                                <div class="item-quantity">Jumlah: <?php echo $item['quantity']; ?></div>
                            </div>
                            <div style="font-weight: 600; color: #5d4037;">
                                Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="order-total">
                        <div class="total-row">
                            <span>Subtotal</span>
                            <span>Rp <?php echo number_format($total_price, 0, ',', '.'); ?></span>
                        </div>
                        
                        <div class="total-row">
                            <span>Biaya Pengiriman</span>
                            <span>Rp <?php echo number_format($shipping, 0, ',', '.'); ?></span>
                        </div>
                        
                        <div class="total-row grand-total">
                            <span>Total Pembayaran</span>
                            <span style="color: #d81b60;">Rp <?php echo number_format($final_total, 0, ',', '.'); ?></span>
                        </div>
                    </div>
                    
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-lock"></i> Lanjutkan ke Pembayaran
                    </button>
                    
                    <a href="cart.php" class="back-to-cart">
                        <i class="fas fa-arrow-left"></i> Kembali ke Keranjang
                    </a>
                    
                    <div style="margin-top: 20px; padding: 15px; background-color: #fffaf5; border-radius: 8px;">
                        <p style="margin: 0; font-size: 14px; color: #5d4037;">
                            <i class="fas fa-shield-alt" style="color: #d81b60;"></i>
                            <strong>Pembayaran Aman:</strong> Data Anda dilindungi dengan enkripsi SSL.
                        </p>
                    </div>
                </div>
            </div>
        </form>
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
        // Validasi form sebelum submit
        document.getElementById('checkout-form').addEventListener('submit', function(event) {
            let isValid = true;
            const requiredFields = document.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#c62828';
                } else {
                    field.style.borderColor = '#ffccbc';
                }
            });
            
            // Validasi khusus email
            const emailField = document.getElementById('email');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailField.value && !emailRegex.test(emailField.value)) {
                isValid = false;
                emailField.style.borderColor = '#c62828';
                alert('Format email tidak valid');
            }
            
            // Validasi khusus telepon
            const phoneField = document.getElementById('phone');
            const phoneRegex = /^[0-9+\-\s]+$/;
            if (phoneField.value && !phoneRegex.test(phoneField.value)) {
                isValid = false;
                phoneField.style.borderColor = '#c62828';
                alert('Format nomor telepon tidak valid');
            }
            
            if (!isValid) {
                event.preventDefault();
                alert('Harap lengkapi semua field yang wajib diisi dengan format yang benar.');
            } else {
                // Tampilkan loading
                const submitBtn = document.querySelector('.submit-btn');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                submitBtn.disabled = true;
            }
        });
        
        // Auto-format untuk nomor telepon
        document.getElementById('phone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 0) {
                value = value.substring(0, 13);
                if (value.length <= 4) {
                    value = value;
                } else if (value.length <= 8) {
                    value = value.substring(0, 4) + '-' + value.substring(4);
                } else {
                    value = value.substring(0, 4) + '-' + value.substring(4, 8) + '-' + value.substring(8);
                }
            }
            e.target.value = value;
        });
        
        // Auto-format untuk kode pos
        document.getElementById('postal_code').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 5) {
                value = value.substring(0, 5);
            }
            e.target.value = value;
        });
        
        // Highlight payment method on click
        document.querySelectorAll('.payment-method label').forEach(label => {
            label.addEventListener('click', function() {
                document.querySelectorAll('.payment-method label').forEach(l => {
                    l.style.borderColor = '#ffccbc';
                    l.style.backgroundColor = '#fffaf5';
                });
                this.style.borderColor = '#d81b60';
                this.style.backgroundColor = '#ffebee';
            });
        });
    </script>
</body>
</html>