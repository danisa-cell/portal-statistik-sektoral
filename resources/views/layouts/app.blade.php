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

  <!-- Fix tombol close semua modal agar tidak keluar header -->
  <style>
    .modal-header .btn-close,
    .modal-header button.btn-close,
    .modal-header .btn-close-white {
      display: none !important;
    }

    .bps-modal-close {
      width: 30px !important;
      height: 30px !important;
      min-width: 30px !important;
      border-radius: 6px !important;
      border: 1px solid rgba(255, 255, 255, 0.45) !important;
      background: rgba(255, 255, 255, 0.20) !important;
      color: #FFFFFF !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      font-size: 20px !important;
      line-height: 1 !important;
      padding: 0 !important;
      margin: 0 0 0 auto !important;
      cursor: pointer !important;
      flex-shrink: 0 !important;
    }

    .bps-modal-close:hover {
      background: rgba(255, 255, 255, 0.32) !important;
    }
  </style>

  @stack('styles')

  <!-- Helpers -->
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
          <button type="button"
                  class="bps-modal-close"
                  data-bs-dismiss="modal"
                  aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body py-3 px-3 text-center small" id="teksKonfirmasiHapus" style="color:#133824;">
          Yakin ingin menghapus data ini?
        </div>
        <div class="modal-footer py-2 px-3 justify-content-center gap-2" style="background:#F7FBF8;">
          <button type="button"
                  class="btn btn-sm btn-outline-secondary px-3"
                  style="border-radius:6px;"
                  data-bs-dismiss="modal">Batal</button>
          <button type="button"
                  id="btnKonfirmasiHapusSubmit"
                  class="btn btn-sm text-white fw-semibold px-3"
                  style="background:#258A4E;border:1px solid #1E7541;border-radius:6px;">Ya, Hapus</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Core JS -->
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
          if (form.dataset.confirmed === '1') {
            return;
          }
          e.preventDefault();
          targetForm = form;
          if (teksEl) {
            teksEl.textContent = form.dataset.hapusPesan || 'Yakin ingin menghapus data ini?';
          }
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
