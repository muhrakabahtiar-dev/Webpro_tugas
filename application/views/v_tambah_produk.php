<div class="dashboard-content">
  <div class="page-header">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
      <div>
        <h1>Tambah Produk</h1>
      </div>
      <div class="d-flex gap-2">
        <a href="<?= base_url('produk') ?>" class="btn btn-outline-primary">
          <i class="fas fa-arrow-left"></i> Kembali
        </a>
      </div>
    </div>
  </div>
  <form action="<?= base_url('produk/simpan') ?>" method="post"
    enctype="multipart/form-data">
    <div class="row">
      <div class="col-12 col-xl-8">
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="mb-0">
              <i class="fas fa-box me-2"></i>
              Informasi Produk
            </h5>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label class="form-label">Nama Produk *</label>
              <input type="text"
                name="nama_produk"
                class="form-control"
                placeholder="Contoh: REEL_SYS: MK-V atau VOLT_BLEND: X1"
                required>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Kategori *</label>
                <select name="id_kategori" class="form-select"
                  required>
                  <option value="">Pilih Kategori</option>
                  <?php foreach ($kategori as $k): ?>
                    <option value="<?= $k->id_kategori ?>">
                      <?= $k->nama_kategori ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Harga *</label>
                <input type="number"
                  name="harga"
                  class="form-control"
                  placeholder="Masukkan nominal harga barang"
                  required>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Stok *</label>
              <input type="number"
                name="stok"
                class="form-control"
                placeholder="Masukkan kuantitas stok gudang"
                required>
            </div>
            <div class="mb-3">
              <label class="form-label">Lokasi (Maps)</label>
              <input type="text"
                name="maps"
                class="form-control"
                placeholder="Masukkan link Google Maps rekomendasi tempat pemakaian alat (Opsional)">
            </div>
            
            <div class="mb-3">
              <label class="form-label">Deskripsi *</label>
              <textarea name="deskripsi"
                class="form-control"
                rows="5"
                placeholder="Masukkan spesifikasi produk, durabilitas, beserta info rekomendasi tempat petualangannya di sini."
                required></textarea>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12 col-xl-4">
        <div class="card mb-4">
          <div class="card-header">
            <h5>
              <i class="fas fa-image"></i>
              Foto Produk
            </h5>
          </div>
          <div class="card-body">
            <input type="file"
              name="foto"
              class="form-control"
              accept="image/*"
              required>
          </div>
        </div>
        <div class="card">
          <div class="card-body">
            <button type="submit"
              class="btn btn-primary w-100 mb-2">
              <i class="fas fa-save me-2"></i>
              Simpan Produk
            </button>
            <a href="<?= base_url('produk') ?>"
              class="btn btn-outline-secondary w-100">
              Batal
            </a>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>