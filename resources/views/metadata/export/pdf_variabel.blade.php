@php
  $meta = is_array($kegiatanMeta ?? null) ? $kegiatanMeta : [];
  $namaKeg = $kegiatan->judul_kegiatan ?? ($meta['judul_kegiatan'] ?? '-');
  $instansi = $meta['instansi_penyelenggara'] ?? '-';
  $eselon1 = $meta['eselon1'] ?? '-';
  $eselon2 = $meta['eselon2'] ?? '-';
  $eselon3 = $meta['eselon3'] ?? ($meta['pj_jabatan'] ?? '-');
  $kodePetugas = $kegiatan->kode_kegiatan_petugas ?? '';
  $logoBps = collect([public_path('assets/img/bps-logo.jpg'), public_path('assets/img/logo-bps.png')])->first(fn ($p) => is_file($p));

  $bulanIndo = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
  ];
  $tglTtdFmt = '................';
  if (!empty($meta['penandatangan_tanggal'])) {
      try {
          $dt = \Carbon\Carbon::parse($meta['penandatangan_tanggal']);
          $tglTtdFmt = sprintf('%02d %s %d', $dt->day, $bulanIndo[$dt->month] ?? '', $dt->year);
      } catch (\Throwable $e) {
          $tglTtdFmt = (string) $meta['penandatangan_tanggal'];
      }
  }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>MS-Var — {{ $namaKeg }}</title>
  <style>
    @page { size: A4 landscape; margin: 10mm 10mm 15mm 10mm; }
    body { font-family: "DejaVu Sans", Arial, sans-serif; font-size: 7.2px; color: #111111; margin: 0; }
    table { width: 100%; border-collapse: collapse; }
    .kop-tbl { border: 1.2px solid #222222; margin-bottom: 5px; }
    .kop-tbl td { border: 1px solid #222222; padding: 4px 6px; vertical-align: middle; }
    .ket-tbl th, .ket-tbl td { border: 0.8px solid #333333; padding: 2.5px 5px; vertical-align: top; font-size: 7.4px; }
    .ket-tbl th { background: #EAEAEA; text-align: left; }
    .data-tbl { table-layout: fixed; margin-top: 5px; }
    .data-tbl th, .data-tbl td { border: 0.8px solid #333333; padding: 2.5px 3.5px; vertical-align: top; word-wrap: break-word; overflow-wrap: anywhere; }
    .data-tbl thead th { background: #F2F2F2; text-align: center; font-weight: bold; }
    .num-row th { background: #E3E3E3 !important; font-size: 6.8px; }
    .ttd-box { width: 250px; margin-left: auto; margin-top: 12px; font-size: 7.8px; line-height: 1.35; }
    .ttd-space { height: 48px; }
    .bsre-footer { position: fixed; bottom: 0; left: 0; right: 0; border-top: 0.8px solid #777777; padding-top: 3px; font-size: 6.8px; color: #444444; }
  </style>
</head>
<body>
  <div class="bsre-footer">
    Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik yang diterbitkan oleh Balai Besar Sertifikasi Elektronik (BSrE), Badan Siber dan Sandi Negara (BSSN).
  </div>

  <table class="kop-tbl">
    <tr>
      <td style="width:66px;text-align:center;">
        @if($logoBps)<img src="{{ $logoBps }}" alt="BPS" style="height:34px;width:auto;">@else<strong>BPS</strong>@endif
        <div style="font-size:6px;font-weight:bold;">Badan Pusat Statistik</div>
      </td>
      <td style="text-align:center;">
        <div style="font-size:11.5px;font-weight:bold;">METADATA STATISTIK VARIABEL</div>
        <div style="font-size:7.2px;color:#333;">Daftar Metadata Variabel Kegiatan Statistik</div>
      </td>
      <td style="width:76px;text-align:center;font-weight:bold;font-size:8.5px;">MS-Var</td>
    </tr>
  </table>

  <table class="ket-tbl">
    <tr><th colspan="4">Keterangan Kegiatan Statistik</th></tr>
    <tr>
      <td style="width:15%;font-weight:bold;">Nama Kegiatan</td>
      <td style="width:35%;">{{ $namaKeg }}</td>
      <td style="width:18%;font-weight:bold;">Instansi</td>
      <td>{{ $instansi }}</td>
    </tr>
    <tr>
      <td rowspan="2" style="font-weight:bold;">Kode Kegiatan<br><span style="font-weight:normal;font-size:6.5px;">(diisi petugas)</span></td>
      <td rowspan="2">{{ $kodePetugas ?: '-' }}</td>
      <td style="font-weight:bold;">Unit Kerja Eselon I</td>
      <td>{{ $eselon1 }}</td>
    </tr>
    <tr>
      <td style="font-weight:bold;">Unit Kerja Eselon II</td>
      <td>{{ $eselon2 }}</td>
    </tr>
    <tr>
      <td colspan="2"></td>
      <td style="font-weight:bold;">Unit Kerja Eselon III</td>
      <td>{{ $eselon3 }}</td>
    </tr>
  </table>

  <table class="data-tbl">
    <thead>
      <tr>
        <th style="width:4%;">No.</th>
        <th style="width:10%;">Nama Variabel</th>
        <th style="width:6%;">Alias</th>
        <th style="width:10%;">Konsep</th>
        <th style="width:15%;">Definisi</th>
        <th style="width:11%;">Referensi Pemilihan</th>
        <th style="width:6%;">Referensi Waktu</th>
        <th style="width:6%;">Tipe Data</th>
        <th style="width:9%;">Klasifikasi Isian</th>
        <th style="width:9%;">Aturan Validasi</th>
        <th style="width:14%;">Kalimat Pertanyaan</th>
        <th style="width:6%;">Apakah Kolom (2) Dapat Diakses Umum?<br><span style="font-weight:normal;font-size:6.1px;">Ya-1 / Tdk-2</span></th>
      </tr>
      <tr class="num-row">
        @for($i = 1; $i <= 12; $i++)<th>({{ $i }})</th>@endfor
      </tr>
    </thead>
    <tbody>
      @forelse($variabelList as $v)
        @php $akses = (int) ($v->akses_umum ?? 1); @endphp
        <tr>
          <td style="text-align:center;">{{ $v->nomor_variabel }}.</td>
          <td><strong>{{ $v->nama_variabel }}</strong></td>
          <td>{{ $v->alias ?? '-' }}</td>
          <td>{!! nl2br(e($v->konsep ?? '-')) !!}</td>
          <td>{!! nl2br(e($v->definisi ?? '-')) !!}</td>
          <td>{!! nl2br(e($v->referensi_pemilihan ?? '-')) !!}</td>
          <td style="text-align:center;">{{ $v->referensi_waktu ?? '-' }}</td>
          <td style="text-align:center;">{{ $v->tipe_data ?? '-' }}</td>
          <td>{!! nl2br(e($v->klasifikasi_isian ?? '-')) !!}</td>
          <td>{!! nl2br(e($v->aturan_validasi ?? '-')) !!}</td>
          <td>{!! nl2br(e($v->kalimat_pertanyaan ?? '-')) !!}</td>
          <td style="text-align:center;font-weight:bold;">{{ $akses }}</td>
        </tr>
      @empty
        <tr><td colspan="12" style="text-align:center;padding:10px;">Belum ada data MS-Variabel.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="ttd-box">
    <div>{{ $meta['penandatangan_tempat'] ?? 'Madiun' }}, {{ $tglTtdFmt }}</div>
    <div>Mengetahui,</div>
    <div style="font-weight:bold;">{{ $meta['penandatangan_jabatan'] ?? 'Kepala Perangkat Daerah' }}</div>
    <div class="ttd-space"></div>
    <div style="font-weight:bold;text-decoration:underline;">{{ $meta['penandatangan_nama'] ?? '__________________________' }}</div>
    @if(!empty($meta['penandatangan_pangkat']))<div>{{ $meta['penandatangan_pangkat'] }}</div>@endif
    <div>NIP. {{ $meta['penandatangan_nip'] ?? '______________________' }}</div>
  </div>
</body>
</html>
