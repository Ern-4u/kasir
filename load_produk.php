<?php
// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "db_chatgpt");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Pagination setup
$limit = 10; // Jumlah produk per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Ambil data produk dari database
$result = $conn->query("SELECT * FROM produk ORDER BY id_produk DESC LIMIT $start, $limit");

// Hitung total produk
$total_result = $conn->query("SELECT COUNT(*) AS total FROM produk");
$total_produk = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_produk / $limit);

// Tampilkan tabel produk
echo '<div class="table-responsive">';
echo '<table class="table table-bordered table-striped align-middle">';
echo '<thead class="table-primary text-center">';
echo '<tr>
        <th>Kode Produk</th>
        <th>Nama Produk</th>
        <th>Kategori</th>
        <th>Harga Jual</th>
        <th>Stok</th>
        <th>Aksi</th>
      </tr>';
echo '</thead><tbody>';

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $kode = htmlspecialchars($row['kode_produk']);
        $nama = htmlspecialchars($row['nama_produk']);
        $kategori = htmlspecialchars($row['kategori']);
        $harga = number_format($row['harga_jual'], 0, ',', '.');
        $stok = htmlspecialchars($row['stok']);

        echo "<tr>
                <td>$kode</td>
                <td>$nama</td>
                <td>$kategori</td>
                <td>Rp $harga</td>
                <td class='text-center'>$stok</td>
                <td class='text-center'>
                    <button class='btn btn-sm btn-primary' onclick=\"addToCart('$kode', '$nama', {$row['harga_jual']})\">
                        <i class='bi bi-cart-plus'></i> Tambah ke Cart
                    </button>
                </td>
              </tr>";
    }
} else {
    echo '<tr><td colspan="6" class="text-center text-muted">Tidak ada produk ditemukan.</td></tr>';
}

echo '</tbody></table>';
echo '</div>';

// Pagination
if ($total_pages > 1) {
    echo '<nav><ul class="pagination justify-content-center">';
    for ($i = 1; $i <= $total_pages; $i++) {
        $active = ($i == $page) ? 'active' : '';
        echo "<li class='page-item $active'>
                <a class='page-link' href='#' onclick='loadProducts($i)'>$i</a>
              </li>";
    }
    echo '</ul></nav>';
}

$conn->close();
?>
