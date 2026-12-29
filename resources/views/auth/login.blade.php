<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Masuk — Portal Metadata BPS Kota Madiun</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <style>
    :root {
      --bps-green-dark: #1E5631;
      --bps-green: #2E8B57;
      --bps-green-mid: #48B36F;
      --bps-ink: #122747;
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      min-height: 100vh;
      font-family: "Plus Jakarta Sans", system-ui, -apple-system, sans-serif;
      color: var(--bps-ink);
      background:
        radial-gradient(ellipse at 12% 10%, rgba(46, 139, 87, 0.34) 0%, transparent 52%),
        radial-gradient(ellipse at 88% 90%, rgba(163, 217, 130, 0.45) 0%, transparent 55%),
        linear-gradient(135deg, #56B87A 0%, #A9DC9B 48%, #EAF6DE 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    h1, h2, .brand-title {
      font-family: "Space Grotesk", "Plus Jakarta Sans", sans-serif;
    }

    .login-shell {
      position: relative;
      width: 100%;
      max-width: 1140px;
      min-height: 680px;
      background: #FFFFFF;
      border: 1px solid #236B43;
      border-radius: 10px;
      overflow: hidden;
      display: grid;
      grid-template-columns: 455px minmax(0, 1fr);
      box-shadow:
        0 26px 42px rgba(10, 51, 28, 0.42),
        0 10px 0 -2px #14452B,
        0 14px 28px rgba(15, 76, 44, 0.38);
    }

    /* Kolom Kiri: Form Login + Logo BPS Besar di Tengah Atas */
    .login-panel {
      position: relative;
      padding: 24px 36px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      background: linear-gradient(180deg, #F8FCF4 0%, #FFFFFF 100%);
      z-index: 2;
    }

    /* Pembatas tengah: garis-garis statistik + semburan bayangan */
    .login-panel::after {
      content: "";
      position: absolute;
      top: 0;
      right: -18px;
      width: 36px;
      height: 100%;
      z-index: 15;
      pointer-events: none;
      background:
        repeating-linear-gradient(
          180deg,
          rgba(30, 86, 49, 0.55) 0px,
          rgba(30, 86, 49, 0.55) 10px,
          transparent 10px,
          transparent 20px
        ) center / 2px 92% no-repeat,
        linear-gradient(
          90deg,
          rgba(10, 51, 28, 0.16) 0%,
          rgba(10, 51, 28, 0.04) 48%,
          rgba(0, 0, 0, 0.36) 52%,
          rgba(0, 0, 0, 0.08) 100%
        );
    }

    .brand-center {
      text-align: center;
      margin-bottom: 14px;
    }

    .brand-logo-bps {
      width: 188px;
      height: 188px;
      max-width: none;
      max-height: none;
      object-fit: contain;
      mix-blend-mode: multiply;
      display: inline-block;
      margin-bottom: 6px;
    }

    .brand-title {
      font-size: 1.08rem;
      font-weight: 700;
      letter-spacing: 0.4px;
      color: var(--bps-ink);
      line-height: 1.2;
    }

    .brand-sub {
      font-size: 0.78rem;
      color: #4B6E57;
      font-weight: 600;
    }

    .login-heading {
      text-align: center;
      margin-bottom: 16px;
    }

    .login-heading h1 {
      font-size: 1.42rem;
      font-weight: 700;
      letter-spacing: -0.4px;
      margin: 0 0 4px;
      color: var(--bps-ink);
    }

    .login-heading p {
      font-size: 0.83rem;
      color: #546A5D;
      margin: 0;
    }

    .form-label {
      font-size: 0.8rem;
      font-weight: 700;
      color: #244332;
      margin-bottom: 5px;
    }

    .form-control {
      border-radius: 10px;
      border: 1px solid #C2D7B4;
      padding: 9px 13px;
      font-size: 0.88rem;
      color: var(--bps-ink);
      background: #FFFFFF;
    }

    .form-control:focus {
      border-color: var(--bps-green);
      box-shadow: 0 0 0 3px rgba(46, 139, 87, 0.16);
    }

    .btn-bps {
      width: 100%;
      border: none;
      border-radius: 10px;
      padding: 11px 16px;
      font-size: 0.9rem;
      font-weight: 700;
      color: #FFFFFF;
      background: linear-gradient(125deg, var(--bps-green-dark) 0%, var(--bps-green) 55%, var(--bps-green-mid) 100%);
      box-shadow: 0 8px 20px rgba(46, 139, 87, 0.25);
      transition: transform 0.15s ease, filter 0.15s ease;
    }

    .btn-bps:hover {
      filter: brightness(1.05);
      transform: translateY(-1px);
      color: #FFFFFF;
    }

    .login-foot {
      font-size: 0.75rem;
      color: #5B7365;
      border-top: 1px solid #DCEAD2;
      padding-top: 10px;
      margin-top: 16px;
    }

    /* Kolom Kanan: Slider 2 Foto BPS + Semburan Hitam Halus */
    .visual-panel {
      position: relative;
      background: linear-gradient(155deg, var(--bps-green-dark) 0%, var(--bps-green) 100%);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
    }

    .bps-carousel,
    .carousel-inner,
    .carousel-item {
      height: 100%;
    }

    .slide-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
      filter: saturate(1.04) contrast(1.04);
    }

    .visual-overlay {
      position: absolute;
      inset: 0;
      background:
        radial-gradient(ellipse at 70% 100%, rgba(0, 0, 0, 0.62) 0%, transparent 65%),
        linear-gradient(180deg, rgba(0, 0, 0, 0.20) 0%, rgba(0, 0, 0, 0.16) 45%, rgba(0, 0, 0, 0.82) 100%);
      pointer-events: none;
    }

    .visual-caption {
      position: relative;
      z-index: 3;
      padding: 26px 32px 38px;
      color: #FFFFFF;
    }

    .visual-caption .tag {
      display: inline-block;
      font-size: 0.72rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      padding: 4px 10px;
      border-radius: 6px;
      background: rgba(255, 255, 255, 0.16);
      border: 1px solid rgba(255, 255, 255, 0.30);
      margin-bottom: 10px;
    }

    .visual-caption h2 {
      font-size: 1.45rem;
      font-weight: 700;
      margin: 0 0 6px;
      letter-spacing: -0.3px;
    }

    .visual-caption p {
      margin: 0;
      font-size: 0.88rem;
      color: rgba(255, 255, 255, 0.90);
      max-width: 540px;
    }

    .carousel-indicators {
      margin-bottom: 14px;
      z-index: 4;
    }

    .carousel-indicators [data-bs-target] {
      width: 26px;
      height: 5px;
      border-radius: 999px;
      border: 0;
    }

    @media (max-width: 900px) {
      .login-shell {
        grid-template-columns: 1fr;
        min-height: auto;
      }
      .visual-panel {
        min-height: 290px;
        order: -1;
      }
      .login-panel {
        padding: 24px 22px;
      }
      .brand-logo-bps {
        width: 150px;
        height: 150px;
      }
      .login-panel::after {
        top: auto;
        right: 0;
        bottom: -14px;
        width: 100%;
        height: 28px;
        background:
          repeating-linear-gradient(
            90deg,
            rgba(30, 86, 49, 0.55) 0px,
            rgba(30, 86, 49, 0.55) 10px,
            transparent 10px,
            transparent 20px
          ) center / 92% 2px no-repeat,
          linear-gradient(180deg, rgba(10, 51, 28, 0.25) 0%, transparent 100%);
      }
    }
  </style>
</head>
<body>
  <div class="login-shell">
    <!-- Panel Kiri: Form Login -->
    <div class="login-panel">
      <div>
        <div class="brand-center">
          <img src="{{ asset('assets/img/bps-logo-madiun.jpg') }}" alt="Logo BPS Kota Madiun" class="brand-logo-bps">
          <div class="brand-title">PORTAL METADATA</div>
          <div class="brand-sub">BPS Kota Madiun • Statistik Sektoral</div>
        </div>

        <div class="login-heading">
          <h1>Masuk ke Portal</h1>
          <p>Gunakan NIP atau akun resmi OPD, Diskominfo, maupun Pembina BPS.</p>
        </div>

        @if ($errors->any())
          <div class="alert alert-danger py-2 px-3 small" style="border-radius: 10px;">
            {{ $errors->first() }}
          </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
          @csrf

          <div class="mb-3">
            <label for="nip" class="form-label">NIP / Username</label>
            <input type="text" id="nip" name="nip" value="{{ old('nip') }}"
                   class="form-control" placeholder="Masukkan NIP atau username" required autofocus>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Kata Sandi</label>
            <div class="input-group">
              <input type="password" id="password" name="password"
                     class="form-control" placeholder="••••••••" required>
              <button class="btn btn-outline-secondary" type="button" id="togglePass"
                      style="border-radius: 0 10px 10px 0; border-color: #C2D7B4;"
                      aria-label="Tampilkan kata sandi">
                <i class="bx bx-hide"></i>
              </button>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="remember" name="remember">
              <label class="form-check-label small" for="remember">Ingat perangkat ini</label>
            </div>
            <span class="small text-muted">Periode 2026</span>
          </div>

          <button type="submit" class="btn btn-bps">
            <i class="bx bx-log-in-circle me-1"></i> Masuk Portal
          </button>
        </form>
      </div>

      <div class="login-foot d-flex justify-content-between flex-wrap gap-2">
        <span>© 2026 BPS Kota Madiun</span>
        <span>MS-Kegiatan • MS-Variabel • MS-Indikator</span>
      </div>
    </div>

    <!-- Panel Kanan: Slide 2 Foto BPS Kota Madiun -->
    <div class="visual-panel">
      <div id="bpsSlide" class="carousel slide bps-carousel" data-bs-ride="carousel" data-bs-interval="4500">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#bpsSlide" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
          <button type="button" data-bs-target="#bpsSlide" data-bs-slide-to="1" aria-label="Slide 2"></button>
        </div>

        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="{{ asset('assets/img/bps-gedung.jpg') }}" class="slide-img" alt="Gedung BPS Kota Madiun">
            <div class="visual-overlay"></div>
            <div class="visual-caption">
              <span class="tag">Profil Instansi</span>
              <h2>Kantor BPS Kota Madiun</h2>
              <p>Pusat koordinasi pembinaan statistik sektoral bagi perangkat daerah di Kota Madiun.</p>
            </div>
          </div>

          <div class="carousel-item">
            <img src="{{ asset('assets/img/bps-ruang.jpg') }}" class="slide-img" alt="Ruang Pembinaan BPS Kota Madiun">
            <div class="visual-overlay"></div>
            <div class="visual-caption">
              <span class="tag">Koordinasi & Walidata</span>
              <h2>Ruang Pembinaan & Validasi</h2>
              <p>Sinkronisasi acuan Romantik, kamus SDSN, dan pemeriksaan metadata bersama OPD.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const btn = document.getElementById('togglePass');
    const input = document.getElementById('password');
    btn?.addEventListener('click', () => {
      const isPass = input.type === 'password';
      input.type = isPass ? 'text' : 'password';
      btn.innerHTML = isPass ? '<i class="bx bx-show"></i>' : '<i class="bx bx-hide"></i>';
    });
  </script>
</body>
</html>
