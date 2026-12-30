@php
  $pengguna = auth()->user();
  $namaPengguna = trim((string) ($pengguna?->nama ?? 'Admin BPS Kota Madiun'));
  $kataNama = preg_split('/\s+/', $namaPengguna) ?: [];
  $inisialPengguna = strtoupper(
      (string) ($kataNama[0][0] ?? 'A') . (string) ($kataNama[1][0] ?? ($kataNama[0][1] ?? 'B'))
  );

  $namaRole = $pengguna?->id_role
      ? (string) (\Illuminate\Support\Facades\DB::table('ms_role')
          ->where('id_role', $pengguna->id_role)
          ->value('nama_role') ?? 'SUPERADMIN')
      : 'SUPERADMIN';

  $labelRole = match (strtoupper($namaRole)) {
      'SUPERADMIN', 'ADMIN_BPS' => 'Admin BPS Kota Madiun',
      'ADMIN_KOMINFO'           => 'Admin Kominfo / Walidata',
      'ADMIN_OPD'               => 'Admin OPD',
      default                   => $namaRole,
  };
@endphp

<style>
  nav#layout-navbar.layout-navbar.navbar {
    position: fixed !important;
    top: 0 !important;
    right: 0 !important;
    left: 0 !important;
    z-index: 1040 !important;
    background: linear-gradient(125deg, #2E8B57 0%, #48B36F 65%, #65BE7A 100%) !important;
    border: 0 !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.24) !important;
    border-radius: 0 !important;
    box-shadow: 0 4px 14px rgba(46, 139, 87, 0.18) !important;
    margin: 0 !important;
    padding: 0 1.25rem !important;
    height: 70px !important;
    min-height: 70px !important;
    width: 100% !important;
    max-width: 100% !important;
  }

  /* Dorong konten di bawah navbar fixed agar hero banner tidak ketutup */
  .layout-page {
    padding-top: 0 !important;
  }
  .layout-page > .content-wrapper {
    padding-top: 78px !important;
  }

  /* Beri jarak agar pencarian tidak kena tombol sidebar */
  @media (min-width: 1200px) {
    nav#layout-navbar.layout-navbar.navbar {
      padding-left: 2.5rem !important;
    }
    .layout-navbar .navbar-nav-right {
      padding-left: 0 !important;
    }
  }
</style>

<nav class="layout-navbar navbar navbar-expand-xl align-items-center" id="layout-navbar">
  {{-- Tombol Menu Mobile --}}
  <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 d-xl-none">
    <a class="nav-item nav-link px-0 text-white" href="javascript:void(0)">
      <i class="bx bx-menu bx-sm text-white"></i>
    </a>
  </div>

  <div class="navbar-nav-right d-flex align-items-center justify-content-between w-100 gap-3" id="navbar-collapse">
    {{-- Kotak Pencarian --}}
    <div class="flex-grow-1" style="max-width: 560px;">
      <div class="d-flex align-items-center bg-white rounded-3 px-3 py-1"
           style="box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);">
        <i class="bx bx-search fs-5 me-2" style="color: #2E8B57;"></i>
        <input type="text"
               class="form-control border-0 shadow-none bg-transparent px-0"
               placeholder="Cari kegiatan atau OPD..."
               aria-label="Cari kegiatan atau OPD..."
               style="color: #1F2937 !important; font-size: 0.9rem; background: transparent !important;" />
      </div>
    </div>

    {{-- Sisi Kanan: Badge Role, Notifikasi & Avatar --}}
    <ul class="navbar-nav flex-row align-items-center gap-3 mb-0 ms-auto">
      <li class="nav-item d-none d-sm-block">
        <span class="badge rounded-pill d-inline-flex align-items-center gap-1 px-3 py-2"
              style="background: #FFFFFF; color: #1E5631 !important; font-weight: 600; font-size: 0.78rem; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
          <i class="bx bx-globe fs-6" style="color: #0093DD;"></i>
          {{ $labelRole }}
        </span>
      </li>

      <li class="nav-item">
        <a class="nav-link position-relative p-1 d-inline-flex align-items-center" href="javascript:void(0)" title="Notifikasi">
          <i class="bx bx-bell fs-4 text-white"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill"
                style="background: #F28C28; color: #FFFFFF !important; font-size: 0.65rem; padding: 0.25em 0.48em; border: 2px solid #48B36F;">
            3
          </span>
        </a>
      </li>

      <li class="nav-item navbar-dropdown dropdown-user dropdown" data-bs-auto-close="outside">
        <a class="nav-link dropdown-toggle hide-arrow p-0 d-flex align-items-center" href="javascript:void(0);" data-bs-toggle="dropdown">
          <div class="position-relative">
            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                 style="width: 38px; height: 38px; background: #0093DD; border: 2px solid #FFFFFF; box-shadow: 0 2px 8px rgba(0,0,0,0.12); font-size: 0.85rem;">
              {{ $inisialPengguna }}
            </div>
            <span class="position-absolute bottom-0 end-0 rounded-circle"
                  style="width: 10px; height: 10px; background: #6EB43F; border: 2px solid #FFFFFF;"></span>
          </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
          <li>
            <span class="dropdown-item-text">
              <span class="fw-semibold d-block">{{ $namaPengguna }}</span>
              <small class="text-muted">{{ $labelRole }}</small>
            </span>
          </li>
          <li><div class="dropdown-divider"></div></li>
          <li>
            <a class="dropdown-item" href="javascript:void(0);">
              <i class="bx bx-user me-2"></i> Profil Saya
            </a>
          </li>
          <li>
            <button type="button"
                    class="dropdown-item text-danger d-flex align-items-center fw-semibold"
                    onclick="event.preventDefault(); event.stopPropagation(); document.getElementById('navbar-logout-form').submit();">
              <i class="bx bx-power-off me-2"></i> Keluar
            </button>
          </li>
        </ul>
      </li>
    </ul>
  </div>
</nav>

<form id="navbar-logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
  @csrf
</form>

<script>
  (() => {
    const nav = document.getElementById('layout-navbar');
    const menu = document.getElementById('layout-menu');
    const contentWrapper = document.querySelector('.layout-page > .content-wrapper');
    if (!nav) return;

    const syncNavbarBounds = () => {
      const isDesktop = window.innerWidth >= 1200;
      const menuWidth = (isDesktop && menu) ? menu.offsetWidth : 0;
      const navHeight = nav.offsetHeight || 70;

      nav.style.setProperty('left', menuWidth + 'px', 'important');
      nav.style.setProperty('width', `calc(100% - ${menuWidth}px)`, 'important');
      nav.style.setProperty('max-width', `calc(100% - ${menuWidth}px)`, 'important');

      if (contentWrapper) {
        contentWrapper.style.setProperty('padding-top', (navHeight + 8) + 'px', 'important');
      }
    };

    syncNavbarBounds();
    window.addEventListener('resize', syncNavbarBounds);

    if (typeof ResizeObserver !== 'undefined') {
      const observer = new ResizeObserver(syncNavbarBounds);
      if (menu) observer.observe(menu);
      observer.observe(nav);
    }
  })();
</script>