<body>
  <div class="login-container">
    <div class="login-card mt-5">
      <div class="logo-section">
        <h2>Selamat Datang</h2>
        <p>Silahkan masuk untuk mengakses halaman admin</p>
      </div>
      <form action="<?= base_url('login/cek_login') ?>" method="post"
        id="loginForm">
        <div class="form-group">
          <label class="form-label">Username</label>
          <div style="position: relative;">
            <i class="bi bi-envelope input-icon"></i>
            <input type="text" class="form-control"
              placeholder="Masukan Username" name="username" required>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <div style="position: relative;">
            <i class="bi bi-lock input-icon"></i>
            <input type="password" id="password" class="form-control"
              name="password" placeholder="Masukan Password" required>
            <i class="bi bi-eye password-toggle"
              id="togglePassword"></i>
          </div>
        </div>
        <button type="submit" class="btn btn-login">Login</button>
      </form>
      <div class="signup-link">
        Belum punya akun? <a href="<?= base_url('login/register') ?>">Buat
          Akun</a>
      </div>
    </div>
  </div>