<?php
// get_products.php
header('Content-Type: application/json; charset=utf-8');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_chatgpt";

$conn = new mysqli($host,$user,$pass,$db);
if ($conn->connect_error) {
  echo json_encode(['error'=>'DB connection failed']);
  exit;
}

// pagination
$limit = 10;
$page = isset($_GET['page']) ? max(1,(int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// search query optional
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$params = [];
$where = '';
if ($q !== '') {
  $where = "WHERE nama_produk LIKE ? OR kode_produk LIKE ?";
  $like = "%$q%";
  $params[] = $like;
  $params[] = $like;
}

// count total
if ($where) {
  $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM produk $where");
  $stmt->bind_param(str_repeat('s', count($params)), ...$params);
  $stmt->execute();
  $cnt = $stmt->get_result()->fetch_assoc()['cnt'];
  $stmt->close();
} else {
  $cnt = $conn->query("SELECT COUNT(*) as cnt FROM produk")->fetch_assoc()['cnt'];
}

$total_page = max(1, ceil($cnt / $limit));

// fetch data
$sql = "SELECT id_produk, kode_produk, nama_produk, kategori, harga_jual, harga_beli, stok, satuan
        FROM produk $where
        ORDER BY id_produk DESC
        LIMIT ? OFFSET ?";
if ($where) {
  $types = str_repeat('s', count($params)) . "ii";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param($types, ...$params, $limit, $offset);
} else {
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("ii", $limit, $offset);
}
$stmt->execute();
$res = $stmt->get_result();
$rows = [];
while ($r = $res->fetch_assoc()) $rows[] = $r;
$stmt->close();
$conn->close();

echo json_encode([
  'products' => $rows,
  'total_page' => $total_page,
  'current_page' => $page
], JSON_UNESCAPED_UNICODE);
