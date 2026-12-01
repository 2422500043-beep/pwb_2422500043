<div class="content-wrapper">

  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Ekspedisi</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Ekspedisi</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <div class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Ekspedisi</h5>
              <div class="card-text">
                <a href="<?= base_url('admin/ekspedisi043/tambah') ?>" class="btn btn-labeled btn-primary">
                  <span class="btn-label">
                    <i class="fa fa-plus"></i>
                  </span>
                  Ekspedisi
                </a>

                <div class="card-body">
                  <?php if ($this->session->flashdata('message')) : ?>
                    <?= $this->session->flashdata('message') ?>
                  <?php endif ?>

                  <table class="table table-bordered table-hover">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>Nama Ekspedisi</th>
                        <th>Jenis Layanan</th>
                        <th>Tarif per Kg</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php $no = 1;
                      foreach ($list_ekspedisi as $ekspedisi) : ?>
                        <tr>
                          <td><?= $no ?></td>
                          <td><?= $ekspedisi['nama_ekspedisi043'] ?></td>
                          <td><?= $ekspedisi['jenis_layanan043'] ?></td>
                          <td>Rp <?= number_format((float) $ekspedisi['tarif_per_kg043'], 0, ',', '.') ?></td>
                          <td><?= $ekspedisi['status043'] ?></td>
                          <td>
                            <a href="<?= base_url('admin/ekspedisi043/ubah/' . $ekspedisi['id_ekspedisi043']) ?>">
                              <span class="badge bg-success">Ubah</span>
                            </a>
                            <a href="<?= base_url('admin/ekspedisi043/hapus/' . $ekspedisi['id_ekspedisi043']) ?>"
                               onclick="return confirm('Yakin ingin menghapus ekspedisi ini?')">
                              <span class="badge bg-danger">Hapus</span>
                            </a>
                          </td>
                        </tr>
                      <?php $no++;
                      endforeach ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>