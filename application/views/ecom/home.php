<!-- Isi Konten -->
<style>
    .diskon {
        position: absolute;
        top: 8px;
        right: 16px;
    }
</style>
<div class="container mb-3">
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
        <?php if (empty($list_produk)) : ?>
            <div class="col-12 text-center text-muted">Belum ada produk.</div>
        <?php endif ?>
        <?php foreach ($list_produk as $produk) : ?>
            <?php
            // ambil gambar pertama produk; jika tidak ada pakai gambar default template
            $gambar = $gambar_model->get_by_produk_id($produk['id_produk']);
            $src = !empty($gambar)
                ? base_url('uploads/produk/' . $gambar[0]['nama_gambar'])
                : base_url('assets/running-shoe-371625_640.jpg');
            ?>
            <div class="col">
                <div class="card shadow-sm">
                    <a href="#">
                        <img src="<?= $src ?>" class="d-block w-100" alt="<?= htmlspecialchars($produk['pd_nama']) ?>">
                    </a>
                    <div class="diskon">
                        <span class="badge bg-primary">Lebaran.20%</span>
                    </div>
                    <div class="card-body">
                        <a href="#">
                            <h5 class="card-title"><?= htmlspecialchars($produk['pd_nama']) ?></h5>
                        </a>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="harga d-flex" style="color:dark">
                                <small>Rp</small>
                                <h4><?= number_format($produk['harga'], 0, ',', '.') ?></h4>
                            </div>
                            <small>
                                <p>Stok <?= $produk['stok'] ?></p>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</div>
<div class="container mt-4 text-center">
    <button type="button" class="btn btn-outline-primary">Lihat Semua Produk</button>
</div>
