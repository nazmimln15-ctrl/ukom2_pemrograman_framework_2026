<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<div class="row mb-5 text-center text-md-start align-items-center">
    <div class="col-md-8">
        <p class="text-uppercase text-secondary fw-semibold small mb-1" style="letter-spacing: 1px;">PENYIMPANAN BARANG</p>
        <h1 class="fw-bold tracking-tight display-5" style="letter-spacing: -1px;">Selamat Datang, <?= esc($username); ?>.</h1>
    </div>
</div>

<!-- card -->
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card apple-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-secondary fw-medium small">Total Aset Anda</span>
                <span class="badge bg-light text-dark rounded-pill px-2">Rupiah</span>
            </div>
            <h2 class="fw-bold text-dark m-0" style="letter-spacing: -1px;">
                Rp <?= number_format($total_aset, 0, ',', '.'); ?>
            </h2>
            <p class="text-success small mb-0 mt-2">Nilai total barang di gudang</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card apple-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-secondary fw-medium small">Jumlah Barang Fisik</span>
                <span class="badge bg-light text-dark rounded-pill px-2">Unit</span>
            </div>
            <h2 class="fw-bold text-dark m-0" style="letter-spacing: -1px;">
                <?= number_format($total_stok, 0, ',', '.'); ?> <span class="fs-5 text-secondary fw-light">Pcs</span>
            </h2>
            <p class="text-muted small mb-0 mt-2">Akumulasi kuantitas barang</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card apple-card p-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-secondary fw-medium small">Jumlah Jenis Barang</span>
                <span class="badge bg-light text-dark rounded-pill px-2">Item</span>
            </div>
            <h2 class="fw-bold text-dark m-0" style="letter-spacing: -1px;">
                <?= $total_jenis; ?> <span class="fs-5 text-secondary fw-light">Item</span>
            </h2>
            <p class="text-muted small mb-0 mt-2">Jenis barang terdaftar unik</p>
        </div>
    </div>
</div>

<!-- tampil barang -->
<div class="row">
    <div class="col-12">
        <div class="card apple-card p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold m-0" style="letter-spacing: -0.5px;">Entri Barang Terbaru</h4>
                <a href="<?= base_url('produk'); ?>" class="text-decoration-none small" style="color: #0071e3;">Kelola Semua →</a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle border-0">
                    <thead class="table-light opacity-75">
                        <tr class="small text-uppercase tracking-wider text-secondary">
                            <th class="border-0 py-3" style="width: 80px;">Visual</th>
                            <th class="border-0 py-3">Nama Barang</th>
                            <th class="border-0 py-3">Nilai Satuan</th>
                            <th class="border-0 py-3">Unit Tersedia</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($produk_terbaru)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-secondary py-4 small">Belum ada data barang tersedia.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($produk_terbaru as $p): ?>
                                <tr>
                                    <td class="border-0 py-3">
                                        <img src="<?= base_url('uploads/' . $p['foto']); ?>"
                                            class="img-fluid rounded-3"
                                            style="width: 50px; height: 50px; object-fit: cover;"
                                            alt="Foto Produk">
                                    </td>
                                    <td class="border-0 py-3 fw-medium"><?= esc($p['nama_produk']); ?></td>
                                    <td class="border-0 py-3 text-secondary">Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
                                    <td class="border-0 py-3">
                                        <span class="badge bg-dark-subtle text-dark rounded-pill px-3 py-2"><?= $p['stok']; ?> Pcs</span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>