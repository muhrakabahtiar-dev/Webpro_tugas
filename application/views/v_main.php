<main class="main-content">
  <div class="top-bar">
    <button class="menu-toggle-mobile" id="MenuToggleMobile">
      <i class="bi bi-list"></i>
    </button>

    <div class="top-bar-actions ms-auto">
      <div class="dropdown profile-dropdown">
        <div class="dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false" role="button">
          <div class="user-profile">
            <div class="user-avatar">AD</div>
            <div class="user-info">
              <h6><?= $this->session->userdata('nama_lengkap'); ?></h6>
            </div>
          </div>
        </div>
        <ul class="dropdown-menu dropdown-menu-end mt-2">
          <li>
            <a class="dropdown-item" href="<?= base_url('login/ubah_pass') ?>">
              <i class="fas fa-user-cog me-2"></i> Profile Settings
            </a>
          </li>

          <li>
            <a class="dropdown-item" href="<?= base_url('login/logout') ?>">
              <i class="fas fa-sign-out-alt me-2"></i> Sign out
            </a>
          </li>
        </ul>
      </div>
    </div>
  </div>