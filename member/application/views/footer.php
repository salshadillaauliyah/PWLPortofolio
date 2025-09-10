<!-- Modal Login -->
<div class="modal fade" id="login" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="loginLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius: 15px; border: 2px solid #f8c5d4;">
      <div class="modal-header" style="background-color: #ffe6f0;">
        <h1 class="modal-title fs-5 text-pink" id="loginLabel" style="color: #d63384;">Login</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <form method="post" action="<?php echo base_url("welcome") ?>">
          <div class="mb-3">
            <label for="email_member" class="form-label" style="color: #d63384;">Username</label>
            <input type="text" id="email_member" name="email_member" class="form-control" style="border-color: #f8c5d4;" value="<?php echo set_value("email_member") ?>">
            <div class="text-danger small">
              <?php echo form_error("email_member") ?>
            </div>
          </div>

          <div class="mb-3">
            <label for="password_member" class="form-label" style="color: #d63384;">Password</label>
            <input type="password" id="password_member" name="password_member" class="form-control" style="border-color: #f8c5d4;" value="<?php echo set_value("password_member") ?>">
            <div class="text-danger small">
              <?php echo form_error("password_member") ?>
            </div>
          </div>

          <button type="submit" class="btn w-100" style="background-color: #d63384; color: white; border-radius: 25px;">Login</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Footer -->
<footer class="text-center py-3 mt-5" style="background-color: #ffe6f0; color: #d63384;">
  <div>&copy; 2024. Amikom</div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script>
  new DataTable("#tabelku");
</script>

<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>

<?php if ($this->session->flashdata('pesan_sukses')): ?>
<script>
  swal("Sukses!", "<?php echo $this->session->flashdata('pesan_sukses'); ?>", "success");
</script>
<?php endif ?>

<?php if ($this->session->flashdata('pesan_gagal')): ?>
<script>
  swal("Gagal!", "<?php echo $this->session->flashdata('pesan_gagal'); ?>", "error");
</script>
<?php endif ?>
