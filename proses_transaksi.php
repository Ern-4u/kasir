<?php
$conn = new mysqli("localhost", "root", "", "db_chatgpt");

$cart = json_decode($_POST['cart'], true);
$total_belanja = $_POST['total_belanja'];
$total_bayar = $_POST['total_bayar'];
$kembalian = $_POST['kembalian'];

// Buat nomor faktur unik
$nomor_faktur = "FKTR-" . date("YmdHis");
$tanggal_beli = date("Y-m-d");

// Simpan ke tabel jual
$conn->query("INSERT INTO jual (nomor_faktur, tanggal_beli, total_belanja, total_bayar, kembalian) 
VALUES ('$nomor_faktur', '$tanggal_beli', '$total_belanja', '$total_bayar', '$kembalian')");

// Simpan rincian ke tabel rinci_jual
foreach ($cart as $item) {
    $kode = $item['kode'];
    $nama = $item['nama'];
    $harga = $item['harga'];
    $qty = $item['qty'];
    $total = $item['total'];

    // Ambil harga modal dari tabel produk
    $result = $conn->query("SELECT harga_beli FROM produk WHERE kode_produk='$kode'");
    $row = $result->fetch_assoc();
    $harga_modal = $row['harga_beli'];
    $untung = ($harga - $harga_modal) * $qty;

    $conn->query("INSERT INTO rinci_jual (nomor_faktur, kode_produk, nama_produk, harga_modal, harga_jual, qty, total_harga, untung)
                  VALUES ('$nomor_faktur', '$kode', '$nama', '$harga_modal', '$harga', '$qty', '$total', '$untung')");
}

echo "Transaksi berhasil disimpan dengan Nomor Faktur: $nomor_faktur";
