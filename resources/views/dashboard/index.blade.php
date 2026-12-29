@extends('layouts.app')

@section('title', 'Beranda — Portal Metadata BPS Kota Madiun')

@section('content')
@php
    // Data contoh. Variabel dengan nama yang sama dapat dikirim dari controller.
    $tahun = (int) ($tahun ?? 2026);
    $nama = $namaAdmin ?? auth()->user()?->nama ?? 'Admin BPS Kota Madiun';
    $jumlahOpd = $jumlahOpd ?? 34;
    $jumlahStatus = $jumlahStatus ?? [31, 12, 11, 4];
    $total = array_sum($jumlahStatus);
    $label = ['Disetujui', 'Perlu Perbaikan', 'Sedang Diperiksa', 'Diajukan'];
    $warna = ['#0db585', '#ff962e', '#2876f2', '#9065ed'];
    $kartu = [
        ['buildings', 'Total OPD', $jumlahOpd, 'Perangkat daerah', 2],
        ['folder-open', 'Kegiatan Statistik', $total, ($jumlahTim ?? 8).' tim pembina BPS', 3],
        ['edit', $label[1], $jumlahStatus[1], 'Menunggu revisi OPD', 1],
        ['check-circle', $label[0], $jumlahStatus[0], ($belumIndah ?? 4).' belum dientri ke INDAH', 0],
    ];
    $trenMini = $trenMini ?? [[10,14,18,24,30,34,34], [25,40,32,48,36,52,58], [18,8,16,6,15,9,12], [14,28,16,30,18,24,31]];
    $namaSeri = ['Disetujui', 'Perlu Perbaikan', 'Pengajuan Baru'];
    $triwulan = $triwulan ?? [[18,24,29,31], [10,14,9,12], [22,30,26,15]];
    $lengkap = $lengkap ?? [53, 36, 26];
    $instrumen = [['file','MS-Kegiatan',2], ['table','MS-Variabel',3], ['line-chart','MS-Indikator',1]];
    $pengajuan = $pengajuan ?? [
        ['Survei Profil Kesehatan '.$tahun, 'Dinas Kesehatan', 0, 'Metadata siap dientri ke INDAH.'],
        ['Indeks Kualitas Lingkungan Hidup', 'DLH Kota Madiun', 1, 'Lengkapi rumus penghitungan indikator.'],
        ['Statistik Layanan Perpustakaan', 'Dinas Perpustakaan dan Kearsipan', 2, 'MS-Variabel sedang diperiksa oleh BPS.'],
        ['Pendataan Usaha Mikro', 'Dinas Tenaga Kerja, Koperasi dan UKM', 3, 'Menunggu pemeriksaan Diskominfo.'],
        ['Pendataan Kunjungan Wisata', 'Dinas Kebudayaan dan Pariwisata', 0, 'Metadata telah disetujui.'],
    ];
    $agendaKalender = $agendaKalender ?? [
        ['Batas Revisi MS-Variabel', '24 Des'],
        ['Rapat Pembinaan OPD', '28 Des'],
        ['Entri Metadata ke INDAH', '30 Des'],
    ];
@endphp

<style>
  /* Latar belakang halaman: hijau pupus cerah (hampir putih tapi tetap bernuansa hijau) */
  body,
  .layout-wrapper,
  .content-wrapper,
  .layout-page {
    background:
      radial-gradient(ellipse at 18% 0%, rgba(184, 220, 150, 0.28) 0%, transparent 56%),
      radial-gradient(ellipse at 85% 92%, rgba(154, 206, 118, 0.22) 0%, transparent 52%),
      linear-gradient(170deg, #F4F9EE 0%, #EBF5E0 55%, #E1EED2 100%) !important;
  }

  .bg-footer-theme {
    background-color: transparent !important;
    color: #35582E !important;
  }

  #md-bps { --ink:#122747; --blue:#175fd5; color:var(--ink); font-size:.9rem; container-type:inline-size }

  /* Kartu: lengkungan 10px + putih bersih + bayangan gelap tegas */
  #md-bps .card,
  .content-wrapper .card {
    color: var(--ink);
    background: #FFFFFF;
    border: 1px solid #B5CE9E !important;
    border-radius: 10px !important;
    box-shadow:
      0 14px 32px rgba(15, 36, 24, 0.22),
      0 6px 14px rgba(30, 86, 49, 0.16) !important;
    padding: 20px;
    min-width: 0;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  }
  #md-bps .card:hover {
    transform: translateY(-2px);
    box-shadow:
      0 20px 42px rgba(15, 36, 24, 0.28),
      0 8px 18px rgba(30, 86, 49, 0.22) !important;
    border-color: #77B942 !important;
  }

  #md-bps h2 { color:var(--ink); font-size:1.05rem; font-weight:700; margin:0; letter-spacing:-.3px }
  #md-bps small { color:#65768e; font-size:.79rem }

  /* Hero Banner: lengkungan sedang 10px + bayangan gelap */
  #md-bps .md-hero {
    position: relative;
    overflow: hidden;
    padding: 20px 26px;
    border-radius: 10px !important;
    border: 1px solid #236B43;
    background:
      radial-gradient(ellipse at 32% 10%, rgba(217, 236, 195, 0.32) 0%, transparent 65%),
      linear-gradient(125deg, #2E8B57 0%, #48B36F 55%, #73C982 100%) !important;
    box-shadow:
      0 16px 34px rgba(15, 36, 24, 0.30),
      0 6px 16px rgba(20, 69, 43, 0.22) !important;
  }
  #md-bps .md-city {
    position:absolute; top:0; right:0; width:min(64%, 680px); height:100%;
    object-fit:cover; object-position:center; opacity:.82;
    -webkit-mask-image:linear-gradient(90deg, transparent 0%, rgba(0,0,0,0.22) 22%, rgba(0,0,0,0.75) 55%, #000 100%);
    mask-image:linear-gradient(90deg, transparent 0%, rgba(0,0,0,0.22) 22%, rgba(0,0,0,0.75) 55%, #000 100%);
  }

  /* Frame putih bersih di hero: pucuk kanan sembur halus, tanpa garis tepi kaku */
  #md-bps .md-intro {
    position: relative;
    z-index: 2;
    max-width: 62%;
    padding: 24px 86px 24px 28px;
    border-radius: 10px 0 0 10px !important;
    border: none !important;
    box-shadow: none !important;
    color: #122747;
    background: linear-gradient(
      90deg,
      rgba(255, 255, 255, 0.96) 0%,
      rgba(255, 255, 255, 0.90) 64%,
      rgba(255, 255, 255, 0.38) 84%,
      transparent 100%
    );
  }
  #md-bps .md-intro h1 {
    color:#122747;
    font-size:clamp(1.3rem,2.2cqw,1.8rem);
    font-weight:750;
    letter-spacing:-.6px;
    margin:10px 0 6px;
  }
  #md-bps .md-intro p {
    color:#2F4F3E;
    margin-bottom:16px;
    font-size:.9rem;
  }
  #md-bps .md-period {
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:5px 12px;
    border-radius:8px !important;
    background:#E3F1D2;
    border:1px solid #B7D896;
    font-size:.77rem;
    font-weight:600;
    color:#1E5631;
  }
  #md-bps .md-hero .btn-primary-bps {
    background:#2E8B57; border:1px solid #2E8B57; color:#FFFFFF;
    border-radius:8px !important; font-size:.85rem; font-weight:600; padding:8px 14px;
  }
  #md-bps .md-hero .btn-primary-bps:hover { background:#236B43; border-color:#236B43; color:#FFFFFF; }
  #md-bps .md-hero .btn-outline-bps {
    background:#FFFFFF; border:1px solid #9DC79A; color:#1E5631;
    border-radius:8px !important; font-size:.85rem; font-weight:600; padding:8px 14px;
  }
  #md-bps .md-hero .btn-outline-bps:hover { background:#E8F4DA; color:#122747; }

  #md-bps .md-box { display:inline-grid; place-items:center; width:38px; height:38px; border-radius:8px !important; flex-shrink:0; font-size:1.35rem }
  #md-bps .md-box, #md-bps .md-pill { background:color-mix(in srgb,var(--tone) 12%,white); color:color-mix(in srgb,var(--tone) 85%,#071628) }
  #md-bps .md-big { color:var(--ink); font-size:2rem; letter-spacing:-1px; line-height:1.2 }
  #md-bps .md-spark { width:48%; max-width:115px; height:45px }
  #md-bps .md-pair { display:grid; grid-template-columns:minmax(0,1.6fr) minmax(325px,1fr); gap:1rem }
  #md-bps .md-dot { display:inline-block; width:9px; height:9px; border-radius:50%; margin-right:7px; background:var(--tone) }
  #md-bps .md-link { background:none; border:0; color:var(--blue); font-size:.82rem; font-weight:600; padding:4px; white-space:nowrap }
  #md-bps .md-link:hover { text-decoration:underline }
  #md-bps .md-pill { font-weight:600; white-space:nowrap; border-radius:8px !important; padding:5px 10px; font-size:.74rem; color:color-mix(in srgb,var(--tone) 60%,#071628) }
  #md-bps .table > :not(caption) > * > * { border-color:#e4ece3; padding:12px 9px; font-size:.83rem; color:var(--ink); background:#FFFFFF }
  #md-bps .table thead th { background:#EDF6EC; font-size:.76rem; text-transform:none; color:#3D5E45 }
  #md-bps .md-track { height:8px; border-radius:6px !important; background:#E6EFE5; overflow:hidden }
  #md-bps .md-track div { height:100%; border-radius:inherit; background:var(--tone) }

  /* Widget Kalender Bulanan */
  #md-bps .md-cal-card {
    padding: 0 !important;
    overflow: hidden;
    display: flex;
    flex-direction: column;
  }
  #md-bps .md-cal-header {
    background: linear-gradient(125deg, #2E8B57 0%, #48B36F 60%, #6EC07D 100%);
    color: #FFFFFF;
    padding: 16px 20px;
  }
  #md-bps .md-cal-nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  #md-bps .md-cal-btn {
    width: 30px; height: 30px;
    border-radius: 8px !important;
    border: 1px solid rgba(255,255,255,0.35);
    background: rgba(255,255,255,0.16);
    color: #FFFFFF;
    display: grid;
    place-items: center;
    cursor: pointer;
    transition: background 0.15s;
  }
  #md-bps .md-cal-btn:hover { background: rgba(255,255,255,0.3); }
  #md-bps .md-cal-body { padding: 16px 18px 14px; background: #FFFFFF; flex: 1; }
  #md-bps .md-cal-weekdays,
  #md-bps .md-cal-days {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    text-align: center;
    gap: 4px 2px;
  }
  #md-bps .md-cal-weekdays div {
    font-size: 0.72rem;
    font-weight: 700;
    color: #4B6E57;
    padding-bottom: 6px;
  }
  #md-bps .md-cal-day {
    height: 32px;
    display: grid;
    place-items: center;
    font-size: 0.8rem;
    font-weight: 500;
    color: #334155;
    border-radius: 8px;
    cursor: default;
  }
  #md-bps .md-cal-day.is-muted { color: #CBD5E1; }
  #md-bps .md-cal-day.is-today {
    background: #122747;
    color: #FFFFFF;
    font-weight: 700;
  }
  #md-bps .md-cal-day.is-event {
    background: #E3F1D2;
    color: #1E5631;
    font-weight: 700;
  }
  #md-bps .md-cal-events {
    background: linear-gradient(125deg, #2E8B57 0%, #43A768 100%);
    color: #FFFFFF;
  }
  #md-bps .md-cal-event-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 18px;
    font-size: 0.8rem;
    border-top: 1px solid rgba(255,255,255,0.18);
  }
  #md-bps .md-cal-event-item:first-child { border-top: none; }

  #md-bps dialog { width:min(420px,92%); padding:25px; color:var(--ink); background:#FFFFFF; border:1px solid #B5CE9E; border-radius:10px !important }
  #md-bps dialog::backdrop { background:#11295066 }
  @container (min-width:900px) { #md-bps .md-tiles > .col { width:25% } }
  @container (max-width:850px) {
    #md-bps .md-pair { grid-template-columns:minmax(0,1fr) }
    #md-bps .md-intro { max-width:72%; padding:22px 64px 22px 22px }
    #md-bps .md-city { width:48% }
  }
  @container (max-width:620px) {
    #md-bps .md-hero { padding:16px 16px 136px }
    #md-bps .md-intro {
      max-width:100%;
      padding:18px 20px 28px;
      border-radius:10px !important;
      background:linear-gradient(180deg, rgba(255, 255, 255, 0.96) 0%, rgba(255, 255, 255, 0.88) 76%, transparent 100%);
    }
    #md-bps .md-city {
      width:100%; height:140px; top:auto; bottom:0;
      -webkit-mask-image:linear-gradient(180deg, transparent 0%, #000 50%);
      mask-image:linear-gradient(180deg, transparent 0%, #000 50%);
    }
    #md-bps .card { padding:14px }
    #md-bps .md-hero .btn-primary-bps, #md-bps .md-hero .btn-outline-bps { padding:7px 10px; font-size:.78rem }
    #md-bps .md-stat { font-size:.8rem }
    #md-bps .table thead { display:none }
    #md-bps .table tr:not([hidden]) { display:grid; grid-template-columns:1fr auto; align-items:center; border-top:1px solid #e4ece3; padding:8px 0 }
    #md-bps .table tbody tr td { border:0; padding:4px 0 }
    #md-bps .table td:first-child { grid-column:1/-1 }
    #md-bps .md-stat small { font-size:.72rem }
    #md-bps .md-box { width:30px; height:30px; font-size:1.1rem }
  }
</style>

<div id="md-bps">
  {{-- 1. Beranda --}}
  <section class="md-hero mb-3">
    <img class="md-city" src="{{ asset('assets/img/bps-gedung.jpg') }}" alt="Gedung BPS Kota Madiun" aria-hidden="true">
    <div class="md-intro">
      <span class="md-period"><i class="bx bx-calendar"></i> Periode Pelaporan {{ $tahun }}</span>
      <h1>Selamat datang, {{ $nama }}!</h1>
      <p>Pantau dan kelola metadata statistik sektoral dari {{ $jumlahOpd }} OPD Kota Madiun.</p>
      <div class="d-flex flex-wrap gap-2">
        @if(!empty($urlTambah))
          <a class="btn btn-primary-bps" href="{{ $urlTambah }}"><i class="bx bx-plus me-1"></i>Tambah Kegiatan</a>
        @else
          <button class="btn btn-primary-bps" type="button" data-md-info="Formulir kegiatan belum terhubung ke portal.">
            <i class="bx bx-plus me-1"></i>Tambah Kegiatan
          </button>
        @endif
        <a class="btn btn-outline-bps" id="md-export" href="{{ $urlMonev ?? '#md-bps' }}"><i class="bx bx-download me-1"></i>Ekspor Monev</a>
      </div>
    </div>
  </section>

  {{-- 2. Kartu Ringkasan --}}
  <div class="row md-tiles row-cols-2 g-3 mb-3">
    @foreach($kartu as $i => [$ikon, $judul, $angka, $info, $c])
      <div class="col">
        <section class="card md-stat h-100" style="--tone:{{ $warna[$c] }}">
          <div class="d-flex align-items-center gap-2 fw-semibold">
            <i class="md-box bx bx-{{ $ikon }}"></i>{{ $judul }}
          </div>
          <div class="d-flex align-items-center justify-content-between mt-2">
            <strong class="md-big">{{ $angka }}</strong><div class="md-spark" aria-hidden="true"></div>
          </div>
          <small>{{ $info }}</small>
        </section>
      </div>
    @endforeach
  </div>

  {{-- 3. Grafik triwulan dan status --}}
  <div class="md-pair mb-3">
    <section class="card">
      <div class="d-flex justify-content-between align-items-center gap-2">
        <h2>Rekapitulasi Metadata per Triwulan</h2>
        <select id="md-type" class="form-select form-select-sm w-auto" aria-label="Jenis grafik">
          <option value="bar">Batang</option><option value="line">Garis</option>
        </select>
      </div>
      <div class="d-flex flex-wrap gap-3 mt-3">
        @foreach($namaSeri as $i => $judul)
          <small><i class="md-dot" style="--tone:{{ $warna[$i] }}"></i>{{ $judul }}</small>
        @endforeach
      </div>
      <div id="md-trend"></div>
    </section>
    <section class="card">
      <h2>Status Metadata</h2>
      <div id="md-donut" class="my-auto"></div>
      <div class="d-grid gap-2">
        @foreach($label as $i => $judul)
          <div class="d-flex align-items-center">
            <i class="md-dot" style="--tone:{{ $warna[$i] }}"></i>{{ $judul }}
            <b class="ms-auto">{{ $jumlahStatus[$i] }}</b>
          </div>
        @endforeach
      </div>
    </section>
  </div>

  {{-- 4. Pengajuan Terbaru (Kiri) + Widget Kalender Bulanan (Kanan) --}}
  <div class="md-pair mb-3">
    <div class="d-grid gap-3">
      <section class="card">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h2>Pengajuan Terbaru</h2>
          @if(count($pengajuan) > 3)
            <button type="button" id="md-all" class="md-link" aria-expanded="false">Lihat Semua</button>
          @endif
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Kegiatan Statistik</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
              @forelse($pengajuan as [$judul, $opd, $s, $catatan])
                <tr @if($loop->index >= 3) hidden class="md-more" @endif>
                  <td><strong class="d-block">{{ $judul }}</strong><small>{{ $opd }}</small></td>
                  <td><span class="md-pill" style="--tone:{{ $warna[$s] }}">{{ $label[$s] }}</span></td>
                  <td class="text-end">
                    <button type="button" class="md-link" data-md-info="{{ $catatan }}" data-judul="{{ $judul }}">
                      {{ $s === 1 ? 'Catatan' : 'Detail' }} <i class="bx bx-chevron-right"></i>
                    </button>
                  </td>
                </tr>
              @empty
                <tr><td colspan="3" class="text-center">Belum ada pengajuan.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </section>

      <section class="card">
        <h2>Kelengkapan Instrumen</h2>
        @foreach($instrumen as $i => [$ikon, $judul, $c])
          @php($persen = $total ? round($lengkap[$i] / $total * 100) : 0)
          <div class="mt-4" style="--tone:{{ $warna[$c] }}">
            <div class="d-flex align-items-center gap-2 mb-2">
              <i class="md-box bx bx-{{ $ikon }}"></i><strong>{{ $judul }}</strong>
              <small class="ms-auto">{{ $lengkap[$i] }}/{{ $total }}</small><b>{{ $persen }}%</b>
            </div>
            <div class="md-track"><div style="width:{{ $persen }}%"></div></div>
          </div>
        @endforeach
      </section>
    </div>

    {{-- Widget Kalender Bulanan --}}
    <section class="card md-cal-card h-100">
      <div class="md-cal-header">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span class="fw-bold" style="font-size:0.95rem;"><i class="bx bx-calendar me-1"></i>Kalender Metadata</span>
          <span id="md-cal-time" class="badge" style="background:rgba(255,255,255,0.22);font-size:0.74rem;border-radius:6px;">--:--:-- WIB</span>
        </div>
        <div class="md-cal-nav">
          <button type="button" class="md-cal-btn" id="md-cal-prev" aria-label="Bulan sebelumnya"><i class="bx bx-chevron-left"></i></button>
          <div class="fw-bold text-uppercase" id="md-cal-month" style="font-size:0.92rem;letter-spacing:0.5px;">Desember 2026</div>
          <button type="button" class="md-cal-btn" id="md-cal-next" aria-label="Bulan berikutnya"><i class="bx bx-chevron-right"></i></button>
        </div>
      </div>

      <div class="md-cal-body">
        <div class="md-cal-weekdays">
          <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
        </div>
        <div class="md-cal-days" id="md-cal-days"></div>
      </div>

      <div class="md-cal-events">
        @foreach($agendaKalender as [$namaAgenda, $tglAgenda])
          <div class="md-cal-event-item">
            <span>{{ $namaAgenda }}</span>
            <strong style="opacity:0.95;">{{ $tglAgenda }}</strong>
          </div>
        @endforeach
      </div>
    </section>
  </div>

  <dialog id="md-note" aria-labelledby="md-title">
    <form method="dialog"><button class="btn-close float-end" aria-label="Tutup"></button></form>
    <h2 id="md-title" class="me-4"></h2><p class="mt-3 mb-0"></p>
  </dialog>
</div>
@endsection

@push('scripts')
<script>
(() => {
  // 1. Jam Real-Time WIB di Header Kalender
  const timeEl = document.querySelector('#md-cal-time');
  if (timeEl) {
    const tick = () => {
      const now = new Date();
      timeEl.textContent = now.toLocaleTimeString('id-ID', {
        hour: '2-digit', minute: '2-digit', second: '2-digit'
      }).replace(/\./g, ':') + ' WIB';
    };
    tick();
    setInterval(tick, 1000);
  }

  // 2. Kalender Bulanan Interaktif
  const monthLabel = document.querySelector('#md-cal-month');
  const daysGrid = document.querySelector('#md-cal-days');
  const today = new Date();
  let viewYear = today.getFullYear();
  let viewMonth = today.getMonth();
  const bulanNama = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
  const eventDays = [24, 28, 30];

  function renderCal() {
    if (!monthLabel || !daysGrid) return;
    monthLabel.textContent = `${bulanNama[viewMonth]} ${viewYear}`;
    daysGrid.innerHTML = '';

    const firstDay = new Date(viewYear, viewMonth, 1).getDay();
    const totalDays = new Date(viewYear, viewMonth + 1, 0).getDate();
    const prevTotal = new Date(viewYear, viewMonth, 0).getDate();

    for (let i = firstDay - 1; i >= 0; i--) {
      const d = document.createElement('div');
      d.className = 'md-cal-day is-muted';
      d.textContent = prevTotal - i;
      daysGrid.appendChild(d);
    }
    for (let day = 1; day <= totalDays; day++) {
      const d = document.createElement('div');
      const isToday = day === today.getDate() && viewMonth === today.getMonth() && viewYear === today.getFullYear();
      d.className = 'md-cal-day' + (isToday ? ' is-today' : (viewMonth === 11 && eventDays.includes(day) ? ' is-event' : ''));
      d.textContent = day;
      daysGrid.appendChild(d);
    }
  }
  renderCal();
  document.querySelector('#md-cal-prev')?.addEventListener('click', () => {
    viewMonth--; if (viewMonth < 0) { viewMonth = 11; viewYear--; } renderCal();
  });
  document.querySelector('#md-cal-next')?.addEventListener('click', () => {
    viewMonth++; if (viewMonth > 11) { viewMonth = 0; viewYear++; } renderCal();
  });

  // 3. Fungsi Dashboard Lainnya
  const find = s => document.querySelector('#md-bps ' + s);
  const labels = @json($label), counts = @json($jumlahStatus), colors = @json($warna);
  const mini = @json($trenMini), series = @json($triwulan);
  find('#md-all')?.addEventListener('click', function () {
    const show = this.getAttribute('aria-expanded') !== 'true';
    document.querySelectorAll('#md-bps .md-more').forEach(row => row.hidden = !show);
    this.setAttribute('aria-expanded', show);
    this.textContent = show ? 'Tampilkan Ringkas' : 'Lihat Semua';
  });
  document.querySelectorAll('#md-bps [data-md-info]').forEach(btn => btn.onclick = () => {
    find('#md-title').textContent = btn.dataset.judul || 'Tambah Kegiatan';
    find('#md-note p').textContent = btn.dataset.mdInfo;
    find('#md-note').showModal();
  });
  @empty($urlMonev)
    const csv = ['Status;Jumlah', ...labels.map((x,i) => x + ';' + counts[i]), 'Total;{{ $total }}'];
    find('#md-export').href = 'data:text/csv;charset=utf-8,' + encodeURIComponent('\uFEFF' + csv.join('\r\n'));
    find('#md-export').download = 'Rekap-status-{{ $tahun }}.csv';
  @endempty

  function draw() {
    const common = { fontFamily:'inherit', toolbar:{show:false}, animations:{enabled:false} };
    const chart = (el, options) => {
      const instance = new ApexCharts(el, { legend:{show:false}, dataLabels:{enabled:false}, ...options });
      instance.render();
      return instance;
    };
    document.querySelectorAll('#md-bps .md-spark').forEach((el,i) => chart(el, {
      chart:{...common, type:'area', height:45, sparkline:{enabled:true}}, series:[{data:mini[i]}],
      colors:[getComputedStyle(el).getPropertyValue('--tone').trim()], stroke:{curve:'smooth',width:2.5},
      fill:{type:'gradient',gradient:{opacityFrom:.42,opacityTo:.03}}, tooltip:{enabled:false}
    }));
    const names = @json($namaSeri);
    const trend = chart(find('#md-trend'), {
      chart:{...common, type:'bar', height:255}, colors:colors.slice(0,3),
      series:names.map((name,i) => ({name, data:series[i]})),
      plotOptions:{bar:{columnWidth:'53%', borderRadius:4, borderRadiusApplication:'end'}},
      stroke:{width:3,colors:['transparent']}, fill:{opacity:1},
      xaxis:{categories:['Q1','Q2','Q3','Q4'], axisTicks:{show:false}},
      yaxis:{min:0, forceNiceScale:true}, grid:{borderColor:'#dce8da',strokeDashArray:4}
    });
    find('#md-type').onchange = e => trend.updateOptions({
      chart:{type:e.target.value}, stroke:{curve:'smooth',colors:e.target.value === 'bar' ? ['transparent'] : colors.slice(0,3)}
    });
    if (counts.some(Boolean)) chart(find('#md-donut'), {
      chart:{...common,type:'donut',height:178}, labels, colors, series:counts, stroke:{width:3},
      plotOptions:{pie:{donut:{size:'73%',labels:{show:true, value:{fontSize:'24px',fontWeight:700,color:'#122747'},
        total:{show:true,label:'Kegiatan',color:'#65768e',formatter:() => counts.reduce((a,b) => a+b,0)}
      }}}}
    });
    else find('#md-donut').textContent = 'Belum ada kegiatan.';
  }
  if (window.ApexCharts) return draw();
  const lib = document.createElement('script');
  lib.src = 'https://cdn.jsdelivr.net/npm/apexcharts@3.54.1/dist/apexcharts.min.js';
  lib.onload = draw;
  lib.onerror = () => find('#md-trend').textContent = 'Grafik tidak dapat dimuat. Periksa koneksi internet.';
  document.head.appendChild(lib);
})();
</script>
@endpush
