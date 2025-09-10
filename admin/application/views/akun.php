<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ubah Akun</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background-color: #fff0f5;
      font-family: 'Poppins', sans-serif;
    }

    h5 {
      font-family: 'Dancing Script', cursive;
      color: #d63384;
      font-size: 30px;
      margin-bottom: 25px;
    }

    .form-container {
      border: 2px solid #ffc0cb;
      border-radius: 15px;
      background-color: #ffe4ec;
      padding: 30px;
      box-shadow: 0 4px 8px rgba(255, 192, 203, 0.3);
    }

    label {
      font-weight: 600;
      color: #d63384;
    }

    .form-control {
      border-radius: 10px;
      border: 1px solid #f5b3ce;
    }

    .btn-pink {
      background-color: #ff69b4;
      color: white;
      font-weight: bold;
      border-radius: 12px;
      padding: 8px 20px;
    }

    .btn-pink:hover {
      background-color: #ff85c1;
    }

    .text-muted {
      font-size: 0.85rem;
    }

    .text-danger {
      font-size: 0.85rem;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <h5>✨ Ubah Akun ✨</h5>
  <div class="row">
    <div class="col-md-6 col-lg-5">
      <div class="form-container">
        <form method="post">
          <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" 
              value="<?php echo set_value('username', $this->session->userdata('username')) ?>">
            <span class="small text-danger">
              <?php echo form_error('username') ?>
            </span>
          </div>

          <div class="mb-3">
            <label>Password</label>
            <input type="text" name="password" class="form-control">
            <p class="text-muted">Kosongkan jika password tidak diubah</p>
          </div>

          <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" 
              value="<?php echo set_value('nama', $this->session->userdata('nama')) ?>">
            <span class="small text-danger">
              <?php echo form_error('nama') ?>
            </span>
          </div>

          <button class="btn btn-pink">💾 Ubah Akun</button>
        </form>
      </div>
    </div>
  </div>
</div>

</body>
</html>
