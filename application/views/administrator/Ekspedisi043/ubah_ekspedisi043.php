<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Ubah Ekspedisi</h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Ubah Ekspedisi</li>
                    </ol>
                </div><
            </div>
        </div><
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Ubah Ekspedisi</h5>

                            <p class="card-text">
                                <form method="post">
                                    <div class="mb-3">
                                        <label for="nama_ekspedisi043" class="form-label">Nama Ekspedisi</label>
                                        <input type="text" class="form-control" name="nama_ekspedisi043" id="nama_ekspedisi043" maxlength="11" value="<?= set_value('nama_ekspedisi043', $ekspedisi['nama_ekspedisi043']) ?>">
                                        <small class="text-danger"><?= form_error('nama_ekspedisi043') ?></small>
                                    </div>
                                    <div class="mb-3">
                                        <label for="jenis_layanan043" class="form-label">Jenis Layanan</label>
                                        <input type="text" class="form-control" name="jenis_layanan043" id="jenis_layanan043" maxlength="30" value="<?= set_value('jenis_layanan043', $ekspedisi['jenis_layanan043']) ?>">
                                        <small class="text-danger"><?= form_error('jenis_layanan043') ?></small>
                                    </div>
                                    <div class="mb-3">
                                        <label for="tarif_per_kg043" class="form-label">Tarif per Kg (Rp)</label>
                                        <input type="number" class="form-control" name="tarif_per_kg043" id="tarif_per_kg043" min="0" value="<?= set_value('tarif_per_kg043', $ekspedisi['tarif_per_kg043']) ?>">
                                        <small class="text-danger"><?= form_error('tarif_per_kg043') ?></small>
                                    </div>
                                    <div class="mb-3">
                                        <label for="status043" class="form-label">Status</label>
                                        <select name="status043" id="status043" class="form-control">
                                            <option value="">-- Pilih Status --</option>
                                            <option value="Aktif" <?= set_select('status043', 'Aktif', $ekspedisi['status043'] === 'Aktif') ?>>Aktif</option>
                                            <option value="Nonaktif" <?= set_select('status043', 'Nonaktif', $ekspedisi['status043'] === 'Nonaktif') ?>>Nonaktif</option>
                                        </select>
                                        <small class="text-danger"><?= form_error('status043') ?></small>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Ubah</button>
                                    <a href="<?= base_url('admin/ekspedisi') ?>" class="btn btn-danger">Kembali</a>
                                </form>
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
