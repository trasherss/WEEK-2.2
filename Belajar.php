<!DOCTYPE html>
<html lang="en">
    <!-- Latest Bootstrap CSS -->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<!-- jQuery Library -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<!-- Popper JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
<!-- Latest Compiled JavaScript -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mahasiswa</title>
</head>
<body>
<style>
    .full-center {
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
}

.custom-card {
  border: none;
  border-radius: 16px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
  transition: 0.3s ease;
}

.custom-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
}
.breadcrumb a {
            text-decoration: none;
        }

        .breadcrumb a:hover {
            text-decoration: underline;
        }
</style>

    <?php include 'Navbar.php' ?>
    <nav aria-label="breadcrumb" class="mt-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item">
      <a href="Belajar.php">Home</a>
    </li>
  </ol>
</nav>
    <div class="container mt-3">
  <div class="full-center">
    <div class="card custom-card" style="width: 20rem;">
      <div class="card-body text-center">
        <h5 class="card-title fw-bold">Mahasiswa</h5>
        <p class="card-text">Cuma coba coba</p>
        <div class="d-flex justify-content-center gap-3 mt-3">
        <a href="Tabel.php" class="btn btn-outline-primary btn-sm mx-2">Lihat</a>
        <a href="Form.php" class="btn btn-outline-primary btn-sm mx-2">Tambah</a>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
