<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Marketplace Girly</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

  <style>
    body {
      background-color: #fff0f5; /* light pink */
      font-family: 'Poppins', sans-serif;
    }

    .card:hover {
      transform: scale(1.03);
      transition: 0.3s ease;
      box-shadow: 0 8px 20px rgba(255, 182, 193, 0.4);
    }

    h4.text-center, .section-title {
      font-weight: 700;
      color: #d63384; /* pink */
    }

    .carousel-caption h5 {
      color: #fff;
      text-shadow: 2px 2px 4px rgba(0,0,0,0.6);
    }

    .kategori-hover img {
      transition: 0.4s;
      border: 4px solid #f8c5d4;
    }

    .kategori-hover:hover img {
      transform: scale(1.1);
      box-shadow: 0 6px 20px rgba(255, 182, 193, 0.5);
    }

    .badge-price {
      font-size: 0.9rem;
      background: #ff69b4; /* hotpink */
      color: white;
      padding: 6px 12px;
      border-radius: 20px;
    }

    .form-control:focus {
      border-color: #ff8cc6;
      box-shadow: 0 0 0 0.2rem rgba(255, 140, 198, 0.25);
    }

    .btn-outline-primary {
      border-color: #d63384;
      color: #d63384;
    }

    .btn-outline-primary:hover {
      background-color: #d63384;
      color: white;
    }

    .carousel-item img {
      border-radius: 15px;
    }

    .card {
      border-radius: 15px;
    }

    h6.card-title {
      color: #7b2cbf;
    }
  </style>

  <!-- Optional: Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>
  <!-- Slider -->
  <div id="carouselExampleCaptions" class="carousel slide mt-4" data-bs-ride="carousel">
    <div class="carousel-inner">
      <?php foreach ($slider as $key => $value): ?>
        <div class="carousel-item <?= $key == 0 ? 'active' : '' ?>">
          <img src="<?= $this->config->item("url_slider") . $value["foto_slider"] ?>" class="d-block w-100 rounded shadow" style="max-height: 400px; object-fit: cover;">
          <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded px-3 py-2">
            <h5><?= $value['caption_slider'] ?></h5>
          </div>
        </div>
      <?php endforeach ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  <!-- Search Form -->
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <form class="d-flex" method="GET" action="<?= base_url('produk/cari') ?>">
          <input class="form-control me-2 shadow-sm" type="search" name="keyword" placeholder="Cari produk favoritmu..." value="<?= isset($_GET['keyword']) ? $_GET['keyword'] : '' ?>">
          <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> Cari</button>
        </form>
      </div>
    </div>
  </div>

  <!-- Kategori Produk -->
  <section class="py-5 bg-white">
    <div class="container">
      <h4 class="text-center section-title mb-4">Merek Produk</h4>
      <div class="row text-center">
        <?php foreach ($kategori as $value): ?>
          <div class="col-6 col-md-3 mb-4 kategori-hover">
            <a href="<?= base_url("kategori/detail/" . $value["id_kategori"]) ?>" class="text-decoration-none text-dark">
              <img src="<?= $this->config->item("url_kategori") . $value["foto_kategori"] ?>" class="rounded-circle shadow-sm" style="width: 120px; height: 120px; object-fit: cover;">
              <h6 class="mt-3"><?= $value['nama_kategori'] ?></h6>
            </a>
          </div>
        <?php endforeach ?>
      </div>
    </div>
  </section>

  <!-- Produk Terbaru -->
  <section class="py-5 bg-light">
    <div class="container">
      <h4 class="text-center section-title mb-4">Produk Terbaru</h4>
      <div class="row">
        <?php foreach ($produk as $value): ?>
          <div class="col-6 col-md-3 mb-4">
            <a href="<?= base_url("produk/detail/" . $value["id_produk"]) ?>" class="text-decoration-none text-dark">
              <div class="card h-100 shadow-sm border-0">
                <img src="<?= $this->config->item("url_produk") . $value["foto_produk"] ?>" class="card-img-top" style="height: 180px; object-fit: cover;">
                <div class="card-body text-center">
                  <h6 class="card-title"><?= $value['nama_produk'] ?></h6>
                  <span class="badge-price">Rp <?= number_format($value['harga_produk'], 0, ',', '.') ?></span>
                </div>
              </div>
            </a>
          </div>
        <?php endforeach ?>
      </div>
    </div>
  </section>

  <!-- Artikel Terbaru -->
  <section class="py-5 bg-white">
    <div class="container">
      <h4 class="text-center section-title mb-4">Artikel Terbaru</h4>
      <div class="row">
        <?php foreach ($artikel as $value): ?>
          <div class="col-6 col-md-3 mb-4">
            <div class="card h-100 shadow-sm border-0">
              <img src="<?= $this->config->item("url_artikel") . $value["foto_artikel"] ?>" class="card-img-top" style="height: 160px; object-fit: cover;">
              <div class="card-body">
                <h6 class="card-title"><?= $value['judul_artikel'] ?></h6>
              </div>
            </div>
          </div>
        <?php endforeach ?>
      </div>
    </div>
  </section>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
