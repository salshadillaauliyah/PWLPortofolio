<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Marketplace</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
      body {
        background-image: url('https://i.pinimg.com/originals/df/96/f9/df96f99cb6e6d7fffc76be6b5d845c2a.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        font-family: 'Comic Sans MS', cursive, sans-serif;
      }

      .login-card {
        background-color: rgba(255, 240, 245, 0.85); /* pastel pink */
        border-radius: 20px;
        border: 2px solid #f8c8dc;
      }

      label {
        font-weight: bold;
        color: #d63384;
      }

      .btn-pink {
        background-color: #ff69b4;
        color: white;
        font-weight: bold;
      }

      .btn-pink:hover {
        background-color: #ff85c1;
      }

      .form-control {
        border-radius: 10px;
        border: 1px solid #ffa6c9;
      }

      .text-danger {
        font-style: italic;
      }

      h2.title {
        text-align: center;
        color: #c71585;
        font-weight: bold;
        margin-bottom: 20px;
      }
    </style>
  </head>
  <body> 

    <div class="container mt-5">
      <div class="row justify-content-center">
        <div class="col-md-5 mt-5 shadow p-4 login-card">
          <h2 class="title">Admin Login</h2>
          <form method="post">
            <div class="mb-3">
              <label>Username</label>
              <input type="text" name="username" class="form-control" value="<?php echo set_value('username'); ?>">
              <div class="text-danger small">
                <?php echo form_error('username'); ?>
              </div>
            </div>
            <div class="mb-3">
              <label>Password</label>
              <input type="password" name="password" class="form-control" value="<?php echo set_value('password'); ?>">
              <div class="text-danger small">
                <?php echo form_error('password'); ?>
              </div>
            </div>
            <button class="btn btn-pink w-100">Login</button>
          </form>
        </div>
      </div>
    </div>

    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <?php if ($this->session->flashdata('pesan_sukses')): ?>
      <script>
        swal("Sukses!", "<?php echo $this->session->flashdata('pesan_sukses'); ?>", "success");
      </script>
    <?php endif; ?>

    <?php if ($this->session->flashdata('pesan_gagal')): ?>
      <script>
        swal("Gagal!", "<?php echo $this->session->flashdata('pesan_gagal'); ?>", "error");
      </script>
    <?php endif; ?>
  </body>
</html>
