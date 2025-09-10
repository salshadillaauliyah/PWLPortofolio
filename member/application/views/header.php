<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Marketplace Girly</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    
    <!-- Optional Font Awesome -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <style>
      body {
        background-color: #fff0f5;
        font-family: 'Poppins', sans-serif;
      }
      .navbar {
  background: linear-gradient(to right, #fddde6, #ffcce5); /* Lebih soft & jelas */
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); /* Biar sedikit timbul */
}

.navbar a {
  color: #4a154b !important; /* Warna ungu tua, lebih kontras */
  font-weight: 600;
  font-size: 16px;
}

.navbar a:hover {
  color: #e60073 !important; /* Efek hover pink tua */
  text-decoration: underline;
}

      .navbar {
        background: linear-gradient(90deg, #fcbad3, #ffe0f0);
        border-bottom: 4px solid #ff69b4;
        font-weight: 500;
      }

      .navbar .nav-link {
        color: #6d216b !important;
      }

      .navbar .nav-link:hover {
        color: #ff69b4 !important;
        transition: 0.3s;
      }

      .btn-girly {
        background-color: #ff69b4;
        color: white;
        border: none;
      }

      .btn-girly:hover {
        background-color: #ff85c1;
      }

      h1, h2, h3, h4, h5 {
        color: #d63384;
      }

      .form-control:focus {
        border-color: #ff69b4;
        box-shadow: 0 0 0 0.2rem rgba(255, 105, 180, 0.25);
      }

      .dropdown-menu a:hover {
        background-color: #ffe6f2;
      }
    </style>
  </head>

  <body>
    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="#">
          <i class="bi bi-shop-window me-1"></i> Tokokita
        </a>
        <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#naff">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="naff">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="<?php echo base_url("") ?>">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?php echo base_url("kategori") ?>">Merek</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= base_url('produk') ?>">Produk</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="<?= base_url('keranjang') ?>">Keranjang</a>
            </li>
          </ul>

          <ul class="navbar-nav ms-auto">
            <?php if ($this->session->userdata("id_member")): ?>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                  Toko Saya
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li><a class="dropdown-item" href="<?php echo base_url("seller/produk") ?>">Produk Saya</a></li>
                  <li><a class="dropdown-item" href="<?php echo base_url("seller/transaksi") ?>">Riwayat Penjualan</a></li>
                  <li><a class="dropdown-item" href="<?php echo base_url("transaksi") ?>">Riwayat Pembelian</a></li>
                </ul>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url('home') ?>" class="nav-link">Dashboard</a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url('akun') ?>" class="nav-link">
                  <i class="bi bi-person-circle me-1"></i><?= $this->session->userdata('nama_member') ?>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url("logout") ?>" class="nav-link">Logout</a>
              </li>
            <?php else: ?>
              <li class="nav-item">
                <a href="#" data-bs-toggle="modal" data-bs-target="#login" class="nav-link">Login</a>
              </li>
              <li class="nav-item">
                <a href="<?php echo base_url("register") ?>" class="nav-link">Register</a>
              </li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </nav>
    <!-- Navbar End -->

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
