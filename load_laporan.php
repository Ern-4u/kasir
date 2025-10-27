<?php
$conn = new mysqli("localhost", "root", "", "db_chatgpt");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$start_date = $_POST['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? '';

if (!$start_date || !$end_date) {
    echo "<p class='text-center text-danger'>Tanggal belum dipilih!</p>";
    exit;
}

// Ambil data dari tabel jual dan rinci_jual
$sql = "
SELECT 
    j.tanggal_beli,
    r.nama_produk,
    r.harga_jual,
    r.qty,
    r.total_harga
FROM rinci_jual r
JOIN jual j ON j.nomor_faktur = r.nomor_faktur
WHERE DATE(j.tanggal_beli) BETWEEN '$start_date' AND '$end_date'
ORDER BY j.tanggal_beli DESC
";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table class='table table-bordered table-striped table-hover w-100'>
            <thead class='table-dark text-center'>
                <tr>
                    <th>Tanggal Beli</th>
                    <th>Nama Produk</th>
                    <th>Harga Jual</th>
                    <th>Qty</th>
                    <th>Total Harga</th>
                </tr>
            </thead>
            <tbody>";
    $grand_total = 0;
    while ($row = $result->fetch_assoc()) {
        $tgl = date('d-m-Y', strtotime($row['tanggal_beli']));
        $nama = htmlspecialchars($row['nama_produk']);
        $harga = number_format($row['harga_jual'], 0, ',', '.');
        $qty = $row['qty'];
        $total = number_format($row['total_harga'], 0, ',', '.');
        $grand_total += $row['total_harga'];

        echo "<tr>
                <td class='text-center'>$tgl</td>
                <td>$nama</td>
                <td class='text-end'>Rp $harga</td>
                <td class='text-center'>$qty</td>
                <td class='text-end'>Rp $total</td>
              </tr>";
    }
    echo "</tbody>
          <tfoot>
              <tr class='fw-bold bg-light'>
                  <td colspan='4' class='text-end'>Total Penjualan</td>
                  <td class='text-end'>Rp " . number_format($grand_total, 0, ',', '.') . "</td>
              </tr>
          </tfoot>
          </table>";
} else {
    echo "<p class='text-center text-muted'>Tidak ada data penjualan pada rentang tanggal tersebut.</p>";
}

$conn->close();
?>
