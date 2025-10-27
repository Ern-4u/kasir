<?php
// koneksi ke database
$conn = new mysqli("localhost", "root", "", "db_chatgpt");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        body {
            background: linear-gradient(150deg, #1e3a8a, #ff0044);
            font-family: 'Poppins', sans-serif;
        }
        .btn-back {
            background-color: white;
            color: #1e3a8a;
            font-weight: 600;
            border-radius: 8px;
            transition: 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.15);
        }
        .btn-back:hover {
            background-color: #1e3a8a;
            color: white;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <h2 class="text-center text-white mb-4">💰 Halaman Kasir</h2>

    <!-- Tombol Kembali ke Dashboard -->
    <div class="text-center mb-4">
        <a href="dashboard.php" class="btn btn-back">⬅ Kembali ke Dashboard</a>
    </div>

    <!-- Daftar Produk -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            Daftar Produk
        </div>
        <div class="card-body">
            <div id="product-table"></div>
        </div>
    </div>

    <!-- Cart -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-success text-white">
            Keranjang Belanja
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="cart-table">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Produk</th>
                            <th>Harga Jual</th>
                            <th>Qty</th>
                            <th>Total Harga</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Pembayaran -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-warning text-white">
            Pembayaran
        </div>
        <div class="card-body">
            <form id="payment-form">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label>Total Belanja</label>
                        <input type="text" id="total-belanja" class="form-control" readonly>
                    </div>
                    <div class="col-md-4">
                        <label>Total Bayar</label>
                        <input type="number" id="total-bayar" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label>Kembalian</label>
                        <input type="text" id="kembalian" class="form-control" readonly>
                    </div>
                </div>
                <button type="button" id="btn-bayar" class="btn btn-warning w-100">💵 Bayar</button>
            </form>
        </div>
    </div>
</div>

<script>
// =================== LOAD PRODUK DENGAN AJAX ===================
function loadProducts(page = 1) {
    $.ajax({
        url: "load_produk.php",
        method: "GET",
        data: { page: page },
        success: function (data) {
            $("#product-table").html(data);
        }
    });
}
loadProducts();

// =================== CART ===================
let cart = [];

function addToCart(kode, nama, harga) {
    let item = cart.find(p => p.kode === kode);
    if (item) {
        item.qty++;
        item.total = item.qty * item.harga;
    } else {
        cart.push({ kode, nama, harga, qty: 1, total: harga });
    }
    renderCart();
}

function renderCart() {
    let tbody = $("#cart-table tbody");
    tbody.empty();
    let totalBelanja = 0;

    cart.forEach(item => {
        totalBelanja += item.total;
        tbody.append(`
            <tr>
                <td>${item.nama}</td>
                <td>Rp ${item.harga.toLocaleString()}</td>
                <td>${item.qty}</td>
                <td>Rp ${item.total.toLocaleString()}</td>
            </tr>
        `);
    });
    $("#total-belanja").val(totalBelanja);
}

// =================== HITUNG KEMBALIAN ===================
$("#total-bayar").on("input", function() {
    let totalBelanja = parseFloat($("#total-belanja").val()) || 0;
    let totalBayar = parseFloat($(this).val()) || 0;
    let kembalian = totalBayar - totalBelanja;
    $("#kembalian").val(kembalian >= 0 ? kembalian : 0);
});

// =================== PROSES BAYAR ===================
$("#btn-bayar").click(function() {
    if (cart.length === 0) {
        alert("Keranjang masih kosong!");
        return;
    }

    let totalBelanja = $("#total-belanja").val();
    let totalBayar = $("#total-bayar").val();
    let kembalian = $("#kembalian").val();

    $.ajax({
        url: "proses_pembayaran.php",
        method: "POST",
        data: {
            cart: JSON.stringify(cart),
            total_belanja: totalBelanja,
            total_bayar: totalBayar,
            kembalian: kembalian
        },
        success: function(res) {
            alert(res);
            cart = [];
            renderCart();
            $("#total-belanja, #total-bayar, #kembalian").val('');
        }
    });
});
</script>
</body>
</html>
