<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Voucher</title>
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
        table {
            background-color: rgba(255, 240, 245, 0.9);
            border-radius: 10px;
            overflow: hidden;
        }
        thead {
            background-color: #ffc4ec;
            color: #6a0d45;
        }
        .table td, .table th {
            vertical-align: middle;
        }
        .badge-aktif {
            background-color: #ff69b4;
            color: white;
            font-weight: bold;
        }
        .badge-nonaktif {
            background-color: #e0a9bd;
            color: white;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">🎀 Manajemen Voucher</h3>
        <a href="<?php echo base_url('voucher/tambah') ?>" class="btn btn-pink">➕ Tambah Voucher</a>
    </div>

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-bordered table-striped">
            <thead class="text-center">
                <tr>
                    <th>#</th>
                    <th>Kode Voucher</th>
                    <th>Potongan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($voucher)): ?>
                    <?php $no = 1; foreach ($voucher as $v): ?>
                        <tr>
                            <td class="text-center"><?php echo $no++ ?></td>
                            <td><?php echo $v['kode_voucher'] ?></td>
                            <td>Rp <?php echo number_format($v['potongan'], 0, ',', '.') ?></td>
                            <td class="text-center">
                                <?php if ($v['aktif'] == 1): ?>
                                    <span class="badge badge-aktif">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-nonaktif">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?php echo base_url('voucher/ubah/'.$v['id_voucher']) ?>" class="btn btn-sm btn-warning">✏️ Edit</a>
                                <a href="<?php echo base_url('voucher/hapus/'.$v['id_voucher']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus voucher ini?')">🗑️ Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada voucher yang tersedia.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
