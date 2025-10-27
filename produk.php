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

// === Pagination setup ===
$limit = 10;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$total_query = $conn->query("SELECT COUNT(*) AS total FROM produk");
$total_data = $total_query->fetch_assoc()['total'];
$total_page = ceil($total_data / $limit);

// Ambil data produk dari database
$result = $conn->query("SELECT * FROM produk ORDER BY id_produk DESC LIMIT $offset, $limit");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Input Produk - KasirApp</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(150deg, #1e3a8a, #ff0044);
      font-family: 'Poppins', sans-serif;
    }
    .form-card {
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      background: white;
      padding: 25px;
    }
    .table-container {
      border-radius: 10px;
      background: white;
      padding: 20px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .toggle-btn {
      margin-bottom: 20px;
    }
    .back-btn {
      margin-bottom: 25px;
    }
  </style>
</head>
<body class="p-4">

  <div class="container">
    <h2 class="text-center mb-4 fw-bold text-white">Manajemen Produk</h2>

    <!-- Tombol kembali ke dashboard -->
    <div class="text-start text-center mb-3">
      <a href="dashboard.php" class="btn btn-light back-btn">
        ⬅️ Kembali ke Dashboard
      </a>
    </div>

    <div class="text-center">
      <button id="toggleButton" class="btn btn-light text-primary toggle-btn" onclick="toggleForm()">Input Produk</button>
    </div>

    <!-- FORM INPUT PRODUK -->
    <div id="formContainer" class="form-card" style="display:none;">
      <form method="POST" action="proses_input_produk.php">
        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Kode Produk</label>
            <input type="text" name="kode_produk" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" required>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-6">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select" required>
              <option value="">-- Pilih Kategori --</option>
              <option value="makanan">Makanan</option>
              <option value="minuman">Minuman</option>
              <option value="cemilan">Cemilan</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Satuan</label>
            <select name="satuan" class="form-select" required>
              <option value="">-- Pilih Satuan --</option>
              <option value="pcs">Pcs</option>
              <option value="paket">Paket</option>
            </select>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-md-4">
            <label class="form-label">Harga Beli</label>
            <input type="number" name="harga_beli" step="0.01" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Harga Jual</label>
            <input type="number" name="harga_jual" step="0.01" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Stok</label>
            <input type="number" name="stok" class="form-control" required>
          </div>
        </div>

        <div class="text-end">
          <button type="submit" class="btn btn-success px-4">Simpan Produk</button>
        </div>
      </form>
    </div>

    <!-- TABEL PRODUK -->
    <div class="table-container mt-4">
      <h4 class="mb-3 text-primary">Daftar Produk</h4>
      <div class="table-responsive">
        <table class="table table-striped align-middle text-center">
          <thead class="table-primary">
            <tr>
              <th>ID</th>
              <th>Kode</th>
              <th>Nama Produk</th>
              <th>Kategori</th>
              <th>Harga Beli</th>
              <th>Harga Jual</th>
              <th>Stok</th>
              <th>Satuan</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result->num_rows > 0): ?>
              <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><?= $row['id_produk']; ?></td>
                  <td><?= htmlspecialchars($row['kode_produk']); ?></td>
                  <td><?= htmlspecialchars($row['nama_produk']); ?></td>
                  <td><?= ucfirst($row['kategori']); ?></td>
                  <td>Rp <?= number_format($row['harga_beli'],0,',','.'); ?></td>
                  <td>Rp <?= number_format($row['harga_jual'],0,',','.'); ?></td>
                  <td><?= $row['stok']; ?></td>
                  <td><?= strtoupper($row['satuan']); ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="8">Belum ada data produk</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- PAGINATION -->
      <nav>
        <ul class="pagination justify-content-center">
          <?php for ($i=1; $i<=$total_page; $i++): ?>
            <li class="page-item <?= ($i==$page) ? 'active' : ''; ?>">
              <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
            </li>
          <?php endfor; ?>
        </ul>
      </nav>
    </div>
  </div>

  <script>
    function toggleForm() {
      const form = document.getElementById("formContainer");
      const button = document.getElementById("toggleButton");
      if (form.style.display === "none") {
        form.style.display = "block";
        button.textContent = "Sembunyikan Form";
      } else {
        form.style.display = "none";
        button.textContent = "Input Produk";
      }
    }
  </script>

</body>
</html>
