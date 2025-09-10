<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Member</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Optional: Font Awesome (hanya jika kamu pakai FA juga) -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
      /* Efek hover card */
      .card:hover {
        transform: scale(1.03);
        transition: 0.3s;
        box-shadow: 0 10px 20px rgba(0,0,0,0.15);
      }

      h4.fw-bold {
        color: #2a2a2a;
      }
    </style>
  </head>
  <body>

    <div class="container py-4">
      <h4 class="fw-bold mb-2">Halo, <?php echo $this->session->userdata("nama_member") ?> 👋</h4>
      <p class="text-muted mb-4">
        Selamat datang! Melalui panel ini Anda dapat mengelola produk yang Anda jual maupun Anda beli.
      </p>

      <div class="row g-4">
        <!-- Card Produk -->
        <div class="col-md-4">
          <div class="card shadow-sm border-0 text-white" style="background: linear-gradient(135deg, #667eea, #764ba2);">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <div class="me-3">
                  <i class="bi bi-box-seam fs-1"></i>
                </div>
                <div>
                  <h6 class="mb-0">Produk</h6>
                  <h4 class="fw-bold"><?php echo count($produk) ?></h4>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Card Pembelian -->
        <div class="col-md-4">
          <div class="card shadow-sm border-0 text-white" style="background: linear-gradient(135deg, #43cea2, #185a9d);">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <div class="me-3">
                  <i class="bi bi-cart-check fs-1"></i>
                </div>
                <div>
                  <h6 class="mb-0">Pembelian</h6>
                  <h4 class="fw-bold"><?php echo count($beli) ?></h4>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Card Penjualan -->
        <div class="col-md-4">
          <div class="card shadow-sm border-0 text-white" style="background: linear-gradient(135deg, #f7971e, #ffd200);">
            <div class="card-body">
              <div class="d-flex align-items-center">
                <div class="me-3">
                  <i class="bi bi-currency-dollar fs-1"></i>
                </div>
                <div>
                  <h6 class="mb-0">Penjualan</h6>
                  <h4 class="fw-bold"><?php echo count($jual) ?></h4>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>    
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
