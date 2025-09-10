<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Voucher</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@600&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #fff0f5;
            font-family: 'Poppins', sans-serif;
        }
        h3 {
            color: #d63384;
            font-family: 'Dancing Script', cursive;
            font-size: 32px;
        }
        .card {
            border: 2px solid #ffc4ec;
            border-radius: 15px;
            background-color: rgba(255, 240, 245, 0.85);
        }
        label {
            color: #c71585;
        }
        .form-control {
            border-radius: 10px;
            border: 1px solid #ffa6c9;
        }
        .btn-pink {
            background-color: #ff69b4;
            color: white;
            font-weight: bold;
            border-radius: 10px;
        }
        .btn-pink:hover {
            background-color: #ff85c1;
        }
        .btn-secondary {
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">✏️ Edit Voucher</h3>
        <a href="<?php echo base_url('voucher') ?>" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" action="<?php echo base_url('voucher/ubah/'.$voucher['id_voucher']) ?>">
                <div class="form-group mb-3">
                    <label><strong>Kode Voucher</strong></label>
                    <input type="text" name="kode_voucher" class="form-control" value="<?php echo $voucher['kode_voucher'] ?>" required>
                </div>
                <div class="form-group mb-3">
                    <label><strong>Potongan (Rp)</strong></label>
                    <input type="number" name="potongan" class="form-control" value="<?php echo $voucher['potongan'] ?>" required>
                </div>
                <div class="form-group mb-3">
                    <label><strong>Status</strong></label>
                    <select name="aktif" class="form-control">
                        <option value="1" <?php if($voucher['aktif'] == 1) echo 'selected'; ?>>Aktif</option>
                        <option value="0" <?php if($voucher['aktif'] == 0) echo 'selected'; ?>>Nonaktif</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-pink w-100">💾 Update</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
