<?php
// Menentukan username dan password yang valid
$valid_username = "rayyan";
$valid_password = "abc123";

// Mengambil data yang dikirim dari form (login.html) melalui metode POST
$username = $_POST['username'];
$password = $_POST['password'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hasil Login</title>

  <style>
    /* Mengatur tampilan halaman hasil login */
    body {
      font-family: Arial, sans-serif; /* jenis huruf */
      background: url('kotacom.jpg') no-repeat center center fixed; /* gambar background */
      background-size: cover; /* gambar menyesuaikan layar */
      height: 100vh; /* tinggi layar penuh */
      margin: 0; /* hilangkan jarak tepi */
      display: flex; /* gunakan flexbox agar di tengah */
      justify-content: center;
      align-items: center;
      color: #fff; /* warna teks putih */
    }

    /* Kotak hasil login */
    .result-box {
      background: rgba(0,0,0,0.5); /* latar hitam transparan */
      padding: 30px 50px; /* jarak dalam kotak */
      border-radius: 10px; /* sudut membulat */
      text-align: center; /* teks di tengah */
    }

    /* Style untuk link kembali */
    a {
      color: #ffd700; /* warna kuning emas */
      text-decoration: none;
      font-weight: bold;
    }

    /* Efek hover pada link */
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <div class="result-box">
    <?php
    // Mengecek apakah username dan password cocok dengan yang valid
    if ($username === $valid_username && $password === $valid_password) {
        // Jika cocok, tampilkan pesan sukses
        echo "<h2>Login Berhasil!</h2>";
        echo "<p>Selamat datang, <strong>$username</strong>.</p>";
    } else {
        // Jika tidak cocok, tampilkan pesan gagal
        echo "<h2>Login Gagal!</h2>";
        echo "<p>Username atau password salah</p>";
    }
    ?>
    
    <!-- Tombol kembali ke halaman login -->
    <p><a href="login.html">Kembali ke Halaman Login</a></p>
  </div>
</body>
</html>