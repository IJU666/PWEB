<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-success"><i class="bi bi-people-fill"></i> Data Pelanggan</h2>
        <div>
            <a href="<?= site_url('barang') ?>" class="btn btn-outline-secondary me-2">
                <i class="bi bi-box-seam"></i> Barang
            </a>
            <a href="<?= site_url('pelanggan/create') ?>" class="btn btn-success">
                <i class="bi bi-person-plus"></i> Tambah Pelanggan
            </a>
        </div>
    </div>

    <!-- Tabel -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-success text-center">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Pelanggan</th>
                        <th>Alamat</th>
                        <th>No. HP</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($pelanggan)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada data pelanggan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($pelanggan as $p): ?>
                    <tr>
                        <td class="fw-semibold"><?= $p->kode_pelanggan ?></td>
                        <td><?= $p->nama_pelanggan ?></td>
                        <td><?= $p->alamat ?></td>
                        <td>
                            <a href="tel:<?= $p->no_hp ?>" class="text-decoration-none">
                                <i class="bi bi-telephone"></i> <?= $p->no_hp ?>
                            </a>
                        </td>
                        <td><?= $p->keterangan ?: '<span class="text-muted">-</span>' ?></td>
                        <td class="text-center">
                            <a href="<?= site_url('pelanggan/edit/'.$p->kode_pelanggan) ?>"
                               class="btn btn-sm btn-warning me-1">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <a href="<?= site_url('pelanggan/delete/'.$p->kode_pelanggan) ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Yakin hapus pelanggan ini?')">
                                <i class="bi bi-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
