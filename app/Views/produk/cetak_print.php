<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Print List Produk - iStore</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
    <style>
        body { font-family: system-ui, sans-serif; background: #fff; color: #1d1d1f; }
        .table th { background-color: #f5f5f7 !important; color: #1d1d1f !important; }
        @media print {
            .no-print { display: none; }
            body { padding: 0 !important; }
        }
    </style>
</head>
<body class="p-5">
    
    <div class="d-flex justify-content-between align-items-end mb-5 border-bottom pb-4">
        <div>
            <h1 class="fw-bold m-0" style="letter-spacing: -1px;">iStore App</h1>
            <p class="text-secondary m-0">Laporan Fisik Daftar Inventaris Barang</p>
            <p class="small text-muted m-0 mt-2">Dikelola oleh: <strong><?= esc(session()->get('nama_lengkap')); ?></strong></p>
        </div>
        <div class="text-end">
            <button onclick="window.print()" class="btn btn-outline-dark btn-sm rounded-pill px-3 no-print mb-2">🖨️ Print Ulang</button>
            <p class="small text-muted m-0">Tanggal Cetak: <?= date('d/m/Y'); ?></p>
        </div>
    </div>
<!-- tabel -->
    <table class="table table-bordered align-middle">
        <thead>
            <tr class="text-uppercase small tracking-wider">
                <th style="width: 50px;">No</th>
                <th>Nama Produk / Barang</th>
                <th>Harga Satuan</th>
                <th style="width: 150px;">Stok Gudang</th>
                <th>Total Nilai Barang</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $grandTotalAset = 0;
            foreach ($produk as $key => $p) : 
                $totalAsetBarang = $p['harga'] * $p['stok'];
                $grandTotalAset += $totalAsetBarang;
            ?>
                <tr>
                    <td><?= $key + 1; ?></td>
                    <td class="fw-medium"><?= esc($p['nama_produk']); ?></td>
                    <td>Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
                    <td><?= $p['stok']; ?> Unit</td>
                    <td>Rp <?= number_format($totalAsetBarang, 0, ',', '.'); ?></td>
                </tr>
            <?php endforeach; ?>
            
            <tr class="table-light fw-bold">
                <td colspan="4" class="text-end py-3">Total Akumulasi Aset:</td>
                <td class="py-3 text-primary">Rp <?= number_format($grandTotalAset, 0, ',', '.'); ?></td>
            </tr>
        </tbody>
    </table>


</body>
</html>
