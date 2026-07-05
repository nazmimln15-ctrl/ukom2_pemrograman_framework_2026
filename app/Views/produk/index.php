<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold m-0" style="letter-spacing: -1px;">Inventaris Barang</h2>
        <p class="text-secondary small m-0">Kelola informasi barang dan cetak laporan</p>
    </div>
    <a href="<?= base_url('produk/create'); ?>" class="btn btn-apple px-4 py-2">+ Simpan Barang</a>
</div>

<!-- berhasil -->
<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success border-0 rounded-3 small py-2 mb-4" role="alert">
        <?= session()->getFlashdata('success'); ?>
    </div>
<?php endif; ?>

<!-- Ekspor -->
<div class="card apple-card p-3 mb-4">
    <div class="d-flex flex-wrap gap-2 justify-content-md-start justify-content-center">
        <a href="<?= base_url('produk/preview-excel'); ?>" target="_blank" class="btn btn-light rounded-pill px-3 btn-sm text-success fw-medium">Export Excel</a>
        <a href="<?= base_url('produk/export-pdf'); ?>" target="_blank" class="btn btn-light rounded-pill px-3 btn-sm text-danger fw-medium">Export PDF</a>
        
        <button type="button" id="btn-print" class="btn btn-light rounded-pill px-3 btn-sm text-dark fw-medium">Print</button>
    </div>
</div>

<!-- Tabel -->
<div class="card apple-card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle border-0">
            <thead class="table-light opacity-75">
                <tr class="small text-uppercase tracking-wider text-secondary">
                    <th class="border-0 py-3" style="width: 80px;">Visual</th>
                    <th class="border-0 py-3">Nama Barang</th>
                    <th class="border-0 py-3">Nilai Satuan</th>
                    <th class="border-0 py-3">Unit Tersedia</th>
                    <th class="border-0 py-3 text-end">Manajemen</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($produk)) : ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-secondary small">Data inventaris kosong.</td>
                    </tr>
                <?php else : ?>
                    <?php foreach ($produk as $p) : ?>
                        <tr>
                            <td class="border-0 py-3">
                                <img src="<?= base_url('uploads/' . $p['foto']); ?>" class="img-fluid rounded-3" style="width: 55px; height: 55px; object-fit: cover;">
                            </td>
                            <td class="border-0 py-3 fw-medium"><?= esc($p['nama_produk']); ?></td>
                            <td class="border-0 py-3 text-secondary">Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
                            <td class="border-0 py-3">
                                <span class="badge bg-light text-dark rounded-pill px-3 py-2"><?= $p['stok']; ?> Unit</span>
                            </td>
                            <td class="border-0 py-3 text-end">
                                <a href="<?= base_url('produk/edit/' . $p['id']); ?>" class="btn btn-light btn-sm rounded-pill px-3 me-1">Ubah</a>
                                <a href="<?= base_url('produk/delete/' . $p['id']); ?>" class="btn btn-danger-subtle btn-sm text-danger rounded-pill px-3" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<script>
    document.getElementById('btn-print').addEventListener('click', function() {
        const iframe = document.createElement('iframe');
        iframe.style.position = 'fixed';
        iframe.style.right = '0';
        iframe.style.bottom = '0';
        iframe.style.width = '0';
        iframe.style.height = '0';
        iframe.style.border = '0';

        iframe.src = "<?= base_url('produk/cetak'); ?>";

        document.body.appendChild(iframe);

        iframe.contentWindow.addEventListener('afterprint', function() {
            document.body.removeChild(iframe);
        });

        iframe.contentWindow.addEventListener('load', function() {
            iframe.contentWindow.print();
        });
    });
</script>


<?= $this->endSection(); ?>