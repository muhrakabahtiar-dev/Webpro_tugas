<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <a class="logo" href="<?= base_url('dashboard') ?>">
      <span class="logo-text">Hook & Brew</span>
    </a>
    <button class="menu-toggle" id="menuToggle">
      <i class="bi bi-list"></i>
    </button>
  </div>
  <ul class="nav-menu">

    <li class="nav-item">
      <a href="<?= base_url('dashboard') ?>" class="nav-link <?= ($this->uri->segment(1) == 'dashboard' || $this->uri->segment(1) == '') ? 'active' : '' ?>">
        <i class="bi bi-grid-fill"></i>
        <span>Dashboard</span>
      </a>
    </li>

    <li class="nav-item">
      <a href="<?= base_url('kategori') ?>" class="nav-link <?= ($this->uri->segment(1) == 'kategori') ? 'active' : '' ?>">
        <i class="bi bi-tags"></i>
        <span>Kategori</span>
      </a>
    </li>

    <li class="nav-item">
      <a href="<?= base_url('produk') ?>" class="nav-link <?= ($this->uri->segment(1) == 'produk') ? 'active' : '' ?>">
        <i class="bi bi-box-seam"></i>
        <span>Produk</span>
      </a>
    </li>

    <li class="nav-item">
      <a href="<?= base_url('login/ubah_pass') ?>" class="nav-link <?= ($this->uri->segment(2) == 'ubah_pass') ? 'active' : '' ?>">
        <i class="bi bi-person-gear"></i>
        <span>Profile Settings</span>
      </a>
    </li>

  </ul>
</aside>