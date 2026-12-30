@extends('layouts.app')

@section('content')
@php
  $totalAkun = $users->count();
  $totalSuperadmin = ($roleCounts['SUPERADMIN'] ?? collect())->count();
  $totalWalidata = ($roleCounts['WALIDATA'] ?? collect())->count();
  $totalProdusen = ($roleCounts['PRODUSEN_DATA'] ?? collect())->count();
@endphp

<style>
  .imp-banner {
    background: #FFFFFF;
    color: #133824;
    border-radius: 6px;
    padding: 18px 22px;
    border: 1px solid #C5DEC9;
    border-left: 4px solid #23864B;
    box-shadow: 0 2px 8px rgba(19, 56, 36, 0.04);
  }
  .imp-eyebrow {
    font-size: .70rem;
    font-weight: 700;
    letter-spacing: .07em;
    text-transform: uppercase;
    color: #23864B;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 6px;
  }
  .imp-kpi {
    background: #FFFFFF;
    border: 1px solid #C5DEC9;
    border-top: 3px solid #23864B;
    border-radius: 6px;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .imp-panel {
    background: #FFFFFF;
    border: 1px solid #C5DEC9;
    border-radius: 6px;
    overflow: hidden;
  }
  .imp-table thead th {
    background: #23864B !important;
    color: #FFFFFF !important;
    font-size: .72rem;
    text-transform: uppercase;
    padding: 11px 12px;
    border-bottom: 2px solid #1B6E3D !important;
  }
  .imp-table tbody td {
    padding: 11px 12px;
    font-size: .84rem;
    border-bottom: 1px solid #C5DEC9 !important;
    vertical-align: middle;
  }
  .imp-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: #EAF6EE;
    color: #1B6E3D;
    border: 1.5px solid #23864B;
    font-size: .78rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .btn-imp-switch {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: 1.5px solid #23864B;
    background: #FFFFFF;
    color: #23864B;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  .btn-imp-switch:hover {
    background: #23864B;
    color: #FFFFFF;
  }
</style>

<div class="container-fluid py-3">
  <div class="imp-banner mb-3">
    <div class="imp-eyebrow">
      <i class="bx bx-transfer-alt"></i> Pengaturan Akun · BPS Kota Madiun
    </div>
    <h4 class="mb-1 fw-bold" style="color:#133824;">Impersonate / Switch Profile</h4>
    <div class="small text-muted">
      Superadmin dapat memantau seluruh akun pengguna (BPS, Kominfo, dan OPD) serta masuk ke akun mana pun tanpa kata sandi.
    </div>
  </div>

  @if(session('success') || session('error'))
    <div class="alert {{ session('error') ? 'alert-danger' : 'alert-success' }} py-2 px-3 small mb-3" style="border-radius:6px;">
      {{ session('error') ?? session('success') }}
    </div>
  @endif

  <div class="row g-3 mb-3">
    <div class="col-md-3">
      <div class="imp-kpi">
        <div>
          <div class="small text-muted fw-semibold">Total Akun</div>
          <div class="fs-4 fw-bold" style="color:#133824;">{{ $totalAkun }} <span class="fs-6 fw-normal text-muted">Akun</span></div>
        </div>
        <i class="bx bx-group fs-3 text-success"></i>
      </div>
    </div>
    <div class="col-md-3">
      <div class="imp-kpi">
        <div>
          <div class="small text-muted fw-semibold">SUPERADMIN</div>
          <div class="fs-4 fw-bold" style="color:#23864B;">{{ $totalSuperadmin }} <span class="fs-6 fw-normal text-muted">Akun</span></div>
        </div>
        <i class="bx bx-shield-quarter fs-3 text-success"></i>
      </div>
    </div>
    <div class="col-md-3">
      <div class="imp-kpi">
        <div>
          <div class="small text-muted fw-semibold">WALIDATA</div>
          <div class="fs-4 fw-bold" style="color:#23864B;">{{ $totalWalidata }} <span class="fs-6 fw-normal text-muted">Akun</span></div>
        </div>
        <i class="bx bx-building-house fs-3 text-success"></i>
      </div>
    </div>
    <div class="col-md-3">
      <div class="imp-kpi">
        <div>
          <div class="small text-muted fw-semibold">PRODUSEN DATA</div>
          <div class="fs-4 fw-bold" style="color:#23864B;">{{ $totalProdusen }} <span class="fs-6 fw-normal text-muted">Akun</span></div>
        </div>
        <i class="bx bx-buildings fs-3 text-success"></i>
      </div>
    </div>
  </div>

  <div class="imp-panel">
    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-color:#C5DEC9!important;">
      <div>
        <div class="fw-bold" style="color:#133824;">Daftar Akun Pengguna</div>
        <small class="text-muted">Pilih ikon switch di kolom Aksi untuk beralih sesi ke akun target.</small>
      </div>
      <form method="GET" action="{{ route('akun.impersonate') }}" class="d-flex gap-2" style="min-width:280px;">
        <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari nama, NIP, role, atau OPD...">
        <button type="submit" class="btn btn-sm text-white fw-semibold px-3" style="background:#23864B;border-radius:6px;">Cari</button>
      </form>
    </div>

    <div class="table-responsive">
      <table class="table imp-table mb-0">
        <thead>
          <tr>
            <th class="text-center" style="width:55px;">No.</th>
            <th>Nama Pengguna</th>
            <th>NIP</th>
            <th>Instansi / OPD</th>
            <th>Role Akses</th>
            <th class="text-center" style="width:140px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($users as $u)
            @php
              $parts = preg_split('/\s+/', trim((string) ($u->nama ?? '')));
              $init = strtoupper(mb_substr($parts[0] ?? 'A', 0, 1) . (isset($parts[1]) ? mb_substr($parts[1], 0, 1) : ''));
              $roleLabel = strtoupper((string) ($u->nama_role_join ?? 'USER'));
              $isSelf = (int) $u->id_pengguna === $currentId;
              $badgeStyle = match ($roleLabel) {
                  'SUPERADMIN' => 'background:#EAF6EE;color:#1B6E3D;border:1px solid #9AD0AE;',
                  'WALIDATA' => 'background:#E8F3FB;color:#1B5E8A;border:1px solid #A8CFE9;',
                  default => 'background:#F6F8F7;color:#334155;border:1px solid #CBD5E1;',
              };
            @endphp
            <tr>
              <td class="text-center text-muted fw-bold">{{ $loop->iteration }}</td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <span class="imp-avatar">{{ $init }}</span>
                  <span class="fw-semibold" style="color:#133824;">{{ $u->nama }}</span>
                  @if($isSelf)
                    <span class="badge bg-success">Anda</span>
                  @endif
                </div>
              </td>
              <td class="fw-semibold">{{ $u->nip }}</td>
              <td>{{ $u->nama_opd_join ?? 'BPS / Kominfo' }}</td>
              <td><span class="badge px-2 py-1" style="{{ $badgeStyle }}">{{ $roleLabel }}</span></td>
              <td class="text-center">
                @if($isSelf)
                  <span class="small text-muted">Akun Anda sendiri</span>
                @else
                  <button type="button"
                          class="btn-imp-switch btn-confirm-impersonate"
                          title="Masuk sebagai {{ $u->nama }}"
                          data-target-id="{{ $u->id_pengguna }}"
                          data-target-nama="{{ $u->nama }}"
                          data-target-role="{{ $roleLabel }}">
                    <i class="bx bx-log-in-circle fs-5"></i>
                  </button>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada akun pengguna yang cocok.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Modal Konfirmasi Masuk sebagai Akun Target --}}
<div class="modal fade" id="modalKonfirmasiImpersonate" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="{{ route('impersonate.start') }}" class="modal-content border-0" style="border-radius:8px;overflow:hidden;">
      @csrf
      <input type="hidden" name="target_id" id="imp_target_id">
      <div class="modal-body text-center p-4" style="background:#133824;color:#FFFFFF;">
        <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle"
             style="width:58px;height:58px;background:rgba(46,163,93,.2);color:#7CE0A3;">
          <i class="bx bx-user-check fs-2"></i>
        </div>
        <h5 class="fw-bold mb-2">Masuk sebagai <span id="imp_target_nama" style="color:#7CE0A3;">-</span>?</h5>
        <p class="small mb-4" style="color:#D8F3E2;">
          Anda akan beralih sesi sepenuhnya menjadi akun <strong id="imp_target_role">-</strong> ini tanpa perlu memasukkan password.
        </p>
        <div class="d-flex justify-content-center gap-2">
          <button type="button" class="btn btn-outline-light px-4" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn fw-semibold px-4 text-white" style="background:#23864B;">
            <i class="bx bx-log-in-circle me-1"></i> Ya, Masuk
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const modalEl = document.getElementById('modalKonfirmasiImpersonate');
  document.querySelectorAll('.btn-confirm-impersonate').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (!modalEl) return;
      document.getElementById('imp_target_id').value = btn.dataset.targetId || '';
      document.getElementById('imp_target_nama').textContent = btn.dataset.targetNama || '-';
      document.getElementById('imp_target_role').textContent = btn.dataset.targetRole || 'USER';
      if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }
    });
  });
});
</script>
@endsection
