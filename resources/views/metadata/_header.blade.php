<style>
  .bps-meta-wrap {
    width: 100%;
    max-width: 100%;
    min-width: 0;
    box-sizing: border-box;
  }
  .bps-meta-wrap .text-success { color: #146C1E !important; }
  .bps-meta-wrap .btn {
    text-transform: none !important;
    letter-spacing: 0 !important;
  }
  .bps-meta-wrap .btn-success {
    background-color: #146C1E !important;
    border-color: #146C1E !important;
    color: #FFFFFF !important;
  }
  .bps-meta-wrap .btn-success:hover {
    background-color: #0F5317 !important;
    border-color: #0F5317 !important;
  }
  .bps-meta-wrap .btn-outline-success {
    color: #146C1E !important;
    border-color: #146C1E !important;
  }
  .bps-meta-wrap .btn-outline-success:hover {
    background-color: #146C1E !important;
    border-color: #146C1E !important;
    color: #FFFFFF !important;
  }
  .bps-meta-wrap .nav-tabs .nav-link {
    text-transform: none !important;
    letter-spacing: 0 !important;
  }
  .bps-meta-wrap .nav-tabs .nav-link.active {
    color: #146C1E !important;
    font-weight: 700;
    border-bottom: 3px solid #146C1E !important;
  }
  .bps-meta-wrap .nav-tabs .nav-link:hover {
    color: #146C1E !important;
  }

  /* Alert notifikasi kontras tinggi */
  .bps-alert {
    border-radius: 8px;
    padding: 12px 16px;
    font-size: 0.90rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 2px 6px rgba(20, 108, 30, 0.08);
  }
  .bps-alert i.bx {
    font-size: 1.25rem;
    flex-shrink: 0;
  }
  .bps-alert-success {
    background-color: #E6F5E8 !important;
    border: 1px solid #96CFA0 !important;
    border-left: 5px solid #146C1E !important;
    color: #0F5317 !important;
  }
  .bps-alert-danger {
    background-color: #FCEBEC !important;
    border: 1px solid #E6A8AD !important;
    border-left: 5px solid #B02A37 !important;
    color: #842029 !important;
  }

  /* Gaya Lembar Formulir Digital BPS */
  .bps-doc-sheet {
    background: #FFFFFF;
    border: 1px solid #C8DEC9;
    border-radius: 10px;
    overflow: hidden;
    max-width: 100%;
    min-width: 0;
  }
  .bps-doc-kop {
    background: linear-gradient(90deg, #F3FAF4 0%, #FFFFFF 100%);
    border-bottom: 2px solid #146C1E;
    padding: 14px 20px;
    overflow: hidden;
  }
  .bps-kop-right {
    display: flex;
    align-items: center;
    gap: 14px;
  }
  .bps-kop-logo {
    height: 62px;
    width: auto;
    object-fit: contain;
    mix-blend-mode: multiply;
    margin: 0;
  }
  .bps-doc-badge {
    border: 1.5px solid #146C1E;
    color: #146C1E;
    font-weight: 800;
    font-size: 0.78rem;
    padding: 4px 10px;
    border-radius: 6px;
    background: #EDF8EE;
  }
  .bps-blok-bar {
    background: #146C1E;
    color: #FFFFFF;
    font-weight: 700;
    font-size: 0.84rem;
    letter-spacing: 0.04em;
    padding: 7px 14px;
    border-radius: 6px;
    margin: 18px 0 12px;
    text-transform: uppercase;
  }
  .bps-no {
    display: inline-block;
    min-width: 34px;
    font-weight: 700;
    color: #146C1E;
  }
  .bps-table-form th {
    background: #EDF8EE !important;
    color: #14452B !important;
    font-size: 0.76rem;
    vertical-align: middle;
    text-align: center;
    border: 1px solid #BBD8BE !important;
  }
  .bps-table-form td {
    font-size: 0.80rem;
    vertical-align: top;
    border: 1px solid #D9EAD9 !important;
  }
  .bps-table-num th {
    background: #DFF1E1 !important;
    font-weight: 700;
    font-size: 0.74rem;
    padding: 4px !important;
  }
  .bps-ttd-box {
    border-top: 1px dashed #B6D8BC;
    margin-top: 20px;
    padding-top: 14px;
  }
</style>

@php
  $aktifTab = request()->routeIs('metadata.ms_variabel')
      ? 'variabel'
      : (request()->routeIs('metadata.ms_indikator') ? 'indikator' : 'kegiatan');
@endphp

{{-- Bar Aksi Atas --}}
<div class="card border-0 shadow-sm mb-3">
  <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <h5 class="mb-1 fw-bold text-success">Pengelolaan Metadata Statistik Sektoral</h5>
      <small class="text-muted">
        Status: <span class="badge bg-label-success">{{ $pengajuan->status }}</span>
        @unless($canEdit) · <strong>Terkunci (Mode Baca)</strong> @endunless
      </small>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
      @if($canEdit && $versiSebelumnya->isNotEmpty())
        <form method="POST" action="{{ route('metadata.copy', $pengajuan->id_pengajuan) }}" class="d-flex gap-1">
          @csrf
          <select name="sumber_id" class="form-select form-select-sm" style="width: auto;">
            @foreach($versiSebelumnya as $v)
              <option value="{{ $v->id_pengajuan }}">Tahun {{ $v->tahun }} · v{{ $v->versi }}</option>
            @endforeach
          </select>
          <button type="submit" class="btn btn-sm btn-outline-secondary">Salin Tahun Lalu</button>
        </form>
      @endif
      <a href="{{ route('metadata.download', [$pengajuan->id_pengajuan, 'word']) }}?tab={{ $aktifTab }}" class="btn btn-sm btn-outline-success">
        <i class="bx bxs-file-doc me-1"></i> Unduh Word
      </a>
      <a href="{{ route('metadata.download', [$pengajuan->id_pengajuan, 'pdf']) }}?tab={{ $aktifTab }}" class="btn btn-sm btn-outline-danger">
        <i class="bx bxs-file-pdf me-1"></i> Unduh PDF
      </a>
      @if($canEdit)
        <form method="POST" action="{{ route('metadata.submit', $pengajuan->id_pengajuan) }}">
          @csrf
          <button type="submit" class="btn btn-sm btn-success">
            <i class="bx bx-send me-1"></i> Kirim Pengajuan
          </button>
        </form>
      @endif
    </div>
  </div>
</div>

@if(session('success'))
  <div class="alert bps-alert bps-alert-success alert-dismissible fade show mb-3" role="alert">
    <i class="bx bx-check-circle"></i>
    <div class="flex-grow-1">{{ session('success') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
  </div>
@endif

@if(session('error'))
  <div class="alert bps-alert bps-alert-danger alert-dismissible fade show mb-3" role="alert">
    <i class="bx bx-error-circle"></i>
    <div class="flex-grow-1">{{ session('error') }}</div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
  </div>
@endif

{{-- Navigasi 3 Instrumen Inti --}}
<ul class="nav nav-tabs mb-3 flex-wrap">
  <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('metadata.ms_kegiatan') ? 'active' : '' }}"
       href="{{ route('metadata.ms_kegiatan', $pengajuan->id_pengajuan) }}">
      MS-Kegiatan (Blok I–VIII)
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('metadata.ms_variabel') ? 'active' : '' }}"
       href="{{ route('metadata.ms_variabel', $pengajuan->id_pengajuan) }}">
      MS-Variabel (12 Kolom · {{ $jumlahVariabel }})
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('metadata.ms_indikator') ? 'active' : '' }}"
       href="{{ route('metadata.ms_indikator', $pengajuan->id_pengajuan) }}">
      MS-Indikator (17 Kolom · {{ $jumlahIndikator }})
    </a>
  </li>
</ul>
