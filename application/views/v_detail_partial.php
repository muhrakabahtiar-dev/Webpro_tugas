<div class="container p-3">
  <div class="row">
    <div class="col-md-5">
      <img src="<?= base_url('assets/upload/' . $produk->foto) ?>" class="img-fluid" alt="<?= htmlspecialchars($produk->nama_produk) ?>">
    </div>
    <div class="col-md-7">
      <h4><?= htmlspecialchars($produk->nama_produk) ?></h4>
      <p class="text-muted">Kategori: <?= isset($produk->nama_kategori) ? htmlspecialchars($produk->nama_kategori) : '-' ?></p>
      <p class="h5 text-danger">Rp <?= number_format($produk->harga, 0, ',', '.') ?></p>
      <p><?= nl2br(htmlspecialchars($produk->deskripsi)) ?></p>
      <?php if (!empty($produk->maps)) : ?>
        <a href="<?= $produk->maps ?>" target="_blank" class="btn btn-sm btn-primary">Lihat Lokasi</a>
      <?php endif; ?>
    </div>
  </div>
</div>