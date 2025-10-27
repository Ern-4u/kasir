<?php
// Koneksi ke database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_chatgpt";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}

// Pastikan data dikirim lewat POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $kode_produk = $_POST['kode_produk'];
  $nama_produk = $_POST['nama_produk'];
  $kategori    = $_POST['kategori'];
  $harga_beli  = $_POST['harga_beli'];
  $harga_jual  = $_POST['harga_jual'];
  $stok        = $_POST['stok'];
  $satuan      = $_POST['satuan'];

  if (!empty($kode_produk) && !empty($nama_produk)) {
    $stmt = $conn->prepare("INSERT INTO produk (kode_produk, nama_produk, kategori, harga_beli, harga_jual, stok, satuan) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssddis", $kode_produk, $nama_produk, $kategori, $harga_beli, $harga_jual, $stok, $satuan);
    $stmt->execute();
    $stmt->close();
  }
}

$conn->close();

// Kembali ke halaman produk
header("Location: produk.php");
exit;
?>
