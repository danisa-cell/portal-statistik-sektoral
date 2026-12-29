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
  <title>MS-Ind — {{ $namaKeg }}</title>
  <style>
    @page { size: A4 landscape; margin: 9mm 9mm 14mm 9mm; }
    body { font-family: "DejaVu Sans", Arial, sans-serif; font-size: 6.8px; color: #111111; margin: 0; }
    table { width: 100%; border-collapse: collapse; }
    .kop-tbl { border: 1.2px solid #222222; margin-bottom: 5px; }
    .kop-tbl td { border: 1px solid #222222; padding: 4px 6px; vertical-align: middle; }
    .ket-tbl th, .ket-tbl td { border: 0.8px solid #333333; padding: 2.5px 5px; vertical-align: top; font-size: 7.3px; }
    .ket-tbl th { background: #EAEAEA; text-align: left; }
    .data-tbl { table-layout: fixed; margin-top: 5px; }
    .data-tbl th, .data-tbl td { border: 0.8px solid #333333; padding: 2.5px 3px; vertical-align: top; word-wrap: break-word; overflow-wrap: anywhere; }
    .data-tbl thead th { background: #F2F2F2; text-align: center; font-weight: bold; }
    .num-row th { background: #E3E3E3 !important; font-size: 6.5px; }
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
        <div style="font-size:11.5px;font-weight:bold;">METADATA STATISTIK INDIKATOR</div>
        <div style="font-size:7.2px;color:#333;">Daftar Metadata Indikator Kegiatan Statistik</div>
      </td>
      <td style="width:76px;text-align:center;font-weight:bold;font-size:8.5px;">MS-Ind</td>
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
        <th rowspan="2" style="width:3.5%;">No.</th>
        <th rowspan="2" style="width:8.5%;">Nama Indikator</th>
        <th rowspan="2" style="width:7%;">Konsep</th>
        <th rowspan="2" style="width:9%;">Definisi</th>
        <th rowspan="2" style="width:8.5%;">Interpretasi</th>
        <th rowspan="2" style="width:8%;">Metode / Rumus</th>
        <th rowspan="2" style="width:5%;">Ukuran</th>
        <th rowspan="2" style="width:4.5%;">Satuan</th>
        <th rowspan="2" style="width:6.5%;">Klasifikasi Penyajian</th>
        <th rowspan="2" style="width:5.5%;">Komposit<br>(1/2)</th>
        <th colspan="2">Jika (10) = 1 Indikator Pembangun</th>
        <th colspan="3">Jika (10) = 2 Variabel Pembangun</th>
        <th rowspan="2" style="width:6%;">Level Estimasi</th>
        <th rowspan="2" style="width:5.5%;">Akses Umum<br>(1/2)</th>
      </tr>
      <tr>
        <th style="width:5.5%;">Publikasi</th>
        <th style="width:5.5%;">Nama</th>
        <th style="width:6%;">Kegiatan</th>
        <th style="width:4.5%;">Kode Keg.</th>
        <th style="width:5.5%;">Nama</th>
      </tr>
      <tr class="num-row">
        @for($i = 1; $i <= 17; $i++)<th>({{ $i }})</th>@endfor
      </tr>
    </thead>
    <tbody>
      @forelse($indikatorList as $ind)
        @php $komp = (int) ($ind->komposit ?? 2); @endphp
        <tr>
          <td style="text-align:center;">{{ $ind->nomor_indikator }}</td>
          <td><strong>{{ $ind->nama_indikator }}</strong></td>
          <td>{!! nl2br(e($ind->konsep ?? '-')) !!}</td>
          <td>{!! nl2br(e($ind->definisi ?? '-')) !!}</td>
          <td>{!! nl2br(e($ind->interpretasi ?? '-')) !!}</td>
          <td>{!! nl2br(e($ind->metode_rumus ?? '-')) !!}</td>
          <td style="text-align:center;">{{ $ind->ukuran ?? '-' }}</td>
          <td style="text-align:center;">{{ $ind->satuan ?? '-' }}</td>
          <td>{!! nl2br(e($ind->klasifikasi_penyajian ?? '-')) !!}</td>
          <td style="text-align:center;font-weight:bold;">{{ $komp }}</td>
          <td>{{ $komp === 1 ? ($ind->indikator_pembangunan ?? '-') : '' }}</td>
          <td>{{ $komp === 1 ? ($ind->variabel_pembangunan ?? '-') : '' }}</td>
          <td>{{ $komp === 2 ? ($ind->level_estimasi ?? '-') : '' }}</td>
          <td style="text-align:center;">{{ $komp === 2 ? ($ind->kode_kegiatan_kol14 ?? '-') : '' }}</td>
          <td>{{ $komp === 2 ? ($ind->publikasi_nama ?? '-') : '' }}</td>
          <td style="text-align:center;">{{ $ind->publikasi_kode_keg ?? '-' }}</td>
          <td style="text-align:center;font-weight:bold;">{{ $ind->akses_umum ?? 1 }}</td>
        </tr>
      @empty
        <tr><td colspan="17" style="text-align:center;padding:10px;">Belum ada data MS-Indikator.</td></tr>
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
