@extends('layouts.app')

@section('content')
<style>
  .bps-ind-sheet { min-width: 0; max-width: 100%; }
  .bps-ind-sheet .bps-ket-table { border: 1.5px solid #146C1E !important; margin-bottom: 0; }
  .bps-ind-sheet .bps-ket-table th,
  .bps-ind-sheet .bps-ket-table td {
    border: 1px solid #BBD8BE !important; font-size: 0.82rem; padding: 5px 10px;
    vertical-align: middle; text-transform: none !important; letter-spacing: 0 !important;
  }
  .bps-ind-sheet .bps-ket-title { background: #146C1E !important; color: #FFFFFF !important; font-weight: 700; text-align: left !important; }
  .bps-ind-sheet .bps-ket-subhead { background: #EDF8EE !important; color: #14452B !important; font-weight: 700; text-align: center !important; }
  .bps-ind-sheet .bps-ket-label { background: #F7FBF7; font-weight: 600; color: #133824; }
  .bps-ind-sheet .bps-ket-sep { text-align: center; font-weight: 700; color: #146C1E; background: #F7FBF7; padding: 4px !important; }
  .bps-ind-sheet .bps-btn-normal { text-transform: none !important; letter-spacing: 0 !important; }

  .bps-top-scroll { overflow-x: auto; overflow-y: hidden; height: 12px; margin-bottom: 4px; max-width: 100%; }
  .bps-top-scroll-inner { height: 1px; }

  .bps-ind-table-wrap {
    position: relative; isolation: isolate; width: 100%; max-width: 100%; min-width: 0;
    overflow-x: auto; border: 1.5px solid #146C1E; border-radius: 6px; background: #FFFFFF;
  }
  .bps-ind-table { width: max-content; min-width: 1940px; margin-bottom: 0; border-collapse: separate; border-spacing: 0; }
  .bps-ind-table thead th {
    background: #EDF8EE !important; color: #14452B !important;
    border-right: 1px solid #9EC9A3 !important; border-bottom: 1px solid #9EC9A3 !important;
    font-size: 0.74rem; font-weight: 700; line-height: 1.28; text-align: center; vertical-align: middle;
    padding: 6px 7px; text-transform: none !important; letter-spacing: 0 !important;
  }
  .bps-ind-table thead tr.bps-sub-group th { background: #E2F3E4 !important; color: #146C1E !important; }
  .bps-ind-table thead tr.bps-table-num th { background: #D4ECD7 !important; color: #133824 !important; font-size: 0.72rem; font-weight: 800; padding: 4px !important; }
  .bps-ind-table tbody td {
    background: #FFFFFF; border-right: 1px solid #C8DEC9 !important; border-bottom: 1px solid #C8DEC9 !important;
    font-size: 0.79rem; vertical-align: middle; padding: 7px 8px; color: #1E2E24; line-height: 1.4; overflow-wrap: anywhere;
  }
  .bps-ind-table thead th:last-child, .bps-ind-table tbody td:last-child { border-right: none !important; }
  .bps-ind-table tbody tr:last-child td { border-bottom: none !important; }
  .bps-ind-table tbody tr:hover td { background: #F2FAF3; }

  .bps-sticky-no { position: sticky; left: 0; z-index: 2; width: 52px; min-width: 52px; max-width: 52px; }
  .bps-sticky-aksi { position: sticky; left: 52px; z-index: 2; width: 118px; min-width: 118px; max-width: 118px; box-shadow: 3px 0 6px -2px rgba(20, 108, 30, 0.14); }
  .bps-ind-table thead th.bps-sticky-no, .bps-ind-table thead th.bps-sticky-aksi { z-index: 3; }

  .bps-cell-clamp { display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; white-space: pre-line; }
  .bps-col-locked { background: #F3F5F4 !important; color: #5C6B61 !important; }
  .bps-aksi-group { display: inline-flex; align-items: center; justify-content: center; gap: 4px; flex-wrap: nowrap; }
  .bps-row-btn { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; padding: 0; font-size: 0.9rem; border-radius: 6px; }
  .bps-opt-pill { display: inline-flex; align-items: center; gap: 8px; border: 1px solid #C8DEC9; border-radius: 6px; padding: 5px 12px; background: #FFFFFF; cursor: pointer; font-size: 0.82rem; margin: 0; }
  .bps-opt-pill:hover { background: #EDF8EE; border-color: #146C1E; }
  .bps-cond-box { border: 1px solid #C8DEC9; border-radius: 8px; padding: 12px; background: #FFFFFF; transition: opacity 0.2s ease, border-color 0.2s ease, background 0.2s ease; }
  .bps-cond-box.bps-cond-active { border-color: #146C1E; background: #F4FAF4; box-shadow: inset 3px 0 0 #146C1E; }
  .bps-cond-box.bps-cond-dim { opacity: 0.58; }
  .bps-auto-resize { overflow-y: hidden; resize: vertical; line-height: 1.5; }
  .bps-ttd-doc { max-width: 360px; margin: 24px 0 6px auto; font-size: 0.85rem; color: #133824; }
  .bps-ttd-space { height: 62px; display: flex; align-items: center; justify-content: center; color: #8FA396; font-size: 0.72rem; font-style: italic; }
  .bps-modal-dl th { width: 30%; background: #F3FAF4; color: #14452B; font-size: 0.82rem; vertical-align: top; border: 1px solid #C8DEC9; padding: 7px 10px; text-transform: none !important; }
  .bps-modal-dl td { font-size: 0.85rem; white-space: pre-wrap; line-height: 1.5; border: 1px solid #D9EAD9; padding: 7px 10px; }
</style>

@php
  $nextNoIndikator = ((int) ($indikatorList->max('nomor_indikator') ?? 0)) + 1;
  $isCreateOld = old('_form_type') !== 'edit';
  $kompositOld = (int) ($isCreateOld ? old('komposit', 2) : 2);
  $aksesOld = (int) ($isCreateOld ? old('akses_umum', 1) : 1);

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

  $indModalRows = $indikatorList->map(function ($row) use ($pengajuan) {
      return [
          'id' => $row->id_ms_indikator,
          'update_url' => route('metadata.indikator.update', [$pengajuan->id_pengajuan, $row->id_ms_indikator]),
          'no' => $row->nomor_indikator,
          'nama' => (string) ($row->nama_indikator ?? ''),
          'konsep' => (string) ($row->konsep ?? ''),
          'definisi' => (string) ($row->definisi ?? ''),
          'interpretasi' => (string) ($row->interpretasi ?? ''),
          'metode_rumus' => (string) ($row->metode_rumus ?? ''),
          'ukuran' => (string) ($row->ukuran ?? ''),
          'satuan' => (string) ($row->satuan ?? ''),
          'klasifikasi' => (string) ($row->klasifikasi_penyajian ?? ''),
          'komposit' => (int) ($row->komposit ?? 2),
          'kol11' => (string) ($row->indikator_pembangunan ?? ''),
          'kol12' => (string) ($row->variabel_pembangunan ?? ''),
          'kol13' => (string) ($row->level_estimasi ?? ''),
          'kol14' => (string) ($row->kode_kegiatan_kol14 ?? ''),
          'kol15' => (string) ($row->publikasi_nama ?? ''),
          'kol16' => (string) ($row->publikasi_kode_keg ?? ''),
          'kol17' => (int) ($row->akses_umum ?? 1),
      ];
  })->values();
@endphp

<div class="container-fluid py-3 bps-meta-wrap bps-ind-sheet">
  @include('metadata._header')

  <div class="bps-doc-sheet shadow-sm mb-3">
    <div class="bps-doc-kop d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <div class="fw-bold text-success" style="font-size: 0.78rem;">BADAN PUSAT STATISTIK</div>
        <h5 class="mb-0 fw-bold" style="color: #133824;">METADATA STATISTIK INDIKATOR</h5>
      </div>
      <div class="bps-kop-right">
        <span class="bps-doc-badge">MS-Ind</span>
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
              <td rowspan="2" class="bps-ket-label" style="width: 18%;">Nama Kegiatan</td>
              <td rowspan="2" class="bps-ket-sep" style="width: 2%;">:</td>
              <td rowspan="2" style="width: 32%;">
                @if($namaKegTampil !== '')
                  <span class="fw-semibold">{{ $namaKegTampil }}</span>
                @else
                  <span class="text-muted fst-italic">Belum diisi di MS-Kegiatan</span>
                @endif
              </td>
              <td colspan="3" class="bps-ket-subhead" style="width: 48%;">Penyelenggara</td>
            </tr>
            <tr>
              <td class="bps-ket-label" style="width: 18%;">Instansi</td>
              <td class="bps-ket-sep" style="width: 2%;">:</td>
              <td class="{{ $instansiTampil === '' ? 'text-muted fst-italic' : '' }}">
                {{ $instansiTampil !== '' ? $instansiTampil : 'Otomatis dari MS-Kegiatan' }}
              </td>
            </tr>
            <tr>
              <td rowspan="3" class="bps-ket-label">Kode Kegiatan<br><small class="fw-normal text-muted">(diisi oleh petugas)</small></td>
              <td rowspan="3" class="bps-ket-sep">:</td>
              <td rowspan="3">
                @if(!empty($kegiatan->kode_kegiatan_petugas))
                  <span class="fw-bold text-success">{{ $kegiatan->kode_kegiatan_petugas }}</span>
                @else
                  <span class="text-muted fst-italic">Diisi oleh petugas BPS</span>
                @endif
              </td>
              <td class="bps-ket-label">Unit Kerja Eselon I</td>
              <td class="bps-ket-sep">:</td>
              <td>{{ $eselon1Tampil !== '' ? $eselon1Tampil : '-' }}</td>
            </tr>
            <tr>
              <td class="bps-ket-label">Unit Kerja Eselon II</td>
              <td class="bps-ket-sep">:</td>
              <td>{{ $eselon2Tampil !== '' ? $eselon2Tampil : '-' }}</td>
            </tr>
            <tr>
              <td class="bps-ket-label">Unit Kerja Eselon III</td>
              <td class="bps-ket-sep">:</td>
              <td>{{ $eselon3Tampil !== '' ? $eselon3Tampil : '-' }}</td>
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
        <div class="small text-muted">
          Total indikator: <strong class="text-success">{{ $indikatorList->count() }}</strong> baris
          @if($canEdit && !$isBps) · Kolom <strong>(14) Kode Keg.</strong> terkunci untuk OPD. @endif
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
          <div class="btn-group btn-group-sm" role="group" aria-label="Geser tabel">
            <button type="button" class="btn btn-outline-secondary bps-btn-normal" id="btnIndScrollLeft"><i class="bx bx-chevron-left"></i> Kiri</button>
            <button type="button" class="btn btn-outline-secondary bps-btn-normal" id="btnIndScrollRight">Kanan <i class="bx bx-chevron-right"></i></button>
          </div>
          @if($canEdit)
            <button type="button" class="btn btn-sm btn-success bps-btn-normal"
                    data-bs-toggle="collapse" data-bs-target="#collapseFormIndikator"
                    aria-expanded="{{ $indikatorList->isEmpty() || ($errors->any() && $isCreateOld) ? 'true' : 'false' }}">
              <i class="bx bx-plus me-1"></i> Tambah / Tutup Form Indikator
            </button>
          @endif
        </div>
      </div>

      @if($canEdit)
        <div class="collapse {{ $indikatorList->isEmpty() || ($errors->any() && $isCreateOld) ? 'show' : '' }}" id="collapseFormIndikator">
          <form method="POST" action="{{ route('metadata.indikator.store', $pengajuan->id_pengajuan) }}"
                class="border rounded p-3 mb-3" style="background: #F9FCF9; border-color: #BBD8BE !important;">
            @csrf
            <input type="hidden" name="_form_type" value="create">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-2 border-bottom">
              <div class="fw-bold text-success"><i class="bx bx-edit-alt me-1"></i> Formulir Tambah Baris MS-Indikator (Kolom 1–17)</div>
              <small class="text-muted">Klik <strong>Lihat Penuh</strong> untuk uraian panjang.</small>
            </div>
            <div class="row g-3">
              <div class="col-6 col-md-2">
                <label class="form-label fw-semibold"><span class="bps-no">(1)</span> No.</label>
                <input type="number" min="1" name="nomor_indikator" class="form-control form-control-sm"
                       value="{{ $isCreateOld ? old('nomor_indikator', $nextNoIndikator) : $nextNoIndikator }}" required>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label fw-semibold"><span class="bps-no">(2)</span> Nama Indikator</label>
                <input name="nama_indikator" class="form-control form-control-sm"
                       value="{{ $isCreateOld ? old('nama_indikator') : '' }}" required>
              </div>
              <div class="col-6 col-md-2">
                <label class="form-label fw-semibold"><span class="bps-no">(7)</span> Ukuran</label>
                <input name="ukuran" class="form-control form-control-sm" value="{{ $isCreateOld ? old('ukuran') : '' }}">
              </div>
              <div class="col-6 col-md-2">
                <label class="form-label fw-semibold"><span class="bps-no">(8)</span> Satuan</label>
                <input name="satuan" class="form-control form-control-sm" value="{{ $isCreateOld ? old('satuan') : '' }}">
              </div>

              @foreach([
                ['(3) Konsep', 'inpIndKonsep', 'konsep', 2],
                ['(4) Definisi', 'inpIndDefinisi', 'definisi', 2],
                ['(5) Interpretasi', 'inpIndInterpretasi', 'interpretasi', 2],
              ] as [$lbl, $id, $name, $rows])
                <div class="col-12">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label mb-0 fw-semibold"><span class="bps-no">{{ explode(' ', $lbl)[0] }}</span> {{ substr($lbl, strpos($lbl, ' ') + 1) }}</label>
                    <button type="button" class="btn btn-sm btn-outline-success py-0 px-2 bps-btn-normal btn-field-penuh"
                            data-target="{{ $id }}" data-judul="{{ $lbl }} Indikator"><i class="bx bx-fullscreen me-1"></i> Lihat Penuh</button>
                  </div>
                  <textarea id="{{ $id }}" name="{{ $name }}" class="form-control form-control-sm bps-auto-resize" rows="{{ $rows }}">{{ $isCreateOld ? old($name) : '' }}</textarea>
                </div>
              @endforeach

              <div class="col-md-7">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="form-label mb-0 fw-semibold"><span class="bps-no">(6)</span> Metode / Rumus Penghitungan</label>
                  <button type="button" class="btn btn-sm btn-outline-success py-0 px-2 bps-btn-normal btn-field-penuh"
                          data-target="inpIndRumus" data-judul="(6) Metode / Rumus Penghitungan"><i class="bx bx-fullscreen me-1"></i> Lihat Penuh</button>
                </div>
                <textarea id="inpIndRumus" name="metode_rumus" class="form-control form-control-sm bps-auto-resize" rows="2">{{ $isCreateOld ? old('metode_rumus') : '' }}</textarea>
              </div>
              <div class="col-md-5">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="form-label mb-0 fw-semibold"><span class="bps-no">(9)</span> Klasifikasi Penyajian</label>
                  <button type="button" class="btn btn-sm btn-outline-success py-0 px-2 bps-btn-normal btn-field-penuh"
                          data-target="inpIndKlasifikasi" data-judul="(9) Klasifikasi Penyajian"><i class="bx bx-fullscreen me-1"></i> Lihat Penuh</button>
                </div>
                <textarea id="inpIndKlasifikasi" name="klasifikasi_penyajian" class="form-control form-control-sm bps-auto-resize" rows="2">{{ $isCreateOld ? old('klasifikasi_penyajian') : '' }}</textarea>
              </div>

              <div class="col-12">
                <div class="p-2 px-3 rounded border bg-white d-flex flex-wrap align-items-center justify-content-between gap-2">
                  <div class="fw-semibold" style="font-size: 0.85rem;"><span class="bps-no">(10)</span> Apakah Kolom (2) Indikator Komposit?</div>
                  <div class="d-flex flex-wrap gap-2">
                    <label class="bps-opt-pill"><input type="radio" name="komposit" value="1" class="form-check-input mt-0 bps-komp-radio" @checked($kompositOld === 1)><span>Ya <strong class="text-success">- 1</strong></span></label>
                    <label class="bps-opt-pill"><input type="radio" name="komposit" value="2" class="form-check-input mt-0 bps-komp-radio" @checked($kompositOld !== 1)><span>Tidak <strong class="text-success">- 2</strong></span></label>
                  </div>
                </div>
              </div>

              <div class="col-md-5">
                <div class="bps-cond-box h-100 {{ $kompositOld === 1 ? 'bps-cond-active' : 'bps-cond-dim' }}" id="boxIndPembangun">
                  <div class="small fw-bold text-success mb-2">Jika Kolom (10) = 1 — Indikator Pembangun</div>
                  <div class="mb-2"><label class="form-label small fw-semibold mb-1"><span class="bps-no">(11)</span> Publikasi Ketersediaan</label><input name="indikator_pembangunan" class="form-control form-control-sm" value="{{ $isCreateOld ? old('indikator_pembangunan') : '' }}"></div>
                  <div><label class="form-label small fw-semibold mb-1"><span class="bps-no">(12)</span> Nama Indikator Pembangun</label><input name="variabel_pembangunan" class="form-control form-control-sm" value="{{ $isCreateOld ? old('variabel_pembangunan') : '' }}"></div>
                </div>
              </div>

              <div class="col-md-7">
                <div class="bps-cond-box h-100 {{ $kompositOld !== 1 ? 'bps-cond-active' : 'bps-cond-dim' }}" id="boxVarPembangun">
                  <div class="small fw-bold text-success mb-2">Jika Kolom (10) = 2 — Variabel Pembangun</div>
                  <div class="row g-2">
                    <div class="col-md-6"><label class="form-label small fw-semibold mb-1"><span class="bps-no">(13)</span> Kegiatan Penghasil</label><input name="level_estimasi" class="form-control form-control-sm" value="{{ $isCreateOld ? old('level_estimasi') : '' }}"></div>
                    <div class="col-md-6">
                      <label class="form-label small fw-semibold mb-1"><span class="bps-no">(14)</span> Kode Keg. (petugas) @unless($isBps)<i class="bx bx-lock-alt text-muted ms-1"></i>@endunless</label>
                      <input name="kode_kegiatan_kol14" class="form-control form-control-sm {{ !$isBps ? 'bps-col-locked' : '' }}" value="{{ $isCreateOld ? old('kode_kegiatan_kol14') : '' }}" @disabled(!$isBps)>
                    </div>
                    <div class="col-12"><label class="form-label small fw-semibold mb-1"><span class="bps-no">(15)</span> Nama Variabel Pembangun</label><input name="publikasi_nama" class="form-control form-control-sm" value="{{ $isCreateOld ? old('publikasi_nama') : '' }}"></div>
                  </div>
                </div>
              </div>

              <div class="col-md-6"><label class="form-label fw-semibold"><span class="bps-no">(16)</span> Level Estimasi</label><input name="publikasi_kode_keg" class="form-control form-control-sm" value="{{ $isCreateOld ? old('publikasi_kode_keg') : '' }}"></div>
              <div class="col-md-6">
                <label class="form-label fw-semibold d-block"><span class="bps-no">(17)</span> Dapat Diakses Umum?</label>
                <div class="d-flex flex-wrap gap-2">
                  <label class="bps-opt-pill"><input type="radio" name="akses_umum" value="1" class="form-check-input mt-0" @checked($aksesOld === 1)><span>Ya <strong class="text-success">- 1</strong></span></label>
                  <label class="bps-opt-pill"><input type="radio" name="akses_umum" value="2" class="form-check-input mt-0" @checked($aksesOld === 2)><span>Tidak <strong class="text-success">- 2</strong></span></label>
                </div>
              </div>

              <div class="col-12 d-flex justify-content-end pt-2 border-top">
                <button type="submit" class="btn btn-success btn-sm px-4 bps-btn-normal"><i class="bx bx-save me-1"></i> Simpan Baris Indikator</button>
              </div>
            </div>
          </form>
        </div>
      @endif

      <div class="bps-top-scroll" id="indTopScroll" aria-hidden="true"><div class="bps-top-scroll-inner" id="indTopScrollInner"></div></div>

      <div class="bps-ind-table-wrap" id="indTableWrap">
        <table class="table table-sm bps-ind-table">
          <thead>
            <tr>
              <th rowspan="3" class="bps-sticky-no">No.</th>
              <th rowspan="3" class="bps-sticky-aksi">Aksi</th>
              <th rowspan="3" style="width: 175px;">Nama Indikator</th>
              <th rowspan="3" style="width: 140px;">Konsep</th>
              <th rowspan="3" style="width: 165px;">Definisi</th>
              <th rowspan="3" style="width: 165px;">Interpretasi</th>
              <th rowspan="3" style="width: 155px;">Metode/Rumus<br>Penghitungan</th>
              <th rowspan="3" style="width: 82px;">Ukuran</th>
              <th rowspan="3" style="width: 65px;">Satuan</th>
              <th rowspan="3" style="width: 115px;">Klasifikasi<br>Penyajian</th>
              <th rowspan="3" style="width: 110px;">Indikator<br>Komposit?<br><span class="fw-normal d-block mt-1">Ya -1 / Tidak -2</span></th>
              <th colspan="2">Jika Kolom (10) = 1</th>
              <th colspan="3">Jika Kolom (10) = 2</th>
              <th rowspan="3" style="width: 105px;">Level<br>Estimasi</th>
              <th rowspan="3" style="width: 108px;">Akses Umum?<br><span class="fw-normal d-block mt-1">Ya -1 / Tidak -2</span></th>
            </tr>
            <tr class="bps-sub-group"><th colspan="2">Indikator Pembangun</th><th colspan="3">Variabel Pembangun</th></tr>
            <tr>
              <th style="width: 115px;">Publikasi<br>Ketersediaan</th><th style="width: 115px;">Nama</th>
              <th style="width: 135px;">Kegiatan<br>Penghasil</th><th style="width: 105px;">Kode Keg.<br><small class="fw-normal">(petugas)</small></th><th style="width: 115px;">Nama</th>
            </tr>
            <tr class="bps-table-num">
              <th class="bps-sticky-no">(1)</th><th class="bps-sticky-aksi">—</th>
              @for($i = 2; $i <= 17; $i++)<th>({{ $i }})</th>@endfor
            </tr>
          </thead>
          <tbody>
            @forelse($indikatorList as $ind)
              <tr>
                <td class="text-center fw-bold bps-sticky-no">{{ $ind->nomor_indikator }}</td>
                <td class="text-center bps-sticky-aksi">
                  <div class="bps-aksi-group">
                    <button type="button" class="btn btn-outline-success bps-row-btn btn-detail-ind" data-idx="{{ $loop->index }}" title="Detail"><i class="bx bx-show"></i></button>
                    @if($canEdit)
                      <button type="button" class="btn btn-outline-warning bps-row-btn btn-edit-ind" data-idx="{{ $loop->index }}" title="Edit"><i class="bx bx-edit"></i></button>
                      <form method="POST" action="{{ route('metadata.indikator.destroy', [$pengajuan->id_pengajuan, $ind->id_ms_indikator]) }}" class="d-inline m-0 form-hapus-ind" data-nama="{{ $ind->nama_indikator }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger bps-row-btn" title="Hapus"><i class="bx bx-trash"></i></button>
                      </form>
                    @endif
                  </div>
                </td>
                <td class="fw-semibold">{{ $ind->nama_indikator }}</td>
                <td><div class="bps-cell-clamp">{{ $ind->konsep ?: '-' }}</div></td>
                <td><div class="bps-cell-clamp">{{ $ind->definisi ?: '-' }}</div></td>
                <td><div class="bps-cell-clamp">{{ $ind->interpretasi ?: '-' }}</div></td>
                <td><div class="bps-cell-clamp">{{ $ind->metode_rumus ?: '-' }}</div></td>
                <td class="text-center">{{ $ind->ukuran ?: '-' }}</td>
                <td class="text-center">{{ $ind->satuan ?: '-' }}</td>
                <td><div class="bps-cell-clamp">{{ $ind->klasifikasi_penyajian ?: '-' }}</div></td>
                <td class="text-center fw-bold">{{ $ind->komposit }}</td>
                <td>{{ (int) $ind->komposit === 1 ? ($ind->indikator_pembangunan ?: '-') : '' }}</td>
                <td>{{ (int) $ind->komposit === 1 ? ($ind->variabel_pembangunan ?: '-') : '' }}</td>
                <td>{{ (int) $ind->komposit === 2 ? ($ind->level_estimasi ?: '-') : '' }}</td>
                <td class="text-center bps-col-locked">
                  @if((int) $ind->komposit === 2)
                    {!! !empty($ind->kode_kegiatan_kol14) ? '<span class="fw-semibold text-success">'.e($ind->kode_kegiatan_kol14).'</span>' : '<span class="badge bg-label-secondary" style="font-size:0.66rem;"><i class="bx bx-lock-alt me-1"></i>BPS</span>' !!}
                  @endif
                </td>
                <td>{{ (int) $ind->komposit === 2 ? ($ind->publikasi_nama ?: '-') : '' }}</td>
                <td class="text-center">{{ $ind->publikasi_kode_keg ?: '-' }}</td>
                <td class="text-center fw-bold">{{ $ind->akses_umum }}</td>
              </tr>
            @empty
              <tr><td colspan="18" class="text-center text-muted py-4">Belum ada data MS-Indikator.</td></tr>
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
<div class="modal fade" id="modalIndFieldPenuh" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header" style="background: #146C1E; color: #FFFFFF;">
        <h6 class="modal-title text-white fw-bold" id="modalIndFieldJudul">Uraian Lengkap</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body"><textarea id="modalIndFieldTextarea" class="form-control" rows="10" style="line-height: 1.6;"></textarea></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary btn-sm bps-btn-normal" data-bs-dismiss="modal">Tutup</button>
        <button type="button" class="btn btn-success btn-sm bps-btn-normal" id="btnTerapkanIndField"><i class="bx bx-check me-1"></i> Terapkan</button>
      </div>
    </div>
  </div>
</div>

{{-- MODAL DETAIL --}}
<div class="modal fade" id="modalDetailIndikator" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header" style="background: #146C1E; color: #FFFFFF;">
        <h6 class="modal-title text-white fw-bold" id="modalDetailIndJudul">Detail Baris MS-Indikator</h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body p-3">
        <table class="table table-sm bps-modal-dl mb-0">
          <tbody>
            <tr><th>(1) No. Urut</th><td id="det_no"></td></tr>
            <tr><th>(2) Nama Indikator</th><td id="det_nama" class="fw-bold"></td></tr>
            <tr><th>(3) Konsep</th><td id="det_konsep"></td></tr>
            <tr><th>(4) Definisi</th><td id="det_definisi"></td></tr>
            <tr><th>(5) Interpretasi</th><td id="det_interpretasi"></td></tr>
            <tr><th>(6) Metode / Rumus</th><td id="det_rumus"></td></tr>
            <tr><th>(7) Ukuran / (8) Satuan</th><td id="det_ukuran_satuan"></td></tr>
            <tr><th>(9) Klasifikasi Penyajian</th><td id="det_klasifikasi"></td></tr>
            <tr><th>(10) Komposit?</th><td id="det_komposit"></td></tr>
            <tr id="detRowKol11"><th>(11) Publikasi Ketersediaan</th><td id="det_kol11"></td></tr>
            <tr id="detRowKol12"><th>(12) Nama Indikator Pembangun</th><td id="det_kol12"></td></tr>
            <tr id="detRowKol13"><th>(13) Kegiatan Penghasil</th><td id="det_kol13"></td></tr>
            <tr id="detRowKol14"><th>(14) Kode Keg. (petugas)</th><td id="det_kol14"></td></tr>
            <tr id="detRowKol15"><th>(15) Nama Variabel Pembangun</th><td id="det_kol15"></td></tr>
            <tr><th>(16) Level Estimasi</th><td id="det_kol16"></td></tr>
            <tr><th>(17) Akses Umum?</th><td id="det_kol17"></td></tr>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        @if($canEdit)<button type="button" class="btn btn-warning btn-sm bps-btn-normal" id="btnDetailToEditInd"><i class="bx bx-edit me-1"></i> Edit Baris Ini</button>@endif
        <button type="button" class="btn btn-outline-secondary btn-sm bps-btn-normal" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

@include('metadata.aksi.modal_edit_indikator')

<script>
document.addEventListener('DOMContentLoaded', () => {
  const indRows = @json($indModalRows);
  let currentDetailIdx = null;

  const topScroll = document.getElementById('indTopScroll');
  const topInner = document.getElementById('indTopScrollInner');
  const tableWrap = document.getElementById('indTableWrap');
  const syncScrollWidth = () => { if (topInner && tableWrap) topInner.style.width = tableWrap.scrollWidth + 'px'; };
  syncScrollWidth();
  window.addEventListener('resize', syncScrollWidth);
  let syncing = false;
  topScroll?.addEventListener('scroll', () => { if (syncing || !tableWrap) return; syncing = true; tableWrap.scrollLeft = topScroll.scrollLeft; syncing = false; });
  tableWrap?.addEventListener('scroll', () => { if (syncing || !topScroll) return; syncing = true; topScroll.scrollLeft = tableWrap.scrollLeft; syncing = false; });
  document.getElementById('btnIndScrollLeft')?.addEventListener('click', () => tableWrap?.scrollBy({ left: -420, behavior: 'smooth' }));
  document.getElementById('btnIndScrollRight')?.addEventListener('click', () => tableWrap?.scrollBy({ left: 420, behavior: 'smooth' }));

  const autoResize = (el) => { if (!el || el.offsetParent === null) return; el.style.height = 'auto'; el.style.height = Math.max(el.scrollHeight, 64) + 'px'; };
  document.querySelectorAll('.bps-auto-resize').forEach((el) => { autoResize(el); el.addEventListener('input', () => autoResize(el)); });
  document.getElementById('collapseFormIndikator')?.addEventListener('shown.bs.collapse', () => {
    document.querySelectorAll('#collapseFormIndikator .bps-auto-resize').forEach(autoResize);
  });

  const applyKomposit = (val, idInd, idVar) => {
    const bInd = document.getElementById(idInd); const bVar = document.getElementById(idVar);
    if (!bInd || !bVar) return;
    bInd.classList.toggle('bps-cond-active', val === '1'); bInd.classList.toggle('bps-cond-dim', val !== '1');
    bVar.classList.toggle('bps-cond-active', val === '2'); bVar.classList.toggle('bps-cond-dim', val !== '2');
  };
  const syncKomp = () => applyKomposit(document.querySelector('.bps-komp-radio:checked')?.value || '2', 'boxIndPembangun', 'boxVarPembangun');
  const syncEditKomp = () => applyKomposit(document.querySelector('.bps-edit-komp-radio:checked')?.value || '2', 'editBoxIndPembangun', 'editBoxVarPembangun');
  document.querySelectorAll('.bps-komp-radio').forEach((r) => r.addEventListener('change', syncKomp));
  document.querySelectorAll('.bps-edit-komp-radio').forEach((r) => r.addEventListener('change', syncEditKomp));
  syncKomp();

  let activeFieldId = null;
  const fieldModalEl = document.getElementById('modalIndFieldPenuh');
  const fieldModal = fieldModalEl && window.bootstrap ? new bootstrap.Modal(fieldModalEl) : null;
  document.querySelectorAll('.btn-field-penuh').forEach((btn) => {
    btn.addEventListener('click', () => {
      activeFieldId = btn.dataset.target;
      const src = document.getElementById(activeFieldId); if (!src) return;
      document.getElementById('modalIndFieldJudul').textContent = btn.dataset.judul || 'Uraian Lengkap';
      document.getElementById('modalIndFieldTextarea').value = src.value;
      fieldModal?.show();
    });
  });
  document.getElementById('btnTerapkanIndField')?.addEventListener('click', () => {
    const dst = activeFieldId ? document.getElementById(activeFieldId) : null;
    if (dst) { dst.value = document.getElementById('modalIndFieldTextarea').value; autoResize(dst); }
    fieldModal?.hide();
  });

  const detailModalEl = document.getElementById('modalDetailIndikator');
  const detailModal = detailModalEl && window.bootstrap ? new bootstrap.Modal(detailModalEl) : null;
  document.querySelectorAll('.btn-detail-ind').forEach((btn) => {
    btn.addEventListener('click', () => {
      const idx = parseInt(btn.dataset.idx, 10); const row = indRows[idx]; if (!row) return;
      currentDetailIdx = idx;
      document.getElementById('modalDetailIndJudul').textContent = `Detail Indikator #${row.no}: ${row.nama}`;
      document.getElementById('det_no').textContent = row.no; document.getElementById('det_nama').textContent = row.nama;
      document.getElementById('det_konsep').textContent = row.konsep || '-'; document.getElementById('det_definisi').textContent = row.definisi || '-';
      document.getElementById('det_interpretasi').textContent = row.interpretasi || '-'; document.getElementById('det_rumus').textContent = row.metode_rumus || '-';
      document.getElementById('det_ukuran_satuan').textContent = `${row.ukuran || '-'} / ${row.satuan || '-'}`; document.getElementById('det_klasifikasi').textContent = row.klasifikasi || '-';
      document.getElementById('det_komposit').textContent = row.komposit === 1 ? '1 - Ya (Komposit)' : '2 - Tidak';
      ['detRowKol11','detRowKol12'].forEach((id) => document.getElementById(id).style.display = row.komposit === 1 ? '' : 'none');
      ['detRowKol13','detRowKol14','detRowKol15'].forEach((id) => document.getElementById(id).style.display = row.komposit === 2 ? '' : 'none');
      document.getElementById('det_kol11').textContent = row.kol11 || '-'; document.getElementById('det_kol12').textContent = row.kol12 || '-';
      document.getElementById('det_kol13').textContent = row.kol13 || '-'; document.getElementById('det_kol14').textContent = row.kol14 !== '' ? row.kol14 : 'Terkunci (Petugas BPS)';
      document.getElementById('det_kol15').textContent = row.kol15 || '-'; document.getElementById('det_kol16').textContent = row.kol16 || '-';
      document.getElementById('det_kol17').textContent = row.kol17 === 1 ? '1 - Ya' : '2 - Tidak';
      detailModal?.show();
    });
  });

  const editModalEl = document.getElementById('modalEditIndikator');
  const editModal = editModalEl && window.bootstrap ? new bootstrap.Modal(editModalEl) : null;
  const bukaEdit = (idx) => {
    const row = indRows[idx]; if (!row || !editModalEl) return;
    document.getElementById('formEditIndikator').action = row.update_url;
    document.getElementById('modalEditIndJudul').textContent = `Edit Indikator #${row.no}: ${row.nama}`;
    document.getElementById('edit_ind_nomor').value = row.no; document.getElementById('edit_ind_nama').value = row.nama;
    document.getElementById('edit_ind_ukuran').value = row.ukuran; document.getElementById('edit_ind_satuan').value = row.satuan;
    document.getElementById('edit_ind_konsep').value = row.konsep; document.getElementById('edit_ind_definisi').value = row.definisi;
    document.getElementById('edit_ind_interpretasi').value = row.interpretasi; document.getElementById('edit_ind_rumus').value = row.metode_rumus;
    document.getElementById('edit_ind_klasifikasi').value = row.klasifikasi;
    document.getElementById('edit_ind_komposit_1').checked = row.komposit === 1; document.getElementById('edit_ind_komposit_2').checked = row.komposit !== 1;
    document.getElementById('edit_ind_kol11').value = row.kol11; document.getElementById('edit_ind_kol12').value = row.kol12;
    document.getElementById('edit_ind_kol13').value = row.kol13; document.getElementById('edit_ind_kol14').value = row.kol14;
    document.getElementById('edit_ind_kol15').value = row.kol15; document.getElementById('edit_ind_kol16').value = row.kol16;
    document.getElementById('edit_ind_akses_1').checked = row.kol17 === 1; document.getElementById('edit_ind_akses_2').checked = row.kol17 !== 1;
    syncEditKomp();
    editModal?.show();
  };
  document.querySelectorAll('.btn-edit-ind').forEach((btn) => btn.addEventListener('click', () => bukaEdit(parseInt(btn.dataset.idx, 10))));
  document.getElementById('btnDetailToEditInd')?.addEventListener('click', () => {
    if (currentDetailIdx === null || !detailModalEl) return;
    detailModalEl.addEventListener('hidden.bs.modal', () => bukaEdit(currentDetailIdx), { once: true });
    detailModal?.hide();
  });

  document.querySelectorAll('.form-hapus-ind').forEach((form) => {
    form.addEventListener('submit', (e) => {
      const nama = form.dataset.nama || 'baris ini';
      if (!confirm(`Hapus indikator "${nama}"?\nData yang dihapus tidak bisa dikembalikan.`)) e.preventDefault();
    });
  });
});
</script>
@endsection
