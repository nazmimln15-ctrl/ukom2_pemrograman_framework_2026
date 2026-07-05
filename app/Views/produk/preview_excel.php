<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $title; ?></title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <style>
        body { font-family: system-ui, sans-serif; background: #ffffff; color: #1d1d1f; }
        .excel-table th { background-color: #f5f5f7 !important; color: #8e8e93; font-weight: 500; font-size: 11px; text-align: center; border: 1px solid #d2d2d7; }
        .excel-table td { border: 1px solid #e5e5ea; font-size: 13px; padding: 6px 10px; }
        .row-number { background-color: #f5f5f7; font-weight: bold; text-align: center; color: #8e8e93; width: 40px; border-right: 1px solid #d2d2d7 !important; }
    </style>
</head>
<body class="p-4">


    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center border-bottom pb-3 mb-4 gap-3">
        <div>
            <h4 class="fw-bold m-0" style="letter-spacing: -0.5px;">Pratinjau Dokumen Excel</h4>
        </div>
        <div>
            <a href="<?= base_url('produk/export-excel'); ?>" class="btn btn-primary rounded-pill px-4 fw-medium shadow-sm">Unduh Berkas Excel (.xlsx)</a>
        </div>
    </div>
<!-- tabel -->
    <div class="table-responsive rounded-3 border">
        <table class="table table-sm table-hover m-0 excel-table">
            <thead>
                <tr>
                    <th></th>
                    <th>A (Nama Barang)</th>
                    <th>B (Nilai Satuan)</th>
                    <th>C (Unit Tersedia)</th>
                    <th>D (Total Nilai Aset)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($produk)) : ?>
                    <tr>
                        <td class="row-number">1</td>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada data barang untuk diekspor.</td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($produk as $key => $p) : ?>
                        <tr>
                            <td class="row-number"><?= $key + 1; ?></td>
                            <td class="fw-medium"><?= esc($p['nama_produk']); ?></td>
                            <td class="text-secondary">Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
                            <td><?= $p['stok']; ?> Unit</td>
                            <td class="fw-medium">Rp <?= number_format($p['harga'] * $p['stok'], 0, ',', '.'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>
