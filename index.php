<?php
include 'config.php';
$search = isset($_GET['search']) ? $_GET['search'] : '';
if ($search) {
  $query = "SELECT * FROM mahasiswa WHERE nama LIKE '%$search%'";
} else {
  $query = "SELECT * FROM mahasiswa";
}
$result = mysqli_query($conn, $query);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Speda - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid justify-content-start">
    <a class="navbar-brand" href="index.php">Speda</a>
    <ul class="navbar-nav flex-row">
      <li class="nav-item me-3">
        <a class="nav-link active" href="index.php">Home</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="tambah.php">Tambah Mahasiswa</a>
      </li>
    </ul>
  </div>
</nav>
<div class="container mt-4">
  <h4 class="mb-3">Daftar Mahasiswa</h4>
  <form class="mb-3 d-flex" method="get">
    <input type="text" name="search" class="form-control" placeholder="Cari Mahasiswa" value="<?= $search ?>">
    <button class="btn btn-secondary ms-2">Cari</button>
  </form>
  <table class="table table-dark table-striped text-center align-middle">
    <thead>
      <tr>
        <th>No</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Jenis Kelamin</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if (mysqli_num_rows($result) == 0): ?>
        <tr><td colspan="5">Tidak ada data.</td></tr>
      <?php else: $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($row['nim']) ?></td>
          <td><?= htmlspecialchars($row['nama']) ?></td>
          <td><?= htmlspecialchars($row['gender']) ?></td>
          <td>
            <div class="d-flex justify-content-center gap-2">
              <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Update</a>
              <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data <?= $row['nama'] ?>?')">Delete</a>
            </div>
          </td>
        </tr>
      <?php endwhile; endif; ?>
    </tbody>
  </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>