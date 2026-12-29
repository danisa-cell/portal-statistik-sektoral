@extends('layouts.app')

@section('content')
@php
  $reviewRows = $rows->map(function ($r) {
      $st = (string) ($r->status_verifikasi ?? $r->status ?? 'menunggu');
      $judul = (string) ($r->judul_kegiatan ?? $r->nama_kegiatan ?? ('Pengajuan #' . $r->id_pengajuan));
      $opd = (string) ($r->nama_opd_join ?? $r->nama_opd ?? '-');
      $catatan = (string) ($r->catatan_revisi ?? '');

      return [
          'id' => $r->id_pengajuan,
          'review_url' => route('metadata.pemeriksaan.review', $r->id_pengajuan),
          'judul' => $judul,
          'opd' => $opd,
          'tahun' => (string) ($r->tahun ?? date('Y')),
          'status' => $st,
          'catatan' => $catatan,
      ];
  })->values();
@endphp

<style>
  .prv-hero { background:#fff;color:#133824;border:1px solid #B9DEC5;border-left:4px solid #258A4E;border-radius:6px;padding:16px 20px; }
  .prv-panel { background:#fff;border:1px solid #CBE4D3;border-radius:6px;overflow:hidden; }
  .prv-table thead th { background:#23864B!important;color:#fff!important;font-size:.72rem;text-transform:uppercase;padding:10px 12px;border-bottom:2px solid #1B6E3D!important; }
  .prv-table tbody td { padding:11px 12px;font-size:.83rem;border-bottom:1px solid #C5DEC9!important;vertical-align:middle; }
  .btn-prv-green { background:#258A4E;color:#fff;border:1px solid #1E7541;border-radius:6px;font-weight:600; }
  .btn-prv-outline { background:#fff;color:#217C46;border:1px solid #8CC6A2;border-radius:6px;font-weight:600; }
</style>

<div class="container-fluid py-3">
  <div class="prv-hero mb-3">
    <div class="text-uppercase fw-bold small" style="color:#23864B;">Pengelolaan Metadata · BPS Kota Madiun</div>
    <h4 class="mb-1 fw-bold" style="color:#133824;">Pemeriksaan &amp; Revisi Metadata</h4>
    <small class="text-muted">Alur: OPD → Kominfo (Teruskan ke BPS / Revisi) → BPS (ACC BPS / Revisi) → Kominfo (Status Entry INDAH).</small>
  </div>

  @if(session('success') || session('error'))
    <div class="alert {{ session('error') ? 'alert-danger' : 'alert-success' }} py-2 px-3 small mb-3" style="border-radius:6px;">
      {{ session('error') ?? session('success') }}
    </div>
  @endif

  <div class="prv-panel mb-3 p-3">
    <form method="GET" class="row g-2 align-items-center">
      <div class="col-md-6">
        <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari kegiatan, OPD, atau tahun...">
      </div>
      <div class="col-md-3">
        <select name="status" class="form-select form-select-sm">
          <option value="">Semua Status</option>
          <option value="menunggu" @selected($status === 'menunggu')>Menunggu</option>
          <option value="diteruskan_bps" @selected($status === 'diteruskan_bps')>Diteruskan ke BPS</option>
          <option value="revisi" @selected($status === 'revisi')>Revisi</option>
          <option value="disetujui" @selected($status === 'disetujui')>ACC BPS</option>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-sm btn-prv-green flex-fill">Filter</button>
        <a href="{{ route('metadata.pemeriksaan.index') }}" class="btn btn-sm btn-prv-outline">Reset</a>
      </div>
    </form>
  </div>

  <div class="prv-panel">
    <div class="table-responsive">
      <table class="table prv-table mb-0">
        <thead>
          <tr>
            <th class="text-center" style="width:55px;">No.</th>
            <th>Kegiatan / Tahun</th>
            <th>OPD</th>
            <th class="text-center">Status</th>
            <th>Catatan</th>
            <th class="text-center" style="width:170px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($rows as $r)
            @php
              $item = $reviewRows[$loop->index];
              $editUrl = \Illuminate\Support\Facades\Route::has('metadata.edit')
                  ? route('metadata.edit', ['pengajuan' => $r->id_pengajuan])
                  : 'javascript:void(0);';
            @endphp
            <tr>
              <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
              <td>
                <div class="fw-bold" style="color:#133824;">{{ $item['judul'] }}</div>
                <small class="text-muted">TA {{ $item['tahun'] }}</small>
              </td>
              <td>{{ $item['opd'] }}</td>
              <td class="text-center">
                @if($item['status'] === 'disetujui')
                  <span class="badge bg-success">ACC BPS</span>
                @elseif($item['status'] === 'diteruskan_bps')
                  <span class="badge bg-info text-dark">Cek BPS</span>
                @elseif($item['status'] === 'revisi')
                  <span class="badge bg-danger">Revisi</span>
                @else
                  <span class="badge bg-warning text-dark">Menunggu</span>
                @endif
              </td>
              <td class="small text-muted">{{ $item['catatan'] !== '' ? $item['catatan'] : '-' }}</td>
              <td class="text-center">
                <div class="d-inline-flex gap-1">
                  <a href="{{ $editUrl }}" class="btn btn-sm btn-prv-outline">Buka Form</a>
                  @if($canReview)
                    <button type="button" class="btn btn-sm btn-prv-green btn-periksa-metadata" data-idx="{{ $loop->index }}">Periksa</button>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pengajuan metadata.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@includeIf('metadata.aksi.pemeriksaan_revisi.modal_periksa_metadata')

<script>
document.addEventListener('DOMContentLoaded', () => {
  const rows = @json($reviewRows);
  const modalEl = document.getElementById('modalPeriksaMetadata');
  document.querySelectorAll('.btn-periksa-metadata').forEach((btn) => {
    btn.addEventListener('click', () => {
      const r = rows[parseInt(btn.dataset.idx, 10)];
      if (!r || !modalEl) return;
      const form = document.getElementById('formPeriksaMetadata');
      if (form) form.action = r.review_url;
      const judulEl = document.getElementById('prv_judul_kegiatan');
      if (judulEl) judulEl.textContent = `${r.judul} (${r.opd} · TA ${r.tahun})`;
      const kepEl = document.getElementById('prv_keputusan');
      if (kepEl) {
        const opts = Array.from(kepEl.options).map((o) => o.value);
        kepEl.value = opts.includes(r.status) ? r.status : 'diteruskan_bps';
      }
      const catEl = document.getElementById('prv_catatan');
      if (catEl) catEl.value = r.catatan ?? '';
      if (window.bootstrap && bootstrap.Modal) bootstrap.Modal.getOrCreateInstance(modalEl).show();
    });
  });
});
</script>
@endsection
