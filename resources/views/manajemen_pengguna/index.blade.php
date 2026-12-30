@extends('layouts.app')

@section('content')
@php
  $penggunaRows = $rows->map(function ($r) {
      $idOpd = property_exists($r, 'id_opd')
          ? $r->id_opd
          : (property_exists($r, 'id_instansi_opd') ? $r->id_instansi_opd : null);

      $isAktif = property_exists($r, 'status')
          ? (strtolower((string) $r->status) === 'aktif')
          : (bool) (property_exists($r, 'aktif') ? $r->aktif : true);

      return [
          'id' => $r->id_pengguna,
          'update_url' => route('manajemen_pengguna.update', $r->id_pengguna),
          'nip' => (string) ($r->nip ?? ''),
          'nama' => (string) ($r->nama ?? ''),
          'email' => property_exists($r, 'email') ? (string) ($r->email ?? '') : '',
          'no_whatsapp' => property_exists($r, 'no_whatsapp') ? (string) ($r->no_whatsapp ?? '') : '',
          'id_role' => (int) ($r->id_role ?? 0),
          'id_opd' => $idOpd !== null && $idOpd !== '' ? (int) $idOpd : '',
          'aktif' => $isAktif,
      ];
  })->values();

  $totalAktif = $rows->filter(function ($r) {
      if (property_exists($r, 'status')) {
          return strtolower((string) $r->status) === 'aktif';
      }

      return (bool) (property_exists($r, 'aktif') ? $r->aktif : true);
  })->count();

  $roleCounts = $rows->groupBy(fn ($r) => strtoupper((string) (property_exists($r, 'nama_role_join') ? ($r->nama_role_join ?? 'LAINNYA') : 'LAINNYA')));
@endphp

<style>
  .mp-hero { background:#FFFFFF;color:#133824;border:1px solid #B9DEC5;border-left:4px solid #258A4E;border-radius:6px;padding:16px 20px; }
  .mp-kpi { background:#FFFFFF;border:1px solid #CBE4D3;border-top:3px solid #258A4E;border-radius:6px;padding:12px 16px; }
  .mp-panel { background:#FFFFFF;border:1px solid #CBE4D3;border-radius:6px;overflow:hidden; }
  .mp-table thead th { background:#23864B!important;color:#FFFFFF!important;font-size:.72rem;text-transform:uppercase;padding:10px 12px;border-bottom:2px solid #1B6E3D!important; }
  .mp-table tbody td { padding:11px 12px;font-size:.83rem;border-bottom:1px solid #C5DEC9!important;vertical-align:middle; }
  .btn-mp-green { background:#258A4E;color:#FFFFFF;border:1px solid #1E7541;border-radius:6px;font-weight:600; }
  .btn-mp-outline { background:#FFFFFF;color:#217C46;border:1px solid #8CC6A2;border-radius:6px;font-weight:600; }
  .mp-tab { border:1px solid #8CC6A2;border-radius:6px;padding:7px 14px;font-size:.83rem;font-weight:600;color:#217C46;background:#FFFFFF; }
  .mp-tab.active { background:#23864B;color:#FFFFFF;border-color:#1E7541; }
  .mp-icon-btn { width:30px;height:30px;display:inline-flex;align-items:center;justify-content:center;border-radius:5px;padding:0; }
  .mp-pwd-input::-ms-reveal,
  .mp-pwd-input::-ms-clear,
  .mp-pwd-input::-webkit-credentials-auto-fill-button {
    display: none !important;
  }
</style>

<div class="container-fluid py-3">
  <div class="mp-hero d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
      <div class="text-uppercase fw-bold mb-1" style="font-size:0.69rem;letter-spacing:0.08em;color:#23864B;">
        <i class="bx bx-group me-1"></i> Manajemen Metadata · BPS Kota Madiun
      </div>
      <h4 class="mb-1 fw-bold" style="color:#133824;">Manajemen Pengguna</h4>
      <small class="text-muted">Kelola akun berbasis NIP, kelompok role, dan matriks hak akses menu portal BPS.</small>
    </div>

    <button type="button" class="btn btn-mp-green px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahPengguna">
      <i class="bx bx-plus-circle me-1"></i> Tambah Pengguna
    </button>
  </div>

  <div class="d-flex flex-wrap gap-2 mb-3">
    <button type="button" class="mp-tab {{ $tab === 'data-pengguna' ? 'active' : '' }}" data-tab-target="pane-data-pengguna">
      <i class="bx bx-group me-1"></i> Data Pengguna
    </button>
    <button type="button" class="mp-tab {{ $tab === 'hak-akses' ? 'active' : '' }}" data-tab-target="pane-hak-akses">
      <i class="bx bx-shield-quarter me-1"></i> Hak Akses
    </button>
  </div>

  @if(session('success') || session('deleted') || session('error'))
    <div class="alert {{ session('error') ? 'alert-danger' : 'alert-success' }} py-2 px-3 small mb-3" style="border-radius:6px;">
      {{ session('error') ?? session('deleted') ?? session('success') }}
    </div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger py-2 px-3 small mb-3" style="border-radius:6px;">
      <ul class="mb-0 ps-3">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
    </div>
  @endif

  {{-- TAB 1: DATA PENGGUNA --}}
  <div id="pane-data-pengguna" class="{{ $tab === 'data-pengguna' ? '' : 'd-none' }}">
    <div class="row g-3 mb-3">
      <div class="col-md-3">
        <div class="mp-kpi">
          <div class="small text-muted fw-semibold">Total Pengguna Aktif</div>
          <div class="fs-4 fw-bold" style="color:#1B6E3D;">{{ $totalAktif }} <span class="fs-6 fw-normal text-muted">Akun</span></div>
        </div>
      </div>
      @foreach(['SUPERADMIN', 'ADMIN_BPS', 'ADMIN_KOMINFO'] as $rk)
        <div class="col-md-3">
          <div class="mp-kpi">
            <div class="small text-muted fw-semibold">{{ str_replace('_', ' ', $rk) }}</div>
            <div class="fs-4 fw-bold" style="color:#23864B;">{{ ($roleCounts[$rk] ?? collect())->count() }} <span class="fs-6 fw-normal text-muted">Akun</span></div>
          </div>
        </div>
      @endforeach
    </div>

    <div class="mp-panel mb-3 p-3">
      <form method="GET" class="row g-2 align-items-center">
        <input type="hidden" name="tab" value="data-pengguna">
        <div class="col-md-6">
          <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari NIP, nama, atau OPD...">
        </div>
        <div class="col-md-3">
          <select name="id_role" class="form-select form-select-sm">
            <option value="">Semua Role</option>
            @foreach($roles as $role)
              <option value="{{ $role->id_role }}" @selected((string) $roleFilter === (string) $role->id_role)>{{ $role->nama_role }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
          <button type="submit" class="btn btn-sm btn-mp-green flex-fill">Filter</button>
          <a href="{{ route('manajemen_pengguna.index') }}" class="btn btn-sm btn-mp-outline">Reset</a>
        </div>
      </form>
    </div>

    <div class="mp-panel">
      <div class="table-responsive">
        <table class="table mp-table mb-0">
          <thead>
            <tr>
              <th class="text-center" style="width:55px;">No.</th>
              <th>NIP</th>
              <th>Nama Lengkap</th>
              <th>Role</th>
              <th>Instansi / OPD</th>
              <th class="text-center">Status</th>
              <th class="text-center" style="width:110px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($rows as $r)
              @php
                $isAktifRow = property_exists($r, 'status')
                    ? (strtolower((string) $r->status) === 'aktif')
                    : (bool) (property_exists($r, 'aktif') ? $r->aktif : true);
                $namaOpdRow = property_exists($r, 'nama_opd_join') && ! empty($r->nama_opd_join)
                    ? $r->nama_opd_join
                    : 'BPS / Kominfo';
                $namaRoleRow = property_exists($r, 'nama_role_join') && ! empty($r->nama_role_join)
                    ? $r->nama_role_join
                    : '-';
              @endphp
              <tr>
                <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                <td class="fw-bold" style="color:#133824;">{{ $r->nip ?? '-' }}</td>
                <td class="fw-semibold">{{ $r->nama ?? '-' }}</td>
                <td><span class="badge bg-light text-dark border">{{ $namaRoleRow }}</span></td>
                <td>{{ $namaOpdRow }}</td>
                <td class="text-center">
                  @if($isAktifRow)
                    <span class="badge bg-success">Aktif</span>
                  @else
                    <span class="badge bg-secondary">Tidak Aktif</span>
                  @endif
                </td>
                <td class="text-center">
                  <div class="d-inline-flex gap-1">
                    <button type="button" class="btn btn-sm btn-mp-green mp-icon-btn btn-edit-pengguna" data-idx="{{ $loop->index }}">
                      <i class="bx bx-edit-alt"></i>
                    </button>
                    <form method="POST" action="{{ route('manajemen_pengguna.destroy', $r->id_pengguna) }}"
                          class="d-inline form-konfirmasi-hapus"
                          data-hapus-pesan="Hapus pengguna {{ $r->nama }} ({{ $r->nip }})?">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger mp-icon-btn"><i class="bx bx-trash"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data pengguna.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- TAB 2: HAK AKSES --}}
  <div id="pane-hak-akses" class="{{ $tab === 'hak-akses' ? '' : 'd-none' }}">
    <div class="row g-3 mb-3">
      @foreach($roles as $role)
        @php $rName = strtoupper((string) $role->nama_role); @endphp
        <div class="col-md-4">
          <div class="mp-kpi">
            <div class="small text-muted fw-semibold">{{ $rName }}</div>
            <div class="mt-1">
              @if(in_array($rName, ['SUPERADMIN', 'ADMIN_BPS'], true))
                <span class="badge bg-success">Full Access</span>
              @else
                <span class="badge bg-light text-dark border">Custom Access</span>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <form method="POST" action="{{ route('manajemen_pengguna.hak_akses.update') }}">
      @csrf @method('PUT')
      <div class="mp-panel">
        <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2" style="border-color:#C5DEC9!important;">
          <div>
            <div class="fw-bold" style="color:#133824;">Matriks Perizinan Akses Menu</div>
            <small class="text-muted">Centang modul yang diizinkan untuk tiap role di portal BPS Kota Madiun.</small>
          </div>
          <button type="submit" class="btn btn-sm btn-mp-green px-3">
            <i class="bx bx-save me-1"></i> Simpan Hak Akses
          </button>
        </div>

        <div class="table-responsive">
          <table class="table mp-table mb-0">
            <thead>
              <tr>
                <th class="text-center" style="width:55px;">No.</th>
                <th>Modul / Nama Menu</th>
                @foreach($roles as $role)
                  <th class="text-center">{{ $role->nama_role }}</th>
                @endforeach
              </tr>
            </thead>
            <tbody>
              @foreach($menuDefinitions as $idx => $m)
                <tr>
                  <td class="text-center fw-bold text-muted">{{ $idx + 1 }}</td>
                  <td>
                    <div class="fw-bold" style="color:#133824;">{{ $m['label'] }}</div>
                    <small class="text-muted">{{ $m['desc'] }}</small>
                  </td>
                  @foreach($roles as $role)
                    @php
                      $rid = (int) $role->id_role;
                      $rUpper = strtoupper((string) $role->nama_role);
                      $defaultChecked = in_array($rUpper, ['SUPERADMIN', 'ADMIN_BPS'], true);
                      $checked = array_key_exists($m['key'], $aksesMap[$rid] ?? [])
                          ? $aksesMap[$rid][$m['key']]
                          : $defaultChecked;
                    @endphp
                    <td class="text-center">
                      <input type="checkbox"
                             class="form-check-input"
                             name="matrix[{{ $rid }}][{{ $m['key'] }}]"
                             value="1"
                             @checked($checked)>
                    </td>
                  @endforeach
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- MODAL TAMBAH PENGGUNA --}}
<div class="modal fade" id="modalTambahPengguna" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="{{ route('manajemen_pengguna.store') }}" class="modal-content border-0" style="border-radius:8px;overflow:hidden;">
      @csrf
      <div class="modal-header py-3 px-4" style="background:#23864B;color:#FFFFFF;">
        <h6 class="modal-title fw-bold mb-0 text-white">
          <i class="bx bx-user-plus me-1"></i> Tambah Pengguna
        </h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3">
          <label class="form-label small fw-semibold">NIP (Login) <span class="text-danger">*</span></label>
          <input type="text" name="nip" class="form-control" value="{{ old('nip') }}" placeholder="Masukkan NIP" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Password Awal <span class="text-danger">*</span></label>
          <div class="input-group">
            <input type="password"
                   name="password"
                   autocomplete="new-password"
                   data-lpignore="true"
                   data-1p-ignore="true"
                   class="form-control mp-pwd-input"
                   placeholder="Minimal 6 karakter"
                   required>
            <button type="button"
                    class="btn btn-outline-secondary btn-toggle-mp-pwd"
                    tabindex="-1"
                    aria-label="Tampilkan password">
              <i class="bx bx-show"></i>
            </button>
          </div>
        </div>
        <div class="row g-2 mb-3">
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Role <span class="text-danger">*</span></label>
            <select name="id_role" class="form-select" required>
              @foreach($roles as $role)
                <option value="{{ $role->id_role }}" @selected((string) old('id_role') === (string) $role->id_role)>{{ $role->nama_role }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Instansi / OPD (Opsional)</label>
            <select name="id_opd" class="form-select">
              <option value="">-- BPS / Kominfo --</option>
              @foreach($opds as $opd)
                <option value="{{ $opd->id_opd }}" @selected((string) old('id_opd') === (string) $opd->id_opd)>{{ $opd->nama_opd }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="aktif" id="tambah_aktif_pengguna" value="1" checked>
          <label class="form-check-label small fw-semibold" for="tambah_aktif_pengguna">Aktif</label>
        </div>
      </div>
      <div class="modal-footer px-4 py-3 bg-light">
        <button type="button" class="btn btn-mp-outline px-3" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-mp-green px-4">Simpan</button>
      </div>
    </form>
  </div>
</div>

{{-- MODAL EDIT PENGGUNA --}}
<div class="modal fade" id="modalEditPengguna" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" id="formEditPengguna" action="" class="modal-content border-0" style="border-radius:8px;overflow:hidden;">
      @csrf @method('PUT')
      <div class="modal-header py-3 px-4" style="background:#23864B;color:#FFFFFF;">
        <h6 class="modal-title fw-bold mb-0 text-white">
          <i class="bx bx-edit-alt me-1"></i> Edit Pengguna
        </h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3">
          <label class="form-label small fw-semibold">NIP (Login) <span class="text-danger">*</span></label>
          <input type="text" name="nip" id="edit_nip_pengguna" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
          <input type="text" name="nama" id="edit_nama_pengguna" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Password Baru (Opsional)</label>
          <div class="input-group">
            <input type="password"
                   name="password"
                   id="edit_password_pengguna"
                   autocomplete="new-password"
                   data-lpignore="true"
                   data-1p-ignore="true"
                   class="form-control mp-pwd-input"
                   placeholder="Kosongkan jika tidak ingin mengubah">
            <button type="button"
                    class="btn btn-outline-secondary btn-toggle-mp-pwd"
                    tabindex="-1"
                    aria-label="Tampilkan password">
              <i class="bx bx-show"></i>
            </button>
          </div>
        </div>
        <div class="row g-2 mb-3">
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Role <span class="text-danger">*</span></label>
            <select name="id_role" id="edit_id_role_pengguna" class="form-select" required>
              @foreach($roles as $role)
                <option value="{{ $role->id_role }}">{{ $role->nama_role }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Instansi / OPD (Opsional)</label>
            <select name="id_opd" id="edit_id_opd_pengguna" class="form-select">
              <option value="">-- BPS / Kominfo --</option>
              @foreach($opds as $opd)
                <option value="{{ $opd->id_opd }}">{{ $opd->nama_opd }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="aktif" id="edit_aktif_pengguna" value="1">
          <label class="form-check-label small fw-semibold" for="edit_aktif_pengguna">Aktif</label>
        </div>
      </div>
      <div class="modal-footer px-4 py-3 bg-light">
        <button type="button" class="btn btn-mp-outline px-3" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-mp-green px-4">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.mp-tab').forEach((btn) => {
    btn.addEventListener('click', () => {
      document.querySelectorAll('.mp-tab').forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      const target = btn.dataset.tabTarget;
      document.getElementById('pane-data-pengguna')?.classList.toggle('d-none', target !== 'pane-data-pengguna');
      document.getElementById('pane-hak-akses')?.classList.toggle('d-none', target !== 'pane-hak-akses');
    });
  });

  document.querySelectorAll('.btn-toggle-mp-pwd').forEach((btn) => {
    btn.addEventListener('click', () => {
      const input = btn.closest('.input-group')?.querySelector('.mp-pwd-input');
      const icon = btn.querySelector('i');
      if (!input) return;
      const isPwd = input.type === 'password';
      input.type = isPwd ? 'text' : 'password';
      if (icon) icon.className = isPwd ? 'bx bx-hide' : 'bx bx-show';
    });
  });

  const rows = @json($penggunaRows);
  const modalEl = document.getElementById('modalEditPengguna');
  document.querySelectorAll('.btn-edit-pengguna').forEach((btn) => {
    btn.addEventListener('click', () => {
      const r = rows[parseInt(btn.dataset.idx, 10)];
      if (!r || !modalEl) return;
      const form = document.getElementById('formEditPengguna');
      if (form) form.action = r.update_url;
      const setVal = (id, v) => { const el = document.getElementById(id); if (el) el.value = v ?? ''; };
      setVal('edit_nip_pengguna', r.nip);
      setVal('edit_nama_pengguna', r.nama);
      setVal('edit_password_pengguna', '');
      setVal('edit_id_role_pengguna', r.id_role);
      setVal('edit_id_opd_pengguna', r.id_opd);
      const aktifEl = document.getElementById('edit_aktif_pengguna');
      if (aktifEl) aktifEl.checked = !!r.aktif;
      if (window.bootstrap && bootstrap.Modal) bootstrap.Modal.getOrCreateInstance(modalEl).show();
    });
  });
});
</script>
@endsection
