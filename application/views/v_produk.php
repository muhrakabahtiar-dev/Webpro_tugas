<div class="dashboard-content">
  <div class="page-header">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
      <div>
        <h1>Katalog HOOK & BREW</h1>
        <p>Daftar lengkap perlengkapan ngopi dan perangkat memancing yang terdaftar di dalam sistem.</p>
      </div>
      <div class="d-flex gap-2">
        <a href="<?= base_url('produk/tambah') ?>" class="btn btn-primary">
          <i class="fas fa-plus"></i> Tambah Produk
        </a>
      </div>
    </div>
  </div>
  <?php if ($this->session->flashdata('success')) : ?>
    <div class="alert alert-success">
      <?= $this->session->flashdata('success'); ?>
    </div>
  <?php endif; ?>
  <div class="table-card">
    <div class="table-header">
      <h3>Data Produk</h3>
    </div>
    <div style="padding:20px;">
      <table id="TableProduk">
        <thead>
          <tr>
            <th>No</th>
            <th>Foto</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Lokasi (Maps)</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; ?>
          <?php foreach ($produk as $p): ?>
            <tr>
              <td><strong><?= $no++; ?></strong></td>
              <td>
                <img src="<?= base_url('assets/upload/' . $p->foto) ?>"
                  width="80"
                  class="img-thumbnail">
              </td>
              <td><?= $p->nama_produk; ?></td>
              <td>
                <span class="badge bg-primary">
                  <?= $p->nama_kategori; ?>
                </span>
              </td>
              <td>Rp <?= number_format($p->harga, 0, ',', '.'); ?></td>
              <td><?= $p->stok; ?> Pcs</td>
              <td>
                <?php if (!empty($p->maps)) : ?>
                  <a href="<?= $p->maps; ?>" target="_blank" class="btn btn-sm btn-info">
                    <i class="bi bi-geo-alt"></i> Spot
                  </a>
                <?php else : ?>
                  <span class="text-muted">-</span>
                <?php endif; ?>
              </td>
              <td>
                <div class="action-buttons">
                  <a href="<?= base_url('produk/detail/' . $p->id_produk) ?>" class="action-icon-btn" title="View Details">
                    <i class="bi bi-eye"></i>
                  </a>
                  <a href="<?= base_url('produk/edit/' . $p->id_produk) ?>" class="action-icon-btn" title="Edit">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <a href="<?= base_url('produk/hapus/' . $p->id_produk) ?>" class="action-icon-btn" title="Delete" onclick="return confirm('Yakin hapus produk ini?')">
                    <i class="bi bi-trash"></i>
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    new DataTable('#TableProduk');
  });
</script>