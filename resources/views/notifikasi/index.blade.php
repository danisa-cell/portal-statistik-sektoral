@extends('layouts.app')

@section('content')
@php
  $totalNotif = $notifRows->count();
  $menungguCount = $notifRows->where('kategori', 'menunggu')->count();
  $revisiCount = $notifRows->where('kategori', 'revisi')->count();
  $tenggatDekatCount = $periodeRows->filter(fn($p) => $p->sisa_hari !== null && $p->sisa_hari <= 7)->count();

  $urlPemeriksaan = \Illuminate\Support\Facades\Route::has('metadata.pemeriksaan.index')
      ? route('metadata.pemeriksaan.index') : 'javascript:void(0);';
  $urlIndah = \Illuminate\Support\Facades\Route::has('metadata.indah.index')
      ? route('metadata.indah.index') : 'javascript:void(0);';
  $urlMasterPeriode = \Illuminate\Support\Facades\Route::has('master.periode_tenggat.index')
      ? route('master.periode_tenggat.index') : 'javascript:void(0);';
@endphp

<style>
  .ntf-hero {
    background: #FFFFFF;
    color: #133824;
    border: 1px solid #CBE4D3;
    border-left: 4px solid #23864B;
    border-radius: 8px;
    padding: 16px 20px;
    box-shadow: 0 2px 8px rgba(19, 56, 36, 0.05);
  }
  .ntf-kpi {
    background: #FFFFFF;
    border: 1px solid #CBE4D3;
    border-top: 3px solid #23864B;
    border-radius: 8px;
    padding: 13px 16px;
    height: 100%;
  }
  .ntf-panel {
    background: #FFFFFF;
    border: 1px solid #CBE4D3;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(19, 56, 36, 0.04);
  }
  .ntf-panel-head {
    background: #F4FAF6;
    border-bottom: 1px solid #CBE4D3;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
  }

  /* Chip filter warna-warni */
  .ntf-chip {
    padding: 4px 11px;
    font-size: 0.75rem;
    font-weight: 700;
    border-radius: 999px;
    text-decoration: none;
    transition: all 0.14s ease;
    border: 1px solid transparent;
  }
  .ntf-chip-semua {
    background: #F1F5F9;
    color: #334155;
    border-color: #CBD5E1;
  }
  .ntf-chip-semua:hover, .ntf-chip-semua.active {
    background: #334155;
    color: #FFFFFF;
    border-color: #334155;
  }

  .ntf-chip-pending {
    background: #ECFDF3;
    color: #1B6E3D;
    border-color: #86EFAC;
  }
  .ntf-chip-pending:hover, .ntf-chip-pending.active {
    background: #23864B;
    color: #FFFFFF;
    border-color: #23864B;
  }

  .ntf-chip-menunggu {
    background: #FFFBEB;
    color: #B45309;
    border-color: #FCD34D;
  }
  .ntf-chip-menunggu:hover, .ntf-chip-menunggu.active {
    background: #D97706;
    color: #FFFFFF;
    border-color: #D97706;
  }

  .ntf-chip-revisi {
    background: #FEF2F2;
    color: #DC2626;
    border-color: #FCA5A5;
  }
  .ntf-chip-revisi:hover, .ntf-chip-revisi.active {
    background: #DC2626;
    color: #FFFFFF;
    border-color: #DC2626;
  }

  .ntf-chip-acc {
    background: #EFF6FF;
    color: #1D6FA5;
    border-color: #93C5FD;
  }
  .ntf-chip-acc:hover, .ntf-chip-acc.active {
    background: #1D6FA5;
    color: #FFFFFF;
    border-color: #1D6FA5;
  }

  .ntf-table {
    border-collapse: separate !important;
    border-spacing: 0 !important;
  }
  .ntf-table thead th {
    background: #23864B !important;
    color: #FFFFFF !important;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    border-bottom: 2px solid #1B6E3D !important;
    padding: 10px 12px;
    white-space: nowrap;
  }
  .ntf-table tbody td {
    padding: 12px;
    font-size: 0.83rem;
    border-bottom: 1px solid #E2EEE6 !important;
    vertical-align: middle;
  }
  .ntf-table tbody tr:last-child td {
    border-bottom: none !important;
  }
  .ntf-table tbody tr:hover td {
    background: #F3FAF5;
  }
  .ntf-btn-open {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 5px 10px;
    font-size: 0.76rem;
    font-weight: 600;
    border-radius: 6px;
    text-decoration: none;
    background: #EFF6FF;
    color: #1D6FA5;
    border: 1px solid #93C5FD;
    white-space: nowrap;
  }
  .ntf-btn-open:hover {
    background: #1D6FA5;
    color: #FFFFFF;
    border-color: #1D6FA5;
  }
  .ntf-due-item {
    padding: 13px 16px;
    border-bottom: 1px solid #E5EFE8;
  }
  .ntf-due-item:last-child {
    border-bottom: none;
  }
  .ntf-empty {
    padding: 32px 18px;
    text-align: center;
    color: #5C7266;
  }
</style>

<div class="container-fluid py-3">
  <div class="ntf-hero d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
      <div class="text-uppercase fw-bold mb-1" style="font-size:0.70rem;letter-spacing:0.08em;color:#23864B;">
        <i class="bx bx-bell me-1"></i> Aktivitas &amp; Komunikasi · BPS Kota Madiun
      </div>
      <h4 class="mb-1 fw-bold" style="color:#133824;">Notifikasi &amp; Pengingat</h4>
      <small class="text-muted">Pantauan status pengajuan metadata dan pengingat batas waktu periode.</small>
    </div>

    <div class="d-flex flex-wrap gap-2">
      <a href="{{ $urlPemeriksaan }}" class="btn btn-sm fw-semibold"
         style="background:#EFF6FF;color:#1D6FA5;border:1px solid #93C5FD;border-radius:6px;">
        <i class="bx bx-check-shield me-1"></i> Pemeriksaan &amp; Revisi
      </a>
      <a href="{{ $urlIndah }}" class="btn btn-sm text-white fw-semibold"
         style="background:#23864B;border:1px solid #1E7541;border-radius:6px;">
        <i class="bx bx-cloud-upload me-1"></i> Status Entry INDAH
      </a>
    </div>
  </div>

  <!-- KPI -->
  <div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3">
      <div class="ntf-kpi">
        <div class="small text-muted fw-semibold">Total Notifikasi</div>
        <div class="fs-4 fw-bold mt-1" style="color:#1B6E3D;">{{ $totalNotif }}</div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="ntf-kpi" style="border-top-color:#D99B26;">
        <div class="small text-muted fw-semibold">Menunggu ACC BPS</div>
        <div class="fs-4 fw-bold mt-1" style="color:#B45309;">{{ $menungguCount }}</div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="ntf-kpi" style="border-top-color:#DC2626;">
        <div class="small text-muted fw-semibold">Perlu Revisi</div>
        <div class="fs-4 fw-bold mt-1" style="color:#DC2626;">{{ $revisiCount }}</div>
      </div>
    </div>
    <div class="col-sm-6 col-xl-3">
      <div class="ntf-kpi" style="border-top-color:#1D6FA5;">
        <div class="small text-muted fw-semibold">Tenggat &le; 7 Hari</div>
        <div class="fs-4 fw-bold mt-1" style="color:#1D6FA5;">{{ $tenggatDekatCount }}</div>
      </div>
    </div>
  </div>

  <div class="row g-3 align-items-start">
    <!-- Tabel Notifikasi -->
    <div class="col-lg-8">
      <div class="ntf-panel">
        <div class="ntf-panel-head flex-wrap">
          <div class="fw-bold" style="color:#133824;">
            <i class="bx bx-list-ul me-1 text-success"></i> Aktivitas &amp; Pemberitahuan
          </div>
          <div class="d-flex flex-wrap gap-1">
            <a href="{{ route('notifikasi.index', ['filter' => 'semua']) }}" class="ntf-chip ntf-chip-semua {{ $filter === 'semua' ? 'active' : '' }}">Semua</a>
            <a href="{{ route('notifikasi.index', ['filter' => 'pending']) }}" class="ntf-chip ntf-chip-pending {{ $filter === 'pending' ? 'active' : '' }}">Perlu Tindak Lanjut</a>
            <a href="{{ route('notifikasi.index', ['filter' => 'menunggu']) }}" class="ntf-chip ntf-chip-menunggu {{ $filter === 'menunggu' ? 'active' : '' }}">Menunggu ACC</a>
            <a href="{{ route('notifikasi.index', ['filter' => 'revisi']) }}" class="ntf-chip ntf-chip-revisi {{ $filter === 'revisi' ? 'active' : '' }}">Revisi</a>
            <a href="{{ route('notifikasi.index', ['filter' => 'acc']) }}" class="ntf-chip ntf-chip-acc {{ $filter === 'acc' ? 'active' : '' }}">ACC BPS</a>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table ntf-table mb-0">
            <thead>
              <tr>
                <th class="text-center" style="width:52px;">No.</th>
                <th>Kegiatan / Pemberitahuan</th>
                <th class="text-center" style="width:155px;">Status</th>
                <th class="text-center" style="width:125px;">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($notifRows as $n)
                @php
                  $judulRaw = trim((string) $n->judul);
                  $judulTampil = preg_match('/^pengajuan\s*#/i', $judulRaw)
                      ? $judulRaw
                      : 'Pengajuan ' . preg_replace('/^pengajuan\s+/i', '', $judulRaw);
                  $pesanBersih = preg_replace('/^Pengajuan\s+Pengajuan\s+#/i', 'Pengajuan #', (string) $n->pesan);
                  $waktuTampil = ($n->waktu && $n->waktu !== '-') ? $n->waktu : 'Terbaru';
                @endphp
                <tr>
                  <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                  <td>
                    <div class="fw-bold" style="color:#133824;">{{ $judulTampil }}</div>
                    <div class="small text-muted">{{ $pesanBersih }}</div>
                    <div class="small text-secondary mt-1" style="font-size:0.73rem;">
                      <i class="bx bx-time-five me-1"></i>{{ $waktuTampil }}
                    </div>
                  </td>
                  <td class="text-center">
                    <span class="badge" style="background:{{ $n->bg }};color:{{ $n->accent }};border:1px solid {{ $n->accent }}44;padding:5px 9px;border-radius:999px;">
                      <i class="bx {{ $n->icon }} me-1"></i>{{ $n->tipe }}
                    </span>
                  </td>
                  <td class="text-center">
                    <a href="{{ $n->kategori === 'acc' ? $urlIndah : $urlPemeriksaan }}" class="ntf-btn-open">
                      <span>Buka</span>
                      <i class="bx bx-right-arrow-alt"></i>
                    </a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="ntf-empty">
                    <i class="bx bx-bell-off fs-2 d-block mb-1"></i>
                    Belum ada notifikasi pada filter ini.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Pengingat Tenggat -->
    <div class="col-lg-4">
      <div class="ntf-panel">
        <div class="ntf-panel-head">
          <div class="fw-bold" style="color:#133824;">
            <i class="bx bx-calendar-exclamation me-1 text-warning"></i> Pengingat Tenggat
          </div>
          <a href="{{ $urlMasterPeriode }}" class="small fw-semibold text-decoration-none" style="color:#23864B;">
            Atur Master
          </a>
        </div>

        @forelse($periodeRows as $p)
          <div class="ntf-due-item">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
              <div class="fw-bold small" style="color:#133824;">
                {{ $p->nama_periode ?? ($p->judul ?? ('Periode ' . ($p->tahun ?? date('Y')))) }}
              </div>
              <span class="badge bg-{{ $p->warna_badge }}">{{ $p->label_waktu }}</span>
            </div>
            <div class="small text-muted">
              <i class="bx bx-time me-1"></i>
              Batas: {{ $p->tanggal_tenggat ?? $p->batas_akhir ?? $p->tgl_tenggat ?? '-' }}
            </div>
          </div>
        @empty
          <div class="ntf-empty">
            <i class="bx bx-calendar-check fs-2 d-block mb-2" style="color:#23864B;"></i>
            <div class="fw-semibold small" style="color:#133824;">Belum ada jadwal tenggat aktif</div>
            <div class="small mt-1 mb-3">Tambahkan periode &amp; batas waktu agar countdown tampil di sini.</div>
            <a href="{{ $urlMasterPeriode }}" class="btn btn-sm text-white fw-semibold px-3"
               style="background:#23864B;border-radius:6px;">
              Atur Periode Tenggat
            </a>
          </div>
        @endforelse
      </div>
    </div>
  </div>
</div>
@endsection
