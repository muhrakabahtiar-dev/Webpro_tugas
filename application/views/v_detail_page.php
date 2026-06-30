<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detail Produk - <?= htmlspecialchars($produk->nama_produk) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
  <nav class="navbar navbar-light" style="background-color: #f8f9fa;">
    <div class="container">
      <a class="navbar-brand" href="<?= base_url() ?>">HOOK & BREW</a>
      <a class="btn btn-outline-secondary btn-sm" href="<?= base_url() ?>">Kembali</a>
    </div>
  </nav>

  <main class="container py-4">
    <div class="row">
      <div class="col-md-6">
        <img src="<?= base_url('assets/upload/' . $produk->foto) ?>" class="img-fluid" alt="<?= htmlspecialchars($produk->nama_produk) ?>">
      </div>
      <div class="col-md-6">
        <h1 class="h3 fw-bold"><?= htmlspecialchars($produk->nama_produk) ?></h1>
        <p class="text-muted">Kategori: <?= isset($produk->nama_kategori) ? htmlspecialchars($produk->nama_kategori) : '-' ?></p>
        <p class="h4 text-danger">Rp <?= number_format($produk->harga, 0, ',', '.') ?></p>
        <p><?= nl2br(htmlspecialchars($produk->deskripsi)) ?></p>
        <?php if (!empty($produk->maps)) : ?>
          <a class="btn btn-primary" href="<?= $produk->maps ?>" target="_blank">Lihat Lokasi</a>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <footer class="text-center py-4" style="background:#f8f9fa;">
    <small>© <?= date('Y') ?> HOOK & BREW</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>