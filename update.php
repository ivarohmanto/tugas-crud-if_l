<?php
include 'config.php';
$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id"));
if (isset($_POST['update'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $gender = $_POST['gender'];
    mysqli_query($conn, "UPDATE mahasiswa SET nim='$nim', nama='$nama', gender='$gender' WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Speda - Update Mahasiswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid justify-content-start ">
    <a class="navbar-brand" href="index.php">Speda</a>
    <ul class="navbar-nav flex-row">
      <li class="nav-item me-3">
        <a class="nav-link" href="index.php">Home</a>
      </li>
      <li class="nav-item">
        <a class="nav-link active" href="#">Update Mahasiswa</a>
      </li>
    </ul>
  </div>
</nav>
<div class="container mt-4" style="max-width: 600px;">
  <h4 class="mb-3">Update Mahasiswa</h4>
  <form method="post">
    <div class="mb-3">
      <label for="nim" class="form-label">NIM</label>
      <input type="text" class="form-control" id="nim" name="nim" value="<?= $data['nim'] ?>" required>
    </div>
    <div class="mb-3">
      <label for="nama" class="form-label">Nama</label>
      <input type="text" class="form-control" id="nama" name="nama" value="<?= $data['nama'] ?>" required>
    </div>
    <div class="mb-3">
      <label class="form-label d-block">Jenis Kelamin</label>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="laki" value="Laki Laki" <?= $data['gender']=='Laki Laki'?'checked':'' ?>>
        <label class="form-check-label" for="laki">Laki Laki</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="perempuan" value="Perempuan" <?= $data['gender']=='Perempuan'?'checked':'' ?>>
        <label class="form-check-label" for="perempuan">Perempuan</label>
      </div>
    </div>
    <button type="submit" name="update" class="btn btn-primary">Update</button>
  </form>
</div>
</body>
</html>