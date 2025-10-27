<?php
// Koneksi ke database
$host = "localhost";
$user = "root"; // default untuk Laragon/XAMPP
$pass = "";     // biarkan kosong jika tidak ada password
$db   = "db_chatgpt"; // nama database kamu

$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari form
$username = trim($_POST['username']);
$email    = trim($_POST['email']);
$password = trim($_POST['password']);

// Validasi input
if (empty($username) || empty($email) || empty($password)) {
    echo "<script>alert('Semua field harus diisi!'); window.history.back();</script>";
    exit;
}

// Cek apakah email sudah ada
$cek = $conn->prepare("SELECT id FROM users WHERE email = ?");
$cek->bind_param("s", $email);
$cek->execute();
$hasil = $cek->get_result();

if ($hasil->num_rows > 0) {
    echo "<script>alert('Email sudah digunakan! Gunakan email lain.'); window.history.back();</script>";
    exit;
}

// Enkripsi password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Simpan ke database
$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $hashed_password);

if ($stmt->execute()) {
    echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location.href='login.html';</script>";
} else {
    echo "<script>alert('Terjadi kesalahan saat menyimpan data!'); window.history.back();</script>";
}

// Tutup koneksi
$stmt->close();
$conn->close();
?>
