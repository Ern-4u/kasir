<?php
require('fpdf/fpdf.php'); // pastikan kamu punya library FPDF (download dari http://www.fpdf.org)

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

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(190,10,'Laporan Penjualan',0,1,'C');
$pdf->SetFont('Arial','',10);
$pdf->Cell(190,6,"Periode: ".date('d-m-Y', strtotime($start_date))." s.d ".date('d-m-Y', strtotime($end_date)),0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','B',10);
$pdf->Cell(35,8,'Tanggal Beli',1,0,'C');
$pdf->Cell(60,8,'Nama Produk',1,0,'C');
$pdf->Cell(25,8,'Harga Jual',1,0,'C');
$pdf->Cell(20,8,'Qty',1,0,'C');
$pdf->Cell(35,8,'Total Harga',1,1,'C');

$pdf->SetFont('Arial','',10);
$grand_total = 0;

while($row = $result->fetch_assoc()){
    $pdf->Cell(35,8,date('d-m-Y', strtotime($row['tanggal_beli'])),1);
    $pdf->Cell(60,8,$row['nama_produk'],1);
    $pdf->Cell(25,8,number_format($row['harga_jual'],0,',','.'),1,0,'R');
    $pdf->Cell(20,8,$row['qty'],1,0,'C');
    $pdf->Cell(35,8,number_format($row['total_harga'],0,',','.'),1,1,'R');
    $grand_total += $row['total_harga'];
}

$pdf->SetFont('Arial','B',10);
$pdf->Cell(140,8,'Total Penjualan',1,0,'R');
$pdf->Cell(35,8,number_format($grand_total,0,',','.'),1,1,'R');

$pdf->Output('I', 'Laporan_Penjualan.pdf');
?>
