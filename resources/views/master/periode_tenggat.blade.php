@extends('layouts.app')

@section('content')
@php
  $periodeRows = $rows->map(function ($r) {
      return [
          'id' => $r->id_periode,
          'update_url' => route('master.periode_tenggat.update', $r->id_periode),
          'kode_periode' => (string) ($r->kode_periode ?? ''),
          'tahun' => (int) ($r->tahun ?? date('Y')),
          'nama_periode' => (string) ($r->nama_periode ?? ''),
          'tgl_mulai_opd' => $r->tgl_mulai_opd ? substr((string) $r->tgl_mulai_opd, 0, 10) : '',
          'tgl_tenggat_opd' => $r->tgl_tenggat_opd ? substr((string) $r->tgl_tenggat_opd, 0, 10) : '',
          'tgl_tenggat_bps' => $r->tgl_tenggat_bps ? substr((string) $r->tgl_tenggat_bps, 0, 10) : '',
          'tgl_tenggat_indah' => $r->tgl_tenggat_indah ? substr((string) $r->tgl_tenggat_indah, 0, 10) : '',
          'toleransi_hari' => (int) ($r->toleransi_hari ?? 0),
          'auto_lock' => (bool) ($r->auto_lock ?? true),
          'status' => (string) ($r->status ?? 'draft'),
          'aktif' => (bool) ($r->aktif ?? false),
      ];
  })->values();

  $totalPeriode = $rows->count();
  $aktifPeriode = $rows->where('status', 'aktif')->count();
  $ditutupPeriode = $rows->where('status', 'ditutup')->count();
@endphp

<style>
  .prd-hero {
    background: #FFFFFF;
    color: #133824;
    border: 1px solid #B9DEC5;
    border-left: 4px solid #258A4E;
    border-radius: 6px;
    padding: 16px 20px;
    box-shadow: 0 2px 8px rgba(31, 138, 76, 0.06);
  }
  .prd-kpi {
    background: #FFFFFF;
    border: 1px solid #CBE4D3;
    border-top: 3px solid #258A4E;
    border-radius: 6px;
    padding: 12px 16px;
  }
  .prd-panel {
    background: #FFFFFF;
    border: 1px solid #CBE4D3;
    border-radius: 6px;
    overflow: hidden;
  }
  .prd-table thead th {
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
  .prd-table tbody td {
    padding: 11px 12px;
    font-size: 0.83rem;
    border-color: #E3EFE7;
    vertical-align: middle;
  }
  .btn-prd-green {
    background: #258A4E;
    color: #FFFFFF;
    border: 1px solid #1E7541;
    border-radius: 6px;
    font-weight: 600;
  }
  .btn-prd-green:hover {
    background: #1D7240;
    color: #FFFFFF;
  }
  .btn-prd-outline {
    background: #FFFFFF;
    color: #217C46;
    border: 1px solid #8CC6A2;
    border-radius: 6px;
    font-weight: 600;
  }
  .prd-badge-aktif {
    background: #E6F6EC;
    color: #1A6E3C;
    border: 1px solid #68B988;
    border-radius: 5px;
    padding: 3px 9px;
    font-size: 0.73rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .prd-badge-draft {
    background: #FFF8E6;
    color: #9A6700;
    border: 1px solid #E5C167;
    border-radius: 5px;
    padding: 3px 9px;
    font-size: 0.73rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .prd-badge-ditutup {
    background: #FDECEC;
    color: #B42318;
    border: 1px solid #F08A84;
    border-radius: 5px;
    padding: 3px 9px;
    font-size: 0.73rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 4px;
  }
  .prd-icon-btn {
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
  <div class="prd-hero d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
      <div class="text-uppercase fw-bold mb-1" style="font-size:0.69rem;letter-spacing:0.08em;color:#23864B;">
        <i class="bx bx-calendar-event me-1"></i> Data Master · BPS Kota Madiun
      </div>
      <h4 class="mb-1 fw-bold" style="color:#133824;">Periode &amp; Tenggat Metadata</h4>
      <small class="text-muted">Atur siklus pelaporan, batas setor OPD, review BPS, entry INDAH, dan kunci otomatis.</small>
    </div>

    @if($canManage)
      <button type="button" class="btn btn-prd-green px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahPeriode">
        <i class="bx bx-plus-circle me-1"></i> Tambah Periode
      </button>
    @endif
  </div>

  <div class="row g-3 mb-3">
    <div class="col-md-4">
      <div class="prd-kpi">
        <div class="small text-muted fw-semibold">Total Periode</div>
        <div class="fs-4 fw-bold" style="color:#1B6E3D;">{{ $totalPeriode }}</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="prd-kpi" style="border-top-color:#34A060;">
        <div class="small text-muted fw-semibold">Periode Aktif</div>
        <div class="fs-4 fw-bold" style="color:#23864B;">{{ $aktifPeriode }}</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="prd-kpi" style="border-top-color:#C62828;">
        <div class="small text-muted fw-semibold">Ditutup / Arsip</div>
        <div class="fs-4 fw-bold" style="color:#B42318;">{{ $ditutupPeriode }}</div>
      </div>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success border py-2 px-3 small mb-3" style="border-radius:6px;">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger border py-2 px-3 small mb-3" style="border-radius:6px;">{{ session('error') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger border py-2 px-3 small mb-3" style="border-radius:6px;">
      <ul class="mb-0 ps-3">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
    </div>
  @endif

  <div class="prd-panel mb-3 p-3">
    <form method="GET" class="row g-2 align-items-center">
      <div class="col-md-6">
        <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari kode, nama periode, atau tahun...">
      </div>
      <div class="col-md-3">
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          <option value="aktif" @selected($status === 'aktif')>Aktif</option>
          <option value="draft" @selected($status === 'draft')>Draft</option>
          <option value="ditutup" @selected($status === 'ditutup')>Ditutup</option>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-sm btn-prd-green flex-fill">Filter</button>
        <a href="{{ route('master.periode_tenggat.index') }}" class="btn btn-sm btn-prd-outline">Reset</a>
      </div>
    </form>
  </div>

  <div class="prd-panel">
    <div class="table-responsive">
      <table class="table prd-table mb-0">
        <thead>
          <tr>
            <th class="text-center" style="width:55px;">No.</th>
            <th>Kode / Tahun</th>
            <th>Nama Periode</th>
            <th>Tenggat OPD</th>
            <th>Tenggat BPS</th>
            <th>Tenggat INDAH</th>
            <th class="text-center">Lock</th>
            <th class="text-center">Status</th>
            @if($canManage)<th class="text-center" style="width:110px;">Aksi</th>@endif
          </tr>
        </thead>
        <tbody>
          @forelse($rows as $r)
            @php $st = (string) ($r->status ?? 'draft'); @endphp
            <tr>
              <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
              <td>
                <div class="fw-bold" style="color:#133824;">{{ $r->kode_periode }}</div>
                <small class="text-muted">TA {{ $r->tahun }}</small>
              </td>
              <td class="fw-semibold">{{ $r->nama_periode }}</td>
              <td>{{ $r->tgl_tenggat_opd ?: '-' }}</td>
              <td>{{ $r->tgl_tenggat_bps ?: '-' }}</td>
              <td>{{ $r->tgl_tenggat_indah ?: '-' }}</td>
              <td class="text-center">
                @if($r->auto_lock)
                  <span class="badge bg-light text-dark border" title="Kunci otomatis aktif (+{{ $r->toleransi_hari }} hr)">
                    <i class="bx bx-lock-alt text-success"></i> +{{ $r->toleransi_hari }}h
                  </span>
                @else
                  <span class="badge bg-light text-muted border">Manual</span>
                @endif
              </td>
              <td class="text-center">
                @if($st === 'aktif')
                  <span class="prd-badge-aktif"><i class="bx bx-check-circle"></i> Aktif</span>
                @elseif($st === 'ditutup')
                  <span class="prd-badge-ditutup"><i class="bx bx-x-circle"></i> Ditutup</span>
                @else
                  <span class="prd-badge-draft"><i class="bx bx-time"></i> Draft</span>
                @endif
              </td>
              @if($canManage)
                <td class="text-center">
                  <div class="d-inline-flex gap-1">
                    <button type="button" class="btn btn-sm btn-prd-green prd-icon-btn btn-edit-periode" data-idx="{{ $loop->index }}">
                      <i class="bx bx-edit-alt"></i>
                    </button>
                    <form method="POST" action="{{ route('master.periode_tenggat.destroy', $r->id_periode) }}" class="d-inline" onsubmit="return confirm('Hapus periode ini?')">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger prd-icon-btn"><i class="bx bx-trash"></i></button>
                    </form>
                  </div>
                </td>
              @endif
            </tr>
          @empty
            <tr><td colspan="{{ $canManage ? 9 : 8 }}" class="text-center text-muted py-4">Belum ada periode metadata.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@include('master.aksi.modal_tambah_periode')
@include('master.aksi.modal_edit_periode')

<script>
document.addEventListener('DOMContentLoaded', () => {
  const rows = @json($periodeRows);
  const modalEl = document.getElementById('modalEditPeriode');

  document.querySelectorAll('.btn-edit-periode').forEach((btn) => {
    btn.addEventListener('click', () => {
      const r = rows[parseInt(btn.dataset.idx, 10)];
      if (!r || !modalEl) return;

      const setVal = (id, v) => { const el = document.getElementById(id); if (el) el.value = v ?? ''; };
      document.getElementById('formEditPeriode').action = r.update_url;
      setVal('edit_kode_periode', r.kode_periode);
      setVal('edit_tahun', r.tahun);
      setVal('edit_nama_periode', r.nama_periode);
      setVal('edit_tgl_mulai_opd', r.tgl_mulai_opd);
      setVal('edit_tgl_tenggat_opd', r.tgl_tenggat_opd);
      setVal('edit_tgl_tenggat_bps', r.tgl_tenggat_bps);
      setVal('edit_tgl_tenggat_indah', r.tgl_tenggat_indah);
      setVal('edit_toleransi_hari', r.toleransi_hari);
      setVal('edit_status_periode', r.status);

      const lockEl = document.getElementById('edit_auto_lock');
      if (lockEl) lockEl.checked = !!r.auto_lock;
      const aktifEl = document.getElementById('edit_aktif_periode');
      if (aktifEl) aktifEl.checked = !!r.aktif;

      if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }
    });
  });
});
</script>
@endsection
