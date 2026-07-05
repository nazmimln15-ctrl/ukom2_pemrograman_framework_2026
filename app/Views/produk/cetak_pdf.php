<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Inventaris PDF</title>
    <style>
        body { font-family: sans-serif; color: #1d1d1f; font-size: 12px; }
        .header { text-align: center; margin-bottom: 30px; }
        .header h2 { margin: 0; font-size: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #d2d2d7; padding: 10px; text-align: left; }
        th { background-color: #f5f5f7; font-weight: bold; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>iSTORE INVENTORY REPORT</h2>
        <p>Dokumen Laporan Fisik Stok Barang Masuk</p>
    </div>
    <table>
        <thead>
            <tr>
                <th style="width: 5px;">No</th>
                <th>Nama Barang</th>
                <th>Harga Satuan</th>
                <th>Stok</th>
                <th>Total Aset</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produk as $key => $p) : ?>
                <tr>
                    <td><?= $key + 1; ?></td>
                    <td><?= esc($p['nama_produk']); ?></td>
                    <td>Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
                    <td><?= $p['stok']; ?> Pcs</td>
                    <td>Rp <?= number_format($p['harga'] * $p['stok'], 0, ',', '.'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
