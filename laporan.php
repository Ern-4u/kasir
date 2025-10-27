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
    <title>Laporan Penjualan</title>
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
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
        .btn-back:hover {
            background-color: #1e3a8a;
            color: white;
        }
    </style>
</head>
<body>
<div class="container-fluid mt-4 mb-5">
    <h2 class="text-center text-white mb-4">📊 Laporan Penjualan</h2>

    <!-- Tombol Kembali ke Dashboard -->
    <div class="text-center mb-4">
        <a href="dashboard.php" class="btn btn-back">⬅ Kembali ke Dashboard</a>
    </div>

    <!-- Form Filter Tanggal -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">Filter Tanggal Penjualan</div>
        <div class="card-body">
            <form id="filter-form" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="start_date" id="start_date" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="end_date" id="end_date" class="form-control" required>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="button" id="btn-tampilkan" class="btn btn-primary w-100">Tampilkan</button>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <!-- Tombol Ekspor -->
                    <div class="btn-group w-100">
                        <button type="button" id="btn-excel" class="btn btn-outline-success w-50">📗 Export Excel</button>
                        <button type="button" id="btn-pdf" class="btn btn-outline-danger w-50">📕 Export PDF</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Laporan -->
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white">
            Hasil Laporan
        </div>
        <div class="card-body">
            <div id="tabel-laporan" class="table-responsive">
                <p class="text-center text-muted">Silakan pilih rentang tanggal untuk menampilkan data penjualan.</p>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    // Fungsi tampilkan data laporan
    function loadLaporan(start, end){
        $.ajax({
            url: "load_laporan.php",
            method: "POST",
            data: { start_date: start, end_date: end },
            success: function(data){
                $("#tabel-laporan").html(data);
            },
            error: function(){
                alert("Terjadi kesalahan saat memuat data laporan.");
            }
        });
    }

    // Ketika tombol tampilkan diklik
    $("#btn-tampilkan").click(function(){
        let start = $("#start_date").val();
        let end = $("#end_date").val();

        if(!start || !end){
            alert("Silakan pilih kedua tanggal terlebih dahulu!");
            return;
        }
        loadLaporan(start, end);
    });

    // Tombol Export Excel
    $("#btn-excel").click(function(){
        let start = $("#start_date").val();
        let end = $("#end_date").val();
        if(!start || !end){
            alert("Silakan pilih rentang tanggal terlebih dahulu!");
            return;
        }
        window.open("export_excel.php?start_date="+start+"&end_date="+end, "_blank");
    });

    // Tombol Export PDF
    $("#btn-pdf").click(function(){
        let start = $("#start_date").val();
        let end = $("#end_date").val();
        if(!start || !end){
            alert("Silakan pilih rentang tanggal terlebih dahulu!");
            return;
        }
        window.open("export_pdf.php?start_date="+start+"&end_date="+end, "_blank");
    });
});
</script>
</body>
</html>
