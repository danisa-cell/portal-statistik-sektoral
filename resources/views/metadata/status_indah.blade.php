@extends('layouts.app')

@section('content')
@php
  $indahRows = $rows->map(function ($r) {
      $stVerif = (string) ($r->status_verifikasi ?? $r->status ?? 'menunggu');
      $judul = (string) ($r->judul_kegiatan ?? $r->nama_kegiatan ?? ('Pengajuan #' . $r->id_pengajuan));
      $opd = (string) ($r->nama_opd_join ?? $r->nama_opd ?? '-');
      $tgl = $r->tanggal_entry_indah ? substr((string) $r->tanggal_entry_indah, 0, 16) : '-';

      return [
          'id' => $r->id_pengajuan,
          'update_url' => route('metadata.indah.update', $r->id_pengajuan),
          'judul' => $judul,
          'opd' => $opd,
          'tahun' => (string) ($r->tahun ?? date('Y')),
          'status_verifikasi' => $stVerif,
          'is_acc_bps' => $stVerif === 'disetujui',
          'status_indah' => (string) ($r->status_indah ?? 'belum_entry'),
          'id_indah_referensi' => (string) ($r->id_indah_referensi ?? ''),
          'catatan_indah' => (string) ($r->catatan_indah ?? ''),
          'tanggal_entry_indah' => $tgl,
      ];
  })->values();

  $canOverrideIndahAcc = (bool) ($canOverrideIndahAcc ?? false);
  $totalIndah = $rows->count();
  $selesaiIndah = $indahRows->where('status_indah', 'selesai_entry')->count();
  $prosesIndah = $indahRows->where('status_indah', 'proses_entry')->count();
  $kendalaIndah = $indahRows->where('status_indah', 'kendala')->count();
@endphp

<style>
  .ind-hero {
    background: #FFFFFF;
    color: #133824;
    border: 1px solid #B9DEC5;
    border-left: 4px solid #258A4E;
    border-radius: 6px;
    padding: 16px 20px;
    box-shadow: 0 2px 8px rgba(31, 138, 76, 0.06);
  }
  .ind-kpi {
    background: #FFFFFF;
    border: 1px solid #CBE4D3;
    border-top: 3px solid #258A4E;
    border-radius: 6px;
    padding: 12px 16px;
  }
  .ind-panel {
    background: #FFFFFF;
    border: 1px solid #CBE4D3;
    border-radius: 6px;
    overflow: hidden;
  }
  .ind-table {
    border-collapse: separate !important;
    border-spacing: 0 !important;
  }
  .ind-table thead th {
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
  .ind-table tbody td {
    padding: 11px 12px;
    font-size: 0.83rem;
    border-top: none !important;
    border-bottom: 1px solid #C5DEC9 !important;
    vertical-align: middle;
  }
  .ind-table tbody tr:last-child td {
    border-bottom: none !important;
  }
  .ind-table tbody tr:hover td {
    background: #F3FAF5;
  }
  .btn-ind-green {
    background: #258A4E;
    color: #FFFFFF;
    border: 1px solid #1E7541;
    border-radius: 6px;
    font-weight: 600;
  }
  .btn-ind-green:hover {
    background: #1D7240;
    color: #FFFFFF;
  }
  .btn-ind-outline {
    background: #FFFFFF;
    color: #217C46;
    border: 1px solid #8CC6A2;
    border-radius: 6px;
    font-weight: 600;
  }
  .btn-ind-outline:hover {
    background: #EBF7F0;
    color: #175E33;
  }
  .ind-aksi-group {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    flex-wrap: nowrap;
  }
  .ind-icon-btn {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    padding: 0;
    flex-shrink: 0;
  }
  .btn-ind-folder {
    background: #EFF6FF;
    color: #1D6FA5;
    border: 1px solid #93C5FD;
  }
  .btn-ind-folder:hover {
    background: #1D6FA5;
    color: #FFFFFF;
    border-color: #1D6FA5;
  }
  .btn-ind-detail {
    background: #F8FAFC;
    color: #334155;
    border: 1px solid #CBD5E1;
  }
  .btn-ind-detail:hover {
    background: #334155;
    color: #FFFFFF;
    border-color: #334155;
  }
  .btn-ind-edit {
    background: #23864B;
    color: #FFFFFF;
    border: 1px solid #1E7541;
  }
  .btn-ind-edit:hover {
    background: #1B6E3D;
    color: #FFFFFF;
    border-color: #1B6E3D;
  }
  .btn-ind-reset {
    background: #FEF2F2;
    color: #DC2626;
    border: 1px solid #FCA5A5;
  }
  .btn-ind-reset:hover {
    background: #DC2626;
    color: #FFFFFF;
    border-color: #DC2626;
  }
</style>

<div class="container-fluid py-3">
  <div class="ind-hero d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
      <div class="text-uppercase fw-bold mb-1" style="font-size:0.69rem;letter-spacing:0.08em;color:#23864B;">
        <i class="bx bx-cloud-upload me-1"></i> Pengelolaan Metadata · BPS Kota Madiun
      </div>
      <h4 class="mb-1 fw-bold" style="color:#133824;">Status Entry INDAH</h4>
      <small class="text-muted">Pencatatan monitoring manual entry INDAH oleh Kominfo setelah pengajuan mendapat ACC BPS.</small>
    </div>

    @if($canManageIndah)
      <button type="button" class="btn btn-ind-green px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahIndah">
        <i class="bx bx-plus-circle me-1"></i> Catat INDAH
      </button>
    @endif
  </div>

  <div class="row g-3 mb-3">
    <div class="col-md-3">
      <div class="ind-kpi">
        <div class="small text-muted fw-semibold">Total Pengajuan</div>
        <div class="fs-4 fw-bold" style="color:#1B6E3D;">{{ $totalIndah }}</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="ind-kpi" style="border-top-color:#34A060;">
        <div class="small text-muted fw-semibold">Selesai Entry</div>
        <div class="fs-4 fw-bold" style="color:#23864B;">{{ $selesaiIndah }}</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="ind-kpi" style="border-top-color:#D99B26;">
        <div class="small text-muted fw-semibold">Proses Entry</div>
        <div class="fs-4 fw-bold" style="color:#9A6700;">{{ $prosesIndah }}</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="ind-kpi" style="border-top-color:#C62828;">
        <div class="small text-muted fw-semibold">Kendala</div>
        <div class="fs-4 fw-bold" style="color:#B42318;">{{ $kendalaIndah }}</div>
      </div>
    </div>
  </div>

  @if(session('success') || session('deleted') || session('error'))
    @php
      $isError = (bool) session('error');
      $isDeleted = ! $isError && (bool) session('deleted');
      $popupMsg = session('error') ?? session('deleted') ?? session('success');
      $popupTitle = $isError ? 'Gagal' : ($isDeleted ? 'Berhasil Direset' : 'Berhasil');
      $popupColor = ($isError || $isDeleted) ? '#B42318' : '#23864B';
      $popupIcon = $isError ? 'bx-error-circle' : ($isDeleted ? 'bx-trash' : 'bx-check-circle');
    @endphp
    <div class="modal fade" id="modalNotifIndah" tabindex="-1" aria-hidden="true">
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
                    style="background:{{ $popupColor }};border:none;border-radius:6px;"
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

  <div class="ind-panel mb-3 p-3">
    <form method="GET" class="row g-2 align-items-center">
      <div class="col-md-6">
        <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari kegiatan atau OPD...">
      </div>
      <div class="col-md-3">
        <select name="status_indah" class="form-select form-select-sm">
          <option value="">Semua Status INDAH</option>
          <option value="belum_entry" @selected($statusIndah === 'belum_entry')>Belum Entry</option>
          <option value="proses_entry" @selected($statusIndah === 'proses_entry')>Proses Entry</option>
          <option value="selesai_entry" @selected($statusIndah === 'selesai_entry')>Selesai Entry</option>
          <option value="kendala" @selected($statusIndah === 'kendala')>Kendala</option>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-sm btn-ind-green flex-fill">Filter</button>
        <a href="{{ route('metadata.indah.index') }}" class="btn btn-sm btn-ind-outline">Reset</a>
      </div>
    </form>
  </div>

  <div class="ind-panel">
    <div class="table-responsive">
      <table class="table ind-table mb-0">
        <thead>
          <tr>
            <th class="text-center" style="width:55px;">No.</th>
            <th>Kegiatan / OPD</th>
            <th class="text-center">ACC BPS</th>
            <th class="text-center">Status INDAH</th>
            <th>Ref / Catatan</th>
            <th class="text-center" style="width:180px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($rows as $r)
            @php
              $item = $indahRows[$loop->index];
              $stIndah = $item['status_indah'];
              $canEditRow = $canManageIndah && ($item['is_acc_bps'] || $canOverrideIndahAcc);
              $editUrl = \Illuminate\Support\Facades\Route::has('metadata.edit')
                  ? route('metadata.edit', ['pengajuan' => $r->id_pengajuan])
                  : 'javascript:void(0);';
            @endphp
            <tr>
              <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
              <td>
                <div class="fw-bold" style="color:#133824;">{{ $item['judul'] }}</div>
                <small class="text-muted">{{ $item['opd'] }} · TA {{ $item['tahun'] }}</small>
              </td>
              <td class="text-center">
                @if($item['is_acc_bps'])
                  <span class="badge bg-success">ACC BPS</span>
                @else
                  <span class="badge bg-warning text-dark">Menunggu ACC BPS</span>
                @endif
              </td>
              <td class="text-center">
                @if($stIndah === 'selesai_entry')
                  <span class="badge bg-success">Selesai Entry</span>
                @elseif($stIndah === 'proses_entry')
                  <span class="badge bg-info text-dark">Proses Entry</span>
                @elseif($stIndah === 'kendala')
                  <span class="badge bg-danger">Kendala</span>
                @else
                  <span class="badge bg-light text-dark border">Belum Entry</span>
                @endif
              </td>
              <td class="small text-muted">
                @if($item['id_indah_referensi'] !== '')
                  <div class="fw-semibold text-dark">{{ $item['id_indah_referensi'] }}</div>
                @endif
                {{ $item['catatan_indah'] !== '' ? $item['catatan_indah'] : '-' }}
              </td>
              <td class="text-center">
                <div class="ind-aksi-group">
                  <a href="{{ $editUrl }}" class="btn btn-sm btn-ind-folder ind-icon-btn" title="Buka Form Metadata">
                    <i class="bx bx-folder-open"></i>
                  </a>
                  <button type="button" class="btn btn-sm btn-ind-detail ind-icon-btn btn-detail-indah"
                          title="Detail" data-idx="{{ $loop->index }}">
                    <i class="bx bx-show"></i>
                  </button>
                  @if($canEditRow)
                    <button type="button" class="btn btn-sm btn-ind-edit ind-icon-btn btn-update-indah"
                            title="{{ $item['is_acc_bps'] ? 'Update Status INDAH' : 'Update Status INDAH (Override Superadmin/BPS)' }}"
                            data-idx="{{ $loop->index }}">
                      <i class="bx bx-edit-alt"></i>
                    </button>
                    <form method="POST"
                          action="{{ route('metadata.indah.destroy', $r->id_pengajuan) }}"
                          class="d-inline m-0 form-konfirmasi-hapus"
                          data-hapus-pesan="Reset catatan Entry INDAH untuk {{ $item['judul'] }}?">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-ind-reset ind-icon-btn" title="Reset INDAH">
                        <i class="bx bx-trash"></i>
                      </button>
                    </form>
                  @else
                    <button type="button" class="btn btn-sm btn-secondary" style="border-radius:6px;" disabled title="Menunggu ACC BPS">
                      Terkunci
                    </button>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pengajuan metadata.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@includeIf('metadata.aksi.status_indah.modal_tambah_indah')
@includeIf('metadata.aksi.status_indah.modal_update_indah')
@includeIf('metadata.aksi.status_indah.modal_detail_indah')

<script>
document.addEventListener('DOMContentLoaded', () => {
  const notifEl = document.getElementById('modalNotifIndah');
  if (notifEl && window.bootstrap && bootstrap.Modal) {
    bootstrap.Modal.getOrCreateInstance(notifEl).show();
  }

  const rows = @json($indahRows);
  const updateModalEl = document.getElementById('modalUpdateIndah');
  const detailModalEl = document.getElementById('modalDetailIndah');

  document.querySelectorAll('.btn-update-indah').forEach((btn) => {
    btn.addEventListener('click', () => {
      const r = rows[parseInt(btn.dataset.idx, 10)];
      if (!r || !updateModalEl) return;

      const form = document.getElementById('formUpdateIndah');
      if (form) form.action = r.update_url;

      const judulEl = document.getElementById('indah_judul_kegiatan');
      if (judulEl) {
        const overrideNote = !r.is_acc_bps ? ' · [Override Superadmin/BPS]' : '';
        judulEl.textContent = `${r.judul} (${r.opd} · TA ${r.tahun})${overrideNote}`;
      }

      const stEl = document.getElementById('indah_status');
      if (stEl) stEl.value = r.status_indah || 'belum_entry';

      const refEl = document.getElementById('indah_ref');
      if (refEl) refEl.value = r.id_indah_referensi ?? '';

      const catEl = document.getElementById('indah_catatan');
      if (catEl) catEl.value = r.catatan_indah ?? '';

      if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(updateModalEl).show();
      }
    });
  });

  document.querySelectorAll('.btn-detail-indah').forEach((btn) => {
    btn.addEventListener('click', () => {
      const r = rows[parseInt(btn.dataset.idx, 10)];
      if (!r || !detailModalEl) return;

      const setText = (id, v) => {
        const el = document.getElementById(id);
        if (el) el.textContent = v && String(v).trim() !== '' ? v : '-';
      };

      setText('det_indah_judul', r.judul);
      setText('det_indah_opd', `${r.opd} · TA ${r.tahun}`);
      setText('det_indah_verif', r.is_acc_bps ? 'ACC BPS' : (r.status_verifikasi || 'Menunggu'));
      setText('det_indah_status', (r.status_indah || 'belum_entry').replace('_', ' '));
      setText('det_indah_ref', r.id_indah_referensi);
      setText('det_indah_tgl', r.tanggal_entry_indah);
      setText('det_indah_catatan', r.catatan_indah);

      if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(detailModalEl).show();
      }
    });
  });
});
</script>
@endsection
