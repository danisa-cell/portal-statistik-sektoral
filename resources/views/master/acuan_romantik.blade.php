@extends('layouts.app')

@section('content')
@php
  $romantikRows = $rows->map(function ($r) {
      return [
          'id' => $r->id_romantik,
          'update_url' => route('master.acuan_romantik.update', $r->id_romantik),
          'kode_romantik' => (string) ($r->kode_romantik ?? ''),
          'tahun' => (int) ($r->tahun ?? date('Y')),
          'judul_kegiatan' => (string) ($r->judul_kegiatan ?? ''),
          'instansi_opd' => (string) ($r->instansi_opd ?? ''),
          'status_rekomendasi' => (string) ($r->status_rekomendasi ?? 'Terdaftar'),
          'link_dokumen' => (string) ($r->link_dokumen ?? ''),
          'file_pdf' => (string) ($r->file_pdf ?? ''),
          'catatan' => (string) ($r->catatan ?? ''),
          'aktif' => (bool) ($r->aktif ?? true),
      ];
  })->values();

  $totalRomantik = $rows->count();
  $disetujuiRomantik = $rows->where('status_rekomendasi', 'Disetujui')->count();
  $revisiRomantik = $rows->where('status_rekomendasi', 'Revisi')->count();
@endphp

<style>
  .rmt-hero {
    background: #FFFFFF;
    color: #133824;
    border: 1px solid #B9DEC5;
    border-left: 4px solid #258A4E;
    border-radius: 6px;
    padding: 16px 20px;
    box-shadow: 0 2px 8px rgba(31, 138, 76, 0.06);
  }
  .rmt-kpi {
    background: #FFFFFF;
    border: 1px solid #CBE4D3;
    border-top: 3px solid #258A4E;
    border-radius: 6px;
    padding: 12px 16px;
  }
  .rmt-panel {
    background: #FFFFFF;
    border: 1px solid #CBE4D3;
    border-radius: 6px;
    overflow: hidden;
  }
  .rmt-table {
    border-collapse: separate !important;
    border-spacing: 0 !important;
  }
  .rmt-table thead th {
    background: #23864B !important;
    color: #FFFFFF !important;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    border-color: #369B5E !important;
    border-bottom: 2px solid #1B6E3D !important;
    padding: 10px 12px;
    white-space: nowrap;
  }
  .rmt-table tbody td {
    padding: 11px 12px;
    font-size: 0.83rem;
    border-top: none !important;
    border-bottom: 1px solid #C5DEC9 !important;
    vertical-align: middle;
  }
  .rmt-table tbody tr:last-child td {
    border-bottom: none !important;
  }
  .rmt-table tbody tr:hover td {
    background: #F3FAF5;
  }
  .btn-rmt-green {
    background: #258A4E;
    color: #FFFFFF;
    border: 1px solid #1E7541;
    border-radius: 6px;
    font-weight: 600;
  }
  .btn-rmt-green:hover {
    background: #1D7240;
    color: #FFFFFF;
  }
  .btn-rmt-outline {
    background: #FFFFFF;
    color: #217C46;
    border: 1px solid #8CC6A2;
    border-radius: 6px;
    font-weight: 600;
  }
  .rmt-badge-ok {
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
    white-space: nowrap;
  }
  .rmt-badge-warn {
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
    white-space: nowrap;
  }
  .rmt-icon-btn {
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
  <div class="rmt-hero d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
      <div class="text-uppercase fw-bold mb-1" style="font-size:0.69rem;letter-spacing:0.08em;color:#23864B;">
        <i class="bx bx-book-bookmark me-1"></i> Data Master · BPS Kota Madiun
      </div>
      <h4 class="mb-1 fw-bold" style="color:#133824;">Acuan Romantik</h4>
      <small class="text-muted">Referensi rekomendasi kegiatan statistik sektoral (PDF &amp; tautan eksternal) untuk MS-Kegiatan.</small>
    </div>

    @if($canManage)
      <button type="button" class="btn btn-rmt-green px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahRomantik">
        <i class="bx bx-plus-circle me-1"></i> Tambah Acuan
      </button>
    @endif
  </div>

  <div class="row g-3 mb-3">
    <div class="col-md-4">
      <div class="rmt-kpi">
        <div class="small text-muted fw-semibold">Total Acuan</div>
        <div class="fs-4 fw-bold" style="color:#1B6E3D;">{{ $totalRomantik }}</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="rmt-kpi" style="border-top-color:#34A060;">
        <div class="small text-muted fw-semibold">Disetujui</div>
        <div class="fs-4 fw-bold" style="color:#23864B;">{{ $disetujuiRomantik }}</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="rmt-kpi" style="border-top-color:#D99B26;">
        <div class="small text-muted fw-semibold">Perlu Revisi</div>
        <div class="fs-4 fw-bold" style="color:#9A6700;">{{ $revisiRomantik }}</div>
      </div>
    </div>
  </div>

  @if(session('success') || session('deleted') || session('error'))
    @php
      $isError   = (bool) session('error');
      $isDeleted = ! $isError && (bool) session('deleted');
      $popupMsg  = session('error') ?? session('deleted') ?? session('success');
      $popupTitle = $isError ? 'Gagal' : ($isDeleted ? 'Berhasil Dihapus' : 'Berhasil');
      $popupIcon  = $isError ? 'bx-error-circle' : ($isDeleted ? 'bx-trash' : 'bx-check-circle');
    @endphp
    <div class="modal fade" id="modalNotifRomantik" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius:8px;overflow:hidden;">
          <div class="modal-header d-flex align-items-center justify-content-between py-2 px-3"
               style="background:{{ $isError ? '#B42318' : 'linear-gradient(125deg,#23864B 0%,#34A060 100%)' }};color:#FFFFFF;">
            <h6 class="modal-title fw-bold mb-0 small d-flex align-items-center gap-1 text-white">
              <i class="bx {{ $popupIcon }} fs-5"></i> {{ $popupTitle }}
            </h6>
            <button type="button" class="bps-modal-close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
          </div>
          <div class="modal-body py-3 px-3 text-center small" style="color:#133824;">{{ $popupMsg }}</div>
          <div class="modal-footer py-2 px-3 justify-content-center" style="background:#F7FBF8;">
            <button type="button" class="btn btn-sm px-4 text-white fw-semibold"
                    style="background:{{ $isError ? '#B42318' : '#258A4E' }};border:none;border-radius:6px;"
                    data-bs-dismiss="modal">OK</button>
          </div>
        </div>
      </div>
    </div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger border py-2 px-3 small mb-3" style="border-radius:6px;">
      <ul class="mb-0 ps-3">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
    </div>
  @endif

  <div class="rmt-panel mb-3 p-3">
    <form method="GET" class="row g-2 align-items-center">
      <div class="col-md-6">
        <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari kode, judul kegiatan, atau OPD...">
      </div>
      <div class="col-md-3">
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          <option value="Terdaftar" @selected($status === 'Terdaftar')>Terdaftar</option>
          <option value="Disetujui" @selected($status === 'Disetujui')>Disetujui</option>
          <option value="Revisi" @selected($status === 'Revisi')>Revisi</option>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-sm btn-rmt-green flex-fill">Filter</button>
        <a href="{{ route('master.acuan_romantik.index') }}" class="btn btn-sm btn-rmt-outline">Reset</a>
      </div>
    </form>
  </div>

  <div class="rmt-panel">
    <div class="table-responsive">
      <table class="table rmt-table mb-0">
        <thead>
          <tr>
            <th class="text-center" style="width:55px;">No.</th>
            <th>Kode / Tahun</th>
            <th>Judul Kegiatan &amp; Dokumen</th>
            <th>Instansi / OPD</th>
            <th class="text-center">Rekomendasi</th>
            <th class="text-center">Aktif</th>
            @if($canManage)<th class="text-center" style="width:110px;">Aksi</th>@endif
          </tr>
        </thead>
        <tbody>
          @forelse($rows as $r)
            <tr>
              <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
              <td>
                <div class="fw-bold" style="color:#133824;">{{ $r->kode_romantik }}</div>
                <small class="text-muted">{{ $r->tahun ?: '-' }}</small>
              </td>
              <td>
                <div class="fw-semibold">{{ $r->judul_kegiatan }}</div>
                @if(!empty($r->catatan))
                  <div class="small text-muted">{{ $r->catatan }}</div>
                @endif
                <div class="d-flex flex-wrap gap-2 mt-1">
                  @if(!empty($r->file_pdf))
                    <a href="{{ asset('storage/' . $r->file_pdf) }}" target="_blank" rel="noopener"
                       class="badge text-decoration-none"
                       style="background:#E6F6EC;color:#1A6E3C;border:1px solid #68B988;">
                      <i class="bx bxs-file-pdf me-1"></i> Lihat PDF
                    </a>
                  @endif
                  @if(!empty($r->link_dokumen))
                    <a href="{{ $r->link_dokumen }}" target="_blank" rel="noopener" class="small text-success">
                      <i class="bx bx-link-external"></i> Link Eksternal
                    </a>
                  @endif
                </div>
              </td>
              <td>{{ $r->instansi_opd ?: '-' }}</td>
              <td class="text-center">
                @if($r->status_rekomendasi === 'Disetujui')
                  <span class="rmt-badge-ok"><i class="bx bx-check-circle"></i> Disetujui</span>
                @elseif($r->status_rekomendasi === 'Revisi')
                  <span class="rmt-badge-warn"><i class="bx bx-error"></i> Revisi</span>
                @else
                  <span class="badge bg-light text-dark border">Terdaftar</span>
                @endif
              </td>
              <td class="text-center">
                @if($r->aktif)
                  <i class="bx bx-check-circle text-success fs-5"></i>
                @else
                  <i class="bx bx-x-circle text-danger fs-5"></i>
                @endif
              </td>
              @if($canManage)
                <td class="text-center">
                  <div class="d-inline-flex gap-1">
                    <button type="button" class="btn btn-sm btn-rmt-green rmt-icon-btn btn-edit-romantik" data-idx="{{ $loop->index }}">
                      <i class="bx bx-edit-alt"></i>
                    </button>
                    <form method="POST"
                          action="{{ route('master.acuan_romantik.destroy', $r->id_romantik) }}"
                          class="d-inline form-konfirmasi-hapus"
                          data-hapus-pesan="Hapus acuan {{ $r->kode_romantik }} - {{ $r->judul_kegiatan }}?">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger rmt-icon-btn"><i class="bx bx-trash"></i></button>
                    </form>
                  </div>
                </td>
              @endif
            </tr>
          @empty
            <tr><td colspan="{{ $canManage ? 7 : 6 }}" class="text-center text-muted py-4">Belum ada data acuan Romantik.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@includeIf('master.aksi.acuan_romantik.modal_tambah_romantik')
@includeIf('master.aksi.acuan_romantik.modal_edit_romantik')

<script>
document.addEventListener('DOMContentLoaded', () => {
  const notifEl = document.getElementById('modalNotifRomantik');
  if (notifEl && window.bootstrap && bootstrap.Modal) {
    bootstrap.Modal.getOrCreateInstance(notifEl).show();
  }

  const rows = @json($romantikRows);
  const modalEl = document.getElementById('modalEditRomantik');

  document.querySelectorAll('.btn-edit-romantik').forEach((btn) => {
    btn.addEventListener('click', () => {
      const r = rows[parseInt(btn.dataset.idx, 10)];
      if (!r || !modalEl) return;

      const setVal = (id, v) => { const el = document.getElementById(id); if (el) el.value = v ?? ''; };
      const form = document.getElementById('formEditRomantik');
      if (form) form.action = r.update_url;

      setVal('edit_kode_romantik', r.kode_romantik);
      setVal('edit_tahun_romantik', r.tahun);
      setVal('edit_judul_kegiatan', r.judul_kegiatan);
      setVal('edit_instansi_opd', r.instansi_opd);
      setVal('edit_status_rekomendasi', r.status_rekomendasi);
      setVal('edit_link_dokumen', r.link_dokumen);
      setVal('edit_catatan_romantik', r.catatan);

      const infoPdf = document.getElementById('edit_info_pdf');
      if (infoPdf) {
        if (r.file_pdf) {
          infoPdf.innerHTML = `PDF tersimpan: <a href="/storage/${r.file_pdf}" target="_blank" rel="noopener" class="text-success fw-semibold">Lihat PDF</a>`;
        } else {
          infoPdf.textContent = 'Belum ada file PDF terunggah.';
        }
      }

      const aktifEl = document.getElementById('edit_aktif_romantik');
      if (aktifEl) aktifEl.checked = !!r.aktif;

      if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      }
    });
  });
});
</script>
@endsection
