<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.card:hover {
    transform: scale(1.03);
    box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    transition: 0.3s ease;
}
.card-img-top {
    aspect-ratio: 1/1;
    object-fit: cover;
    border-radius: .5rem .5rem 0 0;
}
</style>

<div class="container py-5">
    <h4 class="fw-bold mb-4">📦 Produk</h4>

    <?php if (empty($produk)): ?>
        <div class="alert alert-info">
            Belum ada produk yang ditambahkan.
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php foreach ($produk as $value): ?>
            <div class="col-6 col-md-4 col-lg-3">
                <a href="<?= base_url("produk/detail/" . $value["id_produk"]) ?>" class="text-decoration-none text-dark">
                    <div class="card h-100 shadow-sm border-0">
                        <img src="<?= $this->config->item("url_produk") . $value['foto_produk'] ?>" class="card-img-top">
                        <div class="card-body text-center">
                            <h6 class="fw-semibold mb-1"><?= $value['nama_produk'] ?></h6>
                            <p class="text-primary fw-bold mb-0">Rp <?= number_format($value['harga_produk'], 0, ',', '.') ?></p>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach ?>
    </div>
</div>
