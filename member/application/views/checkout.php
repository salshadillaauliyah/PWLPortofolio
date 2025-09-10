<div class="container mt-5">
  <h3>Checkout</h3>

  <!-- Notifikasi Voucher -->
  <?php if (isset($voucher_berhasil)): ?>
    <div class="alert alert-success"><?php echo $voucher_berhasil ?></div>
  <?php elseif (isset($voucher_gagal)): ?>
    <div class="alert alert-danger"><?php echo $voucher_gagal ?></div>
  <?php endif ?>

  <!-- Tabel Keranjang -->
  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>Produk</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php $total = 0; ?>
      <?php foreach ($keranjang as $per_produk): ?>
        <?php 
          $subtotal = $per_produk['jumlah'] * $per_produk['harga_produk'];
          $total += $subtotal;
        ?>
        <tr>
          <td>
            <img src="<?php echo $this->config->item("url_produk") . $per_produk["foto_produk"] ?>" width="70"><br>
            <?php echo $per_produk['nama_produk'] ?>
          </td>
          <td>Rp <?php echo number_format($per_produk['harga_produk']) ?></td>
          <td><?php echo $per_produk['jumlah'] ?></td>
          <td>Rp <?php echo number_format($subtotal) ?></td>
        </tr>
      <?php endforeach ?>
    </tbody>
    <tfoot>
      <tr>
        <th colspan="3">Total</th>
        <th>Rp <?php echo number_format($total) ?></th>
      </tr>
      <?php if (!empty($potongan)): ?>
        <tr>
          <th colspan="3">Potongan Voucher</th>
          <th>-Rp <?php echo number_format($potongan) ?></th>
        </tr>
        <tr>
          <th colspan="3">Total Setelah Diskon</th>
          <th>Rp <?php echo number_format($total_setelah_diskon) ?></th>
        </tr>
      <?php endif ?>
    </tfoot>
  </table>

  <!-- Informasi Pengiriman -->
  <div class="row">
    <div class="col-md-4 mb-3">
      <h5 class="text-primary">Dikirim oleh</h5>
      <p>
        <strong><?php echo $member_jual["nama_member"] ?></strong><br>
        <?php echo $member_jual["nama_distrik_member"] ?><br>
        <?php echo $member_jual["alamat_member"] ?>
      </p>
    </div>

    <div class="col-md-4 mb-3">
      <h5 class="text-success">Diterima oleh</h5>
      <p>
        <strong><?php echo $member_beli["nama_member"] ?></strong><br>
        <?php echo $member_beli["nama_distrik_member"] ?><br>
        <?php echo $member_beli["alamat_member"] ?><br>
        <small>WA: <?php echo $member_beli["wa_member"] ?></small>
      </p>
    </div>

    <!-- Form Checkout -->
    <div class="col-md-4">
      <h5 class="text-warning">Pengiriman & Voucher</h5>
      <form method="post">
        
        <!-- Pilih Ongkir -->
        <div class="mb-3">
          <label>Ongkos Kirim</label>
          <select class="form-control" name="ongkir" required>
            <option value="">Pilih Ongkir</option>
            <?php foreach ($biaya as $key => $value): ?>
              <option value="<?php echo $key ?>">
                <?php echo $value['name'] ?> - <?php echo $value['service'] ?> - 
                <?php echo $value['description'] ?> - Rp <?php echo number_format($value['cost']) ?> - Estimasi <?php echo $value['etd'] ?> hari
              </option>
            <?php endforeach ?>
          </select>
          <div class="text-danger"><?php echo form_error("ongkir") ?></div>
        </div>

        <!-- Pilih Voucher -->
        <div class="mb-3">
          <label>Gunakan Voucher</label>
          <select class="form-control" name="id_voucher">
            <option value="">Pilih Voucher</option>
            <?php foreach ($voucher_list as $v): ?>
              <option value="<?php echo $v['id_voucher'] ?>" 
                <?php if (isset($voucher_terpakai) && $voucher_terpakai['id_voucher'] == $v['id_voucher']) echo 'selected'; ?>>
                <?php echo $v['kode_voucher'] ?> - Diskon Rp <?php echo number_format($v['potongan']) ?>
              </option>
            <?php endforeach ?>
          </select>
          <small class="text-muted">* Kosongkan jika tidak menggunakan voucher</small>
        </div>

        <!-- Tombol Checkout -->
        <button type="submit" class="btn btn-dark w-100 mt-2">Checkout Sekarang</button>
      </form>
    </div>
  </div>
</div>
