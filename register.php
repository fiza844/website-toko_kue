<?php
// =======================
// KONEKSI DATABASE
// =======================
$conn = mysqli_connect("localhost", "root", "", "db_tokokuefiza");

if (isset($_POST['daftar'])) {
    $nama   = $_POST['nama'];
    $username = $_POST['username'];
    $email  = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users (nama_lengkap, username, email, password, role)
              VALUES ('$nama', '$username', '$email', '$password', 'user')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Registrasi berhasil! Silakan login.');
                window.location='login.php';
              </script>";
    } else {
        echo "<script>alert('Gagal mendaftar! Username atau email sudah digunakan.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Register Akun</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f0f4f8;
        margin: 0;
        padding: 0;
    }

    .container {
        width: 360px;
        background: white;
        padding: 25px;
        margin: 70px auto;
        border-radius: 10px;
        box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #333;
    }

    input {
        width: 100%;
        padding: 12px;
        margin: 8px 0;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
        box-sizing: border-box;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #007bff;
        border: none;
        color: white;
        font-size: 16px;
        font-weight: bold;
        border-radius: 6px;
        cursor: pointer;
        margin-top: 10px;
    }

    button:hover {
        background: #005dc1;
    }

    p {
        text-align: center;
        font-size: 14px;
        margin-top: 15px;
    }

    a {
        color: #007bff;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }
</style>

</head>
<body>

<div class="container">
    <h2>Daftar Akun</h2>

    <form action="" method="POST">
        <input type="text" name="nama" placeholder="Nama Lengkap" required>
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="daftar">Daftar</button>
    </form>

    <p>Sudah punya akun?  
        <a href="login.php">Login di sini</a>
    </p>
</div>

</body>
</html>
