<?php
// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "db_chatgpt");
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Koneksi gagal: " . $conn->connect_error]));
}

// Ambil data dari AJAX
$cart = isset($_POST['cart']) ? json_decode($_POST['cart'], true) : [];
$total_belanja = isset($_POST['total_belanja']) ? floatval($_POST['total_belanja']) : 0;
$total_bayar = isset($_POST['total_bayar']) ? floatval($_POST['total_bayar']) : 0;
$kembalian = isset($_POST['kembalian']) ? floatval($_POST['kembalian']) : 0;

// Validasi
if (empty($cart)) {
    echo json_encode(["status" => "error", "message" => "Keranjang kosong."]);
    exit;
}

// Buat nomor faktur unik
$nomor_faktur = "FKTR-" . date("YmdHis") . rand(10, 99);
$tanggal_beli = date("Y-m-d H:i:s");

// Simpan ke tabel jual
$sql_jual = "INSERT INTO jual (nomor_faktur, tanggal_beli, total_belanja, total_bayar, kembalian)
             VALUES ('$nomor_faktur', '$tanggal_beli', '$total_belanja', '$total_bayar', '$kembalian')";

if (!$conn->query($sql_jual)) {
    echo json_encode(["status" => "error", "message" => "Gagal menyimpan data penjualan: " . $conn->error]);
    exit;
}

// Simpan ke tabel rinci_jual
foreach ($cart as $item) {
    $kode_produk = $conn->real_escape_string($item['kode']);
    $nama_produk = $conn->real_escape_string($item['nama']);
    $harga_jual = floatval($item['harga']);
    $qty = intval($item['qty']);
    $total_harga = floatval($item['total']);

    // Ambil harga modal dari tabel produk
    $res = $conn->query("SELECT harga_beli, stok FROM produk WHERE kode_produk = '$kode_produk'");
    $row = $res->fetch_assoc();
    $harga_modal = floatval($row['harga_beli']);
    $stok_sekarang = intval($row['stok']);

    // Hitung keuntungan
    $untung = ($harga_jual - $harga_modal) * $qty;

    // Insert ke tabel rinci_jual
    $sql_detail = "INSERT INTO rinci_jual (nomor_faktur, kode_produk, nama_produk, harga_modal, harga_jual, qty, total_harga, untung)
                   VALUES ('$nomor_faktur', '$kode_produk', '$nama_produk', '$harga_modal', '$harga_jual', '$qty', '$total_harga', '$untung')";
    $conn->query($sql_detail);

    // Kurangi stok produk
    $stok_baru = max(0, $stok_sekarang - $qty);
    $conn->query("UPDATE produk SET stok = '$stok_baru' WHERE kode_produk = '$kode_produk'");
}

// Kirim respon sukses ke AJAX
echo json_encode([
    "status" => "success",
    "message" => "Transaksi berhasil disimpan!",
    "nomor_faktur" => $nomor_faktur
]);

$conn->close();
?>
