@extends('layouts.app')

@section('content')
@php
  $getProp = function ($obj, array $keys, string $default = ''): string {
      foreach ($keys as $k) {
          if (is_object($obj) && property_exists($obj, $k) && $obj->{$k} !== null) {
              return (string) $obj->{$k};
          }
          if (is_array($obj) && array_key_exists($k, $obj) && $obj[$k] !== null) {
              return (string) $obj[$k];
          }
      }
      return $default;
  };

  $opdModalRows = $rows->map(function ($r) use ($getProp) {
      $idOpd       = $getProp($r, ['id_opd', 'id']);
      $pembinaNama = $getProp($r, ['pembina_bps_nama', 'pembina_nama', 'nama_pembina']);
      $pembinaNip  = $getProp($r, ['pembina_bps_nip', 'pembina_nip', 'nip_pembina']);
      $pembinaWa   = $getProp($r, ['pembina_bps_wa', 'pembina_wa', 'wa_pembina']);
      $timPembina  = $getProp($r, ['tim_pembina_bps', 'tim_pembina']);
      $emailOpd    = $getProp($r, ['email_opd', 'email']);
      $telpOpd     = $getProp($r, ['telepon_opd', 'no_telepon', 'telepon']);
      $alamatOpd   = $getProp($r, ['alamat_opd', 'alamat']);
      $nhNama      = $getProp($r, ['narahubung_nama', 'kontak_nama', 'pic_nama']);
      $nhJabatan   = $getProp($r, ['narahubung_jabatan', 'kontak_jabatan', 'pic_jabatan']);
      $nhWa        = $getProp($r, ['narahubung_wa', 'kontak_wa', 'no_whatsapp', 'no_hp']);

      return [
          'id' => $idOpd,
          'update_url' => route('master.opd_pembina.update', $idOpd),
          'kode_opd' => $getProp($r, ['kode_opd', 'kode']),
          'nama_opd' => $getProp($r, ['nama_opd', 'nama']),
          'alamat_opd' => $alamatOpd,
          'telepon_opd' => $telpOpd,
          'email_opd' => $emailOpd,
          'narahubung_nama' => $nhNama,
          'narahubung_jabatan' => $nhJabatan,
          'narahubung_wa' => $nhWa,
          'tim_pembina_bps' => $timPembina,
          'pembina_bps_nama' => $pembinaNama,
          'pembina_bps_nip' => $pembinaNip,
          'pembina_bps_wa' => $pembinaWa,
          'aktif' => (bool) ($getProp($r, ['aktif', 'status_aktif'], '0') ?: 0),
      ];
  })->values();

  $totalOpd = $rows->count();
  $aktifOpd = $rows->filter(fn ($r) => (bool) ($getProp($r, ['aktif', 'status_aktif'], '0') ?: 0))->count();
  $nonaktifOpd = $totalOpd - $aktifOpd;

  $waLink = function (?string $raw): ?string {
      $digits = preg_replace('/\D+/', '', (string) $raw);
      if ($digits === '') {
          return null;
      }
      if (str_starts_with($digits, '0')) {
          $digits = '62' . substr($digits, 1);
      }
      return 'https://wa.me/' . $digits;
  };
@endphp

<style>
  /* Tema putih bersih + aksen hijau cerah BPS + sudut mengotak tegas */
  .opd-hero {
    background: #FFFFFF;
    color: #133824;
    border: 1px solid #B9DEC5;
    border-left: 4px solid #258A4E;
    border-radius: 6px;
    padding: 16px 20px;
    box-shadow: 0 2px 8px rgba(31, 138, 76, 0.06);
  }
  .opd-kpi {
    background: #FFFFFF;
    border: 1px solid #CBE4D3;
    border-top: 3px solid #258A4E;
    border-radius: 6px;
    padding: 12px 16px;
    box-shadow: 0 2px 6px rgba(31, 138, 76, 0.04);
  }
  .opd-panel {
    background: #FFFFFF;
    border: 1px solid #CBE4D3;
    border-radius: 6px;
    box-shadow: 0 2px 8px rgba(31, 138, 76, 0.05);
    overflow: hidden;
  }
  .opd-table thead th {
    background: #23864B !important;
    color: #FFFFFF !important;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    border-color: #369B5E !important;
    padding: 10px 12px;
    white-space: nowrap;
  }
  .opd-table tbody td {
    padding: 11px 12px;
    font-size: 0.83rem;
    border-color: #E3EFE7;
    vertical-align: middle;
  }
  .opd-table tbody tr:hover {
    background: #F4FAF6;
  }
  .btn-opd-green {
    background: #258A4E;
    color: #FFFFFF;
    border: 1px solid #1E7541;
    border-radius: 6px;
    font-weight: 600;
  }
  .btn-opd-green:hover {
    background: #1D7240;
    color: #FFFFFF;
  }
  .btn-opd-outline {
    background: #FFFFFF;
    color: #217C46;
    border: 1px solid #8CC6A2;
    border-radius: 6px;
    font-weight: 600;
  }
  .btn-opd-outline:hover {
    background: #EBF7F0;
    color: #175E33;
  }
  .opd-chip-code {
    background: #EBF7F0;
    color: #1B6E3D;
    border: 1px solid #9AD0B0;
    font-weight: 700;
    font-size: 0.75rem;
    padding: 3px 8px;
    border-radius: 5px;
    display: inline-block;
    white-space: nowrap;
  }
  .opd-badge-aktif {
    background: #E6F6EC;
    color: #1A6E3C;
    border: 1px solid #8BC9A4;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 5px;
    font-size: 0.73rem;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    white-space: nowrap;
  }
  .opd-badge-nonaktif {
    background: #F1F5F3;
    color: #4B5D54;
    border: 1px solid #CFD9D4;
    font-weight: 700;
    padding: 3px 9px;
    border-radius: 5px;
    font-size: 0.73rem;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    white-space: nowrap;
  }
  .opd-icon-btn {
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 5px;
    padding: 0;
  }
</style>

<div class="container-fluid py-3">
  <!-- Header Card Putih + Aksen Hijau Tipis -->
  <div class="opd-hero d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
      <div class="text-uppercase fw-bold mb-1" style="font-size:0.69rem;letter-spacing:0.08em;color:#23864B;">
        <i class="bx bx-data me-1"></i> Data Master · BPS Kota Madiun
      </div>
      <h4 class="mb-1 fw-bold" style="color:#133824;">Data OPD &amp; Pembina</h4>
      <small class="text-muted">
        Kelola perangkat daerah, narahubung teknis, dan pembina BPS (form tambah &amp; edit lewat modal).
      </small>
    </div>

    @if($canManage)
      <button type="button"
              class="btn btn-opd-green px-3 py-2"
              data-bs-toggle="modal"
              data-bs-target="#modalTambahOpd">
        <i class="bx bx-plus-circle me-1"></i> Tambah OPD
      </button>
    @endif
  </div>

  <!-- KPI -->
  <div class="row g-3 mb-3">
    <div class="col-md-4">
      <div class="opd-kpi">
        <div class="small text-muted fw-semibold">Total OPD Terdaftar</div>
        <div class="fs-4 fw-bold" style="color:#1B6E3D;">{{ $totalOpd }}</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="opd-kpi" style="border-top-color:#34A060;">
        <div class="small text-muted fw-semibold">OPD Aktif</div>
        <div class="fs-4 fw-bold" style="color:#23864B;">{{ $aktifOpd }}</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="opd-kpi" style="border-top-color:#7E968A;">
        <div class="small text-muted fw-semibold">OPD Nonaktif</div>
        <div class="fs-4 fw-bold" style="color:#4B5D54;">{{ $nonaktifOpd }}</div>
      </div>
    </div>
  </div>

  <!-- Notifikasi -->
  @if(session('success'))
    <div class="alert alert-success border py-2 px-3 small mb-3" style="border-radius:6px;">
      <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger border py-2 px-3 small mb-3" style="border-radius:6px;">
      <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
    </div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger border py-2 px-3 small mb-3" style="border-radius:6px;">
      <div class="fw-bold mb-1">Periksa kembali isian form:</div>
      <ul class="mb-0 ps-3">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
    </div>
  @endif

  <!-- Filter & Pencarian -->
  <div class="opd-panel mb-3 p-3">
    <form method="GET" class="row g-2 align-items-center">
      <div class="col-lg-6 col-md-5">
        <div class="input-group input-group-sm">
          <span class="input-group-text bg-white" style="color:#23864B;border-radius:6px 0 0 6px;">
            <i class="bx bx-search"></i>
          </span>
          <input type="text" name="q" value="{{ $q }}" class="form-control" style="border-radius:0 6px 6px 0;"
                 placeholder="Cari kode OPD, nama OPD, narahubung, atau pembina BPS...">
        </div>
      </div>
      <div class="col-lg-3 col-md-3">
        <select name="status" class="form-select form-select-sm" style="border-radius:6px;">
          <option value="">Semua Status</option>
          <option value="aktif" @selected($status === 'aktif')>Aktif</option>
          <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
        </select>
      </div>
      <div class="col-lg-3 col-md-4 d-flex gap-2">
        <button type="submit" class="btn btn-sm btn-opd-green flex-fill">
          <i class="bx bx-filter-alt me-1"></i> Terapkan
        </button>
        <a href="{{ route('master.opd_pembina.index') }}" class="btn btn-sm btn-opd-outline" title="Reset">
          <i class="bx bx-reset"></i>
        </a>
      </div>
    </form>
  </div>

  <!-- Tabel OPD -->
  <div class="opd-panel">
    <div class="table-responsive">
      <table class="table opd-table mb-0">
        <thead>
          <tr>
            <th class="text-center" style="width:58px;">No.</th>
            <th style="width:110px;">Kode</th>
            <th>Perangkat Daerah</th>
            <th>Narahubung OPD</th>
            <th>Pembina BPS</th>
            <th class="text-center" style="width:112px;">Status</th>
            @if($canManage)<th class="text-center" style="width:136px;">Aksi</th>@endif
          </tr>
        </thead>
        <tbody>
          @forelse($rows as $r)
            @php
              $idOpd        = $getProp($r, ['id_opd', 'id']);
              $kodeOpd      = $getProp($r, ['kode_opd', 'kode'], '-');
              $namaOpd      = $getProp($r, ['nama_opd', 'nama'], '-');
              $pembinaNama  = $getProp($r, ['pembina_bps_nama', 'pembina_nama', 'nama_pembina']);
              $pembinaNip   = $getProp($r, ['pembina_bps_nip', 'pembina_nip', 'nip_pembina']);
              $pembinaWa    = $getProp($r, ['pembina_bps_wa', 'pembina_wa', 'wa_pembina']);
              $timPembina   = $getProp($r, ['tim_pembina_bps', 'tim_pembina']);
              $emailOpd     = $getProp($r, ['email_opd', 'email']);
              $telpOpd      = $getProp($r, ['telepon_opd', 'no_telepon', 'telepon']);
              $alamatOpd    = $getProp($r, ['alamat_opd', 'alamat']);
              $nhNama       = $getProp($r, ['narahubung_nama', 'kontak_nama', 'pic_nama']);
              $nhJabatan    = $getProp($r, ['narahubung_jabatan', 'kontak_jabatan', 'pic_jabatan']);
              $nhWa         = $getProp($r, ['narahubung_wa', 'kontak_wa', 'no_whatsapp', 'no_hp']);
              $waNarahubung = $waLink($nhWa);
              $isAktif      = (bool) ($getProp($r, ['aktif', 'status_aktif'], '0') ?: 0);
            @endphp
            <tr>
              <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
              <td><span class="opd-chip-code">{{ $kodeOpd }}</span></td>
              <td>
                <div class="fw-bold" style="color:#133824;">{{ $namaOpd }}</div>
                @if($alamatOpd !== '' || $emailOpd !== '' || $telpOpd !== '')
                  <div class="small text-muted">
                    {{ $alamatOpd }}
                    @if($telpOpd !== '') {{ $alamatOpd !== '' ? ' · ' : '' }}Telp: {{ $telpOpd }} @endif
                    @if($emailOpd !== '') {{ ($alamatOpd !== '' || $telpOpd !== '') ? ' · ' : '' }}{{ $emailOpd }} @endif
                  </div>
                @endif
              </td>
              <td>
                <div class="fw-semibold" style="color:#163E28;">{{ $nhNama !== '' ? $nhNama : '-' }}</div>
                <div class="small text-muted">
                  {{ $nhJabatan }}
                  @if($nhWa !== '')
                    {{ $nhJabatan !== '' ? ' · ' : '' }}WA: {{ $nhWa }}
                  @endif
                </div>
              </td>
              <td>
                <div class="fw-semibold" style="color:#163E28;">{{ $pembinaNama !== '' ? $pembinaNama : '-' }}</div>
                <div class="small text-muted">
                  @if($timPembina !== '') <span class="fw-semibold" style="color:#23864B;">{{ $timPembina }}</span> @endif
                  @if($pembinaNip !== '') {{ $timPembina !== '' ? ' · ' : '' }}NIP {{ $pembinaNip }} @endif
                  @if($pembinaWa !== '') {{ ($timPembina !== '' || $pembinaNip !== '') ? ' · ' : '' }}WA {{ $pembinaWa }} @endif
                </div>
              </td>
              <td class="text-center">
                <span class="{{ $isAktif ? 'opd-badge-aktif' : 'opd-badge-nonaktif' }}">
                  <i class="bx {{ $isAktif ? 'bx-check-circle' : 'bx-minus-circle' }}"></i>
                  {{ $isAktif ? 'Aktif' : 'Nonaktif' }}
                </span>
              </td>
              @if($canManage)
                <td class="text-center">
                  <div class="d-inline-flex align-items-center gap-1">
                    @if($waNarahubung)
                      <a href="{{ $waNarahubung }}"
                         target="_blank"
                         rel="noopener"
                         class="btn btn-sm btn-opd-outline opd-icon-btn"
                         title="Chat WA Narahubung">
                        <i class="bx bxl-whatsapp fs-6"></i>
                      </a>
                    @endif
                    <button type="button"
                            class="btn btn-sm btn-opd-green opd-icon-btn btn-edit-opd"
                            data-idx="{{ $loop->index }}"
                            title="Edit OPD">
                      <i class="bx bx-edit-alt fs-6"></i>
                    </button>
                    <form method="POST"
                          action="{{ route('master.opd_pembina.destroy', $idOpd) }}"
                          class="d-inline"
                          onsubmit="return confirm('Hapus OPD ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit"
                              class="btn btn-sm btn-outline-danger opd-icon-btn"
                              title="Hapus OPD">
                        <i class="bx bx-trash fs-6"></i>
                      </button>
                    </form>
                  </div>
                </td>
              @endif
            </tr>
          @empty
            <tr>
              <td colspan="{{ $canManage ? 7 : 6 }}" class="text-center text-muted py-5">
                <i class="bx bx-folder-open fs-2 d-block mb-1" style="color:#23864B;"></i>
                Belum ada data OPD. Klik <strong>Tambah OPD</strong> di pojok kanan atas untuk menambahkan.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@includeIf('master.aksi.modal_tambah_opd')
@includeIf('master.aksi.modal_edit_opd')

<script>
document.addEventListener('DOMContentLoaded', () => {
  const rows = @json($opdModalRows);
  const modalEl = document.getElementById('modalEditOpd');
  const modal = modalEl && window.bootstrap ? new bootstrap.Modal(modalEl) : null;

  document.querySelectorAll('.btn-edit-opd').forEach((btn) => {
    btn.addEventListener('click', () => {
      const idx = parseInt(btn.dataset.idx, 10);
      const r = rows[idx];
      if (!r || !modalEl) return;

      const setVal = (id, val) => {
        const el = document.getElementById(id);
        if (el) el.value = val ?? '';
      };

      document.getElementById('formEditOpd').action = r.update_url;
      setVal('edit_kode_opd', r.kode_opd);
      setVal('edit_nama_opd', r.nama_opd);
      setVal('edit_email_opd', r.email_opd);
      setVal('edit_telepon_opd', r.telepon_opd);
      setVal('edit_alamat_opd', r.alamat_opd);
      setVal('edit_narahubung_nama', r.narahubung_nama);
      setVal('edit_narahubung_jabatan', r.narahubung_jabatan);
      setVal('edit_narahubung_wa', r.narahubung_wa);
      setVal('edit_tim_pembina_bps', r.tim_pembina_bps);
      setVal('edit_pembina_nama', r.pembina_bps_nama);
      setVal('edit_pembina_nip', r.pembina_bps_nip);
      setVal('edit_pembina_wa', r.pembina_bps_wa);

      const chk = document.getElementById('edit_aktif_opd');
      if (chk) chk.checked = !!r.aktif;

      modal?.show();
    });
  });
});
</script>
@endsection
