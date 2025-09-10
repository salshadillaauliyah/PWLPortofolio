<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Marketplace</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
      body {
        font-family: 'Poppins', sans-serif;
      }
      .navbar-girly {
        background: linear-gradient(90deg, #f8e6f9, #fce1f2);
        border-bottom: 2px solid #ffc4ec;
        box-shadow: 0 4px 6px rgba(255, 192, 203, 0.3);
      }
      .navbar-girly .nav-link {
        color: #c71585 !important;
        font-weight: 500;
        transition: all 0.3s;
      }
      .navbar-girly .nav-link:hover {
        color: #ff69b4 !important;
        transform: translateY(-2px);
      }
      .navbar-brand {
        font-family: 'Dancing Script', cursive;
        font-size: 1.7rem;
        color: #ff69b4 !important;
      }
    </style>
  </head>
  <body>
    
    <nav class="navbar navbar-expand-lg navbar-girly">
      <div class="container">
        <a href="#" class="navbar-brand">Admin 💼</a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#naff">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="naff">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a href="<?php echo base_url("home") ?>" class="nav-link">Home</a></li>
            <li class="nav-item"><a href="<?php echo base_url("slider") ?>" class="nav-link">Slider</a></li>
            <li class="nav-item"><a href="<?php echo base_url("artikel") ?>" class="nav-link">Artikel</a></li>
            <li class="nav-item"><a href="<?php echo base_url("kategori") ?>" class="nav-link">Merek</a></li>
            <li class="nav-item"><a href="<?php echo base_url("produk") ?>" class="nav-link">Produk</a></li>
            <li class="nav-item"><a href="<?php echo base_url("member") ?>" class="nav-link">Member</a></li>
            <li class="nav-item"><a href="<?php echo base_url("transaksi") ?>" class="nav-link">Transaksi</a></li>
            <li class="nav-item"><a href="<?php echo base_url("voucher") ?>" class="nav-link">Voucher</a></li>
          </ul>
          <ul class="navbar-nav">
            <li class="nav-item">
              <a href="<?php echo base_url("akun") ?>" class="nav-link">
                💖 <?php echo $this->session->userdata("nama") ?>
              </a>
            </li>
            <li class="nav-item">
              <li class="nav-item">
        <a href="http://localhost/marketplace3006/member/akun" class="nav-link text-white">Dashboard Toko</a>
    </li>
              <a href="<?php echo base_url("logout") ?>" class="nav-link">Logout</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
