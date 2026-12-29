@extends('layouts.app')

@section('content')
<style>
  .bps-var-sheet { min-width: 0; max-width: 100%; }
  .bps-var-sheet .bps-ket-table { border: 1.5px solid #146C1E !important; margin-bottom: 0; }
  .bps-var-sheet .bps-ket-table th,
  .bps-var-sheet .bps-ket-table td {
    border: 1px solid #BBD8BE !important; font-size: 0.82rem; padding: 5px 10px;
    vertical-align: middle; text-transform: none !important; letter-spacing: 0 !important;
  }
  .bps-var-sheet .bps-ket-title { background: #146C1E !important; color: #FFFFFF !important; font-weight: 700; text-align: left !important; }
  .bps-var-sheet .bps-ket-penyelenggara { background: #EDF8EE !important; color: #14452B !important; font-weight: 700; text-align: center !important; }
  .bps-var-sheet .bps-ket-label { background: #F7FBF7; font-weight: 600; color: #133824; }
  .bps-var-sheet .bps-ket-sep { text-align: center; font-weight: 700; color: #146C1E; background: #F7FBF7; padding: 4px !important; }
  .bps-var-sheet .bps-ket-val-line { display: block; min-height: 20px; border-bottom: 1px solid #9EC9A3; padding-bottom: 1px; color: #1E2E24; }
  .bps-var-sheet .bps-btn-normal { text-transform: none !important; letter-spacing: 0 !important; }

  .bps-top-scroll { overflow-x: auto; overflow-y: hidden; height: 12px; margin-bottom: 4px; max-width: 100%; }
  .bps-top-scroll-inner { height: 1px; }

  .bps-var-table-wrap {
    position: relative; isolation: isolate; width: 100%; max-width: 100%; min-width: 0;
    overflow-x: auto; border: 1.5px solid #146C1E; border-radius: 6px; background: #FFFFFF;
  }
  .bps-var-table { width: max-content; min-width: 1860px; margin-bottom: 0; border-collapse: separate; border-spacing: 0; }
  .bps-var-table thead th {
    background: #EDF8EE !important; color: #14452B !important;
    border-right: 1px solid #9EC9A3 !important; border-bottom: 1px solid #9EC9A3 !important;
    font-size: 0.74rem; font-weight: 700; line-height: 1.28; text-align: center; vertical-align: middle;
    padding: 7px 8px; text-transform: none !important; letter-spacing: 0 !important;
  }
  .bps-var-table thead tr.bps-table-num th { background: #D4ECD7 !important; color: #133824 !important; font-size: 0.72rem; font-weight: 800; padding: 4px !important; }
  .bps-var-table tbody td {
    background: #FFFFFF; border-right: 1px solid #C8DEC9 !important; border-bottom: 1px solid #C8DEC9 !important;
    font-size: 0.79rem; vertical-align: middle; padding: 7px 8px; color: #1E2E24; line-height: 1.4; overflow-wrap: anywhere;
  }
  .bps-var-table thead th:last-child, .bps-var-table tbody td:last-child { border-right: none !important; }
  .bps-var-table tbody tr:last-child td { border-bottom: none !important; }
  .bps-var-table tbody tr:hover td { background: #F2FAF3; }

  .bps-sticky-no { position: sticky; left: 0; z-index: 2; width: 52px; min-width: 52px; max-width: 52px; }
  .bps-sticky-aksi { position: sticky; left: 52px; z-index: 2; width: 118px; min-width: 118px; max-width: 118px; box-shadow: 3px 0 6px -2px rgba(20, 108, 30, 0.14); }
  .bps-var-table thead th.bps-sticky-no, .bps-var-table thead th.bps-sticky-aksi { z-index: 3; }

  .bps-cell-clamp { display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; white-space: pre-line; }
  .bps-aksi-group { display: inline-flex; align-items: center; justify-content: center; gap: 4px; flex-wrap: nowrap; }
  .bps-row-btn { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; padding: 0; font-size: 0.9rem; border-radius: 6px; }
  .bps-opt-pill { display: inline-flex; align-items: center; gap: 8px; border: 1px solid #C8DEC9; border-radius: 6px; padding: 5px 12px; background: #FFFFFF; cursor: pointer; font-size: 0.82rem; margin: 0; }
  .bps-opt-pill:hover { background: #EDF8EE; border-color: #146C1E; }
  .bps-auto-resize { overflow-y: hidden; resize: vertical; line-height: 1.5; }
  .bps-ttd-doc { max-width: 360px; margin: 24px 0 6px auto; font-size: 0.85rem; color: #133824; }
  .bps-ttd-space { height: 62px; display: flex; align-items: center; justify-content: center; color: #8FA396; font-size: 0.72rem; font-style: italic; }
  .bps-modal-dl th { width: 28%; background: #F3FAF4; color: #14452B; font-size: 0.82rem; vertical-align: top; border: 1px solid #C8DEC9; padding: 7px 10px; text-transform: none !important; }
  .bps-modal-dl td { font-size: 0.85rem; white-space: pre-wrap; line-height: 1.5; border: 1px solid #D9EAD9; padding: 7px 10px; }
</style>

@php
  $nextNoVariabel = ((int) ($variabelList->max('nomor_variabel') ?? 0)) + 1;
  $isCreateOld = old('_form_type') !== 'edit';
  $aksesOld = (int) ($isCreateOld ? old('akses_umum', 1) : 1);
  $hasSdsnRoute = \Illuminate\Support\Facades\Route::has('metadata.sdsn.search');

  $namaKegTampil = trim((string) ($kegiatan->judul_kegiatan ?? ''));
  $instansiTampil = trim((string) ($kegiatanMeta['instansi_penyelenggara'] ?? ''));
  $eselon1Tampil = trim((string) ($kegiatanMeta['eselon1'] ?? ''));
  $eselon2Tampil = trim((string) ($kegiatanMeta['eselon2'] ?? ''));
  $eselon3Tampil = trim((string) ($kegiatanMeta['eselon3'] ?? ($kegiatanMeta['pj_jabatan'] ?? '')));

  $bulanIndo = [
      1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
      5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
      9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
  ];
  $tglTtdDisplay = '................................';
  if (!empty($kegiatanMeta['penandatangan_tanggal'])) {
      try {
          $dtTtd = \Carbon\Carbon::parse($kegiatanMeta['penandatangan_tanggal']);
          $tglTtdDisplay = $dtTtd->day . ' ' . ($bulanIndo[$dtTtd->month] ?? '') . ' ' . $dtTtd->year;
      } catch (\Throwable $e) {
          $tglTtdDisplay = (string) $kegiatanMeta['penandatangan_tanggal'];
      }
  }

  $tempatTtd = !empty($kegiatanMeta['penandatangan_tempat']) ? $kegiatanMeta['penandatangan_tempat'] : 'Madiun';
  $jabatanTtd = !empty($kegiatanMeta['penandatangan_jabatan'])
      ? $kegiatanMeta['penandatangan_jabatan']
      : ('Kepala Perangkat Daerah ' . $instansiTampil);
  $namaTtd = $kegiatanMeta['penandatangan_nama'] ?? '';
  $pangkatTtd = $kegiatanMeta['penandatangan_pangkat'] ?? '';
  $nipTtd = $kegiatanMeta['penandatangan_nip'] ?? '';

  $varModalRows = $variabelList->map(function ($row) use ($pengajuan) {
      $kodeSdsn = (string) ($row->kode_sdsn ?? $row->sds_kode ?? '');
      $sesuaiSdsn = (bool) ($row->sesuai_sdsn ?? $row->sesuai_sds ?? false);
      $berkas = (string) ($row->berkas_dasar ?? '');

      return [
          'id' => $row->id_ms_variabel,
          'update_url' => route('metadata.variabel.update', [$pengajuan->id_pengajuan, $row->id_ms_variabel]),
          'no' => $row->nomor_variabel,
          'nama' => (string) ($row->nama_variabel ?? ''),
          'alias' => (string) ($row->alias ?? ''),
          'konsep' => (string) ($row->konsep ?? ''),
          'definisi' => (string) ($row->definisi ?? ''),
          'ref_pilih' => (string) ($row->referensi_pemilihan ?? ''),
          'ref_waktu' => (string) ($row->referensi_waktu ?? ''),
          'tipe_data' => (string) ($row->tipe_data ?? ''),
          'klasifikasi' => (string) ($row->klasifikasi_isian ?? ''),
          'validasi' => (string) ($row->aturan_validasi ?? ''),
          'pertanyaan' => (string) ($row->kalimat_pertanyaan ?? ''),
          'akses' => (int) ($row->akses_umum ?? 1),
          'kode_sdsn' => $kodeSdsn,
          'sesuai_sdsn' => $sesuaiSdsn,
          'berkas' => $berkas !== '' ? basename($berkas) : '',
      ];
  })->values();
@endphp

<div class="container-fluid py-3 bps-meta-wrap bps-var-sheet">
  @include('metadata._header')

  <div class="bps-doc-sheet shadow-sm mb-3">
    <div class="bps-doc-kop d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <div class="fw-bold text-success" style="font-size: 0.78rem;">BADAN PUSAT STATISTIK</div>
        <h5 class="mb-0 fw-bold" style="color: #133824;">METADATA STATISTIK VARIABEL</h5>
      </div>
      <div class="bps-kop-right">
        <span class="bps-doc-badge">MS-Var</span>
        <img src="{{ asset('assets/img/bps-logo.jpg') }}" alt="Logo BPS Kota Madiun" class="bps-kop-logo">
      </div>
    </div>

    <div class="p-3 p-md-4">
      <div class="mb-3">
        <div class="table-responsive">
          <table class="table table-sm bps-ket-table">
            <tr>
              <th colspan="6" class="bps-ket-title">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                  <span>Keterangan Kegiatan Statistik</span>
                  <a href="{{ route('metadata.ms_kegiatan', $pengajuan->id_pengajuan) }}"
                     class="btn btn-sm py-0 px-2 fw-semibold bps-btn-normal"
                     style="background: #FFFFFF; color: #146C1E; border: none; font-size: 0.75rem;">
                    <i class="bx bx-edit-alt me-1"></i> {{ $namaKegTampil === '' ? 'Isi di MS-Kegiatan' : 'Ubah di MS-Kegiatan' }}
                  </a>
                </div>
              </th>
            </tr>
            <tr>
              <td rowspan="2" class="bps-ket-label" style="width: 17%;">Nama Kegiatan</td>
              <td rowspan="2" style="width: 31%;">
                @if($namaKegTampil !== '')
                  <span class="fw-semibold">{{ $namaKegTampil }}</span>
                @else
                  <span class="text-muted fst-italic">Belum diisi di MS-Kegiatan</span>
                @endif
              </td>
              <td rowspan="4" class="bps-ket-penyelenggara" style="width: 11%;">Penyelenggara</td>
              <td class="bps-ket-label" style="width: 15%;">Instansi</td>
              <td class="bps-ket-sep" style="width: 2%;">:</td>
              <td style="width: 24%;"><span class="bps-ket-val-line {{ $instansiTampil === '' ? 'text-muted fst-italic' : '' }}">{{ $instansiTampil !== '' ? $instansiTampil : 'Otomatis dari MS-Kegiatan' }}</span></td>
            </tr>
            <tr>
              <td class="bps-ket-label">Unit Kerja Eselon I</td><td class="bps-ket-sep">:</td>
              <td><span class="bps-ket-val-line">{{ $eselon1Tampil !== '' ? $eselon1Tampil : '-' }}</span></td>
            </tr>
            <tr>
              <td rowspan="2" class="bps-ket-label">Kode Kegiatan<br><small class="fw-normal text-muted">(diisi oleh petugas)</small></td>
              <td rowspan="2">
                @if(!empty($kegiatan->kode_kegiatan_petugas))
                  <span class="fw-bold text-success">{{ $kegiatan->kode_kegiatan_petugas }}</span>
                @else
                  <span class="text-muted fst-italic">Diisi oleh petugas BPS</span>
                @endif
              </td>
              <td class="bps-ket-label">Unit Kerja Eselon II</td><td class="bps-ket-sep">:</td>
              <td><span class="bps-ket-val-line">{{ $eselon2Tampil !== '' ? $eselon2Tampil : '-' }}</span></td>
            </tr>
            <tr>
              <td class="bps-ket-label">Unit Kerja Eselon III</td><td class="bps-ket-sep">:</td>
              <td><span class="bps-ket-val-line">{{ $eselon3Tampil !== '' ? $eselon3Tampil : '-' }}</span></td>
            </tr>
          </table>
        </div>
        <small class="text-muted d-block mt-1" style="font-size: 0.74rem;">
          <i class="bx bx-info-circle me-1"></i> Data header ditarik otomatis dari tab <strong>MS-Kegiatan</strong> agar tidak perlu input berulang.
        </small>
      </div>

      @if($errors->any())
        <div class="alert alert-danger bps-alert bps-alert-danger align-items-start py-2 px-3 small mb-3" role="alert">
          <i class="bx bx-error-circle mt-1"></i>
          <ul class="mb-0 ps-3 fw-normal">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
        </div>
      @endif

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
        <div class="small text-muted">Total variabel terdaftar: <strong class="text-success">{{ $variabelList->count() }}</strong> baris</div>
        <div class="d-flex flex-wrap align-items-center gap-2">
          <div class="btn-group btn-group-sm" role="group" aria-label="Geser tabel">
            <button type="button" class="btn btn-outline-secondary bps-btn-normal" id="btnVarScrollLeft"><i class="bx bx-chevron-left"></i> Kiri</button>
            <button type="button" class="btn btn-outline-secondary bps-btn-normal" id="btnVarScrollRight">Kanan <i class="bx bx-chevron-right"></i></button>
          </div>
          @if($canEdit)
            <button type="button" class="btn btn-sm btn-success bps-btn-normal"
                    data-bs-toggle="collapse" data-bs-target="#collapseFormVariabel"
                    aria-expanded="{{ $variabelList->isEmpty() || ($errors->any() && $isCreateOld) ? 'true' : 'false' }}">
              <i class="bx bx-plus me-1"></i> Tambah / Tutup Form Variabel
            </button>
          @endif
        </div>
      </div>

      @if($canEdit)
        <div class="collapse {{ $variabelList->isEmpty() || ($errors->any() && $isCreateOld) ? 'show' : '' }}" id="collapseFormVariabel">
          <form method="POST" action="{{ route('metadata.variabel.store', $pengajuan->id_pengajuan) }}"
                enctype="multipart/form-data" class="border rounded p-3 mb-3" style="background: #F9FCF9; border-color: #BBD8BE !important;">
            @csrf
            <input type="hidden" name="_form_type" value="create">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom">
              <div class="fw-bold text-success"><i class="bx bx-edit-alt me-1"></i> Formulir Tambah Baris MS-Variabel (Kolom 1–12)</div>
              <small class="text-muted">Klik <strong>Lihat Penuh</strong> untuk uraian panjang.</small>
            </div>
            <div class="row g-3">
              <div class="col-6 col-md-2"><label class="form-label fw-semibold"><span class="bps-no">(1)</span> No.</label><input type="number" min="1" name="nomor_variabel" class="form-control form-control-sm" value="{{ $isCreateOld ? old('nomor_variabel', $nextNoVariabel) : $nextNoVariabel }}" required></div>
              <div class="col-12 col-md-6"><label class="form-label fw-semibold"><span class="bps-no">(2)</span> Nama Variabel</label><input name="nama_variabel" id="inpVarNama" class="form-control form-control-sm" value="{{ $isCreateOld ? old('nama_variabel') : '' }}" required></div>
              <div class="col-12 col-md-4"><label class="form-label fw-semibold"><span class="bps-no">(3)</span> Alias</label><input name="alias" class="form-control form-control-sm" value="{{ $isCreateOld ? old('alias') : '' }}"></div>

              @foreach([
                ['(4) Konsep', 'inpVarKonsep', 'konsep', 2],
                ['(5) Definisi', 'inpVarDefinisi', 'definisi', 3],
                ['(6) Referensi Pemilihan', 'inpVarRefPilih', 'referensi_pemilihan', 2],
                ['(9) Klasifikasi Isian', 'inpVarKlasifikasi', 'klasifikasi_isian', 3],
                ['(10) Aturan Validasi', 'inpVarValidasi', 'aturan_validasi', 3],
                ['(11) Kalimat Pertanyaan', 'inpVarPertanyaan', 'kalimat_pertanyaan', 2],
              ] as [$lbl, $id, $name, $rows])
                <div class="{{ $name === 'referensi_pemilihan' ? 'col-md-6' : ($name === 'klasifikasi_isian' || $name === 'aturan_validasi' ? 'col-md-6' : ($name === 'kalimat_pertanyaan' ? 'col-md-8' : 'col-12')) }}">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label mb-0 fw-semibold"><span class="bps-no">{{ explode(' ', $lbl)[0] }}</span> {{ substr($lbl, strpos($lbl, ' ') + 1) }}</label>
                    <button type="button" class="btn btn-sm btn-outline-success py-0 px-2 bps-btn-normal btn-var-field-penuh" data-target="{{ $id }}" data-judul="{{ $lbl }}"><i class="bx bx-fullscreen me-1"></i> Lihat Penuh</button>
                  </div>
                  <textarea id="{{ $id }}" name="{{ $name }}" class="form-control form-control-sm bps-auto-resize" rows="{{ $rows }}">{{ $isCreateOld ? old($name) : '' }}</textarea>
                </div>
              @endforeach

              <div class="col-md-3"><label class="form-label fw-semibold"><span class="bps-no">(7)</span> Referensi Waktu</label><input name="referensi_waktu" class="form-control form-control-sm" value="{{ $isCreateOld ? old('referensi_waktu') : '' }}"></div>
              <div class="col-md-3">
                <label class="form-label fw-semibold"><span class="bps-no">(8)</span> Tipe Data</label>
                <input name="tipe_data" list="listTipeDataBps" class="form-control form-control-sm" value="{{ $isCreateOld ? old('tipe_data') : '' }}">
                <datalist id="listTipeDataBps"><option value="Integer"><option value="Float"><option value="String"><option value="Char"><option value="Boolean"><option value="Date"><option value="Array"><option value="Binary"></datalist>
              </div>
              <div class="col-md-4">
                <label class="form-label fw-semibold d-block"><span class="bps-no">(12)</span> Dapat Diakses Umum?</label>
                <div class="d-flex flex-wrap gap-2">
                  <label class="bps-opt-pill"><input type="radio" name="akses_umum" value="1" class="form-check-input mt-0" @checked($aksesOld === 1)><span>Ya <strong class="text-success">- 1</strong></span></label>
                  <label class="bps-opt-pill"><input type="radio" name="akses_umum" value="2" class="form-check-input mt-0" @checked($aksesOld === 2)><span>Tidak <strong class="text-success">- 2</strong></span></label>
                </div>
              </div>

              <div class="col-12 pt-2 border-top">
                <div class="row g-3 align-items-end">
                  <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Kode SDSN / DNA BPS (opsional)</label>
                    <div class="input-group input-group-sm">
                      <input name="kode_sdsn" id="inpVarKodeSdsn" class="form-control" value="{{ $isCreateOld ? old('kode_sdsn') : '' }}">
                      @if($hasSdsnRoute)<button type="button" class="btn btn-outline-success bps-btn-normal" id="btnCekSdsn"><i class="bx bx-search"></i> Cek</button>@endif
                    </div>
                    <div id="hasilSdsnWrap" class="small mt-1" style="display: none;"></div>
                  </div>
                  <div class="col-md-5"><label class="form-label small fw-semibold mb-1">Berkas Dasar (PDF/DOC/DOCX, maks. 5 MB)</label><input type="file" name="berkas_dasar" class="form-control form-control-sm" accept=".pdf,.doc,.docx"></div>
                  <div class="col-md-3"><div class="form-check mb-1"><input class="form-check-input" type="checkbox" name="sesuai_sdsn" value="1" id="sesuaiSdsn" @checked($isCreateOld && old('sesuai_sdsn'))><label class="form-check-label small fw-semibold" for="sesuaiSdsn">Sesuai SDSN / DNA BPS</label></div></div>
                </div>
              </div>

              <div class="col-12 d-flex justify-content-end pt-2 border-top">
                <button type="submit" class="btn btn-success btn-sm px-4 bps-btn-normal"><i class="bx bx-save me-1"></i> Simpan Baris Variabel</button>
              </div>
            </div>
          </form>
        </div>
      @endif

      <div class="bps-top-scroll" id="varTopScroll" aria-hidden="true"><div class="bps-top-scroll-inner" id="varTopScrollInner"></div></div>

      <div class="bps-var-table-wrap" id="varTableWrap">
        <table class="table table-sm bps-var-table">
          <thead>
            <tr>
              <th class="bps-sticky-no">No.</th><th class="bps-sticky-aksi">Aksi</th>
              <th style="width: 175px;">Nama Variabel</th><th style="width: 115px;">Alias</th><th style="width: 175px;">Konsep</th>
              <th style="width: 235px;">Definisi</th><th style="width: 170px;">Referensi<br>Pemilihan</th><th style="width: 115px;">Referensi Waktu</th>
              <th style="width: 95px;">Tipe Data</th><th style="width: 160px;">Klasifikasi Isian</th><th style="width: 165px;">Aturan Validasi</th>
              <th style="width: 190px;">Kalimat Pertanyaan</th><th style="width: 120px;">Akses Umum?<br><span class="fw-normal d-block mt-1">Ya -1 / Tidak -2</span></th>
            </tr>
            <tr class="bps-table-num">
              <th class="bps-sticky-no">(1)</th><th class="bps-sticky-aksi">—</th>
              @for($i = 2; $i <= 12; $i++)<th>({{ $i }})</th>@endfor
            </tr>
          </thead>
          <tbody>
            @forelse($variabelList as $v)
              @php $isSdsn = (bool) ($v->sesuai_sdsn ?? $v->sesuai_sds ?? false); $hasFile = !empty($v->berkas_dasar); @endphp
              <tr>
                <td class="text-center fw-bold bps-sticky-no">{{ $v->nomor_variabel }}</td>
                <td class="text-center bps-sticky-aksi">
                  <div class="bps-aksi-group">
                    <button type="button" class="btn btn-outline-success bps-row-btn btn-detail-var" data-idx="{{ $loop->index }}" title="Detail"><i class="bx bx-show"></i></button>
                    @if($canEdit)
                      <button type="button" class="btn btn-outline-warning bps-row-btn btn-edit-var" data-idx="{{ $loop->index }}" title="Edit"><i class="bx bx-edit"></i></button>
                      <form method="POST" action="{{ route('metadata.variabel.destroy', [$pengajuan->id_pengajuan, $v->id_ms_variabel]) }}" class="d-inline m-0 form-hapus-var" data-nama="{{ $v->nama_variabel }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger bps-row-btn" title="Hapus"><i class="bx bx-trash"></i></button>
                      </form>
                    @endif
                  </div>
                </td>
                <td>
                  <div class="fw-semibold">{{ $v->nama_variabel }}</div>
                  @if($isSdsn || $hasFile)
                    <div class="d-flex flex-wrap gap-1 mt-1">
                      @if($isSdsn)<span class="badge bg-label-success" style="font-size:0.65rem;">SDSN</span>@endif
                      @if($hasFile)<span class="badge bg-label-info" style="font-size:0.65rem;" title="{{ basename($v->berkas_dasar) }}"><i class="bx bx-paperclip"></i> Berkas</span>@endif
                    </div>
                  @endif
                </td>
                <td>{{ $v->alias ?: '' }}</td>
                <td><div class="bps-cell-clamp">{{ $v->konsep ?: '-' }}</div></td>
                <td><div class="bps-cell-clamp">{{ $v->definisi ?: '-' }}</div></td>
                <td><div class="bps-cell-clamp">{{ $v->referensi_pemilihan ?: '-' }}</div></td>
                <td class="text-center">{{ $v->referensi_waktu ?: '-' }}</td>
                <td class="text-center">{{ $v->tipe_data ?: '-' }}</td>
                <td><div class="bps-cell-clamp">{{ $v->klasifikasi_isian ?: '-' }}</div></td>
                <td><div class="bps-cell-clamp">{{ $v->aturan_validasi ?: '-' }}</div></td>
                <td><div class="bps-cell-clamp">{{ $v->kalimat_pertanyaan ?: '-' }}</div></td>
                <td class="text-center fw-bold">{{ $v->akses_umum }}</td>
              </tr>
                       @empty
              <tr>
                <td class="text-center text-muted bps-sticky-no">—</td>
                <td class="text-center bps-sticky-aksi">
                  <div class="bps-aksi-group">
                    @if($canEdit)
                      <button type="button"
                              class="btn btn-outline-success bps-row-btn"
                              data-bs-toggle="collapse"
                              data-bs-target="#collapseFormVariabel"
                              title="Tambah baris variabel">
                        <i class="bx bx-plus"></i>
                      </button>
                      <button type="button" class="btn btn-outline-warning bps-row-btn" disabled title="Belum ada data untuk diedit">
                        <i class="bx bx-edit"></i>
                      </button>
                      <button type="button" class="btn btn-outline-danger bps-row-btn" disabled title="Belum ada data untuk dihapus">
                        <i class="bx bx-trash"></i>
                      </button>
                    @else
                      <button type="button" class="btn btn-outline-secondary bps-row-btn" disabled title="Mode baca">
                        <i class="bx bx-show"></i>
                      </button>
                    @endif
                  </div>
                </td>
                <td colspan="11" class="text-center text-muted py-4">
                  Belum ada data MS-Variabel.
                  @if($canEdit)
                    Klik ikon <strong>+</strong> di kolom Aksi atau tombol <strong>Tambah / Tutup Form Variabel</strong> di atas.
                  @endif
                </td>
              </tr>
            @endforelse

          </tbody>
        </table>
      </div>

      <div class="small text-muted mt-2">
        <i class="bx bx-move-horizontal me-1"></i> Kolom <strong>No.</strong> &amp; <strong>Aksi</strong> tetap menempel saat digeser.
        Ikon: <i class="bx bx-show text-success"></i> Detail @if($canEdit) , <i class="bx bx-edit text-warning"></i> Edit, <i class="bx bx-trash text-danger"></i> Hapus @endif.
      </div>

      <div class="bps-ttd-doc">
        <div>{{ $tempatTtd }}, {{ $tglTtdDisplay }}</div>
        <div class="mt-1">Mengetahui,</div>
        <div class="fw-semibold">{{ $jabatanTtd }}</div>
        <div class="bps-ttd-space">(Ruang tanda tangan / QR TTE pada dokumen cetak)</div>
        <div class="fw-bold text-decoration-underline">{{ $namaTtd !== '' ? $namaTtd : '_______________________________' }}</div>
        @if($pangkatTtd !== '')<div>{{ $pangkatTtd }}</div>@endif
        <div>NIP {{ $nipTtd !== '' ? $nipTtd : '____________________' }}</div>
      </div>
    </div>
  </div>
</div>

{{-- MODAL LIHAT PENUH --}}
<div class="modal fade" id="modalVarFieldPenuh" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header" style="background: #146C1E; color: #FFFFFF;">
        <h6 class="modal-title text-white fw-bold" id="modalVarFieldJudul">Uraian Lengkap</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body"><textarea id="modalVarFieldTextarea" class="form-control" rows="10" style="line-height: 1.6;"></textarea></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary btn-sm bps-btn-normal" data-bs-dismiss="modal">Tutup</button>
        <button type="button" class="btn btn-success btn-sm bps-btn-normal" id="btnTerapkanVarField"><i class="bx bx-check me-1"></i> Terapkan</button>
      </div>
    </div>
  </div>
</div>

{{-- MODAL DETAIL --}}
<div class="modal fade" id="modalDetailVariabel" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header" style="background: #146C1E; color: #FFFFFF;">
        <h6 class="modal-title text-white fw-bold" id="modalDetailVarJudul">Detail Baris MS-Variabel</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-3">
        <table class="table table-sm bps-modal-dl mb-0">
          <tbody>
            <tr><th>(1) No. Urut</th><td id="vdet_no"></td></tr><tr><th>(2) Nama Variabel</th><td id="vdet_nama" class="fw-bold"></td></tr>
            <tr><th>(3) Alias</th><td id="vdet_alias"></td></tr><tr><th>(4) Konsep</th><td id="vdet_konsep"></td></tr>
            <tr><th>(5) Definisi</th><td id="vdet_definisi"></td></tr><tr><th>(6) Referensi Pemilihan</th><td id="vdet_ref_pilih"></td></tr>
            <tr><th>(7) Referensi Waktu</th><td id="vdet_ref_waktu"></td></tr><tr><th>(8) Tipe Data</th><td id="vdet_tipe_data"></td></tr>
            <tr><th>(9) Klasifikasi Isian</th><td id="vdet_klasifikasi"></td></tr><tr><th>(10) Aturan Validasi</th><td id="vdet_validasi"></td></tr>
            <tr><th>(11) Kalimat Pertanyaan</th><td id="vdet_pertanyaan"></td></tr><tr><th>(12) Dapat Diakses Umum?</th><td id="vdet_akses"></td></tr>
            <tr><th>Kode / Status SDSN</th><td id="vdet_sdsn"></td></tr><tr><th>Berkas Dasar</th><td id="vdet_berkas"></td></tr>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        @if($canEdit)<button type="button" class="btn btn-warning btn-sm bps-btn-normal" id="btnDetailToEditVar"><i class="bx bx-edit me-1"></i> Edit Baris Ini</button>@endif
        <button type="button" class="btn btn-outline-secondary btn-sm bps-btn-normal" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

@include('metadata.aksi.modal_edit_variabel')

<script>
document.addEventListener('DOMContentLoaded', () => {
  const varRows = @json($varModalRows);
  let currentDetailIdx = null;

  const topScroll = document.getElementById('varTopScroll'); const topInner = document.getElementById('varTopScrollInner'); const tableWrap = document.getElementById('varTableWrap');
  const syncScrollWidth = () => { if (topInner && tableWrap) topInner.style.width = tableWrap.scrollWidth + 'px'; };
  syncScrollWidth(); window.addEventListener('resize', syncScrollWidth);
  let syncing = false;
  topScroll?.addEventListener('scroll', () => { if (syncing || !tableWrap) return; syncing = true; tableWrap.scrollLeft = topScroll.scrollLeft; syncing = false; });
  tableWrap?.addEventListener('scroll', () => { if (syncing || !topScroll) return; syncing = true; topScroll.scrollLeft = tableWrap.scrollLeft; syncing = false; });
  document.getElementById('btnVarScrollLeft')?.addEventListener('click', () => tableWrap?.scrollBy({ left: -420, behavior: 'smooth' }));
  document.getElementById('btnVarScrollRight')?.addEventListener('click', () => tableWrap?.scrollBy({ left: 420, behavior: 'smooth' }));

  const autoResize = (el) => { if (!el || el.offsetParent === null) return; el.style.height = 'auto'; el.style.height = Math.max(el.scrollHeight, 64) + 'px'; };
  document.querySelectorAll('.bps-auto-resize').forEach((el) => { autoResize(el); el.addEventListener('input', () => autoResize(el)); });
  document.getElementById('collapseFormVariabel')?.addEventListener('shown.bs.collapse', () => {
    document.querySelectorAll('#collapseFormVariabel .bps-auto-resize').forEach(autoResize);
  });

  let activeFieldId = null;
  const fieldModalEl = document.getElementById('modalVarFieldPenuh');
  const fieldModal = fieldModalEl && window.bootstrap ? new bootstrap.Modal(fieldModalEl) : null;
  document.querySelectorAll('.btn-var-field-penuh').forEach((btn) => {
    btn.addEventListener('click', () => {
      activeFieldId = btn.dataset.target; const src = document.getElementById(activeFieldId); if (!src) return;
      document.getElementById('modalVarFieldJudul').textContent = btn.dataset.judul || 'Uraian Lengkap';
      document.getElementById('modalVarFieldTextarea').value = src.value; fieldModal?.show();
    });
  });
  document.getElementById('btnTerapkanVarField')?.addEventListener('click', () => {
    const dst = activeFieldId ? document.getElementById(activeFieldId) : null;
    if (dst) { dst.value = document.getElementById('modalVarFieldTextarea').value; autoResize(dst); }
    fieldModal?.hide();
  });

  const detailModalEl = document.getElementById('modalDetailVariabel');
  const detailModal = detailModalEl && window.bootstrap ? new bootstrap.Modal(detailModalEl) : null;
  document.querySelectorAll('.btn-detail-var').forEach((btn) => {
    btn.addEventListener('click', () => {
      const idx = parseInt(btn.dataset.idx, 10); const row = varRows[idx]; if (!row) return;
      currentDetailIdx = idx;
      document.getElementById('modalDetailVarJudul').textContent = `Detail Variabel #${row.no}: ${row.nama}`;
      document.getElementById('vdet_no').textContent = row.no; document.getElementById('vdet_nama').textContent = row.nama;
      document.getElementById('vdet_alias').textContent = row.alias || '-'; document.getElementById('vdet_konsep').textContent = row.konsep || '-';
      document.getElementById('vdet_definisi').textContent = row.definisi || '-'; document.getElementById('vdet_ref_pilih').textContent = row.ref_pilih || '-';
      document.getElementById('vdet_ref_waktu').textContent = row.ref_waktu || '-'; document.getElementById('vdet_tipe_data').textContent = row.tipe_data || '-';
      document.getElementById('vdet_klasifikasi').textContent = row.klasifikasi || '-'; document.getElementById('vdet_validasi').textContent = row.validasi || '-';
      document.getElementById('vdet_pertanyaan').textContent = row.pertanyaan || '-'; document.getElementById('vdet_akses').textContent = row.akses === 1 ? '1 - Ya (Dapat diakses umum)' : '2 - Tidak';
      document.getElementById('vdet_sdsn').textContent = row.sesuai_sdsn ? `Sesuai SDSN / DNA BPS (Kode: ${row.kode_sdsn || '-'})` : (row.kode_sdsn ? `Kode: ${row.kode_sdsn}` : 'Belum ditandai sesuai SDSN');
      document.getElementById('vdet_berkas').textContent = row.berkas || '-';
      detailModal?.show();
    });
  });

  const editModalEl = document.getElementById('modalEditVariabel');
  const editModal = editModalEl && window.bootstrap ? new bootstrap.Modal(editModalEl) : null;
  const bukaEdit = (idx) => {
    const row = varRows[idx]; if (!row || !editModalEl) return;
    document.getElementById('formEditVariabel').action = row.update_url;
    document.getElementById('modalEditVarJudul').textContent = `Edit Variabel #${row.no}: ${row.nama}`;
    document.getElementById('edit_var_nomor').value = row.no; document.getElementById('edit_var_nama').value = row.nama;
    document.getElementById('edit_var_alias').value = row.alias; document.getElementById('edit_var_konsep').value = row.konsep;
    document.getElementById('edit_var_definisi').value = row.definisi; document.getElementById('edit_var_ref_pilih').value = row.ref_pilih;
    document.getElementById('edit_var_ref_waktu').value = row.ref_waktu; document.getElementById('edit_var_tipe_data').value = row.tipe_data;
    document.getElementById('edit_var_klasifikasi').value = row.klasifikasi; document.getElementById('edit_var_validasi').value = row.validasi;
    document.getElementById('edit_var_pertanyaan').value = row.pertanyaan;
    document.getElementById('edit_var_akses_1').checked = row.akses === 1; document.getElementById('edit_var_akses_2').checked = row.akses !== 1;
    document.getElementById('edit_var_kode_sdsn').value = row.kode_sdsn; document.getElementById('edit_var_sesuai_sdsn').checked = !!row.sesuai_sdsn;
    document.getElementById('edit_var_berkas').value = ''; document.getElementById('edit_var_hapus_berkas').checked = false;
    const berkasWrap = document.getElementById('edit_var_berkas_wrap');
    if (row.berkas) { document.getElementById('edit_var_berkas_info').textContent = row.berkas; berkasWrap.style.display = 'block'; }
    else { berkasWrap.style.display = 'none'; }
    editModal?.show();
  };
  document.querySelectorAll('.btn-edit-var').forEach((btn) => btn.addEventListener('click', () => bukaEdit(parseInt(btn.dataset.idx, 10))));
  document.getElementById('btnDetailToEditVar')?.addEventListener('click', () => {
    if (currentDetailIdx === null || !detailModalEl) return;
    detailModalEl.addEventListener('hidden.bs.modal', () => bukaEdit(currentDetailIdx), { once: true });
    detailModal?.hide();
  });

  document.querySelectorAll('.form-hapus-var').forEach((form) => {
    form.addEventListener('submit', (e) => {
      const nama = form.dataset.nama || 'baris ini';
      if (!confirm(`Hapus variabel "${nama}"?\nData yang dihapus tidak bisa dikembalikan.`)) e.preventDefault();
    });
  });

  const btnCekSdsn = document.getElementById('btnCekSdsn'); const hasilWrap = document.getElementById('hasilSdsnWrap');
  if (btnCekSdsn && hasilWrap) {
    const sdsnUrl = @json($hasSdsnRoute ? route('metadata.sdsn.search') : '');
    btnCekSdsn.addEventListener('click', async () => {
      const q = (document.getElementById('inpVarKodeSdsn')?.value || document.getElementById('inpVarNama')?.value || '').trim();
      hasilWrap.style.display = 'block';
      if (!q) { hasilWrap.className = 'small mt-1 text-warning'; hasilWrap.textContent = 'Isi Nama Variabel atau Kode SDSN dulu.'; return; }
      hasilWrap.className = 'small mt-1 text-muted'; hasilWrap.textContent = 'Mencari di referensi DNA BPS...';
      try {
        const res = await fetch(`${sdsnUrl}?q=${encodeURIComponent(q)}`); const json = await res.json();
        const items = Array.isArray(json) ? json : (json.items || json.data || []);
        if (!items.length) { hasilWrap.className = 'small mt-1 text-muted'; hasilWrap.textContent = 'Tidak ada kecocokan atau API sedang offline.'; return; }
        const first = items[0]; const kode = first.kode || first.code || first.id || ''; const nama = first.nama || first.name || first.label || JSON.stringify(first);
        hasilWrap.className = 'small mt-1 text-success'; hasilWrap.textContent = `Ditemukan: ${kode ? kode + ' — ' : ''}${nama}`;
        if (kode) document.getElementById('inpVarKodeSdsn').value = kode;
      } catch (e) {
        hasilWrap.className = 'small mt-1 text-muted'; hasilWrap.textContent = 'Gagal terhubung ke referensi DNA BPS.';
      }
    });
  }
});
</script>
@endsection
