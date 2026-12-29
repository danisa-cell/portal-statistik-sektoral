@extends('layouts.app')

@section('content')
<style>
  /* Tambahan khusus tampilan formulir MS-Kegiatan persis dokumen Word BPS */
  .bps-doc-sheet .bps-form-box {
    border: 1px solid #C8DEC9;
    border-radius: 6px;
    padding: 12px 14px;
    background: #FCFDFC;
  }
  .bps-field-title {
    font-weight: 700;
    color: #133824;
    font-size: 0.88rem;
  }
  .bps-code-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 5px 18px;
  }
  @media (max-width: 767.98px) {
    .bps-code-grid-2 { grid-template-columns: 1fr; }
  }
  .bps-opt-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 8px;
    padding: 4px 8px;
    border-radius: 6px;
    border: 1px solid transparent;
    cursor: pointer;
    font-size: 0.82rem;
    color: #233329;
    margin: 0;
  }
  .bps-opt-row:hover {
    background: #EDF8EE;
    border-color: #C8DEC9;
  }
  .bps-opt-row .form-check-input {
    margin-top: 2px;
    flex-shrink: 0;
    cursor: pointer;
  }
  .bps-opt-code {
    font-weight: 700;
    color: #146C1E;
    white-space: nowrap;
    margin-left: auto;
    padding-left: 6px;
  }
  .bps-bitmask-badge {
    font-size: 0.72rem;
    font-weight: 700;
    color: #146C1E;
    background: #EDF8EE;
    border: 1px solid #9EC9A3;
    border-radius: 999px;
    padding: 2px 9px;
    white-space: nowrap;
    flex-shrink: 0;
  }
  .bps-col-locked {
    background-color: #F3F5F4 !important;
    color: #5C6B61 !important;
    cursor: not-allowed;
  }
  .bps-auto-resize {
    overflow-y: hidden;
    resize: vertical;
    line-height: 1.55;
    font-size: 0.88rem;
  }
  .bps-catatan-blok {
    background: #FFF9E6;
    border: 1px solid #F0D98C;
    color: #6B5300;
    font-size: 0.78rem;
    border-radius: 6px;
    padding: 6px 12px;
    margin: -6px 0 12px;
  }
  .bps-jadwal-table th {
    background: #EDF8EE !important;
    color: #14452B !important;
    border: 1px solid #BBD8BE !important;
    font-size: 0.80rem;
    text-align: center;
    vertical-align: middle;
  }
  .bps-jadwal-table td {
    border: 1px solid #D3E5D5 !important;
    vertical-align: middle;
    font-size: 0.82rem;
    padding: 6px 8px;
  }
  .bps-jadwal-group td {
    background: #F4FAF4;
    font-weight: 700;
    color: #146C1E;
  }
  .bps-ttd-preview {
    max-width: 390px;
    margin-left: auto;
    text-align: left;
    border: 1px solid #D3E5D5;
    border-radius: 8px;
    padding: 16px;
    background: #FCFDFC;
  }
  .bps-tahun-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.82rem;
    font-weight: 700;
    color: #133824;
    background: #FFFFFF;
    border: 1px solid #BBD8BE;
    border-radius: 6px;
    padding: 3px 10px;
  }
  .bps-arrow-hint {
    font-size: 0.74rem;
    color: #6C757D;
    font-style: italic;
  }
  .bps-section-dim {
    opacity: 0.65;
    transition: opacity 0.2s ease;
  }
  .bps-section-dim:hover { opacity: 1; }
  .bps-modal-readbox {
    white-space: pre-wrap;
    line-height: 1.65;
    font-size: 0.94rem;
    background: #F9FCF9;
    border: 1px solid #D3E5D5;
    border-radius: 8px;
    padding: 16px;
    min-height: 220px;
    color: #1B2E22;
  }
</style>

@php
  $sektorList = [
    1 => 'Pertanian dan Perikanan', 2 => 'Demografi dan Kependudukan', 3 => 'Pembangunan',
    4 => 'Proyeksi Ekonomi', 5 => 'Pendidikan dan Pelatihan', 6 => 'Lingkungan',
    7 => 'Keuangan', 8 => 'Globalisasi', 9 => 'Kesehatan', 10 => 'Industri dan Jasa',
    11 => 'Teknologi Informasi dan Komunikasi', 12 => 'Perdagangan Internasional dan Neraca Perdagangan',
    13 => 'Ketenagakerjaan', 14 => 'Neraca Nasional', 15 => 'Indikator Ekonomi Bulanan',
    16 => 'Produktivitas', 17 => 'Harga dan Paritas Daya Beli', 18 => 'Sektor Publik, Perpajakan, dan Regulasi Pasar',
    19 => 'Perwilayahan dan Perkotaan', 20 => 'Ilmu Pengetahuan dan Hak Paten',
    21 => 'Perlindungan Sosial dan Kesejahteraan', 22 => 'Transportasi',
  ];

  $caraList = [
    1 => 'Pencacahan Lengkap',
    2 => 'Survei',
    3 => 'Kompilasi Produk Administrasi',
    4 => 'Cara lain sesuai dengan perkembangan TI',
  ];

  $jenisList = [
    1 => 'Statistik Dasar',
    2 => 'Statistik Sektoral',
    3 => 'Statistik Khusus',
  ];

  $frekuensiList = [
    1 => 'Harian', 2 => 'Mingguan', 3 => 'Bulanan', 4 => 'Triwulanan',
    5 => 'Empat Bulanan', 6 => 'Semesteran', 7 => 'Tahunan', 8 => '> Dua Tahunan',
  ];

  $metodePengumpulanList = [
    1 => 'Wawancara',
    2 => 'Mengisi kuesioner sendiri (swacacah)',
    4 => 'Pengamatan (observasi)',
    8 => 'Pengumpulan data sekunder',
    16 => 'Lainnya (sebutkan)',
  ];

  $saranaPengumpulanList = [
    1 => 'Pencil-and-Paper Interviewing (PAPI)',
    2 => 'Computer-assisted Personal Interviewing (CAPI)',
    4 => 'Computer-assisted Telephone Interviewing (CATI)',
    8 => 'Computer Aided Web Interviewing (CAWI)',
    16 => 'Mail',
    32 => 'Lainnya (sebutkan)',
  ];

  $unitPengumpulanList = [
    1 => 'Individu',
    2 => 'Rumah tangga',
    4 => 'Usaha/perusahaan',
    8 => 'Lainnya (sebutkan)',
  ];

  $kualitasList = [
    1 => 'Kunjungan kembali (revisit)',
    2 => 'Supervisi',
    4 => 'Task Force',
    8 => 'Lainnya (sebutkan)',
  ];

  $unitAnalisisList = [
    1 => 'Individu',
    2 => 'Rumah tangga',
    4 => 'Usaha/perusahaan',
    8 => 'Lainnya (sebutkan)',
  ];

  $tingkatPenyajianList = [
    1 => 'Nasional',
    2 => 'Provinsi',
    4 => 'Kabupaten/Kota',
    8 => 'Kecamatan',
    16 => 'Lainnya (sebutkan)',
  ];

  $jadwalGrup = [
    'A. Perencanaan' => [
      'perencanaan' => '1. Perencanaan Kegiatan',
      'desain'      => '2. Desain',
    ],
    'B. Pengumpulan' => [
      'pengumpulan' => '3. Pengumpulan Data',
    ],
    'C. Pemeriksaan' => [
      'pengolahan'  => '4. Pengolahan Data',
      'analisis'    => '5. Analisis',
    ],
    'D. Penyebarluasan' => [
      'diseminasi'  => '6. Diseminasi Hasil',
      'evaluasi'    => '7. Evaluasi',
    ],
  ];

  $tahunAktif        = old('tahun_kegiatan', $kegiatanMeta['tahun_kegiatan'] ?? $pengajuan->tahun ?? 2026);
  $latarBelakangVal  = old('latar_belakang', $kegiatanMeta['latar_belakang'] ?? $kegiatan->latar_belakang ?? '');
  $tujuanKegiatanVal = old('tujuan_kegiatan', $kegiatanMeta['tujuan_kegiatan'] ?? $kegiatan->tujuan_kegiatan ?? '');

  $jadwalData      = old('jadwal_tahapan', $kegiatanMeta['jadwal_tahapan'] ?? []);
  $variabelRingkas = array_values((array) old('variabel_ringkas', $kegiatanMeta['variabel_ringkas'] ?? []));
  if (empty($variabelRingkas)) {
      $variabelRingkas = [['nama' => '', 'konsep' => '', 'definisi' => '', 'referensi_waktu' => '']];
  }

  $wilayahKegiatan = array_values((array) old('wilayah_kegiatan', $kegiatanMeta['wilayah_kegiatan'] ?? []));
  if (empty($wilayahKegiatan)) {
      $wilayahKegiatan = [['provinsi' => 'JAWA TIMUR', 'kab_kota' => 'KOTA MADIUN']];
  }

  $rilisData = (array) old('rilis_produk', $kegiatanMeta['rilis_produk'] ?? []);

  $valMetode   = (int) old('metode_pengumpulan', $kegiatanMeta['metode_pengumpulan'] ?? 0);
  $valSarana   = (int) old('sarana_pengumpulan', $kegiatanMeta['sarana_pengumpulan'] ?? 0);
  $valUnitKump = (int) old('unit_pengumpulan', $kegiatanMeta['unit_pengumpulan'] ?? 0);
  $valKualitas = (int) old('metode_pemeriksaan', $kegiatanMeta['metode_pemeriksaan'] ?? 0);
  $valUnitAnl  = (int) old('unit_analisis', $kegiatanMeta['unit_analisis'] ?? 0);
  $valTingkat  = (int) old('tingkat_penyajian', $kegiatanMeta['tingkat_penyajian'] ?? 0);

  $caraDipilih  = (int) old('cara_pengumpulan_data', $kegiatanMeta['cara_pengumpulan_data'] ?? 0);
  $sektorVal    = (int) old('sektor_kegiatan', $kegiatanMeta['sektor_kegiatan'] ?? 0);
  $jenisDipilih = (int) old('jenis_kegiatan', $kegiatanMeta['jenis_kegiatan'] ?? 0);
  $rekDipilih   = (int) old('rekomendasi_bps', $kegiatanMeta['rekomendasi_bps'] ?? 0);
  $berulangVal  = (int) old('kegiatan_berulang', $kegiatanMeta['kegiatan_berulang'] ?? 0);
  $cakupanVal   = (int) old('cakupan_wilayah', $kegiatanMeta['cakupan_wilayah'] ?? 0);
  $sampelPilih  = (int) old('metode_pemilihan_tahap_akhir', $kegiatanMeta['metode_pemilihan_tahap_akhir'] ?? 0);

  $valHardcopy  = (int) old('produk_hardcopy', $kegiatanMeta['produk_hardcopy'] ?? 0);
  $valSoftcopy  = (int) old('produk_softcopy', $kegiatanMeta['produk_softcopy'] ?? 0);
  $valDataMikro = (int) old('produk_data_mikro', $kegiatanMeta['produk_data_mikro'] ?? 0);
  $mapProdukVal = [
      'tercetak'   => $valHardcopy,
      'digital'    => $valSoftcopy,
      'data_mikro' => $valDataMikro,
  ];
@endphp

<div class="container-fluid py-3 bps-meta-wrap">
  @include('metadata._header')

  <div class="bps-doc-sheet shadow-sm">
    {{-- KOP DOKUMEN MS-KEGIATAN --}}
    <div class="bps-doc-kop d-flex flex-wrap justify-content-between align-items-center gap-3">
      <div>
        <div class="fw-bold text-success" style="font-size: 0.78rem;">BADAN PUSAT STATISTIK</div>
        <h5 class="mb-1 fw-bold" style="color: #133824;">METADATA STATISTIK KEGIATAN</h5>
        <div class="bps-tahun-chip">
          <span>Tahun:</span>
          <input type="number" form="formMsKegiatan" name="tahun_kegiatan"
                 class="form-control form-control-sm py-0 px-2 fw-bold"
                 style="width: 82px; border-color: #9EC9A3;"
                 min="2020" max="2035"
                 value="{{ $tahunAktif }}" @disabled(!$canEdit)>
        </div>
      </div>
      <div class="bps-kop-right">
        <span class="bps-doc-badge">MS-Keg</span>
        <img src="{{ asset('assets/img/bps-logo.jpg') }}" alt="Logo BPS Kota Madiun" class="bps-kop-logo">
      </div>
    </div>

    <div class="p-3 p-md-4">
      {{-- Validasi error bila ada --}}
      @if($errors->any())
        <div class="alert alert-danger bps-alert bps-alert-danger align-items-start py-2 px-3 small mb-3" role="alert">
          <i class="bx bx-error-circle mt-1"></i>
          <ul class="mb-0 ps-3 fw-normal">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form id="formMsKegiatan" method="POST" action="{{ route('metadata.kegiatan.save', $pengajuan->id_pengajuan) }}">
        @csrf @method('PUT')

        {{-- IDENTITAS AWAL --}}
        <div class="row g-3 mb-2">
          <div class="col-md-8">
            <label class="form-label bps-field-title">Judul Kegiatan</label>
            <input name="judul_kegiatan" class="form-control"
                   placeholder="Contoh: Kompilasi data kepegawaian Kota Madiun"
                   value="{{ old('judul_kegiatan', $kegiatan->judul_kegiatan ?? '') }}"
                   @disabled(!$canEdit) required>
          </div>
          <div class="col-md-4">
            <label class="form-label bps-field-title">
              Kode Kegiatan <small class="text-muted fw-normal">(diisi oleh petugas)</small>
              @unless($isBps)<i class="bx bx-lock-alt text-muted ms-1" title="Read-only untuk OPD"></i>@endunless
            </label>
            <input name="kode_kegiatan_petugas"
                   class="form-control {{ !$isBps || !$canEdit ? 'bps-col-locked' : '' }}"
                   placeholder="{{ $isBps ? 'Isi kode kegiatan BPS' : 'Diisi petugas BPS' }}"
                   value="{{ old('kode_kegiatan_petugas', $kegiatan->kode_kegiatan_petugas ?? '') }}"
                   @disabled(!$isBps || !$canEdit)>
          </div>

          {{-- Cara Pengumpulan Data (1-4) --}}
          <div class="col-12">
            <div class="bps-form-box">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-2">
                <span class="bps-field-title">Cara Pengumpulan Data</span>
                <span class="bps-bitmask-badge">Kode: <span id="badgeCara">{{ $caraDipilih ?: '-' }}</span></span>
              </div>
              <div class="bps-code-grid-2">
                @foreach($caraList as $k => $v)
                  <label class="bps-opt-row">
                    <span class="d-flex align-items-start gap-2">
                      <input type="radio" name="cara_pengumpulan_data" value="{{ $k }}"
                             class="form-check-input bps-cara-radio"
                             @checked($caraDipilih === $k) @disabled(!$canEdit)>
                      <span>{{ $v }}</span>
                    </span>
                    <span class="bps-opt-code">- {{ $k }}</span>
                  </label>
                @endforeach
              </div>
            </div>
          </div>

          {{-- Sektor Kegiatan (1-22) --}}
          <div class="col-12">
            <div class="bps-form-box">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-2">
                <span class="bps-field-title">Sektor Kegiatan (1–22)</span>
                <span class="bps-bitmask-badge">Kode: <span id="badgeSektor">{{ $sektorVal ?: '-' }}</span></span>
              </div>
              <div class="bps-code-grid-2">
                @foreach($sektorList as $k => $v)
                  <label class="bps-opt-row">
                    <span class="d-flex align-items-start gap-2">
                      <input type="radio" name="sektor_kegiatan" value="{{ $k }}"
                             class="form-check-input bps-sektor-radio"
                             @checked($sektorVal === $k) @disabled(!$canEdit)>
                      <span>{{ $v }}</span>
                    </span>
                    <span class="bps-opt-code">- {{ $k }}</span>
                  </label>
                @endforeach
              </div>
            </div>
          </div>

          {{-- Jenis Kegiatan & Rekomendasi BPS --}}
          <div class="col-md-6">
            <div class="bps-form-box h-100">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-2">
                <span class="bps-field-title">Jenis Kegiatan Statistik</span>
                <span class="bps-bitmask-badge">Kode: <span id="badgeJenis">{{ $jenisDipilih ?: '-' }}</span></span>
              </div>
              @foreach($jenisList as $k => $v)
                <label class="bps-opt-row">
                  <span class="d-flex align-items-start gap-2">
                    <input type="radio" name="jenis_kegiatan" value="{{ $k }}"
                           class="form-check-input bps-jenis-radio"
                           @checked($jenisDipilih === $k) @disabled(!$canEdit)>
                    <span>{{ $v }}</span>
                  </span>
                  <span class="bps-opt-code">- {{ $k }}</span>
                </label>
              @endforeach
            </div>
          </div>

          <div class="col-md-6">
            <div class="bps-form-box h-100">
              <span class="bps-field-title d-block mb-2">
                Jika kegiatan statistik sektoral, apakah mendapatkan rekomendasi kegiatan statistik dari BPS?
              </span>
              <div class="d-flex flex-wrap gap-2 mb-2">
                <label class="bps-opt-row border px-3">
                  <span class="d-flex align-items-center gap-2">
                    <input type="radio" name="rekomendasi_bps" value="1" class="form-check-input"
                           @checked($rekDipilih === 1) @disabled(!$canEdit)>
                    <span>Ya</span>
                  </span>
                  <span class="bps-opt-code">- 1</span>
                </label>
                <label class="bps-opt-row border px-3">
                  <span class="d-flex align-items-center gap-2">
                    <input type="radio" name="rekomendasi_bps" value="2" class="form-check-input"
                           @checked($rekDipilih === 2) @disabled(!$canEdit)>
                    <span>Tidak</span>
                  </span>
                  <span class="bps-opt-code">- 2</span>
                </label>
              </div>
              <label class="form-label mb-1 small text-muted">Jika "Ya", Identitas Rekomendasi:</label>
              <input name="identitas_rekomendasi" class="form-control form-control-sm"
                     placeholder="Contoh: K-25.3577.026"
                     value="{{ old('identitas_rekomendasi', $kegiatanMeta['identitas_rekomendasi'] ?? '') }}"
                     @disabled(!$canEdit)>
            </div>
          </div>
        </div>

        {{-- ========================================================= --}}
        {{-- BLOK I. PENYELENGGARA                                     --}}
        {{-- ========================================================= --}}
        <div class="bps-blok-bar">I. Penyelenggara</div>
        <div class="row g-3">
          <div class="col-12">
            <label class="form-label fw-semibold"><span class="bps-no">1.1</span> Instansi Penyelenggara</label>
            <input name="instansi_penyelenggara" class="form-control"
                   placeholder="Contoh: BKPSDM Kota Madiun"
                   value="{{ old('instansi_penyelenggara', $kegiatanMeta['instansi_penyelenggara'] ?? '') }}"
                   @disabled(!$canEdit)>
          </div>
          <div class="col-12">
            <label class="form-label fw-semibold"><span class="bps-no">1.2</span> Alamat Lengkap Instansi Penyelenggara</label>
            <textarea name="alamat_penyelenggara" class="form-control" rows="2"
                      placeholder="Jalan, Nomor, Kelurahan, Kecamatan, Kota, Kode Pos"
                      @disabled(!$canEdit)>{{ old('alamat_penyelenggara', $kegiatanMeta['alamat_penyelenggara'] ?? '') }}</textarea>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Telepon</label>
            <input name="telepon_penyelenggara" class="form-control" placeholder="(0351) xxxxxx"
                   value="{{ old('telepon_penyelenggara', $kegiatanMeta['telepon_penyelenggara'] ?? '') }}"
                   @disabled(!$canEdit)>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Faksimile</label>
            <input name="faksimile_penyelenggara" class="form-control" placeholder="(0351) xxxxxx"
                   value="{{ old('faksimile_penyelenggara', $kegiatanMeta['faksimile_penyelenggara'] ?? '') }}"
                   @disabled(!$canEdit)>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">E-mail / Website</label>
            <input name="email_penyelenggara" class="form-control" placeholder="instansi@madiunkota.go.id"
                   value="{{ old('email_penyelenggara', $kegiatanMeta['email_penyelenggara'] ?? '') }}"
                   @disabled(!$canEdit)>
          </div>
        </div>

        {{-- ========================================================= --}}
        {{-- BLOK II. PENANGGUNG JAWAB                                 --}}
        {{-- ========================================================= --}}
        <div class="bps-blok-bar">II. Penanggung Jawab</div>
        <div class="row g-3">
          <div class="col-12"><span class="bps-no">2.1</span> <strong class="small text-uppercase">Unit Eselon Penanggung Jawab</strong></div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Eselon 1</label>
            <input name="eselon1" class="form-control" placeholder="Isi - jika tidak ada"
                   value="{{ old('eselon1', $kegiatanMeta['eselon1'] ?? '') }}" @disabled(!$canEdit)>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Eselon 2</label>
            <input name="eselon2" class="form-control" placeholder="Nama Dinas / Badan"
                   value="{{ old('eselon2', $kegiatanMeta['eselon2'] ?? '') }}" @disabled(!$canEdit)>
          </div>

          <div class="col-12 mt-3"><span class="bps-no">2.2</span> <strong class="small text-uppercase">Penanggung Jawab Teknis (setingkat Eselon 3)</strong></div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Jabatan</label>
            <input name="pj_jabatan" class="form-control" placeholder="Contoh: Kepala Bidang / Kepala Badan"
                   value="{{ old('pj_jabatan', $kegiatanMeta['pj_jabatan'] ?? '') }}" @disabled(!$canEdit)>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Alamat</label>
            <input name="pj_alamat" class="form-control" placeholder="Jalan Mastrip Nomor 25, Madiun, Jawa Timur"
                   value="{{ old('pj_alamat', $kegiatanMeta['pj_alamat'] ?? '') }}" @disabled(!$canEdit)>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Telepon</label>
            <input name="pj_telepon" class="form-control" placeholder="(0351) xxxxxx"
                   value="{{ old('pj_telepon', $kegiatanMeta['pj_telepon'] ?? '') }}" @disabled(!$canEdit)>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Faksimile</label>
            <input name="pj_faksimile" class="form-control" placeholder="(0351) xxxxxx"
                   value="{{ old('pj_faksimile', $kegiatanMeta['pj_faksimile'] ?? '') }}" @disabled(!$canEdit)>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">E-mail / Pos-el</label>
            <input name="pj_email" class="form-control" placeholder="opd@madiunkota.go.id"
                   value="{{ old('pj_email', $kegiatanMeta['pj_email'] ?? '') }}" @disabled(!$canEdit)>
          </div>
        </div>

        {{-- ========================================================= --}}
        {{-- BLOK III. PERENCANAAN DAN PERSIAPAN (LEBAR PENUH + TABEL) --}}
        {{-- ========================================================= --}}
        <div class="bps-blok-bar">III. Perencanaan dan Persiapan</div>

        {{-- 3.1 Latar Belakang (1 kolom penuh, auto-resize + modal lihat penuh) --}}
        <div class="mb-4">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
            <label class="form-label mb-0 fw-semibold">
              <span class="bps-no">3.1</span> Latar Belakang Kegiatan:
            </label>
            <button type="button" class="btn btn-sm btn-outline-success py-0 px-2 btn-lihat-penuh"
                    data-target="fieldLatarBelakang"
                    data-judul="3.1 Latar Belakang Kegiatan">
              <i class="bx bx-fullscreen me-1"></i> Lihat Penuh
            </button>
          </div>
          <textarea id="fieldLatarBelakang" name="latar_belakang"
                    class="form-control bps-auto-resize" rows="6"
                    placeholder="Uraikan latar belakang kegiatan secara lengkap (dapat terdiri dari beberapa paragraf)..."
                    @disabled(!$canEdit)>{{ $latarBelakangVal }}</textarea>
          <small class="text-muted">Kotak memanjang otomatis mengikuti isi teks. Klik <strong>Lihat Penuh</strong> untuk membaca/mengedit lebih lega.</small>
        </div>

        {{-- 3.2 Tujuan Kegiatan (1 kolom penuh, auto-resize + modal lihat penuh) --}}
        <div class="mb-4">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
            <label class="form-label mb-0 fw-semibold">
              <span class="bps-no">3.2</span> Tujuan Kegiatan:
            </label>
            <button type="button" class="btn btn-sm btn-outline-success py-0 px-2 btn-lihat-penuh"
                    data-target="fieldTujuanKegiatan"
                    data-judul="3.2 Tujuan Kegiatan">
              <i class="bx bx-fullscreen me-1"></i> Lihat Penuh
            </button>
          </div>
          <textarea id="fieldTujuanKegiatan" name="tujuan_kegiatan"
                    class="form-control bps-auto-resize" rows="5"
                    placeholder="1. Tujuan pertama...&#10;2. Tujuan kedua...&#10;3. Tujuan ketiga..."
                    @disabled(!$canEdit)>{{ $tujuanKegiatanVal }}</textarea>
          <small class="text-muted">Gunakan Enter untuk menulis poin bernomor 1, 2, 3 dst. persis seperti di dokumen Word.</small>
        </div>

        {{-- 3.3 Rencana Jadwal Kegiatan (Tabel Persis Word A–D) --}}
        <div class="mb-4">
          <label class="form-label fw-semibold d-block mb-2">
            <span class="bps-no">3.3</span> Rencana Jadwal Kegiatan:
          </label>
          <div class="table-responsive">
            <table class="table table-sm bps-jadwal-table mb-0" style="min-width: 560px;">
              <thead>
                <tr>
                  <th style="width: 44%;">Tahapan Kegiatan</th>
                  <th style="width: 24%; min-width: 145px;">Awal<br><small class="fw-normal">(tgl / bln / thn)</small></th>
                  <th style="width: 6%;"></th>
                  <th style="width: 26%; min-width: 145px;">Akhir<br><small class="fw-normal">(tgl / bln / thn)</small></th>
                </tr>
              </thead>
              <tbody>
                @foreach($jadwalGrup as $namaGrup => $items)
                  <tr class="bps-jadwal-group">
                    <td colspan="4">{{ $namaGrup }}</td>
                  </tr>
                  @foreach($items as $key => $labelTahap)
                    <tr>
                      <td class="ps-4">{{ $labelTahap }}</td>
                      <td>
                        <input type="date" name="jadwal_tahapan[{{ $key }}][awal]"
                               class="form-control form-control-sm"
                               value="{{ $jadwalData[$key]['awal'] ?? '' }}"
                               @disabled(!$canEdit)>
                      </td>
                      <td class="text-center fw-semibold">s.d.</td>
                      <td>
                        <input type="date" name="jadwal_tahapan[{{ $key }}][akhir]"
                               class="form-control form-control-sm"
                               value="{{ $jadwalData[$key]['akhir'] ?? '' }}"
                               @disabled(!$canEdit)>
                      </td>
                    </tr>
                  @endforeach
                @endforeach
              </tbody>
            </table>
          </div>
          <small class="text-muted">Rentang tanggal paling awal & paling akhir otomatis disimpan sebagai jadwal utama kegiatan.</small>
        </div>

        {{-- 3.4 Variabel (Karakteristik) yang Dikumpulkan (Tabel Dinamis) --}}
        <div class="mb-2">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <div>
              <span class="bps-no">3.4</span>
              <span class="fw-semibold">Variabel (Karakteristik) yang Dikumpulkan:</span>
              <small class="text-muted d-block ms-4 ps-2">
                Ringkasan di lembar MS-Kegiatan. Rincian 12 kolom lengkap tetap diisi di tab
                <a href="{{ route('metadata.ms_variabel', $pengajuan->id_pengajuan) }}" class="text-success fw-semibold">MS-Variabel</a>.
              </small>
            </div>
            @if($canEdit)
              <button type="button" class="btn btn-sm btn-outline-success" id="btnTambahVarRingkas">
                <i class="bx bx-plus me-1"></i> Tambah Baris
              </button>
            @endif
          </div>
          <div class="table-responsive">
            <table class="table table-sm bps-table-form mb-0" id="tabelVarRingkas" style="min-width: 720px;">
              <thead>
                <tr>
                  <th style="width: 5%;">No.</th>
                  <th style="width: 20%;">Nama Variabel (Karakteristik)</th>
                  <th style="width: 22%;">Konsep</th>
                  <th style="width: 30%;">Definisi</th>
                  <th style="width: 17%;">Referensi Waktu<br>(Periode Enumerasi)</th>
                  @if($canEdit)<th style="width: 6%;">Aksi</th>@endif
                </tr>
              </thead>
              <tbody>
                @foreach($variabelRingkas as $idx => $vr)
                  <tr>
                    <td class="text-center align-middle row-num">{{ $loop->iteration }}</td>
                    <td><textarea name="variabel_ringkas[{{ $idx }}][nama]" class="form-control form-control-sm" rows="2" placeholder="Nama variabel" @disabled(!$canEdit)>{{ $vr['nama'] ?? '' }}</textarea></td>
                    <td><textarea name="variabel_ringkas[{{ $idx }}][konsep]" class="form-control form-control-sm" rows="2" placeholder="Konsep" @disabled(!$canEdit)>{{ $vr['konsep'] ?? '' }}</textarea></td>
                    <td><textarea name="variabel_ringkas[{{ $idx }}][definisi]" class="form-control form-control-sm" rows="2" placeholder="Definisi operasional" @disabled(!$canEdit)>{{ $vr['definisi'] ?? '' }}</textarea></td>
                    <td><input name="variabel_ringkas[{{ $idx }}][referensi_waktu]" class="form-control form-control-sm" placeholder="Bulanan / Tahunan" value="{{ $vr['referensi_waktu'] ?? '' }}" @disabled(!$canEdit)></td>
                    @if($canEdit)
                      <td class="text-center align-middle">
                        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-hapus-row" title="Hapus">&times;</button>
                      </td>
                    @endif
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>

        {{-- ========================================================= --}}
        {{-- BLOK IV. DESAIN KEGIATAN                                  --}}
        {{-- ========================================================= --}}
        <div class="bps-blok-bar">IV. Desain Kegiatan</div>
        <div class="row g-3">
          {{-- 4.1 --}}
          <div class="col-md-5">
            <div class="bps-form-box h-100">
              <div class="bps-field-title mb-2"><span class="bps-no">4.1</span> Kegiatan ini dilakukan:</div>
              <label class="bps-opt-row">
                <span class="d-flex align-items-start gap-2">
                  <input type="radio" name="kegiatan_berulang" value="1" class="form-check-input bps-berulang-radio"
                         @checked($berulangVal === 1) @disabled(!$canEdit)>
                  <span>Hanya sekali <span class="bps-arrow-hint">→ langsung ke R.4.3</span></span>
                </span>
                <span class="bps-opt-code">- 1</span>
              </label>
              <label class="bps-opt-row">
                <span class="d-flex align-items-start gap-2">
                  <input type="radio" name="kegiatan_berulang" value="2" class="form-check-input bps-berulang-radio"
                         @checked($berulangVal === 2) @disabled(!$canEdit)>
                  <span>Berulang</span>
                </span>
                <span class="bps-opt-code">- 2</span>
              </label>
            </div>
          </div>

          {{-- 4.2 --}}
          <div class="col-md-7">
            <div class="bps-form-box h-100 {{ $berulangVal === 1 ? 'bps-section-dim' : '' }}" id="wrapFrekuensi">
              <div class="bps-field-title mb-2"><span class="bps-no">4.2</span> Jika "berulang" (R.4.1 berkode 2), Frekuensi Penyelenggaraan:</div>
              <div class="bps-code-grid-2">
                @foreach($frekuensiList as $k => $v)
                  <label class="bps-opt-row">
                    <span class="d-flex align-items-center gap-2">
                      <input type="radio" name="frekuensi_penyelenggaraan" value="{{ $k }}" class="form-check-input"
                             @checked((int) old('frekuensi_penyelenggaraan', $kegiatanMeta['frekuensi_penyelenggaraan'] ?? 0) === $k)
                             @disabled(!$canEdit)>
                      <span>{{ $v }}</span>
                    </span>
                    <span class="bps-opt-code">- {{ $k }}</span>
                  </label>
                @endforeach
              </div>
            </div>
          </div>

          {{-- 4.3 --}}
          <div class="col-md-5">
            <div class="bps-form-box h-100">
              <div class="bps-field-title mb-2"><span class="bps-no">4.3</span> Tipe Pengumpulan Data:</div>
              @foreach([1 => 'Longitudinal Panel', 2 => 'Cross Sectional', 3 => 'Longitudinal Cross Sectional'] as $k => $v)
                <label class="bps-opt-row">
                  <span class="d-flex align-items-center gap-2">
                    <input type="radio" name="tipe_pengumpulan_data" value="{{ $k }}" class="form-check-input"
                           @checked((int) old('tipe_pengumpulan_data', $kegiatanMeta['tipe_pengumpulan_data'] ?? 0) === $k)
                           @disabled(!$canEdit)>
                    <span>{{ $v }}</span>
                  </span>
                  <span class="bps-opt-code">- {{ $k }}</span>
                </label>
              @endforeach
            </div>
          </div>

          {{-- 4.4 & 4.5 Wilayah Kegiatan --}}
          <div class="col-md-7">
            <div class="bps-form-box h-100">
              <div class="bps-field-title mb-2"><span class="bps-no">4.4</span> Cakupan Wilayah Pengumpulan Data:</div>
              <label class="bps-opt-row">
                <span class="d-flex align-items-start gap-2">
                  <input type="radio" name="cakupan_wilayah" value="1" class="form-check-input bps-cakupan-radio"
                         @checked($cakupanVal === 1) @disabled(!$canEdit)>
                  <span>Seluruh Wilayah Indonesia <span class="bps-arrow-hint">→ langsung ke R.4.6</span></span>
                </span>
                <span class="bps-opt-code">- 1</span>
              </label>
              <label class="bps-opt-row mb-2">
                <span class="d-flex align-items-start gap-2">
                  <input type="radio" name="cakupan_wilayah" value="2" class="form-check-input bps-cakupan-radio"
                         @checked($cakupanVal === 2) @disabled(!$canEdit)>
                  <span>Sebagian Wilayah Indonesia</span>
                </span>
                <span class="bps-opt-code">- 2</span>
              </label>

              <div id="wrapWilayah" class="{{ $cakupanVal === 1 ? 'bps-section-dim' : '' }}">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-1">
                  <small class="fw-semibold"><span class="bps-no">4.5</span> Wilayah Kegiatan (jika kode 2):</small>
                  @if($canEdit)
                    <button type="button" class="btn btn-sm btn-outline-success py-0 px-2" id="btnTambahWilayah">+ Wilayah</button>
                  @endif
                </div>
                <div class="table-responsive">
                  <table class="table table-sm bps-table-form mb-0" id="tabelWilayah" style="min-width: 340px;">
                    <thead>
                      <tr>
                        <th style="width: 10%;">No.</th>
                        <th>Provinsi</th>
                        <th>Kabupaten/Kota</th>
                        @if($canEdit)<th style="width: 10%;">Aksi</th>@endif
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($wilayahKegiatan as $idx => $wil)
                        <tr>
                          <td class="text-center align-middle row-num">{{ $loop->iteration }}</td>
                          <td><input name="wilayah_kegiatan[{{ $idx }}][provinsi]" class="form-control form-control-sm" value="{{ $wil['provinsi'] ?? '' }}" @disabled(!$canEdit)></td>
                          <td><input name="wilayah_kegiatan[{{ $idx }}][kab_kota]" class="form-control form-control-sm" value="{{ $wil['kab_kota'] ?? '' }}" @disabled(!$canEdit)></td>
                          @if($canEdit)
                            <td class="text-center align-middle"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-hapus-row" title="Hapus">&times;</button></td>
                          @endif
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          {{-- 4.6 Metode Pengumpulan Data (Bitmask Multi-Checkbox) --}}
          <div class="col-md-4">
            <div class="bps-form-box h-100">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-2">
                <span class="bps-field-title"><span class="bps-no">4.6</span> Metode Pengumpulan Data</span>
                <span class="bps-bitmask-badge" id="label_metode_pengumpulan">Kode: {{ $valMetode }}</span>
              </div>
              <input type="hidden" name="metode_pengumpulan" id="val_metode_pengumpulan" value="{{ $valMetode }}">
              @foreach($metodePengumpulanList as $bit => $lbl)
                <label class="bps-opt-row">
                  <span class="d-flex align-items-start gap-2">
                    <input type="checkbox" value="{{ $bit }}" class="form-check-input bps-bitmask-cb"
                           data-target="val_metode_pengumpulan"
                           data-label="label_metode_pengumpulan"
                           @if($bit === 16) data-lainnya="inp_metode_lainnya" @endif
                           @checked(($valMetode & $bit) === $bit) @disabled(!$canEdit)>
                    <span>{{ $lbl }}</span>
                  </span>
                  <span class="bps-opt-code">- {{ $bit }}</span>
                </label>
              @endforeach
              <input name="metode_pengumpulan_lainnya" id="inp_metode_lainnya"
                     class="form-control form-control-sm mt-2"
                     placeholder="Sebutkan jika lainnya (16)..."
                     value="{{ old('metode_pengumpulan_lainnya', $kegiatanMeta['metode_pengumpulan_lainnya'] ?? '') }}"
                     @disabled(!$canEdit)>
            </div>
          </div>

          {{-- 4.7 Sarana Pengumpulan Data (Bitmask Multi-Checkbox) --}}
          <div class="col-md-4">
            <div class="bps-form-box h-100">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-2">
                <span class="bps-field-title"><span class="bps-no">4.7</span> Sarana Pengumpulan Data</span>
                <span class="bps-bitmask-badge" id="label_sarana_pengumpulan">Kode: {{ $valSarana }}</span>
              </div>
              <input type="hidden" name="sarana_pengumpulan" id="val_sarana_pengumpulan" value="{{ $valSarana }}">
              @foreach($saranaPengumpulanList as $bit => $lbl)
                <label class="bps-opt-row">
                  <span class="d-flex align-items-start gap-2">
                    <input type="checkbox" value="{{ $bit }}" class="form-check-input bps-bitmask-cb bps-sarana-cb"
                           data-target="val_sarana_pengumpulan"
                           data-label="label_sarana_pengumpulan"
                           @if($bit === 32) data-lainnya="inp_sarana_lainnya" @endif
                           @checked(($valSarana & $bit) === $bit) @disabled(!$canEdit)>
                    <span>{{ $lbl }}</span>
                  </span>
                  <span class="bps-opt-code">- {{ $bit }}</span>
                </label>
              @endforeach
              <input name="sarana_pengumpulan_lainnya" id="inp_sarana_lainnya"
                     class="form-control form-control-sm mt-2"
                     placeholder="Contoh: APLIKASI SIMPEG"
                     value="{{ old('sarana_pengumpulan_lainnya', $kegiatanMeta['sarana_pengumpulan_lainnya'] ?? '') }}"
                     @disabled(!$canEdit)>
            </div>
          </div>

          {{-- 4.8 Unit Pengumpulan Data (Bitmask Multi-Checkbox) --}}
          <div class="col-md-4">
            <div class="bps-form-box h-100">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-2">
                <span class="bps-field-title"><span class="bps-no">4.8</span> Unit Pengumpulan Data</span>
                <span class="bps-bitmask-badge" id="label_unit_pengumpulan">Kode: {{ $valUnitKump }}</span>
              </div>
              <input type="hidden" name="unit_pengumpulan" id="val_unit_pengumpulan" value="{{ $valUnitKump }}">
              @foreach($unitPengumpulanList as $bit => $lbl)
                <label class="bps-opt-row">
                  <span class="d-flex align-items-start gap-2">
                    <input type="checkbox" value="{{ $bit }}" class="form-check-input bps-bitmask-cb"
                           data-target="val_unit_pengumpulan"
                           data-label="label_unit_pengumpulan"
                           @if($bit === 8) data-lainnya="inp_unit_kump_lainnya" @endif
                           @checked(($valUnitKump & $bit) === $bit) @disabled(!$canEdit)>
                    <span>{{ $lbl }}</span>
                  </span>
                  <span class="bps-opt-code">- {{ $bit }}</span>
                </label>
              @endforeach
              <input name="unit_pengumpulan_lainnya" id="inp_unit_kump_lainnya"
                     class="form-control form-control-sm mt-2"
                     placeholder="Sebutkan jika lainnya (8)..."
                     value="{{ old('unit_pengumpulan_lainnya', $kegiatanMeta['unit_pengumpulan_lainnya'] ?? '') }}"
                     @disabled(!$canEdit)>
            </div>
          </div>
        </div>

        {{-- ========================================================= --}}
        {{-- BLOK V. DESAIN SAMPEL                                     --}}
        {{-- ========================================================= --}}
        <div class="bps-blok-bar">V. Desain Sampel</div>
        <div class="bps-catatan-blok" id="noteBlok5">
          <strong>Catatan:</strong> Diisi jika cara pengumpulan data adalah <strong>Survei (kode 2)</strong>.
          <span id="statusBlok5" class="ms-1 fw-semibold">
            {{ $caraDipilih === 2 ? '(Aktif — wajib diisi)' : ($caraDipilih > 0 ? '(Opsional karena bukan Survei)' : '') }}
          </span>
        </div>

        <div id="wrapBlok5" class="row g-3 {{ $caraDipilih === 2 ? '' : 'bps-section-dim' }}">
          <div class="col-md-6">
            <div class="bps-form-box h-100">
              <div class="bps-field-title mb-2"><span class="bps-no">5.1</span> Jenis Rancangan Sampel:</div>
              @foreach([1 => 'Single Stage/Phase', 2 => 'Multi Stage/Phase'] as $k => $v)
                <label class="bps-opt-row">
                  <span class="d-flex align-items-center gap-2">
                    <input type="radio" name="jenis_rancangan_sampel" value="{{ $k }}" class="form-check-input"
                           @checked((int) old('jenis_rancangan_sampel', $kegiatanMeta['jenis_rancangan_sampel'] ?? 0) === $k)
                           @disabled(!$canEdit)>
                    <span>{{ $v }}</span>
                  </span>
                  <span class="bps-opt-code">- {{ $k }}</span>
                </label>
              @endforeach
            </div>
          </div>

          <div class="col-md-6">
            <div class="bps-form-box h-100">
              <div class="bps-field-title mb-2"><span class="bps-no">5.2</span> Metode Pemilihan Sampel Tahap Terakhir:</div>
              <label class="bps-opt-row">
                <span class="d-flex align-items-center gap-2">
                  <input type="radio" name="metode_pemilihan_tahap_akhir" value="1" class="form-check-input bps-sampel-akhir-radio"
                         @checked($sampelPilih === 1) @disabled(!$canEdit)>
                  <span>Sampel Probabilitas <span class="bps-arrow-hint">→ ke R.5.3.a</span></span>
                </span>
                <span class="bps-opt-code">- 1</span>
              </label>
              <label class="bps-opt-row">
                <span class="d-flex align-items-center gap-2">
                  <input type="radio" name="metode_pemilihan_tahap_akhir" value="2" class="form-check-input bps-sampel-akhir-radio"
                         @checked($sampelPilih === 2) @disabled(!$canEdit)>
                  <span>Sampel Nonprobabilitas <span class="bps-arrow-hint">→ ke R.5.3.b</span></span>
                </span>
                <span class="bps-opt-code">- 2</span>
              </label>
            </div>
          </div>

          <div class="col-12">
            <div class="bps-form-box">
              <div class="bps-field-title mb-2"><span class="bps-no">5.3</span> Metode yang Digunakan:</div>
              <div class="row g-3">
                <div class="col-md-6 {{ $sampelPilih === 2 ? 'bps-section-dim' : '' }}" id="wrapSampelProb">
                  <div class="small fw-semibold text-success mb-1">a. Sampel Probabilitas (R.5.2 berkode 1) → ke R.5.4</div>
                  @foreach([
                    1 => 'Simple Random Sampling', 2 => 'Systematic Random Sampling',
                    3 => 'Stratified Random Sampling', 4 => 'Cluster Sampling',
                    5 => 'Probability Proportional to Size Sampling',
                  ] as $k => $v)
                    <label class="bps-opt-row">
                      <span class="d-flex align-items-center gap-2">
                        <input type="radio" name="metode_pemilihan_sampel" value="{{ $k }}" class="form-check-input"
                               @checked((int) old('metode_pemilihan_sampel', $kegiatanMeta['metode_pemilihan_sampel'] ?? 0) === $k)
                               @disabled(!$canEdit)>
                        <span>{{ $v }}</span>
                      </span>
                      <span class="bps-opt-code">- {{ $k }}</span>
                    </label>
                  @endforeach
                </div>
                <div class="col-md-6 {{ $sampelPilih === 1 ? 'bps-section-dim' : '' }}" id="wrapSampelNonProb">
                  <div class="small fw-semibold text-success mb-1">b. Sampel Nonprobabilitas (R.5.2 berkode 2) → ke R.5.7</div>
                  @foreach([
                    6 => 'Quota Sampling', 7 => 'Accidental Sampling',
                    8 => 'Purposive Sampling', 9 => 'Snowball Sampling',
                    10 => 'Saturation Sampling',
                  ] as $k => $v)
                    <label class="bps-opt-row">
                      <span class="d-flex align-items-center gap-2">
                        <input type="radio" name="metode_pemilihan_sampel" value="{{ $k }}" class="form-check-input"
                               @checked((int) old('metode_pemilihan_sampel', $kegiatanMeta['metode_pemilihan_sampel'] ?? 0) === $k)
                               @disabled(!$canEdit)>
                        <span>{{ $v }}</span>
                      </span>
                      <span class="bps-opt-code">- {{ $k }}</span>
                    </label>
                  @endforeach
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="bps-form-box h-100">
              <div class="bps-field-title mb-2"><span class="bps-no">5.4</span> Kerangka Sampel Tahap Terakhir:</div>
              @foreach([1 => 'List Frame', 2 => 'Area Frame'] as $k => $v)
                <label class="bps-opt-row">
                  <span class="d-flex align-items-center gap-2">
                    <input type="radio" name="kerangka_sampel" value="{{ $k }}" class="form-check-input"
                           @checked((int) old('kerangka_sampel', $kegiatanMeta['kerangka_sampel'] ?? 0) === $k)
                           @disabled(!$canEdit)>
                    <span>{{ $v }}</span>
                  </span>
                  <span class="bps-opt-code">- {{ $k }}</span>
                </label>
              @endforeach
            </div>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold"><span class="bps-no">5.5</span> Fraksi Sampel Keseluruhan</label>
            <input name="fraksi_sampel" class="form-control"
                   value="{{ old('fraksi_sampel', $kegiatanMeta['fraksi_sampel'] ?? '') }}" @disabled(!$canEdit)>
          </div>
          <div class="col-md-4">
            <label class="form-label fw-semibold"><span class="bps-no">5.6</span> Nilai Perkiraan Sampling Error Variabel Utama</label>
            <input name="sampling_error" class="form-control"
                   value="{{ old('sampling_error', $kegiatanMeta['sampling_error'] ?? '') }}" @disabled(!$canEdit)>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold"><span class="bps-no">5.7</span> Unit Sampel</label>
            <input name="unit_sampel" class="form-control"
                   value="{{ old('unit_sampel', $kegiatanMeta['unit_sampel'] ?? '') }}" @disabled(!$canEdit)>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-semibold"><span class="bps-no">5.8</span> Unit Observasi</label>
            <input name="unit_observasi" class="form-control"
                   value="{{ old('unit_observasi', $kegiatanMeta['unit_observasi'] ?? '') }}" @disabled(!$canEdit)>
          </div>
        </div>

        {{-- ========================================================= --}}
        {{-- BLOK VI. PENGUMPULAN DATA                                 --}}
        {{-- ========================================================= --}}
        <div class="bps-blok-bar">VI. Pengumpulan Data</div>
        <div class="row g-3">
          <div class="col-md-4">
            <div class="bps-form-box h-100">
              <div class="bps-field-title mb-2"><span class="bps-no">6.1</span> Apakah Melakukan Uji Coba (Pilot Survey)?</div>
              @foreach([1 => 'Ya', 2 => 'Tidak'] as $k => $v)
                <label class="bps-opt-row">
                  <span class="d-flex align-items-center gap-2">
                    <input type="radio" name="pilot_survey" value="{{ $k }}" class="form-check-input"
                           @checked((int) old('pilot_survey', $kegiatanMeta['pilot_survey'] ?? 0) === $k)
                           @disabled(!$canEdit)>
                    <span>{{ $v }}</span>
                  </span>
                  <span class="bps-opt-code">- {{ $k }}</span>
                </label>
              @endforeach
            </div>
          </div>

          <div class="col-md-4">
            <div class="bps-form-box h-100">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-2">
                <span class="bps-field-title"><span class="bps-no">6.2</span> Metode Pemeriksaan Kualitas</span>
                <span class="bps-bitmask-badge" id="label_metode_pemeriksaan">Kode: {{ $valKualitas }}</span>
              </div>
              <input type="hidden" name="metode_pemeriksaan" id="val_metode_pemeriksaan" value="{{ $valKualitas }}">
              @foreach($kualitasList as $bit => $lbl)
                <label class="bps-opt-row">
                  <span class="d-flex align-items-center gap-2">
                    <input type="checkbox" value="{{ $bit }}" class="form-check-input bps-bitmask-cb"
                           data-target="val_metode_pemeriksaan"
                           data-label="label_metode_pemeriksaan"
                           @if($bit === 8) data-lainnya="inp_kualitas_lainnya" @endif
                           @checked(($valKualitas & $bit) === $bit) @disabled(!$canEdit)>
                    <span>{{ $lbl }}</span>
                  </span>
                  <span class="bps-opt-code">- {{ $bit }}</span>
                </label>
              @endforeach
              <input name="metode_pemeriksaan_lainnya" id="inp_kualitas_lainnya"
                     class="form-control form-control-sm mt-2" placeholder="Sebutkan jika lainnya (8)..."
                     value="{{ old('metode_pemeriksaan_lainnya', $kegiatanMeta['metode_pemeriksaan_lainnya'] ?? '') }}"
                     @disabled(!$canEdit)>
            </div>
          </div>

          <div class="col-md-4">
            <div class="bps-form-box h-100">
              <div class="bps-field-title mb-2"><span class="bps-no">6.3</span> Apakah Melakukan Penyesuaian Nonrespon?</div>
              @foreach([1 => 'Ya', 2 => 'Tidak'] as $k => $v)
                <label class="bps-opt-row">
                  <span class="d-flex align-items-center gap-2">
                    <input type="radio" name="penyesuaian_nonrespon" value="{{ $k }}" class="form-check-input"
                           @checked((int) old('penyesuaian_nonrespon', $kegiatanMeta['penyesuaian_nonrespon'] ?? 0) === $k)
                           @disabled(!$canEdit)>
                    <span>{{ $v }}</span>
                  </span>
                  <span class="bps-opt-code">- {{ $k }}</span>
                </label>
              @endforeach
            </div>
          </div>

          <div class="col-12 mt-2">
            <div class="bps-catatan-blok mb-0">
              <strong>Pertanyaan 6.4 – 6.7</strong> ditanyakan jika sarana pengumpulan data adalah <strong>PAPI, CAPI, atau CATI</strong> (Pilihan R.4.7 kode 1, 2, dan/atau 4 dicentang).
            </div>
          </div>

          <div class="col-12 mt-0">
            <div class="row g-3 {{ ($valSarana & 7) > 0 ? '' : 'bps-section-dim' }}" id="wrapBlok6Petugas">
              <div class="col-md-6">
                <div class="bps-form-box h-100">
                  <div class="bps-field-title mb-2"><span class="bps-no">6.4</span> Petugas Pengumpulan Data:</div>
                  @foreach([
                    1 => 'Staf instansi penyelenggara',
                    2 => 'Mitra/tenaga kontrak',
                    3 => 'Staf instansi penyelenggara dan mitra/tenaga kontrak',
                  ] as $k => $v)
                    <label class="bps-opt-row">
                      <span class="d-flex align-items-start gap-2">
                        <input type="radio" name="petugas_pengumpul" value="{{ $k }}" class="form-check-input"
                               @checked((int) old('petugas_pengumpul', $kegiatanMeta['petugas_pengumpul'] ?? 0) === $k)
                               @disabled(!$canEdit)>
                        <span>{{ $v }}</span>
                      </span>
                      <span class="bps-opt-code">- {{ $k }}</span>
                    </label>
                  @endforeach
                </div>
              </div>

              <div class="col-md-6">
                <div class="bps-form-box h-100">
                  <div class="bps-field-title mb-2"><span class="bps-no">6.5</span> Persyaratan Pendidikan Terendah Petugas:</div>
                  @foreach([1 => '≤ SMP', 2 => 'SMA/SMK', 3 => 'Diploma I/II/III', 4 => 'Diploma IV/S1/S2/S3'] as $k => $v)
                    <label class="bps-opt-row">
                      <span class="d-flex align-items-center gap-2">
                        <input type="radio" name="pendidikan_terendah" value="{{ $k }}" class="form-check-input"
                               @checked((int) old('pendidikan_terendah', $kegiatanMeta['pendidikan_terendah'] ?? 0) === $k)
                               @disabled(!$canEdit)>
                        <span>{{ $v }}</span>
                      </span>
                      <span class="bps-opt-code">- {{ $k }}</span>
                    </label>
                  @endforeach
                </div>
              </div>

              <div class="col-md-8">
                <div class="bps-form-box h-100">
                  <div class="bps-field-title mb-2"><span class="bps-no">6.6</span> Jumlah Petugas:</div>
                  <div class="row g-2">
                    <div class="col-sm-6">
                      <label class="form-label small mb-1">Supervisor / penyelia / pengawas</label>
                      <div class="input-group input-group-sm">
                        <input type="number" min="0" name="jumlah_supervisor" class="form-control"
                               value="{{ old('jumlah_supervisor', $kegiatanMeta['jumlah_supervisor'] ?? '') }}" @disabled(!$canEdit)>
                        <span class="input-group-text">orang</span>
                      </div>
                    </div>
                    <div class="col-sm-6">
                      <label class="form-label small mb-1">Pengumpul data / enumerator</label>
                      <div class="input-group input-group-sm">
                        <input type="number" min="0" name="jumlah_enumerator" class="form-control"
                               value="{{ old('jumlah_enumerator', $kegiatanMeta['jumlah_enumerator'] ?? '') }}" @disabled(!$canEdit)>
                        <span class="input-group-text">orang</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-md-4">
                <div class="bps-form-box h-100">
                  <div class="bps-field-title mb-2"><span class="bps-no">6.7</span> Pelatihan Petugas?</div>
                  <div class="d-flex flex-wrap gap-2">
                    @foreach([1 => 'Ya', 2 => 'Tidak'] as $k => $v)
                      <label class="bps-opt-row border px-3">
                        <span class="d-flex align-items-center gap-2">
                          <input type="radio" name="pelatihan_petugas" value="{{ $k }}" class="form-check-input"
                                 @checked((int) old('pelatihan_petugas', $kegiatanMeta['pelatihan_petugas'] ?? 0) === $k)
                                 @disabled(!$canEdit)>
                          <span>{{ $v }}</span>
                        </span>
                        <span class="bps-opt-code">- {{ $k }}</span>
                      </label>
                    @endforeach
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- ========================================================= --}}
        {{-- BLOK VII. PENGOLAHAN DAN ANALISIS                         --}}
        {{-- ========================================================= --}}
        <div class="bps-blok-bar">VII. Pengolahan dan Analisis</div>
        <div class="row g-3">
          <div class="col-md-6">
            <div class="bps-form-box h-100">
              <div class="bps-field-title mb-2"><span class="bps-no">7.1</span> Tahapan Pengolahan Data:</div>
              <table class="table table-sm bps-table-form mb-0">
                <thead>
                  <tr><th class="text-start ps-2">Tahapan</th><th style="width: 24%;">Ya (1)</th><th style="width: 24%;">Tidak (2)</th></tr>
                </thead>
                <tbody>
                  @foreach([
                    'editing' => 'a. Penyuntingan (Editing)',
                    'coding' => 'b. Penyandian (Coding)',
                    'data_entry' => 'c. Data Entry',
                    'validasi_pengolahan' => 'd. Penyahihan (Validasi)',
                  ] as $field => $label)
                    @php $valTahap = (int) old($field, $kegiatanMeta[$field] ?? 0); @endphp
                    <tr>
                      <td class="align-middle">{{ $label }}</td>
                      <td class="text-center align-middle">
                        <input type="radio" name="{{ $field }}" value="1" class="form-check-input" @checked($valTahap === 1) @disabled(!$canEdit)>
                      </td>
                      <td class="text-center align-middle">
                        <input type="radio" name="{{ $field }}" value="2" class="form-check-input" @checked($valTahap === 2) @disabled(!$canEdit)>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>

          <div class="col-md-6">
            <div class="bps-form-box h-100">
              <div class="bps-field-title mb-2"><span class="bps-no">7.2</span> Metode Analisis:</div>
              @foreach([1 => 'Deskriptif', 2 => 'Inferensia', 3 => 'Deskriptif dan Inferensia'] as $k => $v)
                <label class="bps-opt-row">
                  <span class="d-flex align-items-center gap-2">
                    <input type="radio" name="metode_analisis" value="{{ $k }}" class="form-check-input"
                           @checked((int) old('metode_analisis', $kegiatanMeta['metode_analisis'] ?? 0) === $k)
                           @disabled(!$canEdit)>
                    <span>{{ $v }}</span>
                  </span>
                  <span class="bps-opt-code">- {{ $k }}</span>
                </label>
              @endforeach
            </div>
          </div>

          <div class="col-md-6">
            <div class="bps-form-box h-100">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-2">
                <span class="bps-field-title"><span class="bps-no">7.3</span> Unit Analisis</span>
                <span class="bps-bitmask-badge" id="label_unit_analisis">Kode: {{ $valUnitAnl }}</span>
              </div>
              <input type="hidden" name="unit_analisis" id="val_unit_analisis" value="{{ $valUnitAnl }}">
              <div class="bps-code-grid-2">
                @foreach($unitAnalisisList as $bit => $lbl)
                  <label class="bps-opt-row">
                    <span class="d-flex align-items-center gap-2">
                      <input type="checkbox" value="{{ $bit }}" class="form-check-input bps-bitmask-cb"
                             data-target="val_unit_analisis"
                             data-label="label_unit_analisis"
                             @if($bit === 8) data-lainnya="inp_unit_anl_lainnya" @endif
                             @checked(($valUnitAnl & $bit) === $bit) @disabled(!$canEdit)>
                      <span>{{ $lbl }}</span>
                    </span>
                    <span class="bps-opt-code">- {{ $bit }}</span>
                  </label>
                @endforeach
              </div>
              <input name="unit_analisis_lainnya" id="inp_unit_anl_lainnya"
                     class="form-control form-control-sm mt-2" placeholder="Sebutkan jika lainnya (8)..."
                     value="{{ old('unit_analisis_lainnya', $kegiatanMeta['unit_analisis_lainnya'] ?? '') }}"
                     @disabled(!$canEdit)>
            </div>
          </div>

          <div class="col-md-6">
            <div class="bps-form-box h-100">
              <div class="d-flex flex-wrap justify-content-between align-items-center gap-1 mb-2">
                <span class="bps-field-title"><span class="bps-no">7.4</span> Tingkat Penyajian Hasil Analisis</span>
                <span class="bps-bitmask-badge" id="label_tingkat_penyajian">Kode: {{ $valTingkat }}</span>
              </div>
              <input type="hidden" name="tingkat_penyajian" id="val_tingkat_penyajian" value="{{ $valTingkat }}">
              <div class="bps-code-grid-2">
                @foreach($tingkatPenyajianList as $bit => $lbl)
                  <label class="bps-opt-row">
                    <span class="d-flex align-items-center gap-2">
                      <input type="checkbox" value="{{ $bit }}" class="form-check-input bps-bitmask-cb"
                             data-target="val_tingkat_penyajian"
                             data-label="label_tingkat_penyajian"
                             @if($bit === 16) data-lainnya="inp_tingkat_lainnya" @endif
                             @checked(($valTingkat & $bit) === $bit) @disabled(!$canEdit)>
                      <span>{{ $lbl }}</span>
                    </span>
                    <span class="bps-opt-code">- {{ $bit }}</span>
                  </label>
                @endforeach
              </div>
              <input name="tingkat_penyajian_lainnya" id="inp_tingkat_lainnya"
                     class="form-control form-control-sm mt-2" placeholder="Sebutkan jika lainnya (16)..."
                     value="{{ old('tingkat_penyajian_lainnya', $kegiatanMeta['tingkat_penyajian_lainnya'] ?? '') }}"
                     @disabled(!$canEdit)>
            </div>
          </div>
        </div>

        {{-- ========================================================= --}}
        {{-- BLOK VIII. DISEMINASI HASIL                               --}}
        {{-- ========================================================= --}}
        <div class="bps-blok-bar">VIII. Diseminasi Hasil</div>
        <div class="row g-3">
          <div class="col-md-5">
            <div class="bps-form-box h-100">
              <div class="bps-field-title mb-2"><span class="bps-no">8.1</span> Produk Kegiatan yang Tersedia untuk Umum:</div>
              <table class="table table-sm bps-table-form mb-0">
                <thead>
                  <tr><th class="text-start ps-2">Jenis Produk</th><th style="width: 24%;">Ya (1)</th><th style="width: 24%;">Tidak (2)</th></tr>
                </thead>
                <tbody>
                  @foreach([
                    'produk_hardcopy'   => ['label' => 'a. Tercetak (hardcopy)', 'target' => 'rowRilis_tercetak'],
                    'produk_softcopy'   => ['label' => 'b. Digital (softcopy)',  'target' => 'rowRilis_digital'],
                    'produk_data_mikro' => ['label' => 'c. Data Mikro',          'target' => 'rowRilis_data_mikro'],
                  ] as $field => $meta)
                    @php $valProd = (int) old($field, $kegiatanMeta[$field] ?? 0); @endphp
                    <tr>
                      <td class="align-middle">{{ $meta['label'] }}</td>
                      <td class="text-center align-middle">
                        <input type="radio" name="{{ $field }}" value="1"
                               class="form-check-input bps-produk-radio"
                               data-row="{{ $meta['target'] }}"
                               @checked($valProd === 1) @disabled(!$canEdit)>
                      </td>
                      <td class="text-center align-middle">
                        <input type="radio" name="{{ $field }}" value="2"
                               class="form-check-input bps-produk-radio"
                               data-row="{{ $meta['target'] }}"
                               @checked($valProd === 2) @disabled(!$canEdit)>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>

          <div class="col-md-7">
            <div class="bps-form-box h-100">
              <div class="bps-field-title mb-2"><span class="bps-no">8.2</span> Jika pilihan R.8.1 kode 1, Judul dan Rencana Rilis Produk Kegiatan:</div>
              <div class="table-responsive">
                <table class="table table-sm bps-table-form mb-0" style="min-width: 420px;">
                  <thead>
                    <tr>
                      <th style="width: 22%;">Jenis Diseminasi</th>
                      <th>Judul Produk / Publikasi</th>
                      <th style="width: 32%; min-width: 145px;">Rencana Rilis<br><small class="fw-normal">(tgl / bln / thn)</small></th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach(['tercetak' => 'Tercetak', 'digital' => 'Digital', 'data_mikro' => 'Data Mikro'] as $kRilis => $lblRilis)
                      <tr id="rowRilis_{{ $kRilis }}" class="{{ $mapProdukVal[$kRilis] === 2 ? 'bps-section-dim' : '' }}">
                        <td class="align-middle fw-semibold">{{ $lblRilis }}</td>
                        <td>
                          <input name="rilis_produk[{{ $kRilis }}][judul]" class="form-control form-control-sm"
                                 placeholder="Opsional judul rilis"
                                 value="{{ $rilisData[$kRilis]['judul'] ?? '' }}" @disabled(!$canEdit)>
                        </td>
                        <td>
                          <input type="date" name="rilis_produk[{{ $kRilis }}][tanggal]" class="form-control form-control-sm"
                                 value="{{ $rilisData[$kRilis]['tanggal'] ?? '' }}" @disabled(!$canEdit)>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        {{-- ========================================================= --}}
        {{-- PENGESAHAN KEPALA PERANGKAT DAERAH (RATA KANAN)           --}}
        {{-- ========================================================= --}}
        <div class="bps-ttd-box">
          <div class="bps-ttd-preview">
            <div class="row g-2 mb-2">
              <div class="col-5">
                <input name="penandatangan_tempat" class="form-control form-control-sm"
                       value="{{ old('penandatangan_tempat', $kegiatanMeta['penandatangan_tempat'] ?? 'Madiun') }}"
                       placeholder="Tempat" @disabled(!$canEdit)>
              </div>
              <div class="col-7">
                <input type="date" name="penandatangan_tanggal" class="form-control form-control-sm"
                       value="{{ old('penandatangan_tanggal', $kegiatanMeta['penandatangan_tanggal'] ?? '') }}"
                       @disabled(!$canEdit)>
              </div>
            </div>
            <div class="small fw-semibold mb-1">Mengetahui,</div>
            <input name="penandatangan_jabatan" class="form-control form-control-sm mb-3"
                   placeholder="Kepala Badan / Dinas ..."
                   value="{{ old('penandatangan_jabatan', $kegiatanMeta['penandatangan_jabatan'] ?? '') }}"
                   @disabled(!$canEdit)>

            <div class="text-muted fst-italic small text-center border-bottom pb-2 mb-2">(Ruang tanda tangan &amp; stempel pada dokumen cetak)</div>

            <input name="penandatangan_nama" class="form-control form-control-sm fw-bold mb-2"
                   placeholder="Nama Lengkap Kepala OPD"
                   value="{{ old('penandatangan_nama', $kegiatanMeta['penandatangan_nama'] ?? '') }}"
                   @disabled(!$canEdit)>
            <input name="penandatangan_pangkat" class="form-control form-control-sm mb-2"
                   placeholder="Pangkat / Golongan (cth: Pembina Utama Muda IV/c)"
                   value="{{ old('penandatangan_pangkat', $kegiatanMeta['penandatangan_pangkat'] ?? '') }}"
                   @disabled(!$canEdit)>
            <div class="input-group input-group-sm">
              <span class="input-group-text">NIP</span>
              <input name="penandatangan_nip" class="form-control"
                     placeholder="19xxxxxxxxxxxxxxxx"
                     value="{{ old('penandatangan_nip', $kegiatanMeta['penandatangan_nip'] ?? '') }}"
                     @disabled(!$canEdit)>
            </div>
          </div>
        </div>

        @if($canEdit)
          <div class="mt-4 d-flex justify-content-end gap-2">
            <button type="submit" class="btn btn-success px-4">
              <i class="bx bx-save me-1"></i> Simpan MS-Kegiatan
            </button>
          </div>
        @endif
      </form>
    </div>
  </div>
</div>

{{-- MODAL LIHAT PENUH (UNTUK 3.1 LATAR BELAKANG & 3.2 TUJUAN KEGIATAN) --}}
<div class="modal fade" id="modalLihatTeksPenuh" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header" style="background: #146C1E; color: #FFFFFF;">
        <h5 class="modal-title text-white fw-bold" id="modalLihatJudul">Pratinjau Teks</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        @if($canEdit)
          <textarea id="modalLihatTextarea" class="form-control" rows="16"
                    style="line-height: 1.65; font-size: 0.95rem;"></textarea>
          <small class="text-muted d-block mt-2">
            Kamu bisa membaca atau mengedit langsung di sini, lalu klik <strong>Terapkan ke Formulir</strong>.
          </small>
        @else
          <div id="modalLihatReadonly" class="bps-modal-readbox"></div>
        @endif
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
        @if($canEdit)
          <button type="button" class="btn btn-success btn-sm" id="btnTerapkanModalTeks">
            <i class="bx bx-check me-1"></i> Terapkan ke Formulir
          </button>
        @endif
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // 1. Auto-resize textarea 3.1 & 3.2 (+ saat ukuran jendela berubah)
  const autoResize = (el) => {
    if (!el) return;
    el.style.height = 'auto';
    el.style.height = Math.max(el.scrollHeight, 130) + 'px';
  };
  const resizeAll = () => document.querySelectorAll('.bps-auto-resize').forEach(autoResize);
  resizeAll();
  document.querySelectorAll('.bps-auto-resize').forEach((el) => {
    el.addEventListener('input', () => autoResize(el));
  });
  window.addEventListener('resize', resizeAll);

  // 2. Modal Lihat Penuh (bisa baca & edit)
  let activeFieldId = null;
  const modalEl = document.getElementById('modalLihatTeksPenuh');
  const modalInstance = modalEl && window.bootstrap ? new bootstrap.Modal(modalEl) : null;
  const modalJudul = document.getElementById('modalLihatJudul');
  const modalTextarea = document.getElementById('modalLihatTextarea');
  const modalReadonly = document.getElementById('modalLihatReadonly');

  document.querySelectorAll('.btn-lihat-penuh').forEach((btn) => {
    btn.addEventListener('click', () => {
      activeFieldId = btn.dataset.target;
      const src = document.getElementById(activeFieldId);
      if (!src) return;
      modalJudul.textContent = btn.dataset.judul || 'Lihat Teks Penuh';
      if (modalTextarea) modalTextarea.value = src.value;
      if (modalReadonly) modalReadonly.textContent = src.value || '(Belum diisi)';
      modalInstance?.show();
    });
  });

  document.getElementById('btnTerapkanModalTeks')?.addEventListener('click', () => {
    if (activeFieldId && modalTextarea) {
      const dst = document.getElementById(activeFieldId);
      if (dst) {
        dst.value = modalTextarea.value;
        autoResize(dst);
      }
    }
    modalInstance?.hide();
  });

  // 3. Sinkron badge & efek redup alur kondisional BPS
  document.querySelectorAll('.bps-cara-radio').forEach((r) => {
    r.addEventListener('change', () => {
      document.getElementById('badgeCara').textContent = r.value;
      const wrap = document.getElementById('wrapBlok5');
      const status = document.getElementById('statusBlok5');
      if (r.value === '2') {
        wrap?.classList.remove('bps-section-dim');
        if (status) status.textContent = '(Aktif — wajib diisi)';
      } else {
        wrap?.classList.add('bps-section-dim');
        if (status) status.textContent = '(Opsional karena bukan Survei)';
      }
    });
  });
  document.querySelectorAll('.bps-sektor-radio').forEach((r) => {
    r.addEventListener('change', () => {
      document.getElementById('badgeSektor').textContent = r.value;
    });
  });
  document.querySelectorAll('.bps-jenis-radio').forEach((r) => {
    r.addEventListener('change', () => {
      document.getElementById('badgeJenis').textContent = r.value;
    });
  });
  document.querySelectorAll('.bps-berulang-radio').forEach((r) => {
    r.addEventListener('change', () => {
      document.getElementById('wrapFrekuensi')?.classList.toggle('bps-section-dim', r.value === '1');
    });
  });
  document.querySelectorAll('.bps-cakupan-radio').forEach((r) => {
    r.addEventListener('change', () => {
      document.getElementById('wrapWilayah')?.classList.toggle('bps-section-dim', r.value === '1');
    });
  });
  document.querySelectorAll('.bps-sampel-akhir-radio').forEach((r) => {
    r.addEventListener('change', () => {
      document.getElementById('wrapSampelProb')?.classList.toggle('bps-section-dim', r.value === '2');
      document.getElementById('wrapSampelNonProb')?.classList.toggle('bps-section-dim', r.value === '1');
    });
  });
  document.querySelectorAll('.bps-produk-radio').forEach((r) => {
    r.addEventListener('change', () => {
      const row = document.getElementById(r.dataset.row);
      if (row) row.classList.toggle('bps-section-dim', r.value === '2');
    });
  });

  // 4. Bitmask multi-checkbox otomatis menjumlahkan kode BPS
  const recalcBitmask = (targetId) => {
    let total = 0;
    let labelId = null;
    document.querySelectorAll(`.bps-bitmask-cb[data-target="${targetId}"]`).forEach((cb) => {
      labelId = cb.dataset.label;
      if (cb.checked) total += parseInt(cb.value, 10);
      if (cb.dataset.lainnya) {
        const inp = document.getElementById(cb.dataset.lainnya);
        if (inp) inp.style.display = cb.checked ? 'block' : 'none';
      }
    });
    const hidden = document.getElementById(targetId);
    if (hidden) hidden.value = total;
    if (labelId) {
      const lbl = document.getElementById(labelId);
      if (lbl) lbl.textContent = 'Kode: ' + total;
    }

    // Cek sorotan 6.4 - 6.7 jika sarana mencakup PAPI(1), CAPI(2), CATI(4)
    if (targetId === 'val_sarana_pengumpulan') {
      document.getElementById('wrapBlok6Petugas')?.classList.toggle('bps-section-dim', (total & 7) === 0);
    }
  };

  const uniqueTargets = [...new Set([...document.querySelectorAll('.bps-bitmask-cb')].map((el) => el.dataset.target))];
  uniqueTargets.forEach((t) => recalcBitmask(t));
  document.querySelectorAll('.bps-bitmask-cb').forEach((cb) => {
    cb.addEventListener('change', () => recalcBitmask(cb.dataset.target));
  });

  // 5. Tabel dinamis 3.4 Variabel Ringkas & 4.5 Wilayah Kegiatan
  const renumberTable = (tbody) => {
    tbody.querySelectorAll('tr').forEach((tr, i) => {
      const numCell = tr.querySelector('.row-num');
      if (numCell) numCell.textContent = i + 1;
    });
  };

  const tbodyVar = document.querySelector('#tabelVarRingkas tbody');
  let varIdx = tbodyVar ? tbodyVar.querySelectorAll('tr').length : 0;
  document.getElementById('btnTambahVarRingkas')?.addEventListener('click', () => {
    if (!tbodyVar) return;
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="text-center align-middle row-num">${varIdx + 1}</td>
      <td><textarea name="variabel_ringkas[${varIdx}][nama]" class="form-control form-control-sm" rows="2" placeholder="Nama variabel"></textarea></td>
      <td><textarea name="variabel_ringkas[${varIdx}][konsep]" class="form-control form-control-sm" rows="2" placeholder="Konsep"></textarea></td>
      <td><textarea name="variabel_ringkas[${varIdx}][definisi]" class="form-control form-control-sm" rows="2" placeholder="Definisi operasional"></textarea></td>
      <td><input name="variabel_ringkas[${varIdx}][referensi_waktu]" class="form-control form-control-sm" placeholder="Bulanan / Tahunan"></td>
      <td class="text-center align-middle"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-hapus-row" title="Hapus">&times;</button></td>
    `;
    tbodyVar.appendChild(tr);
    varIdx++;
    renumberTable(tbodyVar);
  });

  const tbodyWil = document.querySelector('#tabelWilayah tbody');
  let wilIdx = tbodyWil ? tbodyWil.querySelectorAll('tr').length : 0;
  document.getElementById('btnTambahWilayah')?.addEventListener('click', () => {
    if (!tbodyWil) return;
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td class="text-center align-middle row-num">${wilIdx + 1}</td>
      <td><input name="wilayah_kegiatan[${wilIdx}][provinsi]" class="form-control form-control-sm" placeholder="JAWA TIMUR"></td>
      <td><input name="wilayah_kegiatan[${wilIdx}][kab_kota]" class="form-control form-control-sm" placeholder="KOTA MADIUN"></td>
      <td class="text-center align-middle"><button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-hapus-row" title="Hapus">&times;</button></td>
    `;
    tbodyWil.appendChild(tr);
    wilIdx++;
    renumberTable(tbodyWil);
  });

  document.addEventListener('click', (e) => {
    const btn = e.target.closest('.btn-hapus-row');
    if (!btn) return;
    const tbody = btn.closest('tbody');
    if (tbody && tbody.querySelectorAll('tr').length > 1) {
      btn.closest('tr').remove();
      renumberTable(tbody);
    }
  });
});
</script>
@endsection
