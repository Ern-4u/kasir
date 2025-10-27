<?php
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Penjualan.xls");

$conn = new mysqli("localhost", "root", "", "db_chatgpt");
$start_date = $_GET['start_date'];
$end_date = $_GET['end_date'];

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

echo "<table border='1'>
<tr>
    <th>Tanggal Beli</th>
    <th>Nama Produk</th>
    <th>Harga Jual</th>
    <th>Qty</th>
    <th>Total Harga</th>
</tr>";

$grand_total = 0;
while($row = $result->fetch_assoc()){
    echo "<tr>
        <td>".date('d-m-Y', strtotime($row['tanggal_beli']))."</td>
        <td>{$row['nama_produk']}</td>
        <td>{$row['harga_jual']}</td>
        <td>{$row['qty']}</td>
        <td>{$row['total_harga']}</td>
    </tr>";
    $grand_total += $row['total_harga'];
}

echo "<tr>
<td colspan='4'><b>Total Penjualan</b></td>
<td><b>$grand_total</b></td>
</tr>";
echo "</table>";
$conn->close();
?>
