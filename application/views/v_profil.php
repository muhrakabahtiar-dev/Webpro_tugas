<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Judul Website -->
  <title>Hook&Brew.id</title>
  <!-- Pemanggilan CSS dari Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <!-- Font style -->
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=JetBrains+Mono:wght@700;800&display=swap" rel="stylesheet">
</head>

<body>

  <!-- Hero section -->
  <section id="#" class="hero-section text-center" style="background-color: #1a1a1a; min-height: 100vh; display: flex; align-items: center; justify-content: center;">
    <!-- <h1 style="
    font-family: 'JetBrains Mono', monospace;
    font-size: 12vw;
    font-weight: 900;
    color: transparent;
    -webkit-text-stroke: 2px #000;
    margin: 0;
    line-height: 1;
  ">HOOK & BREW</h1> -->

    <div class="logo-hook-brew" style="align-items: center; justify-content: center;">
      <img src="<?= base_url('assets/img/logo.png') ?>" alt="hook & brew" height="250">
      <p class="botom-text" style=" font-family: 'JetBrains Mono', monospace; color: white;">HOOK & BREW</p>
    </div>
  </section>
  <!-- Hero section akhir -->

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark shadow-sm p-3 sticky-top"
    style="background-color: transparent !important; box-shadow: none !important; color: white !important;
    isolation: isolate; mix-blend-mode: difference; font-family: 'JetBrains Mono', monospace; font-weight: 700; z-index: 1000;">
    <div class="container-fluid px-5">
      <a class="navbar-brand" href="#">
        <img src="<?= base_url('assets/img/logo.png') ?>" alt="hook&brew" height="40"></a>

      <button class="navbar-toggler" type="button" data-bs-
        toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-
        label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <div class="navbar-nav">
          <a class="nav-link px-4" href="#">HOME</a>
          <a class="nav-link px-4" href="#gear">GEAR</a>
          <a class="nav-link px-4" href="#phi">PHILOSOPHY</a>
          <a class="nav-link px-4" href="#con">CONTACT</a>
        </div>

        <div class="nav-placeholder d-none d-lg-flex">
        </div>
      </div>
  </nav>
  <!-- Navbar akhir -->

  <!-- Content awal 1 -->
  <section id="gear">
    <div class="container py-5">
      <h2 class="text-center mb-4 display-5 fw-bold" style="font-family: 'JetBrains Mono', monospace; color: #1a1a1a">GEAR</h2>

      <div class="row g-4 justify-content-center" style="font-family: 'Space Grotesk', sans-serif;">


        <div class="col-lg-3 col-md-6">
          <div class="card h-100">
            <img src="<?= base_url('assets/img/hook.png') ?>" class="card-img-top" alt="...">
            <div class="card-body">
              <h6 class="card-title">REEL_SYS: MK-V</h6>
              <p class="card-text">Mekanisme rotasi presisi dengan material serat karbon. Dirancang untuk tarikan tanpa hambatan.</p>
            </div>
            <div class="card-footer bg-transparent border-0 pb-3">
              <div class="card-footer">
                <a class="btn btn-outline-dark btn-sm w-100" href="<?= base_url('assets/detail-1.html') ?>">Selengkapnya</a>
              </div>
            </div>
          </div>
        </div>


        <div class="col-lg-3 col-md-6">
          <div class="card h-100">
            <img src="<?= base_url('assets/img/tek.png') ?>" class="card-img-top" alt="...">
            <div class="card-body">
              <h6 class="card-title">BREW_UNIT: GEN-2</h6>
              <p class="card-text">Teko gooseneck dengan kontrol aliran air absolut. Stabilitas suhu untuk ekstraksi maksimal.</p>
            </div>
            <div class="card-footer bg-transparent border-0 pb-3">
              <button class="btn btn-outline-dark btn-sm w-100" type="button">Selengkapnya</button>
            </div>
          </div>
        </div>


        <div class="col-lg-3 col-md-6">
          <div class="card h-100">
            <img src="<?= base_url('assets/img/umpan.png') ?>" class="card-img-top" alt="...">
            <div class="card-body">
              <h6 class="card-title">LURE_KIT: ALPHA</h6>
              <p class="card-text">Set umpan tiruan hidrodinamis. Visual kontras tinggi untuk memicu insting predator.</p>
            </div>
            <div class="card-footer bg-transparent border-0 pb-3">
              <button class="btn btn-outline-dark btn-sm w-100" type="button">Selengkapnya</button>
            </div>
          </div>
        </div>


        <div class="col-lg-3 col-md-6">
          <div class="card h-100">
            <img src="<?= base_url('assets/img/mach.png') ?>" class="card-img-top" alt="...">
            <div class="card-body">
              <h6 class="card-title">VOLT_BLEND: X1</h6>
              <p class="card-text">Alat penggiling presisi tinggi dengan motor industrial. Konsistensi ukuran bubuk untuk ritual seduh sempurna.</p>
            </div>
            <div class="card-footer bg-transparent border-0 pb-3">
              <button class="btn btn-outline-dark btn-sm w-100" type="button">Selengkapnya</button>
            </div>
          </div>
        </div>


        <?php if (!empty($produk)): ?>
          <?php foreach ($produk as $row): ?>
            <div class="col-lg-3 col-md-6">
              <div class="card h-100">
                <img src="<?= base_url('assets/upload/' . $row->foto) ?>" class="card-img-top">
                <div class="card-body">
                  <h6 class="card-title"><?= $row->nama_produk ?></h6>
                  <p class="card-text fw-bold" style="color: #ff4500;">
                    Rp <?= number_format($row->harga, 0, ',', '.') ?>
                  </p>
                  <p class="card-text"><?= substr($row->deskripsi, 0, 80) ?>...</p>
                </div>
                <div class="card-footer bg-transparent border-0 pb-3">
                  <a href="<?= site_url('produk/view/' . $row->id_produk) ?>" class="btn btn-outline-dark btn-sm w-100">Selengkapnya</a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-center">Data produk belum tersedia.</p>
        <?php endif; ?>



      </div>
    </div>
  </section>
  <!-- Content Akhir 1 -->


  <!-- Philishopy 1 -->
  <section id="phi" class="philosophy" style="background-color: #1a1a1a; color: white; align-items: center; justify-content: center;">
    <div class="p-5 mb-4 rounded-3">
      <div class="container">
        <div class="rol">
          <div class="col">
            <h1 class="display-5 fw-bold text-center" style="font-family: 'JetBrains Mono', monospace; margin: 12px auto;">PHILOSOPHY</h1>
            <p class="col align-self-center" style="
  font-family: 'Space Grotesk', sans-serif; 
  font-size: 25px;
  line-height: 1.2;
  padding: 0;
  margin-bottom: 40px;
  position: relative;
  z-index: 1;
  font-weight: 700;
  text-transform: uppercase;">Di tengah hiruk-pikuk dunia, yang ada hanyalah mesin. Sebuah kait yang tak pernah macet.
              Sebuah seduhan yang tak pernah menipu. Kami tak menawarkan kemewahan. Kami menawarkan kejujuran alat itu sendiri.
              Tali harus kencang. Kopinya harus hitam. Tak boleh ada kesalahan saat fajar. Kami memilih alat-alat yang andal.
              Anda menggunakannya. Alat-alat itu tahan lama. Itu saja.</p>
          </div>


        </div>

      </div>
    </div>
    </div>
  </section>
  <!-- Philishopy akhir 1 -->

  <!-- Form Awal -->
  <section id="rencana" class="py-5" style="background-color: #f8f9fa; font-family: 'Space Grotesk', sans-serif;">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-5">

          <div class="p-4 bg-white" style="border: 4px solid #1a1a1a; box-shadow: 6px 6px 0px #1a1a1a;">

            <h2 class="text-center h5 fw-bold mb-1" style="color: #1a1a1a; letter-spacing: 1px;">
              DATA PERLENGKAPAN
            </h2>
            <p class="text-center small mb-4 fw-bold" style="font-family: 'Share Tech Mono', monospace; color: #6c757d; letter-spacing: 1px;">
              // INPUT_SISTEM //
            </p>

            <form action="<?= base_url('pages/simpan'); ?>" method="POST">

              <div class="mb-3">
                <label class="form-label fw-bold small" style="font-family: 'Share Tech Mono', monospace;">Budget</label>
                <input type="text" class="form-control py-2" id="budget" name="budget" placeholder="Rp 500.000"
                  style="border: 2px solid #1a1a1a; border-radius: 0;">
              </div>

              <div class="mb-3">
                <label class="form-label fw-bold small" style="font-family: 'Share Tech Mono', monospace;">Masa Pemakaian</label>
                <input type="number" class="form-control py-2" id="durasi" name="durasi" min="1" max="50" placeholder="Target pemakaian (Tahun)..."
                  style="border: 2px solid #1a1a1a; border-radius: 0;">
              </div>

              <div class="mb-4">
                <label class="form-label fw-bold small" style="font-family: 'Share Tech Mono', monospace;">Kategori</label>
                <select class="form-select py-2" name="kategori" id="kategori" style="border: 2px solid #1a1a1a; border-radius: 0;">
                  <option value="">PILIH KATEGORI</option>
                  <option value="Kopi">KOPI</option>
                  <option value="Pancing">PANCING</option>
                </select>
              </div>

              <button class="btn w-100 py-2 fw-bold text-white text-uppercase" type="submit"
                style="background-color: #1a1a1a; border-radius: 0; font-family: 'Share Tech Mono', monospace; letter-spacing: 1px;">
                GAS KEUN
              </button>

            </form>
          </div>

        </div>
      </div>
    </div>

    <!-- Output -->
    <div class="row justify-content-center mt-5">
      <div class="col-md-5">
        <div class="card" style="border: 4px solid #1a1a1a; border-radius: 0; box-shadow: 6px 6px 0px #1a1a1a;">

          <div class="card-header text-white" style="background-color: #1a1a1a; border-bottom: 4px solid #1a1a1a; border-radius: 0; padding: 15px;">
            <h5 class="mb-0 h6 fw-bold text-uppercase" style="letter-spacing: 1px;">Output Rencana Perjalanan</h5>
          </div>

          <div class="card-body p-4" style="background-color: #ffffff; color: #1a1a1a; font-family: 'Space Grotesk', sans-serif;">

            <?php if ($this->session->flashdata('success') && !empty($riwayat_gear)) {

              $data_terakhir = end($riwayat_gear);

              $budget_tampil       = $data_terakhir->budget;
              $durasi_pakai_tampil = $data_terakhir->durasi_pakai;
              $kategori_tampil     = $data_terakhir->kategori;
            ?>

              <div class="p-2 mb-3 small fw-bold" style="border: 1px solid #1a1a1a; background-color: #e9ecef; font-family: 'Share Tech Mono', monospace; color: #1a1a1a;">
                // STATUS: <?= $this->session->flashdata('success'); ?>
              </div>

              <p class="mb-2"><b>Budget:</b> Rp <?= number_format($budget_tampil); ?></p>
              <p class="mb-2"><b>Masa Pemakaian:</b> <?= $durasi_pakai_tampil; ?> Tahun</p>
              <p class="mb-0"><b>Kategori Gear:</b> <?= $kategori_tampil; ?></p>

            <?php } else { ?>
              <p class="text-muted small text-center my-2" style="font-family: 'Share Tech Mono', monospace;">// BELUM ADA DATA LOGISTIK YANG TERCATAT</p>
            <?php } ?>

          </div>
        </div>

      </div>
    </div>

  </section>
  <!-- Form Akhir -->

  <!-- Table -->

  <section id="riwayat">
    <div class="container">
      <div class="row justify-content-center">
        <h2 class="text-center fw-bold text-uppercase mt-5">Riwayat Pencarian Gear</h2>
        <!-- Tambahkan Alert -->
        <?php if ($this->session->flashdata('success')) : ?>
          <div class="alert alert-success">
            <?= $this->session->flashdata('success'); ?>
          </div>
        <?php endif; ?>

        <table class="table table-bordered table-striped text-center" style="width: 80%; max-width: 800px; margin: 2rem auto;">
          <thead class="table-dark">
            <tr>
              <th>No</th>
              <th>Budget Maksimal</th>
              <th>Masa Pemakaian</th>
              <th>Kategori Gear</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1;
            foreach ($riwayat_gear as $g): ?>
              <tr>
                <td><?= $no++; ?></td>
                <td><?= $g->budget; ?></td>
                <td><?= $g->durasi_pakai; ?></td>
                <td><?= $g->kategori; ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <!-- Table Akhir -->

        <!-- Footer 1 -->
        <div class="py-5 bg-white"></div>
      </div>
    </div>
    </div>
    <footer id="con" class="py-5 text-white" style="background-color: #1a1a1a; border-top: 4px solid #1a1a1a;">
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-5">
            <h3 class="fw-bold mb-3" style="letter-spacing: 3px; font-family: 'JetBrains Mono', monospace; font-size: 22px; color: #ffffff;">
              HOOK & BREW
            </h3>
            <p class="small" style="line-height: 1.8; font-family: 'Space Grotesk', sans-serif; color: #a0a0a0;">
              Menyediakan perangkat presisi untuk memancing dan menyeduh kopi.
              Karena di fajar yang dingin, hanya alat yang andal yang bisa kamu percaya.
            </p>
            <p class="small mt-4" style="font-family: 'Space Grotesk', sans-serif; color: #777777; font-size: 11px;">
              © 2026 HOOK & BREW // MUHAMAD RAKA BAHTIAR - 19250545
            </p>
          </div>

          <div class="col-6 col-lg-3 offset-lg-1">
            <h6 class="fw-bold small mb-3" style="font-family: 'JetBrains Mono', monospace; color: #ffffff; letter-spacing: 1px;">
              // DIRECTORY //
            </h6>
            <ul class="list-unstyled small" style="font-family: 'Space Grotesk', sans-serif;">
              <li class="mb-2"><a href="#" style="color: #a0a0a0; text-decoration: none;">HOME</a></li>
              <li class="mb-2"><a href="#gear" style="color: #a0a0a0; text-decoration: none;">GEAR</a></li>
              <li class="mb-2"><a href="#phi" style="color: #a0a0a0; text-decoration: none;">PHILOSOPHY</a></li>
              <li class="mb-2"><a href="#con" style="color: #a0a0a0; text-decoration: none;">CONTACT</a></li>
            </ul>
          </div>

          <div class="col-6 col-lg-3">
            <h6 class="fw-bold small mb-3" style="font-family: 'JetBrains Mono', monospace; color: #ffffff; letter-spacing: 1px;">
              // COORDINATES //
            </h6>
            <ul class="list-unstyled small" style="font-family: 'Space Grotesk', sans-serif; color: #a0a0a0; padding: 0;">
              <li class="mb-2">LOC: LA, Lembur Asem, ID.</li>
              <li class="mb-2">MAIL: contact@hookandbrew.id</li>
              <li class="mb-2">TEL: +62 815 1234 5678</li>
            </ul>
          </div>

        </div>
      </div>
    </footer>










    <!-- Footer Akhir -->

    <!-- Pemanggilan JS dari Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <!-- (Detail sekarang buka halaman baru via produk/detail/{id}) -->
</body>

</html>