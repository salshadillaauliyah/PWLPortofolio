<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Merek Produk</h4>
    <a href="<?= base_url('kategori/tambah') ?>" class="btn btn-success">
      <i class="bi bi-plus-lg"></i> Tambah Merek Produk
    </a>
  </div>

  <div class="row">
    <?php foreach ($kategori as $key => $value): ?>
      <div class="col-md-3 mb-4">
        <a href="<?= base_url("kategori/detail/" . $value["id_kategori"]) ?>" class="text-decoration-none">
          <div class="card h-100 shadow-sm border-0 kategori-card">
            <img 
              src="<?= $this->config->item("url_kategori") . $value['foto_kategori'] ?>" 
              class="card-img-top rounded-top" 
              style="height: 160px; object-fit: cover;"
              alt="<?= $value['nama_kategori'] ?>"
            >
            <div class="card-body text-center">
              <h6 class="card-title text-dark"><?= $value['nama_kategori'] ?></h6>
            </div>
          </div>
        </a>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<style>
  .kategori-card {
    transition: transform 0.3s, box-shadow 0.3s;
    border-radius: 12px;
  }

  .kategori-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
  }
</style>
