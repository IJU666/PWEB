<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary"><i class="bi bi-box-seam"></i> Data Barang</h2>
        <div>
            <a href="<?= site_url('pelanggan') ?>" class="btn btn-outline-secondary me-2">
                <i class="bi bi-people"></i> Pelanggan
            </a>
            <a href="<?= site_url('barang/create') ?>" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Barang
            </a>
        </div>
    </div>

    <!-- Tabel -->
    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga Satuan</th>
                        <th>Stok</th>
                        <th>Foto</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($barang)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data barang.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($barang as $b): ?>
                    <tr>
                        <td class="fw-semibold"><?= $b->kode_brg ?></td>
                        <td><?= $b->nama_brg ?></td>
                        <td><span class="badge bg-info text-dark"><?= $b->kategori ?></span></td>
                        <td>Rp <?= number_format($b->harga_satuan, 0, ',', '.') ?></td>
                        <td class="text-center">
                            <span class="badge <?= $b->stok > 0 ? 'bg-success' : 'bg-danger' ?>">
                                <?= $b->stok ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <?php if($b->foto): ?>
                                <img src="<?= base_url('uploads/'.$b->foto) ?>" width="60" height="60"
                                     class="rounded object-fit-cover border">
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <a href="<?= site_url('barang/edit/'.$b->kode_brg) ?>"
                               class="btn btn-sm btn-warning me-1">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                            <a href="<?= site_url('barang/delete/'.$b->kode_brg) ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Yakin hapus barang ini?')">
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
