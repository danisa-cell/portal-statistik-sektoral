<!DOCTYPE html>
<html lang="id" class="light-style layout-menu-fixed" dir="ltr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Portal Metadata BPS Kota Madiun')</title>

  <!-- Fonts: Public Sans (Sneat) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Icons: Boxicons via CDN -->
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />

  <!-- Core CSS Sneat -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

  <!-- Custom Warna BPS Pastel -->
  <link rel="stylesheet" href="{{ asset('assets/css/bps-theme.css') }}" />

  <style id="bps-global-theme">
    :root {
      --bps-primary: #1E7B46;
      --bps-primary-dark: #155D34;
      --bps-primary-soft: #E8F5EC;
      --bps-border: #C7E2D0;
      --bps-surface: #FFFFFF;
      --bps-bg: #F4F8F5;
      --bps-text: #143623;
      --bps-nav-h: 56px;
      --bps-sidebar-w: 256px;
      --bps-sidebar-mini-w: 76px;
    }

    html,
    body {
      background-color: var(--bps-bg) !important;
      color: var(--bps-text);
      overflow-x: hidden;
    }

    /* Tinggi navbar & brand disamakan agar kecil dan proporsional */
    .layout-navbar,
    nav.layout-navbar.navbar {
      min-height: var(--bps-nav-h) !important;
      height: var(--bps-nav-h) !important;
      padding-top: 0 !important;
      padding-bottom: 0 !important;
      box-shadow: 0 3px 10px rgba(21, 93, 52, 0.14) !important;
    }

    .layout-navbar .navbar-nav-right {
      height: 100%;
      display: flex !important;
      align-items: center !important;
      gap: 10px !important;
    }

    @media (min-width: 992px) {
      .layout-navbar .navbar-nav-right > .navbar-nav.align-items-center:first-child,
      .layout-navbar form:has(input[placeholder*="Cari kegiatan"]),
      .layout-navbar .navbar-search-box,
      .layout-navbar .nav-search,
      .layout-navbar .search-input-wrapper {
        order: 2;
        margin-left: auto !important;
        max-width: 300px !important;
        width: 100% !important;
      }

      .layout-navbar .navbar-nav-right > .navbar-nav.flex-row.align-items-center.ms-auto,
      .layout-navbar .navbar-nav-right > .navbar-nav:last-child {
        order: 3;
        margin-left: 0 !important;
        flex-shrink: 0 !important;
      }
    }

    /* Responsif konten utama saat sidebar normal / mini / tertutup */
    @media (min-width: 1200px) {
      .layout-menu-fixed .layout-page,
      .layout-page {
        padding-left: var(--bps-sidebar-w) !important;
        transition: padding-left 0.18s ease;
      }

      html.bps-sidebar-collapsed .layout-menu-fixed .layout-page,
      html.bps-sidebar-collapsed .layout-page {
        padding-left: var(--bps-sidebar-mini-w) !important;
      }

      html.bps-sidebar-hidden .layout-menu-fixed .layout-page,
      html.bps-sidebar-hidden .layout-page {
        padding-left: 0 !important;
      }
    }

    @media (max-width: 1199.98px) {
      .layout-page {
        padding-left: 0 !important;
      }
    }

    /* Fix tombol close semua modal */
    .modal-header .btn-close,
    .modal-header button.btn-close,
    .modal-header .btn-close-white {
      display: none !important;
    }

    .bps-modal-close {
      width: 28px !important;
      height: 28px !important;
      min-width: 28px !important;
      border-radius: 6px !important;
      border: 1px solid rgba(255, 255, 255, 0.45) !important;
      background: rgba(255, 255, 255, 0.20) !important;
      color: #FFFFFF !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      font-size: 18px !important;
      line-height: 1 !important;
      padding: 0 !important;
      margin: 0 0 0 auto !important;
      cursor: pointer !important;
    }

    /* Konsistensi warna komponen */
    .lc-hero-card,
    .lc-card,
    .lc-stat-card,
    .bps-chat-drawer {
      border-color: var(--bps-border) !important;
    }
    .lc-hero-card { border-left-color: var(--bps-primary) !important; }
    .lc-stat-card { border-top-color: var(--bps-primary) !important; }
    .lc-table thead th { background: var(--bps-primary-dark) !important; }
    .lc-table tbody tr.row-active td,
    .lc-table tbody tr:hover td { background: var(--bps-primary-soft) !important; }
    .lc-btn-wa,
    .bps-wa-fab {
      background: var(--bps-primary) !important;
      border-color: var(--bps-primary-dark) !important;
    }
    .btn-success,
    .bg-success {
      background-color: var(--bps-primary) !important;
      border-color: var(--bps-primary-dark) !important;
    }

    /* Tampilan desktop diperkecil jadi seukuran zoom 75% */
    @media (min-width: 1200px) {
      html { zoom: 0.75; }

      /* Supaya halaman tetap penuh sampai bawah */
      .layout-wrapper,
      .layout-container {
        min-height: calc(100vh / 0.75) !important;
      }
    }

    /* Garis tab aktif: ganti ungu jadi hijau */
    .nav-tabs .nav-link.active {
      border-color: transparent transparent var(--bps-primary) !important;
      box-shadow: none !important;
      color: var(--bps-primary) !important;
    }

    /* Radio & checkbox: ganti ungu jadi hijau */
    .form-check-input:checked {
      background-color: var(--bps-primary) !important;
      border-color: var(--bps-primary) !important;
    }

    /* Tablet & HP: sidebar jadi laci di atas overlay */
    @media (max-width: 1199.98px) {
      aside#layout-menu.bps-sidebar-rumput {
        z-index: 1100 !important;
        max-width: 85vw;
      }
      .content-wrapper,
      .layout-page {
        min-width: 0 !important;
        max-width: 100% !important;
      }
    }

    @media (max-width: 767.98px) {
      .container-p-y {
        padding: 0.75rem !important;
      }

      /* Tab bisa digeser ke samping */
      .nav-tabs {
        flex-wrap: nowrap !important;
        overflow-x: auto;
        overflow-y: hidden;
      }
      .nav-tabs .nav-link {
        white-space: nowrap;
      }

      /* Kolom jadi satu baris penuh */
      .content-wrapper .row > [class*="col-"] {
        flex: 0 0 100%;
        max-width: 100%;
      }

      /* Judul, tombol unduh, dan tabel tidak keluar layar */
      .content-wrapper .card .d-flex,
      .content-wrapper .lc-hero-card,
      .content-wrapper .lc-hero-card .d-flex {
        flex-wrap: wrap !important;
        gap: 8px;
      }
      .content-wrapper h3,
      .content-wrapper h4 {
        font-size: 1.15rem;
      }
      .content-wrapper table {
        display: block;
        width: 100%;
        overflow-x: auto;
      }
      .content-wrapper img {
        max-width: 100%;
        height: auto;
      }

      /* Navbar lebih ringkas */
      .layout-navbar .badge,
      .layout-navbar .navbar-nav-right .rounded-pill:not(.badge-notifications) {
        max-width: 110px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
      }
      .bps-wa-fab {
        transform: scale(0.85);
        transform-origin: bottom right;
      }
    }

    /* Hilangkan lapisan gelap di belakang semua modal */
    .modal-backdrop,
    .modal-backdrop.show {
      background-color: transparent !important;
      opacity: 0 !important;
    }

    /* Geser kotak pencarian agar tidak tertabrak tombol sidebar */
    @media (min-width: 1200px) {
      .layout-navbar .navbar-nav-right {
        padding-left: 32px !important;
      }
    }
  </style>

  @stack('styles')

  <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
  <script src="{{ asset('assets/js/config.js') }}"></script>
</head>
<body>
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      @include('layouts.sidebar')

      <div class="layout-page">
        @include('layouts.navbar')

        <div class="content-wrapper">
          <div class="container-xxl flex-grow-1 container-p-y">
            @yield('content')
          </div>

          <footer class="content-footer footer bg-footer-theme">
            <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
              <div class="mb-2 mb-md-0">
                © 2026 <strong>BPS Kota Madiun</strong> — Portal Pengelolaan Metadata Statistik Sektoral
              </div>
            </div>
          </footer>
          <div class="content-backdrop fade"></div>
        </div>
      </div>
    </div>
    <div class="layout-overlay layout-menu-toggle"></div>
  </div>

  <!-- Modal Konfirmasi Hapus Hijau BPS Global -->
  <div class="modal fade" id="modalKonfirmasiHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
      <div class="modal-content border-0 shadow" style="border-radius:8px;overflow:hidden;">
        <div class="modal-header d-flex align-items-center justify-content-between py-2 px-3"
             style="background:linear-gradient(125deg,#23864B 0%,#34A060 100%);color:#FFFFFF;">
          <h6 class="modal-title fw-bold mb-0 small d-flex align-items-center gap-1 text-white">
            <i class="bx bx-trash fs-5"></i>
            Konfirmasi Hapus
          </h6>
          <button type="button" class="bps-modal-close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body py-3 px-3 text-center small" id="teksKonfirmasiHapus" style="color:#133824;">
          Yakin ingin menghapus data ini?
        </div>
        <div class="modal-footer py-2 px-3 justify-content-center gap-2" style="background:#F7FBF8;">
          <button type="button" class="btn btn-sm btn-outline-secondary px-3" style="border-radius:6px;" data-bs-dismiss="modal">Batal</button>
          <button type="button" id="btnKonfirmasiHapusSubmit" class="btn btn-sm text-white fw-semibold px-3" style="background:#258A4E;border:1px solid #1E7541;border-radius:6px;">Ya, Hapus</button>
        </div>
      </div>
    </div>
  </div>

  @include('layouts.live-chat-widget')

  <script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/popper/popper.js') }}"></script>
  <script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
  <script src="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
  <script src="{{ asset('assets/vendor/js/menu.js') }}"></script>
  <script src="{{ asset('assets/js/main.js') }}"></script>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const modalEl = document.getElementById('modalKonfirmasiHapus');
      const teksEl  = document.getElementById('teksKonfirmasiHapus');
      const btnYa   = document.getElementById('btnKonfirmasiHapusSubmit');
      let targetForm = null;

      document.querySelectorAll('form.form-konfirmasi-hapus').forEach((form) => {
        form.addEventListener('submit', (e) => {
          if (form.dataset.confirmed === '1') return;
          e.preventDefault();
          targetForm = form;
          if (teksEl) teksEl.textContent = form.dataset.hapusPesan || 'Yakin ingin menghapus data ini?';
          if (modalEl && window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
          } else if (confirm(form.dataset.hapusPesan || 'Yakin ingin menghapus data ini?')) {
            form.dataset.confirmed = '1';
            form.submit();
          }
        });
      });

      btnYa?.addEventListener('click', () => {
        if (!targetForm) return;
        targetForm.dataset.confirmed = '1';
        targetForm.submit();
      });
    });
  </script>

  @stack('scripts')
</body>
</html>