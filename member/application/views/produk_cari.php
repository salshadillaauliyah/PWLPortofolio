<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <form class="d-flex mb-3" method="GET" action="<?php echo base_url("produk/cari") ?>">
        <input class="form-control me-2" type="search" name="keyword" placeholder="Cari barang..." aria-label="Search" value="<?php if(isset($_GET['keyword'])) echo $_GET['keyword']; ?>">
        <button class="btn btn-primary" type="submit">Cari</button>
      </form>
    </div>
  </div>
</div>

<div class="container">
	<h5>Pencarian Produk</h5>
	<div class="row">
    <?php foreach ($produk as $key => $value): ?>
        <div class="col-md-4">
            <a href="<?php echo base_url("produk/detail/" . $value["id_produk"]) ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm">
                    <img src="<?php echo $this->config->item("url_produk") . $value['foto_produk'] ?>" >

                    <div class="card-body text-center">
                        <h6><?php echo $value['nama_produk'] ?></h6>
                        <p class="lead">Rp <?php echo number_format($value['harga_produk']) ?></p>
                    </div>
                </div>
            	</a>

			</div>
		<?php endforeach  ?>
	</div>
</div>