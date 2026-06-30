<div class="container-fluid px-4">
  <div class="dashboard-content">
    <div class="page-header mt-4">
      <h1>Dashboard Hook & Brew</h1>
      <p>Selamat datang kembali! Berikut ringkasan data produk, kategori, dan user yang tersedia di sistem.</p>
    </div>

    <div class="row mb-4">

      <div class="col-12 col-sm-6 col-md-4 col-lg-4 mb-3">
        <div class="filter-card" data-status="all">
          <div class="filter-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <i class="fas fa-users"></i>
          </div>
          <div class="filter-info">
            <h3 id="totalUsers"><?= $jml_user; ?></h3>
            <p>Total Users</p>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-md-4 col-lg-4 mb-3">
        <div class="filter-card" data-status="pending">
          <div class="filter-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <i class="fas fa-box"></i>
          </div>
          <div class="filter-info">
            <h3 id="totalProduk"><?= $jml_produk; ?></h3>
            <p>Total Produk</p>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-md-4 col-lg-4 mb-3">
        <div class="filter-card" data-status="in-progress">
          <div class="filter-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <i class="fas fa-list"></i>
          </div>
          <div class="filter-info">
            <h3 id="totalKategori"><?= $jml_kategori ?></h3>
            <p>Total Kategori</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>