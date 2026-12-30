<style>
  :root {
    --bps-sidebar-w: 260px;
    --bps-sidebar-collapsed-w: 76px;
  }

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

  aside#layout-menu.layout-menu.menu.bps-sidebar-rumput,
  aside#layout-menu.bg-menu-theme.bps-sidebar-rumput {
    position: fixed !important;
    top: 0;
    left: 0;
    bottom: 0;
    width: var(--bps-sidebar-w);
    z-index: 1050;
    background:
      radial-gradient(ellipse at 20% 0%, rgba(115, 201, 130, 0.28) 0%, transparent 56%),
      linear-gradient(180deg, #EDF8EE 0%, #DFF1E1 56%, #CCE7D0 100%) !important;
    background-color: #E2F2E4 !important;
    border: none !important;
    border-radius: 0 !important;
    box-shadow: 12px 0 28px rgba(20, 69, 43, 0.26), 4px 0 12px rgba(30, 86, 49, 0.16) !important;
    color: #122747 !important;
    display: flex !important;
    flex-direction: column !important;
    margin: 0 !important;
    overflow: visible !important;
    transition: width 0.2s ease, transform 0.2s ease !important;
  }

  @media (min-width: 1200px) {
    .layout-menu-fixed .layout-page,
    .layout-page {
      padding-left: var(--bps-sidebar-w) !important;
      transition: padding-left 0.2s ease !important;
    }

    /* Mode mini (ikon saja) */
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput {
      width: var(--bps-sidebar-collapsed-w) !important;
    }
    html.bps-sidebar-collapsed .layout-menu-fixed .layout-page,
    html.bps-sidebar-collapsed .layout-page {
      padding-left: var(--bps-sidebar-collapsed-w) !important;
    }
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput .app-brand {
      padding: 0.75rem 0.5rem !important;
      justify-content: center !important;
    }
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput .app-brand-text-wrap,
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput .menu-header,
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput .menu-label,
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput .menu-sub,
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput .sb-status-label,
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput .sb-status-info,
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput .sb-bps-footer form {
      display: none !important;
    }
    /* Paksa ikon & link tetap tampil saat mini */
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput .menu-inner,
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput .menu-inner > .menu-item {
      width: 100% !important;
      min-width: 0 !important;
      padding-left: 0 !important;
      padding-right: 0 !important;
    }
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput .menu-item {
      display: block !important;
    }
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput .menu-inner > .menu-item > .menu-link {
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      width: 52px !important;
      min-width: 0 !important;
      padding: 0.62rem 0 !important;
      margin: 4px auto !important;
    }
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput .menu-inner > .menu-item > .menu-link i.menu-icon {
      display: inline-flex !important;
      margin: 0 !important;
      font-size: 1.25rem !important;
      color: #2E8B57 !important;
    }
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput .menu-inner > .menu-item.active::before {
      display: none !important;
    }
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput .sb-bps-footer {
      padding-left: 8px !important;
      padding-right: 8px !important;
    }
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput .sb-status-card {
      justify-content: center !important;
      padding: 6px !important;
    }
    html.bps-sidebar-collapsed aside#layout-menu.bps-sidebar-rumput .menu-toggle::after {
      display: none !important;
    }

    /* Mode tutup total ke kiri */
    html.bps-sidebar-hidden aside#layout-menu.bps-sidebar-rumput {
      transform: translateX(-100%) !important;
      box-shadow: none !important;
    }
    html.bps-sidebar-hidden .layout-menu-fixed .layout-page,
    html.bps-sidebar-hidden .layout-page {
      padding-left: 0 !important;
    }
  }

  .bps-sidebar-collapse-btn {
    position: absolute;
    top: 22px;
    right: -13px;
    width: 26px;
    height: 26px;
    border-radius: 999px;
    border: 1.5px solid #2E8B57;
    background: #FFFFFF;
    color: #1E5631;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 3px 10px rgba(20, 69, 43, 0.24);
    cursor: pointer;
    z-index: 1065;
    padding: 0;
  }
  .bps-sidebar-collapse-btn:hover {
    background: #1E5631;
    color: #FFFFFF;
  }
  html.bps-sidebar-collapsed .bps-sidebar-collapse-btn i {
    transform: rotate(180deg);
  }
  @media (max-width: 1199.98px) {
    .bps-sidebar-collapse-btn { display: none; }
  }

  aside#layout-menu.bps-sidebar-rumput .menu-inner,
  aside#layout-menu.bps-sidebar-rumput .menu-block {
    background: transparent !important;
  }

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
    overflow-x: hidden;
  }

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

  aside#layout-menu.bps-sidebar-rumput .menu-item > .menu-link {
    background: rgba(255, 255, 255, 0.78) !important;
    color: #133824 !important;
    border: 1px solid rgba(72, 179, 111, 0.24) !important;
    border-radius: 10px !important;
    margin: 3px 11px !important;
    padding: 0.58rem 0.88rem !important;
    font-weight: 500;
  }
  aside#layout-menu.bps-sidebar-rumput .menu-item > .menu-link:hover {
    background: #FFFFFF !important;
    border-color: rgba(46, 139, 87, 0.45) !important;
    color: #1E5631 !important;
  }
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
    opacity: 1 !important;
  }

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
  aside#layout-menu.bps-sidebar-rumput .menu-sub .menu-item.active > .menu-link {
    background: linear-gradient(125deg, #2E8B57 0%, #48B36F 100%) !important;
    color: #FFFFFF !important;
    font-weight: 600;
  }
  aside#layout-menu.bps-sidebar-rumput .menu-sub .menu-item.active > .menu-link i {
    color: #FFFFFF !important;
  }

  aside#layout-menu.bps-sidebar-rumput .sb-bps-footer {
    position: relative;
    z-index: 20;
    padding: 12px 14px 16px !important;
    border-top: 1px solid #B6D8BC !important;
    background: transparent !important;
  }
  aside#layout-menu.bps-sidebar-rumput .sb-status-label {
    font-size: 0.70rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #1E5631;
    font-weight: 800;
    margin-bottom: 8px;
  }
  aside#layout-menu.bps-sidebar-rumput .sb-status-card {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 11px;
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.28) !important;
    border: 1.5px solid #2E8B57 !important;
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
    background: #0093DD;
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
  $isKominfo = in_array($namaRoleSidebar, ['WALIDATA', 'ADMIN_KOMINFO'], true);
  $isOpd = in_array($namaRoleSidebar, ['PRODUSEN_DATA', 'ADMIN_OPD'], true);
  $hasImpersonateStop = \Illuminate\Support\Facades\Route::has('impersonate.stop');

  $urlNotifikasi = \Illuminate\Support\Facades\Route::has('notifikasi.index') ? route('notifikasi.index') : 'javascript:void(0);';
  $isNotifikasiActive = request()->routeIs('notifikasi.*');

  $urlLiveChat = \Illuminate\Support\Facades\Route::has('chat.index') ? route('chat.index') : 'javascript:void(0);';
  $isLiveChatActive = request()->routeIs('chat.*');

  $urlProfilAkun = \Illuminate\Support\Facades\Route::has('akun.profil') ? route('akun.profil') : 'javascript:void(0);';
  $urlImpersonateAkun = \Illuminate\Support\Facades\Route::has('akun.impersonate') ? route('akun.impersonate') : 'javascript:void(0);';
  $isProfilActive = request()->routeIs('akun.profil');
  $isImpersonateActive = request()->routeIs('akun.impersonate');
  $isAkunSection = request()->routeIs('akun.*');

  $urlOpdPembina = \Illuminate\Support\Facades\Route::has('master.opd_pembina.index') ? route('master.opd_pembina.index') : 'javascript:void(0);';
  $urlPeriodeTenggat = \Illuminate\Support\Facades\Route::has('master.periode_tenggat.index') ? route('master.periode_tenggat.index') : 'javascript:void(0);';
  $urlAcuanRomantik = \Illuminate\Support\Facades\Route::has('master.acuan_romantik.index') ? route('master.acuan_romantik.index') : 'javascript:void(0);';
  $isMasterSection = request()->routeIs('master.*');
  $isOpdPembinaActive = request()->routeIs('master.opd_pembina.*');
  $isPeriodeTenggatActive = request()->routeIs('master.periode_tenggat.*');
  $isAcuanRomantikActive = request()->routeIs('master.acuan_romantik.*');

  $urlPemeriksaanRevisi = \Illuminate\Support\Facades\Route::has('metadata.pemeriksaan.index') ? route('metadata.pemeriksaan.index') : 'javascript:void(0);';
  $urlStatusIndah = \Illuminate\Support\Facades\Route::has('metadata.indah.index') ? route('metadata.indah.index') : 'javascript:void(0);';
  $isPemeriksaanActive = request()->routeIs('metadata.pemeriksaan.*');
  $isIndahActive = request()->routeIs('metadata.indah.*');

  $hasKegiatanRoute = \Illuminate\Support\Facades\Route::has('kegiatan.index');
  $hasMetadataRoute = \Illuminate\Support\Facades\Route::has('metadata.edit');
  $idPengajuanAktif = \Illuminate\Support\Facades\Schema::hasTable('tr_pengajuan_metadata')
      ? (\Illuminate\Support\Facades\DB::table('tr_pengajuan_metadata')->value('id_pengajuan') ?? 1)
      : 1;
  $urlKegiatanStatistik = $hasKegiatanRoute ? route('kegiatan.index') : ($hasMetadataRoute ? route('metadata.edit', ['pengajuan' => $idPengajuanAktif]) : 'javascript:void(0);');
  $isKegiatanActive = request()->routeIs('kegiatan.*') || (request()->routeIs('metadata.*') && ! $isPemeriksaanActive && ! $isIndahActive);
  $isMetadataSection = $isKegiatanActive || $isPemeriksaanActive || $isIndahActive;
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu bps-sidebar-rumput">
  <button type="button" id="bpsSidebarCollapseBtn" class="bps-sidebar-collapse-btn" title="Tutup / Buka Sidebar" aria-label="Tutup atau buka sidebar">
    <i class="bx bx-chevron-left fs-5"></i>
  </button>

  <div class="app-brand demo py-3 px-4">
    <a href="{{ route('beranda') }}" class="app-brand-link">
      <div class="d-flex align-items-center justify-content-center rounded-3 shadow-sm" style="width:38px;height:38px;background:#FFFFFF;flex-shrink:0;">
        <img src="{{ asset('assets/img/bps-logo.jpg') }}" alt="Logo BPS" style="width:32px;height:32px;object-fit:contain;">
      </div>
      <div class="d-flex flex-column ms-2 app-brand-text-wrap">
        <span class="fw-bold text-uppercase text-white" style="font-size:0.96rem;letter-spacing:0.5px;line-height:1.1;">PORTAL BPS</span>
        <small style="font-size:0.68rem;color:rgba(255,255,255,0.90);">Metadata Kota Madiun</small>
      </div>
    </a>
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
      <i class="bx bx-chevron-left bx-sm align-middle text-white"></i>
    </a>
  </div>

  <ul class="menu-inner py-2">
    <li class="menu-item mt-1 {{ request()->routeIs('beranda') ? 'active' : '' }}">
      <a href="{{ route('beranda') }}" class="menu-link" title="Dashboard">
        <i class="menu-icon tf-icons bx bx-home-circle"></i>
        <span class="menu-label">Dashboard</span>
      </a>
    </li>

    <li class="menu-header small text-uppercase mt-2 mb-0"><span class="menu-header-text">AKTIVITAS &amp; KOMUNIKASI</span></li>
    <li class="menu-item {{ $isNotifikasiActive ? 'active' : '' }}">
      <a href="{{ $urlNotifikasi }}" class="menu-link" title="Notifikasi & Pengingat">
        <i class="menu-icon tf-icons bx bx-bell"></i>
        <span class="menu-label">Notifikasi &amp; Pengingat</span>
      </a>
    </li>
    <li class="menu-item {{ $isLiveChatActive ? 'active' : '' }}">
      <a href="{{ $urlLiveChat }}" class="menu-link" title="Live Chat & WA">
        <i class="menu-icon tf-icons bx bx-chat"></i>
        <span class="menu-label">Live Chat &amp; WA</span>
      </a>
    </li>

    <li class="menu-header small text-uppercase mt-2 mb-0"><span class="menu-header-text">MANAJEMEN METADATA</span></li>
    @if($isBpsOrSuper)
      <li class="menu-item {{ $isMasterSection ? 'active open' : '' }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle" title="Data Master">
          <i class="menu-icon tf-icons bx bx-data"></i>
          <span class="menu-label">Data Master</span>
        </a>
        <ul class="menu-sub">
          <li class="menu-item {{ $isOpdPembinaActive ? 'active' : '' }}"><a href="{{ $urlOpdPembina }}" class="menu-link"><i class="bx bx-buildings me-2"></i><span class="menu-label">Data OPD &amp; Pembina</span></a></li>
          <li class="menu-item {{ $isPeriodeTenggatActive ? 'active' : '' }}"><a href="{{ $urlPeriodeTenggat }}" class="menu-link"><i class="bx bx-calendar-event me-2"></i><span class="menu-label">Periode &amp; Tenggat</span></a></li>
          <li class="menu-item {{ $isAcuanRomantikActive ? 'active' : '' }}"><a href="{{ $urlAcuanRomantik }}" class="menu-link"><i class="bx bx-book-bookmark me-2"></i><span class="menu-label">Acuan Romantik</span></a></li>
          <li class="menu-item"><a href="javascript:void(0);" class="menu-link"><i class="bx bx-library me-2"></i><span class="menu-label">Kamus SDSN 2025</span></a></li>
        </ul>
      </li>
      <li class="menu-item {{ request()->routeIs('manajemen_pengguna.*') ? 'active' : '' }}">
        <a href="{{ route('manajemen_pengguna.index') }}" class="menu-link" title="Manajemen Pengguna">
          <i class="menu-icon tf-icons bx bx-group"></i>
          <span class="menu-label">Manajemen Pengguna</span>
        </a>
      </li>
    @endif

    <li class="menu-item {{ $isMetadataSection ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle" title="Pengelolaan Metadata">
        <i class="menu-icon tf-icons bx bx-file"></i>
        <span class="menu-label">Pengelolaan Metadata</span>
      </a>
      <ul class="menu-sub">
        @if($isBpsOrSuper || $isOpd)
          <li class="menu-item {{ $isKegiatanActive ? 'active' : '' }}"><a href="{{ $urlKegiatanStatistik }}" class="menu-link"><i class="bx bx-briefcase-alt-2 me-2"></i><span class="menu-label">Kegiatan Statistik</span></a></li>
        @endif
        @if($isBpsOrSuper || $isKominfo)
          <li class="menu-item {{ $isPemeriksaanActive ? 'active' : '' }}"><a href="{{ $urlPemeriksaanRevisi }}" class="menu-link"><i class="bx bx-check-shield me-2"></i><span class="menu-label">Pemeriksaan &amp; Revisi</span></a></li>
          <li class="menu-item {{ $isIndahActive ? 'active' : '' }}"><a href="{{ $urlStatusIndah }}" class="menu-link"><i class="bx bx-cloud-upload me-2"></i><span class="menu-label">Status Entry INDAH</span></a></li>
        @endif
        @if($isOpd)
          <li class="menu-item"><a href="javascript:void(0);" class="menu-link"><i class="bx bx-history me-2"></i><span class="menu-label">Riwayat Revisi</span></a></li>
        @endif
      </ul>
    </li>

    <li class="menu-header small text-uppercase mt-2 mb-0"><span class="menu-header-text">LAPORAN &amp; SISTEM</span></li>
    @if($isBpsOrSuper)
      <li class="menu-item"><a href="javascript:void(0);" class="menu-link" title="Laporan Monev"><i class="menu-icon tf-icons bx bx-printer"></i><span class="menu-label">Laporan Monev</span></a></li>
    @endif
    <li class="menu-item {{ $isAkunSection ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle" title="Pengaturan Akun">
        <i class="menu-icon tf-icons bx bx-shield-quarter"></i>
        <span class="menu-label">Pengaturan Akun</span>
      </a>
      <ul class="menu-sub">
        <li class="menu-item {{ $isProfilActive ? 'active' : '' }}"><a href="{{ $urlProfilAkun }}" class="menu-link"><i class="bx bx-user-circle me-2"></i><span class="menu-label">Profil &amp; Ubah Password</span></a></li>
        @if($isBpsOrSuper && !session()->has('impersonator_id'))
          <li class="menu-item {{ $isImpersonateActive ? 'active' : '' }}"><a href="{{ $urlImpersonateAkun }}" class="menu-link"><i class="bx bx-id-card me-2"></i><span class="menu-label">Impersonate / Switch Profile</span></a></li>
        @endif
      </ul>
    </li>
  </ul>

  <div class="sb-bps-footer mt-auto">
    <div class="sb-status-label">Status Akun</div>
    <div class="sb-status-card">
      <div class="sb-status-avatar">{{ $inisialAkun }}</div>
      <div class="sb-status-info" style="min-width:0;flex:1;">
        <div class="sb-status-name">{{ $namaAkun }}</div>
        <span class="sb-status-active"><span class="sb-status-dot"></span> Aktif</span>
      </div>
    </div>
    @if(session()->has('impersonator_id') && $hasImpersonateStop)
      <form method="POST" action="{{ route('impersonate.stop') }}" class="mt-2">
        @csrf
        <button type="submit" class="btn btn-sm w-100 d-flex align-items-center justify-content-center gap-1 fw-semibold text-white" style="background:#C62828;border:none;border-radius:8px;">
          <i class="bx bx-log-out-circle fs-6"></i> Kembali ke Admin BPS
        </button>
      </form>
    @endif
  </div>
</aside>

<script>
  (function () {
    const STORAGE_KEY = 'bps_sidebar_collapsed';
    const root = document.documentElement;
    const btn = document.getElementById('bpsSidebarCollapseBtn');

    function syncClass(collapsed) {
      root.classList.toggle('bps-sidebar-collapsed', collapsed && window.innerWidth >= 1200);
    }

    try {
      if (localStorage.getItem(STORAGE_KEY) === '1' && window.innerWidth >= 1200) {
        syncClass(true);
      }
    } catch (e) {}

    btn?.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      const next = !root.classList.contains('bps-sidebar-collapsed');
      syncClass(next);
      try { localStorage.setItem(STORAGE_KEY, next ? '1' : '0'); } catch (err) {}
    });

    window.addEventListener('resize', function () {
      let saved = false;
      try { saved = localStorage.getItem(STORAGE_KEY) === '1'; } catch (e) {}
      syncClass(saved);
    });
  })();
</script>