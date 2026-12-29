@php
  $meta = is_array($kegiatanMeta ?? null) ? $kegiatanMeta : [];
  $tahun = $meta['tahun_kegiatan'] ?? ($pengajuan->tahun ?? date('Y'));
  $judul = $kegiatan->judul_kegiatan ?? ($meta['judul_kegiatan'] ?? '-');
  $kodePetugas = $kegiatan->kode_kegiatan_petugas ?? '';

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
    1 => 'Pencacahan Lengkap', 2 => 'Survei',
    3 => 'Kompilasi Produk Administrasi', 4 => 'Cara lain sesuai dengan perkembangan TI',
  ];
  $jenisList = [1 => 'Statistik Dasar', 2 => 'Statistik Sektoral', 3 => 'Statistik Khusus'];
  $frekList = [
    1 => 'Harian', 2 => 'Mingguan', 3 => 'Bulanan', 4 => 'Triwulanan',
    5 => 'Empat Bulanan', 6 => 'Semesteran', 7 => 'Tahunan', 8 => '> Dua Tahunan',
  ];
  $jadwalGrup = [
    'A. Perencanaan' => ['perencanaan' => '1. Perencanaan Kegiatan', 'desain' => '2. Desain'],
    'B. Pengumpulan' => ['pengumpulan' => '3. Pengumpulan Data'],
    'C. Pemeriksaan' => ['pengolahan' => '4. Pengolahan Data', 'analisis' => '5. Analisis'],
    'D. Penyebarluasan' => ['diseminasi' => '6. Diseminasi Hasil', 'evaluasi' => '7. Evaluasi'],
  ];

  $caraVal = (int) ($meta['cara_pengumpulan_data'] ?? 0);
  $sektorVal = (int) ($meta['sektor_kegiatan'] ?? 0);
  $jenisVal = (int) ($meta['jenis_kegiatan'] ?? 0);
  $rekVal = (int) ($meta['rekomendasi_bps'] ?? 0);
  $berulangVal = (int) ($meta['kegiatan_berulang'] ?? 0);
  $frekVal = (int) ($meta['frekuensi_penyelenggaraan'] ?? 0);
  $tipeVal = (int) ($meta['tipe_pengumpulan_data'] ?? 0);
  $cakupanVal = (int) ($meta['cakupan_wilayah'] ?? 0);

  $jadwal = is_array($meta['jadwal_tahapan'] ?? null) ? $meta['jadwal_tahapan'] : [];
  $varRingkas = is_array($meta['variabel_ringkas'] ?? null) ? $meta['variabel_ringkas'] : [];
  $wilayahList = is_array($meta['wilayah_kegiatan'] ?? null) ? $meta['wilayah_kegiatan'] : [];
  $rilis = is_array($meta['rilis_produk'] ?? null) ? $meta['rilis_produk'] : [];

  $logoBps = collect([
    public_path('assets/img/bps-logo.jpg'),
    public_path('assets/img/logo-bps.png'),
  ])->first(fn ($p) => is_file($p));

  $bulanIndo = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
  ];

  $tglParts = function (?string $tgl): array {
      if (!$tgl) return ['', '', ''];
      try {
          $dt = \Carbon\Carbon::parse($tgl);
          return [sprintf('%02d', $dt->day), sprintf('%02d', $dt->month), (string) $dt->year];
      } catch (\Throwable $e) {
          return [$tgl, '', ''];
      }
  };

  $tglTtdFmt = '................';
  if (!empty($meta['penandatangan_tanggal'])) {
      try {
          $dt = \Carbon\Carbon::parse($meta['penandatangan_tanggal']);
          $tglTtdFmt = sprintf('%02d %s %d', $dt->day, $bulanIndo[$dt->month] ?? '', $dt->year);
      } catch (\Throwable $e) {
          $tglTtdFmt = (string) $meta['penandatangan_tanggal'];
      }
  }

  $bitLabels = function (int $mask, array $map, ?string $lainnya = null): string {
      $out = [];
      foreach ($map as $bit => $lbl) {
          if (($mask & $bit) === $bit) {
              $out[] = $lbl . ' (' . $bit . ')';
          }
      }
      if ($lainnya) {
          $out[] = 'Lainnya: ' . $lainnya;
      }
      return $out ? implode('; ', $out) : '-';
  };

  $metodeTxt = $bitLabels(
      (int) ($meta['metode_pengumpulan'] ?? 0),
      [1 => 'Wawancara', 2 => 'Swacacah', 4 => 'Observasi', 8 => 'Data sekunder', 16 => 'Lainnya'],
      $meta['metode_pengumpulan_lainnya'] ?? null
  );
  $saranaTxt = $bitLabels(
      (int) ($meta['sarana_pengumpulan'] ?? 0),
      [1 => 'PAPI', 2 => 'CAPI', 4 => 'CATI', 8 => 'CAWI', 16 => 'Mail', 32 => 'Lainnya'],
      $meta['sarana_pengumpulan_lainnya'] ?? null
  );
  $unitKumpTxt = $bitLabels(
      (int) ($meta['unit_pengumpulan'] ?? 0),
      [1 => 'Individu', 2 => 'Rumah tangga', 4 => 'Usaha/perusahaan', 8 => 'Lainnya'],
      $meta['unit_pengumpulan_lainnya'] ?? null
  );
  $kualitasTxt = $bitLabels(
      (int) ($meta['metode_pemeriksaan'] ?? 0),
      [1 => 'Revisit', 2 => 'Supervisi', 4 => 'Task Force', 8 => 'Lainnya'],
      $meta['metode_pemeriksaan_lainnya'] ?? null
  );
  $unitAnlTxt = $bitLabels(
      (int) ($meta['unit_analisis'] ?? 0),
      [1 => 'Individu', 2 => 'Rumah tangga', 4 => 'Usaha/perusahaan', 8 => 'Lainnya'],
      $meta['unit_analisis_lainnya'] ?? null
  );
  $tingkatTxt = $bitLabels(
      (int) ($meta['tingkat_penyajian'] ?? 0),
      [1 => 'Nasional', 2 => 'Provinsi', 4 => 'Kabupaten/Kota', 8 => 'Kecamatan', 16 => 'Lainnya'],
      $meta['tingkat_penyajian_lainnya'] ?? null
  );
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>MS-Keg — {{ $judul }}</title>
  <style>
    @page { size: A4 portrait; margin: 11mm 11mm 16mm 11mm; }
    body { font-family: "DejaVu Sans", Arial, sans-serif; font-size: 8px; color: #111111; margin: 0; }
    table { width: 100%; border-collapse: collapse; }
    .kop-tbl { border: 1.2px solid #222222; margin-bottom: 6px; }
    .kop-tbl td { border: 1px solid #222222; padding: 5px 7px; vertical-align: middle; }
    .form-tbl th, .form-tbl td { border: 0.8px solid #333333; padding: 3.5px 5px; vertical-align: top; }
    .form-tbl th { background: #F2F2F2; text-align: left; font-weight: bold; }
    .sec-hdr { background: #E5E5E5; font-weight: bold; font-size: 8.4px; padding: 3.5px 6px; border: 0.8px solid #333333; border-bottom: none; margin-top: 7px; text-transform: uppercase; }
    .code-box { text-align: center; font-weight: bold; width: 58px; background: #FAFAFA; }
    .opt-tbl td { border: none !important; padding: 0.8px 2px !important; font-size: 7.4px; }
    .sel { font-weight: bold; background: #DCEFD9; }
    .ttd-box { width: 260px; margin-left: auto; margin-top: 14px; font-size: 8px; line-height: 1.4; }
    .ttd-space { height: 54px; }
    .bsre-footer { position: fixed; bottom: 0; left: 0; right: 0; border-top: 0.8px solid #777777; padding-top: 3px; font-size: 6.8px; color: #444444; }
  </style>
</head>
<body>
  <div class="bsre-footer">
    Dokumen ini telah ditandatangani secara elektronik menggunakan sertifikat elektronik yang diterbitkan oleh Balai Besar Sertifikasi Elektronik (BSrE), Badan Siber dan Sandi Negara (BSSN).
  </div>

  <table class="kop-tbl">
    <tr>
      <td style="width:70px;text-align:center;">
        @if($logoBps)<img src="{{ $logoBps }}" alt="BPS" style="height:36px;width:auto;">@else<strong>BPS</strong>@endif
        <div style="font-size:6.2px;font-weight:bold;margin-top:2px;">Badan Pusat Statistik</div>
      </td>
      <td style="text-align:center;">
        <div style="font-size:12px;font-weight:bold;letter-spacing:0.6px;">METADATA STATISTIK KEGIATAN</div>
        <div style="font-size:7.4px;color:#333;">Formulir Baku Penyelenggaraan Kegiatan Statistik</div>
      </td>
      <td style="width:94px;text-align:center;font-size:8px;">
        <div style="border:1px solid #222;font-weight:bold;padding:2px 4px;margin-bottom:3px;">MS-Keg</div>
        <div>Tahun: <strong>{{ $tahun }}</strong></div>
      </td>
    </tr>
  </table>

  <table class="form-tbl">
    <tr>
      <th style="width:27%;">Judul Kegiatan</th>
      <td><strong>{{ $judul }}</strong></td>
      <th style="width:17%;">Kode Kegiatan<br><span style="font-weight:normal;font-size:6.6px;">(diisi petugas)</span></th>
      <td class="code-box">{{ $kodePetugas }}</td>
    </tr>
    <tr>
      <th>Cara Pengumpulan Data</th>
      <td>
        <table class="opt-tbl">
          @foreach($caraList as $k => $lbl)
            <tr class="{{ $caraVal === $k ? 'sel' : '' }}"><td>{{ $lbl }}</td><td style="text-align:right;width:26px;">- {{ $k }}</td></tr>
          @endforeach
        </table>
      </td>
      <th colspan="2" style="text-align:center;">Kode</th>
    </tr>
    <tr>
      <td colspan="2" style="text-align:right;font-weight:bold;">Cara Pengumpulan Data</td>
      <td colspan="2" class="code-box">{{ $caraVal ? ($caraList[$caraVal] ?? '') . ' (' . $caraVal . ')' : '-' }}</td>
    </tr>
    <tr>
      <th>Sektor Kegiatan (1–22)</th>
      <td>
        <table class="opt-tbl">
          @foreach($sektorList as $k => $lbl)
            <tr class="{{ $sektorVal === $k ? 'sel' : '' }}"><td>{{ $lbl }}</td><td style="text-align:right;width:26px;">- {{ $k }}</td></tr>
          @endforeach
        </table>
      </td>
      <th colspan="2" style="text-align:center;">Sektor</th>
    </tr>
    <tr>
      <td colspan="2" style="text-align:right;font-weight:bold;">Sektor Kegiatan</td>
      <td colspan="2" class="code-box">{{ $sektorVal ? ($sektorList[$sektorVal] ?? '') . ' (' . $sektorVal . ')' : '-' }}</td>
    </tr>
    <tr>
      <th>Jenis Kegiatan Statistik</th>
      <td>
        @foreach($jenisList as $k => $lbl)
          <div class="{{ $jenisVal === $k ? 'sel' : '' }}">{{ $lbl }} <span style="float:right;">- {{ $k }}</span></div>
        @endforeach
      </td>
      <td colspan="2" class="code-box">{{ $jenisVal ? ($jenisList[$jenisVal] ?? '') . ' (' . $jenisVal . ')' : '-' }}</td>
    </tr>
    <tr>
      <th>Rekomendasi BPS</th>
      <td>
        <span class="{{ $rekVal === 1 ? 'sel' : '' }}">Ya - 1</span> &nbsp;&nbsp;
        <span class="{{ $rekVal === 2 ? 'sel' : '' }}">Tidak - 2</span><br>
        <span style="font-size:7.2px;">Identitas Rekomendasi: <strong>{{ $meta['identitas_rekomendasi'] ?? '-' }}</strong></span>
      </td>
      <td colspan="2" class="code-box">{{ $rekVal === 1 ? 'Ya (1)' : ($rekVal === 2 ? 'Tidak (2)' : '-') }}</td>
    </tr>
  </table>

  <div class="sec-hdr">I. Penyelenggara</div>
  <table class="form-tbl">
    <tr><th style="width:27%;">1.1 Instansi Penyelenggara</th><td>{{ $meta['instansi_penyelenggara'] ?? '-' }}</td></tr>
    <tr><th>1.2 Alamat Lengkap</th><td>{!! nl2br(e($meta['alamat_penyelenggara'] ?? '-')) !!}</td></tr>
    <tr><th>Telepon / Faksimile / Email</th><td>Telp: {{ $meta['telepon_penyelenggara'] ?? '-' }} | Fax: {{ $meta['faksimile_penyelenggara'] ?? '-' }} | Email: {{ $meta['email_penyelenggara'] ?? '-' }}</td></tr>
  </table>

  <div class="sec-hdr">II. Penanggung Jawab</div>
  <table class="form-tbl">
    <tr><th style="width:27%;">2.1 Unit Eselon</th><td>Eselon 1: {{ $meta['eselon1'] ?? '-' }}<br>Eselon 2: {{ $meta['eselon2'] ?? '-' }}</td></tr>
    <tr><th>2.2 Penanggung Jawab Teknis</th><td>{{ $meta['pj_jabatan'] ?? '-' }} — {{ $meta['pj_alamat'] ?? '-' }}<br>Telp: {{ $meta['pj_telepon'] ?? '-' }} | Fax: {{ $meta['pj_faksimile'] ?? '-' }} | Email: {{ $meta['pj_email'] ?? '-' }}</td></tr>
  </table>

  <div class="sec-hdr">III. Perencanaan dan Persiapan</div>
  <table class="form-tbl">
    <tr><th style="width:25%;">3.1 Latar Belakang Kegiatan</th><td>{!! nl2br(e($kegiatan->latar_belakang ?? ($meta['latar_belakang'] ?? '-'))) !!}</td></tr>
    <tr><th>3.2 Tujuan Kegiatan</th><td>{!! nl2br(e($kegiatan->tujuan_kegiatan ?? ($meta['tujuan_kegiatan'] ?? '-'))) !!}</td></tr>
  </table>

  <table class="form-tbl" style="margin-top:5px;">
    <thead>
      <tr>
        <th rowspan="2">3.3 Rencana Jadwal Kegiatan</th>
        <th colspan="3" style="text-align:center;">Awal (tgl/bln/thn)</th>
        <th rowspan="2" style="text-align:center;width:32px;">s.d.</th>
        <th colspan="3" style="text-align:center;">Akhir (tgl/bln/thn)</th>
      </tr>
      <tr>
        <th style="text-align:center;">Tgl</th><th style="text-align:center;">Bln</th><th style="text-align:center;">Thn</th>
        <th style="text-align:center;">Tgl</th><th style="text-align:center;">Bln</th><th style="text-align:center;">Thn</th>
      </tr>
    </thead>
    <tbody>
      @foreach($jadwalGrup as $grup => $items)
        <tr><td colspan="8" style="background:#EAEAEA;font-weight:bold;">{{ $grup }}</td></tr>
        @foreach($items as $key => $lbl)
          @php [$aT,$aB,$aY] = $tglParts($jadwal[$key]['awal'] ?? null); [$kT,$kB,$kY] =$tglParts($jadwal[$key]['akhir'] ?? null); @endphp
          <tr>
            <td>{{ $lbl }}</td>
            <td style="text-align:center;">{{ $aT }}</td><td style="text-align:center;">{{ $aB }}</td><td style="text-align:center;">{{ $aY }}</td>
            <td style="text-align:center;">s.d.</td>
            <td style="text-align:center;">{{ $kT }}</td><td style="text-align:center;">{{ $kB }}</td><td style="text-align:center;">{{ $kY }}</td>
          </tr>
        @endforeach
      @endforeach
    </tbody>
  </table>

  <table class="form-tbl" style="margin-top:5px;">
    <thead>
      <tr>
        <th style="width:5%;text-align:center;">No.</th>
        <th style="width:22%;">3.4 Nama Variabel (Karakteristik)</th>
        <th style="width:24%;">Konsep</th>
        <th style="width:33%;">Definisi</th>
        <th style="width:16%;">Referensi Waktu</th>
      </tr>
    </thead>
    <tbody>
      @forelse($varRingkas as $i =>$vr)
        <tr>
          <td style="text-align:center;">{{ $i + 1 }}</td>
          <td>{{ $vr['nama'] ?? '-' }}</td>
          <td>{!! nl2br(e($vr['konsep'] ?? '-')) !!}</td>
          <td>{!! nl2br(e($vr['definisi'] ?? '-')) !!}</td>
          <td>{{ $vr['referensi_waktu'] ?? '-' }}</td>
        </tr>
      @empty
        <tr><td colspan="5" style="text-align:center;color:#666;">Belum ada data.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div class="sec-hdr">IV. Desain Kegiatan</div>
  <table class="form-tbl">
    <tr><th style="width:27%;">4.1 Kegiatan dilakukan</th><td>{{ $berulangVal === 1 ? 'Hanya sekali (1)' : ($berulangVal === 2 ? 'Berulang (2)' : '-') }}</td><td class="code-box">{{ $berulangVal ?: '-' }}</td></tr>
    <tr><th>4.2 Frekuensi</th><td>{{ $frekVal ? ($frekList[$frekVal] ?? '') . ' (' .$frekVal . ')' : '-' }}</td><td class="code-box">{{ $frekVal ?: '-' }}</td></tr>
    <tr><th>4.3 Tipe Pengumpulan</th><td>{{ [1=>'Longitudinal Panel',2=>'Cross Sectional',3=>'Longitudinal Cross Sectional'][$tipeVal] ?? '-' }}</td><td class="code-box">{{ $tipeVal ?: '-' }}</td></tr>
    <tr><th>4.4 Cakupan Wilayah</th><td>{{ $cakupanVal === 1 ? 'Seluruh Wilayah Indonesia (1)' : ($cakupanVal === 2 ? 'Sebagian Wilayah Indonesia (2)' : '-') }}</td><td class="code-box">{{ $cakupanVal ?: '-' }}</td></tr>
    <tr>
      <th>4.5 Wilayah Kegiatan</th>
      <td colspan="2">
        @forelse($wilayahList as $i =>$w)
          {{ $i + 1 }}. {{$w['provinsi'] ?? '-' }} — {{ $w['kab_kota'] ?? '-' }}{{ !$loop->last ? '; ' : '' }}
        @empty - @endforelse
      </td>
    </tr>
    <tr><th>4.6 Metode Pengumpulan</th><td>{{ $metodeTxt }}</td><td class="code-box">{{ (int) ($meta['metode_pengumpulan'] ?? 0) }}</td></tr>
    <tr><th>4.7 Sarana Pengumpulan</th><td>{{ $saranaTxt }}</td><td class="code-box">{{ (int) ($meta['sarana_pengumpulan'] ?? 0) }}</td></tr>
    <tr><th>4.8 Unit Pengumpulan</th><td>{{ $unitKumpTxt }}</td><td class="code-box">{{ (int) ($meta['unit_pengumpulan'] ?? 0) }}</td></tr>
  </table>

  <div class="sec-hdr">V–VIII. Desain Sampel, Pengumpulan, Pengolahan &amp; Diseminasi</div>
  <table class="form-tbl">
    <tr><th style="width:27%;">V. Desain Sampel</th><td>Rancangan: {{ [1=>'Single Stage/Phase',2=>'Multi Stage/Phase'][$meta['jenis_rancangan_sampel'] ?? 0] ?? '-' }} | Metode: {{ $meta['metode_pemilihan_sampel'] ?? '-' }} | Kerangka: {{ [1=>'List Frame',2=>'Area Frame'][$meta['kerangka_sampel'] ?? 0] ?? '-' }} | Fraksi: {{ $meta['fraksi_sampel'] ?? '-' }} | Error: {{$meta['sampling_error'] ?? '-' }}</td></tr>
    <tr><th>VI. Pengumpulan Data</th><td>Pilot: {{ [1=>'Ya',2=>'Tidak'][$meta['pilot_survey'] ?? 0] ?? '-' }} | Kualitas: {{$kualitasTxt }} | Nonrespon: {{ [1=>'Ya',2=>'Tidak'][$meta['penyesuaian_nonrespon'] ?? 0] ?? '-' }} | Petugas: {{$meta['jumlah_supervisor'] ?? 0 }} SPV, {{ $meta['jumlah_enumerator'] ?? 0 }} Enum | Pelatihan: {{ [1=>'Ya',2=>'Tidak'][$meta['pelatihan_petugas'] ?? 0] ?? '-' }}</td></tr>
    <tr><th>VII. Pengolahan &amp; Analisis</th><td>Edit: {{ [1=>'Ya',2=>'Tidak'][$meta['editing'] ?? 0] ?? '-' }} | Coding: {{ [1=>'Ya',2=>'Tidak'][$meta['coding'] ?? 0] ?? '-' }} | Entry: {{ [1=>'Ya',2=>'Tidak'][$meta['data_entry'] ?? 0] ?? '-' }} | Validasi: {{ [1=>'Ya',2=>'Tidak'][$meta['validasi_pengolahan'] ?? 0] ?? '-' }} | Analisis: {{ [1=>'Deskriptif',2=>'Inferensia',3=>'Deskriptif & Inferensia'][$meta['metode_analisis'] ?? 0] ?? '-' }} | Unit: {{ $unitAnlTxt }} | Tingkat: {{$tingkatTxt }}</td></tr>
    <tr>
      <th>VIII. Diseminasi Hasil</th>
      <td>
        Produk (Cetak/Digital/Mikro): {{ [1=>'Ya',2=>'Tidak'][$meta['produk_hardcopy'] ?? 0] ?? '-' }} / {{ [1=>'Ya',2=>'Tidak'][$meta['produk_softcopy'] ?? 0] ?? '-' }} / {{ [1=>'Ya',2=>'Tidak'][$meta['produk_data_mikro'] ?? 0] ?? '-' }}<br>
        @foreach(['tercetak' => 'Tercetak', 'digital' => 'Digital', 'data_mikro' => 'Data Mikro'] as $rk =>$rl)
          @php [$rT,$rB,$rY] =$tglParts($rilis[$rk]['tanggal'] ?? null); @endphp
          <strong>{{ $rl }}:</strong> {{ $rilis[$rk]['judul'] ?? '-' }} ({{ $rT ?: '__' }}/{{ $rB ?: '__' }}/{{ $rY ?: '____' }}){{ !$loop->last ? ' | ' : '' }}
        @endforeach
      </td>
    </tr>
  </table>

  <div class="ttd-box">
    <div>{{ $meta['penandatangan_tempat'] ?? 'Madiun' }}, {{$tglTtdFmt }}</div>
    <div>Mengetahui,</div>
    <div style="font-weight:bold;">{{ $meta['penandatangan_jabatan'] ?? 'Kepala Perangkat Daerah' }}</div>
    <div class="ttd-space"></div>
    <div style="font-weight:bold;text-decoration:underline;">{{ $meta['penandatangan_nama'] ?? '__________________________' }}</div>
    @if(!empty($meta['penandatangan_pangkat']))<div>{{$meta['penandatangan_pangkat'] }}</div>@endif
    <div>NIP. {{ $meta['penandatangan_nip'] ?? '______________________' }}</div>
  </div>
</body>
</html>
