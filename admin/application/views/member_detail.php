<div class="container mt-4">
  <div class="row">
    <!-- Detail Member -->
    <div class="col-md-4 mb-4">
      <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
          <h5 class="mb-0">Detail Member</h5>
        </div>
        <div class="card-body p-3">
          <table class="table table-bordered mb-0">
            <tr>
              <th>Email</th>
              <td><?php echo $member['email_member'] ?></td>
            </tr>
            <tr>
              <th>Nama</th>
              <td><?php echo $member['nama_member'] ?></td>
            </tr>
            <tr>
              <th>Alamat</th>
              <td><?php echo $member['alamat_member'] ?></td>
            </tr>
            <tr>
              <th>WhatsApp</th>
              <td><?php echo $member['wa_member'] ?></td>
            </tr>
            <tr>
              <th>Kode Distrik</th>
              <td><?php echo $member['kode_distrik_member'] ?></td>
            </tr>
            <tr>
              <th>Nama Distrik</th>
              <td><?php echo $member['nama_distrik_member'] ?></td>
            </tr>
          </table>
        </div>
      </div>
    </div>

    <div class="col-md-8">
      <!-- Transaksi Jual -->
      <div class="card shadow-sm mb-4">
        <div class="card-header bg-dark text-white">
          <h5 class="mb-0">Transaksi Jual</h5>
        </div>
        <div class="card-body p-3">
          <table class="table table-striped table-bordered">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Opsi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($jual as $key => $value): ?>
              <tr>
                <td><?php echo $key + 1 ?></td>
                <td><?php echo $value['tanggal_transaksi'] ?></td>
                <td><?php echo number_format($value['total_transaksi'], 0, ',', '.') ?></td>
                <td><?php echo $value['status_transaksi'] ?></td>
                <td>
                  <a href="<?php echo base_url("transaksi/detail/" . $value["id_transaksi"]) ?>" class="btn btn-sm btn-secondary">Detail</a>
                </td>
              </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
          <h5 class="mb-0">Transaksi Beli</h5>
        </div>
        <div class="card-body p-3">
          <table class="table table-striped table-bordered">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Total</th>
                <th>Status</th>
                <th>Opsi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($beli as $key => $value): ?>
              <tr>
                <td><?php echo $key + 1 ?></td>
                <td><?php echo $value['tanggal_transaksi'] ?></td>
                <td><?php echo number_format($value['total_transaksi'], 0, ',', '.') ?></td>
                <td><?php echo $value['status_transaksi'] ?></td>
                <td>
                  <a href="<?php echo base_url("transaksi/detail/" . $value["id_transaksi"]) ?>" class="btn btn-sm btn-secondary">Detail</a>
                </td>
              </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>
