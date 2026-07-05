<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="mb-4">
            <a href="<?= base_url('produk'); ?>" class="text-decoration-none small text-secondary">← Batalkan Perubahan</a>
            <h2 class="fw-bold mt-2" style="letter-spacing: -1px;">Modifikasi Informasi Barang</h2>
        </div>
<!--  -->
        <?php if (session()->getFlashdata('errors')) : ?>
            <div class="alert alert-danger border-0 rounded-3 small py-2" role="alert">
                <ul class="mb-0 px-3">
                    <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                        <li><?= esc($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card apple-card p-4">
            <form action="<?= base_url('produk/update/' . $produk['id']); ?>" method="POST" enctype="multipart/form-data">
                <?= csrf_field(); ?>
                <div class="mb-3">
                    <label class="form-label small fw-medium text-secondary">Nama Item</label>
                    <input type="text" name="nama_produk" class="form-control rounded-3 p-2.5" value="<?= old('nama_produk', $produk['nama_produk']); ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-medium text-secondary">Nilai Satuan (Rp)</label>
                        <input type="number" name="harga" class="form-control rounded-3 p-2.5" value="<?= old('harga', $produk['harga']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-medium text-secondary">Unit Tersedia</label>
                        <input type="number" name="stok" class="form-control rounded-3 p-2.5" value="<?= old('stok', $produk['stok']); ?>" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-medium text-secondary">Perbarui Foto (Kosongkan jika tidak diubah)</label>
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <img src="<?= base_url('uploads/' . $produk['foto']); ?>" class="rounded-3 border" style="width: 60px; height: 60px; object-fit: cover;">
                        <span class="text-muted small">File saat ini: <?= esc($produk['foto']); ?></span>
                    </div>
                    <input type="file" name="foto" class="form-control rounded-3 p-2.5" accept="image/*">
                </div>
                <button type="submit" class="btn btn-apple w-100 py-2.5">Simpan Perubahan Informasi</button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
