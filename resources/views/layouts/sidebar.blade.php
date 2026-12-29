<style>
  /* Satukan sambungan header sidebar & navbar tanpa celah */
  .layout-wrapper,
  .layout-container,
  .layout-page {
    gap: 0 !important;
  }

  .layout-navbar,
  nav.layout-navbar.navbar {
    background: linear-gradient(125deg, #2E8B57 0%, #48B36F 65%, #65BE7A 100%) !important;
    border-radius: 0 !important;
    border: none !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.24) !important;
    box-shadow: 0 4px 14px rgba(46, 139, 87, 0.18) !important;
    margin: 0 !important;
    padding-left: 0 !important;
    min-height: 70px !important;
  }

  .layout-navbar .navbar-nav-right,
  .layout-navbar > .container-fluid,
  .layout-navbar > .container-xxl {
    padding-left: 1rem !important;
  }

  /* Sidebar: pastel terang hijau muda / hijau rumput + bayangan hijau tua murni (tanpa garis tepi) */
  aside#layout-menu.layout-menu.menu.bps-sidebar-rumput,
  aside#layout-menu.bg-menu-theme.bps-sidebar-rumput {
    position: fixed !important;
    top: 0;
    left: 0;
    bottom: 0;
    z-index: 1050;
    background:
      radial-gradient(ellipse at 20% 0%, rgba(115, 201, 130, 0.28) 0%, transparent 56%),
      linear-gradient(180deg, #EDF8EE 0%, #DFF1E1 56%, #CCE7D0 100%) !important;
    background-color: #E2F2E4 !important;
    border: none !important;
    border-right: none !important;
    border-radius: 0 !important;
    box-shadow:
      12px 0 28px rgba(20, 69, 43, 0.26),
      4px 0 12px rgba(30, 86, 49, 0.16) !important;
    color: #122747 !important;
    display: flex !important;
    flex-direction: column !important;
    margin: 0 !important;
    overflow: visible !important;
  }

  aside#layout-menu.bps-sidebar-rumput .menu-inner,
  aside#layout-menu.bps-sidebar-rumput .menu-block {
    background: transparent !important;
    background-color: transparent !important;
  }

  /* Kotak atas: nyatu rata dengan gradasi hijau navbar */
  aside#layout-menu.bps-sidebar-rumput .app-brand {
    background: linear-gradient(125deg, #2E8B57 0%, #48B36F 65%, #65BE7A 100%) !important;
    border-bottom: 1px solid rgba(255, 255, 255, 0.24) !important;
    border-radius: 0 !important;
    min-height: 70px !important;
    margin: 0 !important;
    box-shadow: 0 4px 14px rgba(46, 139, 87, 0.18) !important;
  }

  aside#layout-menu.bps-sidebar-rumput .menu-inner {
    flex: 1 1 auto;
    overflow-y: auto;
    scrollbar-width: thin;
    scrollbar-color: rgba(46, 139, 87, 0.35) transparent;
  }

  /* Samakan warna & ketegasan header grup dengan STATUS AKUN */
  aside#layout-menu.bps-sidebar-rumput .menu-header,
  aside#layout-menu.bps-sidebar-rumput .menu-header .menu-header-text {
    color: #1E5631 !important;
    font-size: 0.70rem !important;
    font-weight: 800 !important;
    letter-spacing: 0.08em !important;
  }

  aside#layout-menu.bps-sidebar-rumput .menu-header {
    padding: 0.78rem 1.2rem 0.28rem !important;
  }

  /* Item menu: kartu lembut di atas pastel hijau rumput */
  aside#layout-menu.bps-sidebar-rumput .menu-item > .menu-link {
    background: rgba(255, 255, 255, 0.78) !important;
    color: #133824 !important;
    border: 1px solid rgba(72, 179, 111, 0.24) !important;
    border-radius: 10px !important;
    margin: 3px 11px !important;
    padding: 0.58rem 0.88rem !important;
    font-weight: 500;
    transition: background 0.16s ease, border-color 0.16s ease, color 0.16s ease;
  }

  aside#layout-menu.bps-sidebar-rumput .menu-item > .menu-link:hover {
    background: #FFFFFF !important;
    border-color: rgba(46, 139, 87, 0.45) !important;
    color: #1E5631 !important;
  }

  /* Menu aktif / terbuka: aksen hijau BPS */
  aside#layout-menu.bps-sidebar-rumput .menu-item.active > .menu-link,
  aside#layout-menu.bps-sidebar-rumput .menu-item.open > .menu-link {
    background: linear-gradient(90deg, rgba(46, 139, 87, 0.18) 0%, rgba(255, 255, 255, 0.96) 100%) !important;
    color: #14452B !important;
    font-weight: 700 !important;
    border: 1px solid rgba(46, 139, 87, 0.45) !important;
    box-shadow: inset 4px 0 0 #2E8B57 !important;
  }

  aside#layout-menu.bps-sidebar-rumput .menu-icon,
  aside#layout-menu.bps-sidebar-rumput .menu-link i {
    color: #2E8B57 !important;
  }

  aside#layout-menu.bps-sidebar-rumput .menu-item.active > .menu-link i,
  aside#layout-menu.bps-sidebar-rumput .menu-item.open > .menu-link i,
  aside#layout-menu.bps-sidebar-rumput .menu-item > .menu-link:hover i {
    color: #1E5631 !important;
  }

  /* Submenu */
  aside#layout-menu.bps-sidebar-rumput .menu-sub {
    background: rgba(255, 255, 255, 0.56) !important;
    margin: 2px 11px 6px !important;
    padding: 5px !important;
    border-radius: 10px !important;
    border-left: 2px solid rgba(46, 139, 87, 0.42) !important;
  }

  aside#layout-menu.bps-sidebar-rumput .menu-sub .menu-link {
    background: transparent !important;
    border: none !important;
    margin: 1px 0 !important;
    color: #1F4731 !important;
    font-size: 0.83rem;
    padding: 0.46rem 0.78rem !important;
    border-radius: 8px !important;
  }

  aside#layout-menu.bps-sidebar-rumput .menu-sub .menu-link::before {
    display: none !important;
    content: none !important;
  }

  aside#layout-menu.bps-sidebar-rumput .menu-sub .menu-link:hover {
    background: rgba(46, 139, 87, 0.14) !important;
    color: #14452B !important;
  }

  aside#layout-menu.bps-sidebar-rumput .menu-sub .menu-item.active > .menu-link {
    background: linear-gradient(125deg, #2E8B57 0%, #48B36F 100%) !important;
    color: #FFFFFF !important;
    font-weight: 600;
    box-shadow: 0 3px 10px rgba(46, 139, 87, 0.28) !important;
  }

  aside#layout-menu.bps-sidebar-rumput .menu-sub .menu-item.active > .menu-link i {
    color: #FFFFFF !important;
  }

  /* Footer Status Akun */
  aside#layout-menu.bps-sidebar-rumput .sb-bps-footer {
    position: relative;
    z-index: 20;
    padding: 12px 14px 16px !important;
    border-top: 1px solid #B6D8BC !important;
    border-radius: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
  }
  aside#layout-menu.bps-sidebar-rumput .sb-status-label {
    font-size: 0.70rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #1E5631;
    font-weight: 800;
    margin-bottom: 8px;
    padding-left: 2px;
  }
  aside#layout-menu.bps-sidebar-rumput .sb-status-card {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 11px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.28) !important;
    border: 1.5px solid #2E8B57 !important;
    box-shadow: inset 0 0 0 1px rgba(72, 179, 111, 0.22), 0 3px 10px rgba(46, 139, 87, 0.10) !important;
  }
  aside#layout-menu.bps-sidebar-rumput .sb-status-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-weight: 700;
    font-size: 0.84rem;
    color: #FFFFFF;
    background: linear-gradient(135deg, #F28C28 0%, #FF962E 100%);
    box-shadow: 0 3px 8px rgba(18, 72, 42, 0.22);
    flex-shrink: 0;
  }
  aside#layout-menu.bps-sidebar-rumput .sb-status-name {
    font-size: 0.83rem;
    font-weight: 700;
    color: #133824;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  aside#layout-menu.bps-sidebar-rumput .sb-status-active {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.72rem;
    color: #1E5631;
    font-weight: 600;
  }
  aside#layout-menu.bps-sidebar-rumput .sb-status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #2E8B57;
  }
</style>

@php
  $penggunaAkun = auth()->user();
  $namaAkun = trim((string) ($penggunaAkun?->nama ?? 'Admin BPS Kota Madiun'));
  $partsAkun = preg_split('/\s+/', $namaAkun) ?: [];
  $inisialAkun = strtoupper(
      (string) ($partsAkun[0][0] ?? 'A') . (string) ($partsAkun[1][0] ?? ($partsAkun[0][1] ?? 'B'))
  );
  $namaRoleSidebar = strtoupper((string) ($penggunaAkun?->id_role
      ? (\Illuminate\Support\Facades\DB::table('ms_role')->where('id_role', $penggunaAkun->id_role)->value('nama_role') ?? 'SUPERADMIN')
      : 'SUPERADMIN'));
  $isBpsOrSuper = in_array($namaRoleSidebar, ['SUPERADMIN', 'ADMIN_BPS'], true);
  $isKominfo = $namaRoleSidebar === 'ADMIN_KOMINFO';
  $isOpd = $namaRoleSidebar === 'ADMIN_OPD';
  $hasImpersonateStop = \Illuminate\Support\Facades\Route::has('impersonate.stop');

  $urlOpdPembina = \Illuminate\Support\Facades\Route::has('master.opd_pembina.index')
      ? route('master.opd_pembina.index')
      : 'javascript:void(0);';
  $urlPeriodeTenggat = \Illuminate\Support\Facades\Route::has('master.periode_tenggat.index')
      ? route('master.periode_tenggat.index')
      : 'javascript:void(0);';
  $urlAcuanRomantik = \Illuminate\Support\Facades\Route::has('master.acuan_romantik.index')
      ? route('master.acuan_romantik.index')
      : 'javascript:void(0);';
  $isMasterSection = request()->routeIs('master.*');
  $isOpdPembinaActive = request()->routeIs('master.opd_pembina.*');
  $isPeriodeTenggatActive = request()->routeIs('master.periode_tenggat.*');
  $isAcuanRomantikActive = request()->routeIs('master.acuan_romantik.*');

  $hasKegiatanRoute = \Illuminate\Support\Facades\Route::has('kegiatan.index');
  $hasMetadataRoute = \Illuminate\Support\Facades\Route::has('metadata.edit');
  $idPengajuanAktif = \Illuminate\Support\Facades\Schema::hasTable('tr_pengajuan_metadata')
      ? (\Illuminate\Support\Facades\DB::table('tr_pengajuan_metadata')->value('id_pengajuan') ?? 1)
      : 1;
  $urlKegiatanStatistik = $hasKegiatanRoute
      ? route('kegiatan.index')
      : ($hasMetadataRoute ? route('metadata.edit', ['pengajuan' => $idPengajuanAktif]) : 'javascript:void(0);');
  $isMetadataSection = request()->routeIs('kegiatan.*', 'metadata.*');
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu bps-sidebar-rumput">
  <!-- Brand Logo -->
  <div class="app-brand demo py-3 px-4">
    <a href="{{ route('beranda') }}" class="app-brand-link">
      <div class="d-flex align-items-center justify-content-center rounded-3 shadow-sm"
           style="width: 38px; height: 38px; background: #FFFFFF;">
        <i class="bx bx-bar-chart-alt-2 fs-4" style="color: #2E8B57;"></i>
      </div>
      <div class="d-flex flex-column ms-2">
        <span class="fw-bold text-uppercase text-white"
              style="font-size: 0.96rem; letter-spacing: 0.5px; line-height: 1.1;">
          PORTAL BPS
        </span>
        <small style="font-size: 0.68rem; color: rgba(255, 255, 255, 0.90);">Metadata Kota Madiun</small>
      </div>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
      <i class="bx bx-chevron-left bx-sm align-middle text-white"></i>
    </a>
  </div>

  <!-- Daftar Menu -->
  <ul class="menu-inner py-2">
    <!-- 1. UTAMA -->
    <li class="menu-header small text-uppercase mt-1 mb-0">
      <span class="menu-header-text">UTAMA</span>
    </li>

    <li class="menu-item {{ request()->routeIs('beranda') ? 'active' : '' }}">
      <a href="{{ route('beranda') }}" class="menu-link">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <div>Dashboard</div>
      </a>
    </li>

    <li class="menu-item">
      <a href="javascript:void(0);" class="menu-link">
        <i class="menu-icon tf-icons bx bx-bell"></i>
        <div>Notifikasi & Tenggat</div>
      </a>
    </li>

    <li class="menu-item">
      <a href="javascript:void(0);" class="menu-link">
        <i class="menu-icon tf-icons bx bx-chat"></i>
        <div>Live Chat & WA</div>
      </a>
    </li>

    <!-- 2. MANAJEMEN METADATA -->
    <li class="menu-header small text-uppercase mt-2 mb-0">
      <span class="menu-header-text">MANAJEMEN METADATA</span>
    </li>

    @if($isBpsOrSuper)
      <li class="menu-item {{ $isMasterSection ? 'active open' : '' }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="menu-icon tf-icons bx bx-data"></i>
          <div>Data Master</div>
        </a>
        <ul class="menu-sub">
          <li class="menu-item {{ $isOpdPembinaActive ? 'active' : '' }}">
            <a href="{{ $urlOpdPembina }}" class="menu-link">
              <i class="bx bx-buildings me-2"></i> Data OPD & Pembina
            </a>
          </li>
          <li class="menu-item {{ $isPeriodeTenggatActive ? 'active' : '' }}">
            <a href="{{ $urlPeriodeTenggat }}" class="menu-link">
              <i class="bx bx-calendar-event me-2"></i> Periode & Tenggat
            </a>
          </li>
          <li class="menu-item {{ $isAcuanRomantikActive ? 'active' : '' }}">
            <a href="{{ $urlAcuanRomantik }}" class="menu-link">
              <i class="bx bx-book-bookmark me-2"></i> Acuan Romantik
            </a>
          </li>
          <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link">
              <i class="bx bx-library me-2"></i> Kamus SDSN 2025
            </a>
          </li>
        </ul>
      </li>

      <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link">
          <i class="menu-icon tf-icons bx bx-group"></i>
          <div>Manajemen Pengguna</div>
        </a>
      </li>
    @endif

    <li class="menu-item {{ $isMetadataSection ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-file"></i>
        <div>Pengelolaan Metadata</div>
      </a>
      <ul class="menu-sub">
        @if($isBpsOrSuper || $isOpd)
          <li class="menu-item {{ $isMetadataSection ? 'active' : '' }}">
            <a href="{{ $urlKegiatanStatistik }}" class="menu-link">
              <i class="bx bx-briefcase-alt-2 me-2"></i> Kegiatan Statistik
            </a>
          </li>
        @endif
        @if($isBpsOrSuper || $isKominfo)
          <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link">
              <i class="bx bx-check-shield me-2"></i> Pemeriksaan & Revisi
            </a>
          </li>
          <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link">
              <i class="bx bx-cloud-upload me-2"></i> Status Entry INDAH
            </a>
          </li>
        @endif
        @if($isOpd)
          <li class="menu-item">
            <a href="javascript:void(0);" class="menu-link">
              <i class="bx bx-history me-2"></i> Riwayat Revisi
            </a>
          </li>
        @endif
      </ul>
    </li>

    <!-- 3. LAPORAN & SISTEM -->
    <li class="menu-header small text-uppercase mt-2 mb-0">
      <span class="menu-header-text">LAPORAN & SISTEM</span>
    </li>

    @if($isBpsOrSuper)
      <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link">
          <i class="menu-icon tf-icons bx bx-printer"></i>
          <div>Laporan Monev</div>
        </a>
      </li>
    @endif

    <li class="menu-item">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons bx bx-shield-quarter"></i>
        <div>Pengaturan Akun</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item">
          <a href="javascript:void(0);" class="menu-link">
            <i class="bx bx-user-circle me-2"></i> Profil & Ubah Password
          </a>
        </li>
        @if($isBpsOrSuper && !session()->has('impersonator_id'))
          <li class="menu-item">
            <a href="javascript:void(0);"
               class="menu-link"
               data-bs-toggle="modal"
               data-bs-target="#modalImpersonateAkun">
              <i class="bx bx-id-card me-2"></i> Impersonate / Switch Profile
            </a>
          </li>
        @endif
      </ul>
    </li>
  </ul>

  <!-- Footer Status Akun -->
  <div class="sb-bps-footer mt-auto">
    <div class="sb-status-label">Status Akun</div>
    <div class="sb-status-card">
      <div class="sb-status-avatar">{{ $inisialAkun }}</div>
      <div style="min-width: 0; flex: 1;">
        <div class="sb-status-name">{{ $namaAkun }}</div>
        <span class="sb-status-active">
          <span class="sb-status-dot"></span> Aktif
        </span>
      </div>
    </div>

    @if(session()->has('impersonator_id') && $hasImpersonateStop)
      <form method="POST" action="{{ route('impersonate.stop') }}" class="mt-2">
        @csrf
        <button type="submit"
                class="btn btn-sm w-100 d-flex align-items-center justify-content-center gap-1 fw-semibold text-white"
                style="background: #C62828; border: none; border-radius: 8px;">
          <i class="bx bx-log-out-circle fs-6"></i> Kembali ke Admin BPS
        </button>
      </form>
    @endif
  </div>
</aside>
