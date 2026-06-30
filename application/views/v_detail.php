<div class="dashboard-content">
  <div class="page-header">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
      <div>
        <h1>Detail Produk / Spot</h1>
        <p>Informasi lengkap data sistem Hook & Brew.</p>
      </div>
      <div class="d-flex gap-2">
        <a href="<?= base_url('produk') ?>" class="btn btn-outline-primary">
          <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <a href="<?= base_url('produk/edit/' . $produk->id_produk) ?>" class="btn btn-warning">
          <i class="fas fa-edit"></i> Edit
        </a>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-xl-8">
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0">
            <i class="fas fa-boxes me-2"></i>
            Informasi Detail
          </h5>
        </div>
        <div class="card-body">
          <table class="table-custom" style="color:aliceblue; padding:20px;">
            <tr>
              <th width="220">Nama Produk / Spot</th>
              <td><?= $produk->nama_produk ?></td>
            </tr>
            <tr>
              <th>Kategori</th>
              <td>
                <span class="badge bg-primary">
                  <?= $produk->nama_kategori ?>
                </span>
              </td>
            </tr>
            <tr>
              <th>Harga</th>
              <td>
                <?php if ($produk->harga == 0) : ?>
                  <span class="badge bg-success">Gratis / Nature Spot</span>
                <?php else : ?>
                  Rp <?= number_format($produk->harga, 0, ',', '.') ?>
                <?php endif; ?>
              </td>
            </tr>

            <?php if (!empty($produk->stok) || empty($produk->maps)) : ?>
              <tr>
                <th>Stok Barang</th>
                <td><?= $produk->stok ?> Pcs</td>
              </tr>
            <?php endif; ?>

            <tr>
              <th>Deskripsi Spec / Info</th>
              <td><?= nl2br($produk->deskripsi) ?></td>
            </tr>

            <?php if (!empty($produk->maps)) : ?>
              <tr>
                <th>Google Maps</th>
                <td>
                  <a href="<?= $produk->maps ?>"
                    target="_blank"
                    class="btn btn-primary btn-sm">
                    <i class="bi bi-geo-alt"></i>
                    Buka Maps
                  </a>
                </td>
              </tr>
            <?php endif; ?>
          </table>
        </div>
      </div>
    </div>
    <div class="col-xl-4">
      <div class="card">
        <div class="card-header">
          <h5>
            <i class="fas fa-image"></i>
            Foto Produk / Spot
          </h5>
        </div>
        <div class="card-body text-center">
          <img src="<?= base_url('assets/upload/' . $produk->foto) ?>"
            class="img-fluid rounded shadow-sm"
            alt="<?= $produk->nama_produk ?>">
        </div>
      </div>
    </div>
  </div>
</div>