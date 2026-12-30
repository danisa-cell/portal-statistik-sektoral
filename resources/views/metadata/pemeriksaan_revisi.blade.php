@extends('layouts.app')

@section('content')
@php
  $reviewRows = $rows->map(function ($r) {
      $st = (string) ($r->status_verifikasi ?? $r->status ?? 'menunggu');

      return [
          'id' => $r->id_pengajuan,
          'review_url' => route('metadata.pemeriksaan.review', $r->id_pengajuan),
          'judul' => (string) ($r->judul_kegiatan ?? $r->nama_kegiatan ?? ('Pengajuan #' . $r->id_pengajuan)),
          'opd' => (string) ($r->nama_opd_join ?? $r->nama_opd ?? '-'),
          'tahun' => (string) ($r->tahun ?? date('Y')),
          'status' => $st,
          'catatan' => (string) ($r->catatan_revisi ?? ''),
      ];
  })->values();

  $badge = [
      'menunggu' => ['Menunggu', 'bg-warning text-dark'],
      'diteruskan_bps' => ['Cek BPS', 'bg-info text-dark'],
      'revisi' => ['Revisi', 'bg-danger'],
      'disetujui' => ['ACC BPS', 'bg-success'],
  ];

  $c = $reviewRows->countBy('status');
  $lain = ($c['diteruskan_bps'] ?? 0) + ($c['revisi'] ?? 0) + ($c['disetujui'] ?? 0);
  $kartu = [
      ['Menunggu', $reviewRows->count() - $lain, '#F0A500'],
      ['Cek BPS', $c['diteruskan_bps'] ?? 0, '#0DCAF0'],
      ['Revisi', $c['revisi'] ?? 0, '#DC3545'],
      ['ACC BPS', $c['disetujui'] ?? 0, '#258A4E'],
  ];
@endphp

<style>
  .prv-hero { background:#fff;color:#133824;border:1px solid #B9DEC5;border-left:5px solid #258A4E;border-radius:12px;padding:20px 24px; }
  .prv-panel { background:#fff;border:1px solid #DCEBE1;border-radius:12px;box-shadow:0 2px 8px rgba(19,56,36,.06);overflow:hidden; }
  .prv-card { border-left:5px solid; }
  .prv-table thead th { background:#F0F8F3!important;color:#1B6E3D!important;font-size:.72rem;text-transform:uppercase;padding:12px; }
  .prv-table tbody td { padding:13px 12px;font-size:.85rem;vertical-align:middle; }
  .btn-prv-green { background:#258A4E;color:#fff;border:1px solid #1E7541;border-radius:8px;font-weight:600; }
  .btn-prv-green:hover { background:#1E7541;color:#fff; }
  .btn-prv-outline { background:#fff;color:#217C46;border:1px solid #8CC6A2;border-radius:8px;font-weight:600; }
</style>

<div class="container-fluid py-3">
  <div class="prv-hero mb-3">
    <div class="text-uppercase fw-bold small" style="color:#23864B;">Pengelolaan Metadata · BPS Kota Madiun</div>
    <h4 class="mb-1 fw-bold" style="color:#133824;">Pemeriksaan &amp; Revisi Metadata</h4>
    <small class="text-muted">Alur: OPD → Kominfo (Teruskan ke BPS / Revisi) → BPS (ACC / Revisi) → Kominfo (Status Entry INDAH).</small>
  </div>

  @if(session('success') || session('error'))
    <div class="alert {{ session('error') ? 'alert-danger' : 'alert-success' }} py-2 px-3 small mb-3">
      {{ session('error') ?? session('success') }}
    </div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger py-2 px-3 small mb-3">{{ $errors->first() }}</div>
  @endif

  <div class="row g-2 mb-3">
    @foreach($kartu as [$label, $jumlah, $warna])
      <div class="col-6 col-md-3">
        <div class="prv-panel prv-card p-3" style="border-left-color:{{ $warna }};">
          <small class="text-muted">{{ $label }}</small>
          <h3 class="fw-bold mb-0">{{ $jumlah }}</h3>
        </div>
      </div>
    @endforeach
  </div>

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
      <table class="table table-hover prv-table mb-0">
        <thead>
          <tr>
            <th class="text-center" style="width:55px;">No.</th>
            <th>Kegiatan / Tahun</th>
            <th>OPD</th>
            <th class="text-center">Status</th>
            <th>Catatan</th>
            <th class="text-center" style="width:260px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($reviewRows as $item)
            @php [$teks, $kelas] = $badge[$item['status']] ?? $badge['menunggu']; @endphp
            <tr>
              <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
              <td>
                <div class="fw-bold" style="color:#133824;">{{ $item['judul'] }}</div>
                <small class="text-muted">TA {{ $item['tahun'] }}</small>
              </td>
              <td>{{ $item['opd'] }}</td>
              <td class="text-center"><span class="badge rounded-pill {{ $kelas }}">{{ $teks }}</span></td>
              <td class="small text-muted">{{ $item['catatan'] !== '' ? $item['catatan'] : '-' }}</td>
              <td class="text-center">
                <div class="d-inline-flex gap-1">
                  @if(\Illuminate\Support\Facades\Route::has('metadata.edit'))
                    <a href="{{ route('metadata.edit', ['pengajuan' => $item['id']]) }}" class="btn btn-sm btn-prv-outline">Buka Form</a>
                  @endif
                  @if($canReview)
                    <button type="button" class="btn btn-sm btn-prv-green btn-periksa-metadata" data-idx="{{ $loop->index }}">Periksa</button>
                  @endif
                  @if($isBpsOrSuper && $item['status'] !== 'disetujui' && \Illuminate\Support\Facades\Route::has('metadata.pemeriksaan.destroy'))
                    <form method="POST" action="{{ route('metadata.pemeriksaan.destroy', $item['id']) }}" onsubmit="return confirm('Yakin hapus pengajuan ini?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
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

@if($canReview)
<div class="modal fade" id="modalPeriksaMetadata" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" id="formPeriksaMetadata" class="modal-content">
      @csrf
      @method('PUT')
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Periksa Metadata</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <p class="fw-semibold" id="prv_judul_kegiatan"></p>
        <label class="form-label small" for="prv_keputusan">Keputusan</label>
        <select name="keputusan" id="prv_keputusan" class="form-select mb-3" required>
          <option value="diteruskan_bps">Teruskan ke BPS</option>
          @if($isBpsOrSuper)
            <option value="disetujui">ACC BPS</option>
          @endif
          <option value="revisi">Revisi</option>
          <option value="menunggu">Menunggu</option>
        </select>
        <label class="form-label small" for="prv_catatan">Catatan</label>
        <textarea name="catatan_pemeriksa" id="prv_catatan" class="form-control" rows="3" maxlength="1000"></textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-prv-outline" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-sm btn-prv-green">Simpan</button>
      </div>
    </form>
  </div>
</div>
@endif

<script>
document.addEventListener('DOMContentLoaded', () => {
  const rows = @json($reviewRows);
  const modalEl = document.getElementById('modalPeriksaMetadata');

  document.querySelectorAll('.btn-periksa-metadata').forEach((btn) => {
    btn.addEventListener('click', () => {
      const r = rows[parseInt(btn.dataset.idx, 10)];
      if (!r || !modalEl) return;

      document.getElementById('formPeriksaMetadata').action = r.review_url;
      document.getElementById('prv_judul_kegiatan').textContent = `${r.judul} (${r.opd} · TA ${r.tahun})`;

      const kepEl = document.getElementById('prv_keputusan');
      const opts = Array.from(kepEl.options).map((o) => o.value);
      kepEl.value = opts.includes(r.status) ? r.status : 'diteruskan_bps';
      document.getElementById('prv_catatan').value = r.catatan ?? '';

      if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      } else {
        alert('Bootstrap JS belum dimuat di layouts/app.blade.php');
      }
    });
  });
});
</script>
@endsection