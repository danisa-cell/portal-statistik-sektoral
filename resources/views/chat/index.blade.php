@extends('layouts.app')

@section('content')
@php
  $contacts = $contacts ?? collect();
  $messages = $messages ?? collect();
  $activeContact = $activeContact ?? (object) [
      'nama' => 'Helpdesk BPS Kota Madiun',
      'instansi' => 'BPS Kota Madiun',
      'role' => 'Admin BPS / Pembina',
      'wa' => '628110000000',
  ];

  $viewMode = request('view', 'table');
  $bpsWa = '628110000000';
  $bpsWaUrl = 'https://wa.me/' . $bpsWa . '?text=' . rawurlencode('Halo Admin BPS Kota Madiun, izin koordinasi Portal Metadata.');

  $waNumber = preg_replace('/\D+/', '', (string) ($activeContact->wa ?? $bpsWa)) ?: $bpsWa;
  $waDefaultText = 'Halo ' . ($activeContact->nama ?? 'BPS Kota Madiun') . ', koordinasi Portal Metadata BPS Kota Madiun.';
  $waUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waDefaultText);

  $partsActive = preg_split('/\s+/', trim((string) ($activeContact->nama ?? 'BPS'))) ?: ['B'];
  $inisialActive = strtoupper(
      substr((string) ($partsActive[0] ?? 'B'), 0, 1) . substr((string) ($partsActive[1] ?? ($partsActive[0] ?? 'P')), 0, 1)
  );

  $avatarPalette = [
      ['#D9FDD3', '#15803D'],
      ['#D1FAE5', '#047857'],
      ['#E0F2FE', '#0369A1'],
      ['#FEF3C7', '#B45309'],
      ['#F3E8FF', '#6D28D9'],
  ];

  $hasRoomPartial = \Illuminate\Support\Facades\View::exists('chat.partials.room-body');
@endphp

<style>
  .lc-hero-card {
    background: #FFFFFF;
    border: 1px solid #CBE4D3;
    border-left: 4px solid #23864B;
    border-radius: 12px;
    padding: 18px 22px;
    box-shadow: 0 4px 14px rgba(19, 56, 36, 0.05);
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
  }
  .lc-stat-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-top: 3px solid #23864B;
    border-radius: 12px;
    padding: 15px 18px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
    height: 100%;
  }
  .lc-stat-card.amber { border-top-color: #D97706; }
  .lc-stat-card.rose  { border-top-color: #DC2626; }
  .lc-stat-card.blue  { border-top-color: #0284C7; }

  .lc-card {
    background: #FFFFFF;
    border: 1px solid #CBE4D3;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(19, 56, 36, 0.05);
  }
  .lc-table thead th {
    background: #23864B !important;
    color: #FFFFFF !important;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    padding: 10px 12px;
    white-space: nowrap;
  }
  .lc-table tbody td {
    padding: 10px 12px;
    font-size: 0.83rem;
    border-bottom: 1px solid #E5EFE8;
    vertical-align: middle;
  }
  .lc-table tbody tr:hover td {
    background: #F4FAF6;
  }
  .lc-table tbody tr.row-active td {
    background: #E8F6EC;
  }
  .lc-btn-wa {
    background: #16A34A;
    color: #FFFFFF;
    border: 1px solid #15803D;
    border-radius: 8px;
    font-weight: 600;
  }
  .lc-btn-wa:hover {
    background: #15803D;
    color: #FFFFFF;
  }

  /* Panel Obrolan Geser (Slide-over) */
  .lc-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(17, 27, 33, 0.28);
    z-index: 1990;
    display: none;
  }
  .lc-backdrop.open {
    display: block;
  }
  .lc-slide-panel {
    position: fixed;
    top: 0;
    right: 0;
    width: min(920px, 96vw);
    height: 100vh;
    z-index: 2005;
    background: #EFEAE2;
    border-left: 1px solid #CBE4D3;
    box-shadow: -14px 0 38px rgba(17, 27, 33, 0.22);
    transform: translateX(100%);
    transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
    display: flex;
    flex-direction: column;
  }
  .lc-slide-panel.open,
  .lc-slide-panel.static-room {
    transform: translateX(0);
  }
  .lc-slide-panel.static-room {
    position: relative;
    width: 100%;
    height: 620px;
    border: 1px solid #CBE4D3;
    border-radius: 12px;
    box-shadow: 0 4px 16px rgba(19, 56, 36, 0.05);
    overflow: hidden;
  }

  /* Ruang Obrolan Terang */
  .lc-grid {
    display: grid;
    grid-template-columns: 300px 1fr;
    flex: 1 1 auto;
    min-height: 0;
  }
  @media (max-width: 991.98px) {
    .lc-grid {
      grid-template-columns: 1fr;
    }
  }
  .lc-sidebar {
    border-right: 1px solid #D1D7DB;
    background: #FFFFFF;
    display: flex;
    flex-direction: column;
    min-height: 0;
  }
  .lc-search {
    padding: 10px 12px;
    border-bottom: 1px solid #E9EDEF;
    background: #FFFFFF;
  }
  .lc-contact-scroll {
    flex: 1 1 auto;
    overflow-y: auto;
  }
  .lc-contact {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 11px 14px;
    text-decoration: none;
    color: #111B21;
    border-bottom: 1px solid #F0F2F5;
  }
  .lc-contact:hover,
  .lc-contact.active {
    background: #F0F2F5;
    color: #111B21;
  }
  .lc-avatar {
    width: 38px;
    height: 38px;
    border-radius: 999px;
    display: grid;
    place-items: center;
    font-weight: 700;
    font-size: 0.80rem;
    flex-shrink: 0;
  }
  .lc-chat-col {
    display: flex;
    flex-direction: column;
    background: #EFEAE2;
    min-width: 0;
    min-height: 0;
  }
  .lc-chat-head {
    background: #F0F2F5;
    border-bottom: 1px solid #D1D7DB;
    padding: 10px 16px;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
  }
  .lc-thread {
    flex: 1 1 auto;
    overflow-y: auto;
    padding: 16px 20px;
    background-color: #EFEAE2;
    background-image:
      radial-gradient(rgba(17, 27, 33, 0.05) 1px, transparent 1px),
      radial-gradient(rgba(35, 134, 75, 0.05) 1px, transparent 1px);
    background-size: 24px 24px;
    background-position: 0 0, 12px 12px;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  .lc-date-pill {
    align-self: center;
    background: #FFFFFF;
    color: #54656F;
    font-size: 0.72rem;
    font-weight: 600;
    padding: 4px 12px;
    border-radius: 8px;
    box-shadow: 0 1px 2px rgba(17, 27, 33, 0.08);
    margin: 4px 0 8px;
  }
  .lc-msg-row {
    display: flex;
    align-items: flex-end;
    gap: 7px;
    max-width: 72%;
  }
  .lc-msg-row.self {
    margin-left: auto;
    flex-direction: row-reverse;
  }
  .lc-msg-avatar {
    width: 26px;
    height: 26px;
    border-radius: 999px;
    display: grid;
    place-items: center;
    font-size: 0.68rem;
    font-weight: 700;
    flex-shrink: 0;
  }
  .lc-bubble {
    padding: 7px 11px 6px;
    border-radius: 8px;
    background: #FFFFFF;
    color: #111B21;
    font-size: 0.85rem;
    line-height: 1.4;
    box-shadow: 0 1px 1.5px rgba(17, 27, 33, 0.10);
  }
  .lc-msg-row.self .lc-bubble {
    background: #D9FDD3;
    color: #111B21;
  }
  .lc-meta {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 4px;
    margin-top: 2px;
    font-size: 0.67rem;
    color: #667781;
  }
  .lc-meta .check-ok {
    color: #53BDEB;
    font-size: 0.85rem;
    line-height: 1;
  }
  .lc-composer {
    background: #F0F2F5;
    border-top: 1px solid #D1D7DB;
    padding: 10px 14px;
  }
  .lc-tpl {
    font-size: 0.72rem;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 999px;
    border: 1px solid #CBE4D3;
    background: #FFFFFF;
    color: #133824;
    cursor: pointer;
  }
  .lc-tpl:hover {
    background: #E8F6EC;
    border-color: #23864B;
    color: #1E7541;
  }
</style>

<div class="container-fluid py-3">
  @if(session('success'))
    <div class="alert alert-success border py-2 px-3 small mb-3 d-flex align-items-center gap-2" style="border-radius:10px;">
      <i class="bx bx-check-circle fs-5"></i>
      <span>{{ session('success') }}</span>
    </div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger py-2 px-3 small mb-3">{{ $errors->first() }}</div>
  @endif

  @php
    $masalah = null;
    if (! \Illuminate\Support\Facades\Route::has('chat.kontak.store')) {
        $masalah = 'Route chat.kontak.store belum ada di routes/web.php.';
    } elseif (! isset($canManage)) {
        $masalah = 'LiveChatWaController.php masih versi lama.';
    } elseif (! $canManage) {
        $masalah = 'Role akun ini tidak dikenali sebagai admin (cek nama_role di tabel ms_role).';
    }
  @endphp
  @if($masalah)
    <div class="alert alert-warning py-2 px-3 small mb-3">Tambah kontak belum aktif: {{ $masalah }}</div>
  @endif

  <!-- 1. Kotak Besar di Atas -->
  <div class="lc-hero-card mb-3">
    <div>
      <div class="text-uppercase fw-bold" style="font-size:0.70rem;letter-spacing:0.08em;color:#23864B;">
        <i class="bx bx-chat me-1"></i> Aktivitas &amp; Komunikasi · BPS Kota Madiun
      </div>
      <h4 class="mb-1 fw-bold" style="color:#133824;">Obrolan Langsung &amp; WhatsApp</h4>
      <div class="text-muted small">Koordinasi cepat narahubung OPD, riwayat pesan tersimpan, dan ruang obrolan geser.</div>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
      <button type="button" class="btn btn-sm text-white fw-semibold px-3 py-2"
              style="background:#23864B;border-radius:8px;"
              data-bs-toggle="modal" data-bs-target="#modalTambahKontak">
        <i class="bx bx-plus me-1"></i> Tambah Kontak Narahubung
      </button>
      <a href="{{ $bpsWaUrl }}" target="_blank" rel="noopener" class="btn btn-sm lc-btn-wa px-3 py-2">
        <i class="bx bxl-whatsapp me-1 align-middle"></i> Hubungi Admin BPS
      </a>
      <button type="button" id="btnSlideRoom"
              class="btn btn-sm fw-semibold px-3 py-2"
              style="background:#FFFFFF;color:#133824;border:1px solid #CBE4D3;border-radius:8px;">
        <i class="bx bx-message-square-dots me-1"></i> Buka Ruang Obrolan
      </button>
    </div>
  </div>

  <!-- 2. 4 Kotak Kecil di Bawahnya -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
      <div class="lc-stat-card">
        <div class="text-muted fw-semibold" style="font-size:0.78rem;">Total Narahubung</div>
        <div class="fs-3 fw-bold mt-1" style="color:#23864B;">{{ $contacts->count() }}</div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="lc-stat-card amber">
        <div class="text-muted fw-semibold" style="font-size:0.78rem;">Riwayat Pesan</div>
        <div class="fs-3 fw-bold mt-1" style="color:#D97706;">{{ $messages->count() }}</div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="lc-stat-card rose">
        <div class="text-muted fw-semibold" style="font-size:0.78rem;">Kanal Aktif</div>
        <div class="fs-6 fw-bold mt-2 text-truncate" style="color:#DC2626;">{{ $activeContact->instansi }}</div>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="lc-stat-card blue">
        <div class="text-muted fw-semibold" style="font-size:0.78rem;">Nomor WhatsApp</div>
        <div class="fs-6 fw-bold mt-2" style="color:#0284C7;">{{ $waNumber }}</div>
      </div>
    </div>
  </div>

  @if($viewMode === 'room')
    <div class="mb-2 d-flex align-items-center justify-content-between flex-wrap gap-2">
      <a href="{{ route('chat.index', ['opd' => $activeContact->instansi ?? 'BPS Kota Madiun']) }}"
         class="btn btn-sm fw-semibold"
         style="background:#FFFFFF;color:#133824;border:1px solid #CBE4D3;border-radius:8px;">
        <i class="bx bx-arrow-back me-1"></i> Kembali ke Daftar
      </a>
    </div>

    <div class="lc-slide-panel static-room">
      @if($hasRoomPartial)
        @include('chat.partials.room-body')
      @else
        <div class="lc-grid">
          <div class="lc-sidebar">
            <div class="lc-search">
              <div class="input-group input-group-sm">
                <span class="input-group-text border-0" style="background:#F0F2F5;color:#54656F;border-radius:8px 0 0 8px;">
                  <i class="bx bx-search"></i>
                </span>
                <input type="text" id="searchContact" class="form-control border-0"
                       style="background:#F0F2F5;border-radius:0 8px 8px 0;"
                       placeholder="Cari OPD atau mulai obrolan baru...">
              </div>
            </div>
            <div class="lc-contact-scroll" id="contactList">
              @foreach($contacts as $idx => $c)
                @php
                  $isAct = (($activeContact->instansi ?? '') === ($c->instansi ?? ''));
                  $p = preg_split('/\s+/', trim((string) ($c->nama ?? 'O'))) ?: ['O'];
                  $init = strtoupper(substr((string) ($p[0] ?? 'O'), 0, 1) . substr((string) ($p[1] ?? ($p[0] ?? 'P')), 0, 1));
                  $pal = $avatarPalette[$idx % count($avatarPalette)];
                @endphp
                <a href="{{ route('chat.index', ['opd' => $c->instansi, 'view' => $viewMode]) }}"
                   data-name="{{ strtolower(($c->nama ?? '') . ' ' . ($c->role ?? '')) }}"
                   class="lc-contact {{ $isAct ? 'active' : '' }}">
                  <div class="lc-avatar" style="background:{{ $pal[0] }};color:{{ $pal[1] }};">{{ $init }}</div>
                  <div style="min-width:0;flex:1;">
                    <div class="small fw-semibold text-truncate">{{ $c->nama }}</div>
                    <div class="text-truncate" style="font-size:0.74rem;color:#667781;">{{ $c->role }}</div>
                  </div>
                  <i class="bx bxl-whatsapp fs-5" style="color:#16A34A;"></i>
                </a>
              @endforeach
            </div>
          </div>
          <div class="lc-chat-col">
            <div class="lc-chat-head">
              <div class="d-flex align-items-center gap-3">
                <div class="lc-avatar" style="background:#D9FDD3;color:#15803D;">{{ $inisialActive }}</div>
                <div>
                  <div class="fw-semibold" style="color:#111B21;line-height:1.15;">{{ $activeContact->nama }}</div>
                  <small style="color:#667781;">{{ $activeContact->role }} · WA {{ $waNumber }}</small>
                </div>
              </div>
              <div class="d-flex flex-wrap gap-2">
                <button type="button" id="btnCopyWa" class="btn btn-sm fw-semibold"
                        style="background:#FFFFFF;color:#111B21;border:1px solid #D1D7DB;border-radius:8px;">
                  <i class="bx bx-copy me-1"></i> Salin Teks
                </button>
                <a href="{{ $waUrl }}" id="btnWaInline" target="_blank" rel="noopener" class="btn btn-sm lc-btn-wa">
                  <i class="bx bxl-whatsapp me-1"></i> Kirim via WA
                </a>
              </div>
            </div>
            <div class="lc-thread" id="chatThread">
              <div class="lc-date-pill">Hari ini · {{ $activeContact->instansi }}</div>
              @forelse($messages as $msg)
                @php
                  $isSelf = !empty($msg->is_self);
                  $mp = preg_split('/\s+/', trim((string) ($msg->pengirim ?? 'U'))) ?: ['U'];
                  $mInit = strtoupper(substr((string) ($mp[0] ?? 'U'), 0, 1) . substr((string) ($mp[1] ?? ''), 0, 1));
                  $jam = \Illuminate\Support\Str::of((string) ($msg->waktu ?? ''))->after(' ')->limit(5, '');
                  if ($jam === '') { $jam = (string) ($msg->waktu ?? ''); }
                @endphp
                <div class="lc-msg-row {{ $isSelf ? 'self' : '' }}">
                  @if(!$isSelf)
                    <div class="lc-msg-avatar" style="background:#E0F2FE;color:#0369A1;">{{ $mInit }}</div>
                  @endif
                  <div class="lc-bubble">
                    @if(!$isSelf)
                      <div class="fw-semibold mb-1" style="font-size:0.74rem;color:#15803D;">{{ $msg->pengirim }}</div>
                    @endif
                    <div>{{ $msg->pesan }}</div>
                    <div class="lc-meta">
                      <span>{{ $jam }}</span>
                      @if($isSelf)
                        <i class="bx bx-check-double check-ok" title="Tersimpan di DB"></i>
                      @endif
                    </div>
                  </div>
                </div>
              @empty
                <div class="lc-date-pill">Belum ada pesan di kanal ini</div>
              @endforelse
            </div>
            <form method="POST" action="{{ route('chat.store') }}" class="lc-composer">
              @csrf
              <input type="hidden" name="tujuan" value="{{ $activeContact->instansi ?? 'BPS Kota Madiun' }}">
              <div class="d-flex flex-wrap align-items-center gap-1 mb-2">
                <span style="font-size:0.72rem;font-weight:600;color:#667781;" class="me-1">Pesan Cepat:</span>
                <button type="button" class="lc-tpl" data-tpl="Mohon tindak lanjut revisi metadata MS-Variabel / MS-Indikator ya.">Revisi Metadata</button>
                <button type="button" class="lc-tpl" data-tpl="Pengingat batas waktu pengumpulan metadata & entry INDAH.">Tenggat Waktu</button>
                <button type="button" class="lc-tpl" data-tpl="Metadata sudah ACC BPS, mohon pantau status entry INDAH.">ACC INDAH</button>
              </div>
              <div class="d-flex align-items-center gap-2">
                <input type="text" id="chatInput" name="pesan" class="form-control border-0"
                       style="background:#FFFFFF;border-radius:10px;padding:10px 14px;box-shadow:0 1px 1px rgba(17,27,33,0.06);"
                       placeholder="Ketik pesan untuk {{ $activeContact->instansi }}..." required>
                <button type="submit" class="btn text-white d-flex align-items-center justify-content-center"
                        style="width:42px;height:42px;border-radius:999px;background:#23864B;border:none;flex-shrink:0;" title="Kirim">
                  <i class="bx bx-send fs-5"></i>
                </button>
              </div>
            </form>
          </div>
        </div>
      @endif
    </div>
  @else
    <!-- 3. Tabel Narahubung di Bawahnya -->
    <div class="lc-card">
      <div class="table-responsive">
        <table class="table lc-table mb-0">
          <thead>
            <tr>
              <th class="text-center" style="width:52px;">No</th>
              <th>Instansi / OPD</th>
              <th>Peran</th>
              <th>Nomor WhatsApp</th>
              <th class="text-center" style="width:230px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($contacts as $idx => $c)
              @php
                $isAct = (($activeContact->instansi ?? '') === ($c->instansi ?? ''));
                $cWa = preg_replace('/\D+/', '', (string) ($c->wa ?? $bpsWa)) ?: $bpsWa;
                $cWaUrl = 'https://wa.me/' . $cWa . '?text=' . rawurlencode('Halo ' . ($c->nama ?? 'OPD') . ', koordinasi Portal Metadata BPS Kota Madiun.');
              @endphp
              <tr class="{{ $isAct ? 'row-active' : '' }}">
                <td class="text-center fw-bold text-muted">{{ $idx + 1 }}</td>
                <td class="fw-bold" style="color:#133824;">{{ $c->nama }}</td>
                <td>
                  <span class="badge" style="background:#F0F2F5;color:#54656F;border:1px solid #D1D7DB;">
                    {{ $c->role }}
                  </span>
                </td>
                <td class="text-muted">{{ $cWa }}</td>
                <td class="text-center">
                  <div class="d-inline-flex gap-1">
                    <button type="button"
                            class="btn btn-sm fw-semibold text-white"
                            style="background:#23864B;border-color:#1E7541;border-radius:6px;"
                            data-bps-chat
                            data-nama="{{ $c->nama }}"
                            data-tujuan="{{ $c->instansi }}"
                            data-wa="{{ $cWa }}"
                            data-pesan="Halo {{ $c->nama }}, koordinasi Portal Metadata BPS Kota Madiun.">
                      <i class="bx bx-chat me-1"></i> Pesan
                    </button>
                    <a href="{{ route('chat.index', ['opd' => $c->instansi, 'view' => 'room']) }}"
                       class="btn btn-sm fw-semibold"
                       style="background:#FFFFFF;color:#133824;border:1px solid #CBE4D3;border-radius:6px;">
                      Ruang
                    </a>
                    <a href="{{ $cWaUrl }}" target="_blank" rel="noopener" class="btn btn-sm lc-btn-wa">
                      <i class="bx bxl-whatsapp"></i>
                    </a>
                    @if(($canManage ?? false) && !empty($c->id_kontak) && \Illuminate\Support\Facades\Route::has('chat.kontak.destroy'))
                      <form method="POST" action="{{ route('chat.kontak.destroy', $c->id_kontak) }}"
                            onsubmit="return confirm('Hapus kontak ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                          <i class="bx bx-trash"></i>
                        </button>
                      </form>
                    @endif
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center text-muted py-4">Belum ada data kontak OPD.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div id="lcBackdrop" class="lc-backdrop"></div>
    <aside id="lcSlidePanel" class="lc-slide-panel" aria-label="Panel Geser Ruang Obrolan">
      <div class="d-flex align-items-center justify-content-between px-3 py-2 text-white"
           style="background:#23864B;">
        <div class="fw-bold small">
          <i class="bx bx-chat me-1"></i> Ruang Obrolan Koordinasi
        </div>
        <button type="button" id="btnCloseSlideRoom" class="btn btn-sm text-white border-0 bg-transparent py-0 px-1" aria-label="Tutup">
          <i class="bx bx-x fs-4"></i>
        </button>
      </div>
      @if($hasRoomPartial)
        @include('chat.partials.room-body')
      @else
        <div class="lc-grid">
          <div class="lc-sidebar">
            <div class="lc-search">
              <div class="input-group input-group-sm">
                <span class="input-group-text border-0" style="background:#F0F2F5;color:#54656F;border-radius:8px 0 0 8px;">
                  <i class="bx bx-search"></i>
                </span>
                <input type="text" id="searchContact" class="form-control border-0"
                       style="background:#F0F2F5;border-radius:0 8px 8px 0;"
                       placeholder="Cari OPD atau mulai obrolan baru...">
              </div>
            </div>
            <div class="lc-contact-scroll" id="contactList">
              @foreach($contacts as $idx => $c)
                @php
                  $isAct = (($activeContact->instansi ?? '') === ($c->instansi ?? ''));
                  $p = preg_split('/\s+/', trim((string) ($c->nama ?? 'O'))) ?: ['O'];
                  $init = strtoupper(substr((string) ($p[0] ?? 'O'), 0, 1) . substr((string) ($p[1] ?? ($p[0] ?? 'P')), 0, 1));
                  $pal = $avatarPalette[$idx % count($avatarPalette)];
                @endphp
                <a href="{{ route('chat.index', ['opd' => $c->instansi, 'view' => $viewMode]) }}"
                   data-name="{{ strtolower(($c->nama ?? '') . ' ' . ($c->role ?? '')) }}"
                   class="lc-contact {{ $isAct ? 'active' : '' }}">
                  <div class="lc-avatar" style="background:{{ $pal[0] }};color:{{ $pal[1] }};">{{ $init }}</div>
                  <div style="min-width:0;flex:1;">
                    <div class="small fw-semibold text-truncate">{{ $c->nama }}</div>
                    <div class="text-truncate" style="font-size:0.74rem;color:#667781;">{{ $c->role }}</div>
                  </div>
                  <i class="bx bxl-whatsapp fs-5" style="color:#16A34A;"></i>
                </a>
              @endforeach
            </div>
          </div>
          <div class="lc-chat-col">
            <div class="lc-chat-head">
              <div class="d-flex align-items-center gap-3">
                <div class="lc-avatar" style="background:#D9FDD3;color:#15803D;">{{ $inisialActive }}</div>
                <div>
                  <div class="fw-semibold" style="color:#111B21;line-height:1.15;">{{ $activeContact->nama }}</div>
                  <small style="color:#667781;">{{ $activeContact->role }} · WA {{ $waNumber }}</small>
                </div>
              </div>
              <div class="d-flex flex-wrap gap-2">
                <button type="button" id="btnCopyWa" class="btn btn-sm fw-semibold"
                        style="background:#FFFFFF;color:#111B21;border:1px solid #D1D7DB;border-radius:8px;">
                  <i class="bx bx-copy me-1"></i> Salin Teks
                </button>
                <a href="{{ $waUrl }}" id="btnWaInline" target="_blank" rel="noopener" class="btn btn-sm lc-btn-wa">
                  <i class="bx bxl-whatsapp me-1"></i> Kirim via WA
                </a>
              </div>
            </div>
            <div class="lc-thread" id="chatThread">
              <div class="lc-date-pill">Hari ini · {{ $activeContact->instansi }}</div>
              @forelse($messages as $msg)
                @php
                  $isSelf = !empty($msg->is_self);
                  $mp = preg_split('/\s+/', trim((string) ($msg->pengirim ?? 'U'))) ?: ['U'];
                  $mInit = strtoupper(substr((string) ($mp[0] ?? 'U'), 0, 1) . substr((string) ($mp[1] ?? ''), 0, 1));
                  $jam = \Illuminate\Support\Str::of((string) ($msg->waktu ?? ''))->after(' ')->limit(5, '');
                  if ($jam === '') { $jam = (string) ($msg->waktu ?? ''); }
                @endphp
                <div class="lc-msg-row {{ $isSelf ? 'self' : '' }}">
                  @if(!$isSelf)
                    <div class="lc-msg-avatar" style="background:#E0F2FE;color:#0369A1;">{{ $mInit }}</div>
                  @endif
                  <div class="lc-bubble">
                    @if(!$isSelf)
                      <div class="fw-semibold mb-1" style="font-size:0.74rem;color:#15803D;">{{ $msg->pengirim }}</div>
                    @endif
                    <div>{{ $msg->pesan }}</div>
                    <div class="lc-meta">
                      <span>{{ $jam }}</span>
                      @if($isSelf)
                        <i class="bx bx-check-double check-ok" title="Tersimpan di DB"></i>
                      @endif
                    </div>
                  </div>
                </div>
              @empty
                <div class="lc-date-pill">Belum ada pesan di kanal ini</div>
              @endforelse
            </div>
            <form method="POST" action="{{ route('chat.store') }}" class="lc-composer">
              @csrf
              <input type="hidden" name="tujuan" value="{{ $activeContact->instansi ?? 'BPS Kota Madiun' }}">
              <div class="d-flex flex-wrap align-items-center gap-1 mb-2">
                <span style="font-size:0.72rem;font-weight:600;color:#667781;" class="me-1">Pesan Cepat:</span>
                <button type="button" class="lc-tpl" data-tpl="Mohon tindak lanjut revisi metadata MS-Variabel / MS-Indikator ya.">Revisi Metadata</button>
                <button type="button" class="lc-tpl" data-tpl="Pengingat batas waktu pengumpulan metadata & entry INDAH.">Tenggat Waktu</button>
                <button type="button" class="lc-tpl" data-tpl="Metadata sudah ACC BPS, mohon pantau status entry INDAH.">ACC INDAH</button>
              </div>
              <div class="d-flex align-items-center gap-2">
                <input type="text" id="chatInput" name="pesan" class="form-control border-0"
                       style="background:#FFFFFF;border-radius:10px;padding:10px 14px;box-shadow:0 1px 1px rgba(17,27,33,0.06);"
                       placeholder="Ketik pesan untuk {{ $activeContact->instansi }}..." required>
                <button type="submit" class="btn text-white d-flex align-items-center justify-content-center"
                        style="width:42px;height:42px;border-radius:999px;background:#23864B;border:none;flex-shrink:0;" title="Kirim">
                  <i class="bx bx-send fs-5"></i>
                </button>
              </div>
            </form>
          </div>
        </div>
      @endif
    </aside>
  @endif
</div>

<div class="modal fade" id="modalTambahKontak" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="{{ \Illuminate\Support\Facades\Route::has('chat.kontak.store') ? route('chat.kontak.store') : '#' }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Tambah Kontak Narahubung</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <label class="form-label small">Nama Instansi / OPD</label>
        <input type="text" name="nama" value="{{ old('nama') }}" class="form-control mb-3" maxlength="50" required>
        <label class="form-label small">Peran</label>
        <select name="role" class="form-select mb-3" required>
          <option value="">-- Pilih Peran --</option>
          @foreach($roles ?? [] as $namaRole)
            <option value="{{ $namaRole }}" @selected(old('role') === $namaRole)>{{ $namaRole }}</option>
          @endforeach
        </select>
        <label class="form-label small">Nomor WhatsApp</label>
        <input type="tel" name="wa" value="{{ old('wa') }}" class="form-control" placeholder="08xxxxxxxxxx" maxlength="14" inputmode="numeric"
               pattern="(\+?62|0)8[0-9]{8,11}" title="Contoh: 081234567890" required>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-sm lc-btn-wa" @disabled($masalah)>Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
  (function () {
    const thread = document.getElementById('chatThread');
    if (thread) thread.scrollTop = thread.scrollHeight;

    const backdrop = document.getElementById('lcBackdrop');
    const slidePanel = document.getElementById('lcSlidePanel');
    const btnSlide = document.getElementById('btnSlideRoom');
    const btnCloseSlide = document.getElementById('btnCloseSlideRoom');

    function openSlide() {
      backdrop?.classList.add('open');
      slidePanel?.classList.add('open');
      if (thread) thread.scrollTop = thread.scrollHeight;
    }
    function closeSlide() {
      backdrop?.classList.remove('open');
      slidePanel?.classList.remove('open');
    }

    btnSlide?.addEventListener('click', openSlide);
    btnCloseSlide?.addEventListener('click', closeSlide);
    backdrop?.addEventListener('click', closeSlide);
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeSlide();
    });

    const search = document.getElementById('searchContact');
    search?.addEventListener('input', () => {
      const kw = search.value.trim().toLowerCase();
      document.querySelectorAll('#contactList .lc-contact').forEach((el) => {
        const hay = el.getAttribute('data-name') || '';
        el.style.display = (!kw || hay.includes(kw)) ? '' : 'none';
      });
    });

    const waNumber = @json($waNumber);
    const instansi = @json($activeContact->instansi ?? 'BPS Kota Madiun');
    const input = document.getElementById('chatInput');
    const btnInline = document.getElementById('btnWaInline');
    const btnCopy = document.getElementById('btnCopyWa');

    function syncWaLink() {
      const text = (input && input.value.trim())
        ? input.value.trim()
        : `Halo ${instansi}, koordinasi Portal Metadata BPS Kota Madiun.`;
      const url = `https://wa.me/${waNumber}?text=${encodeURIComponent(text)}`;
      if (btnInline) btnInline.href = url;
      return text;
    }

    input?.addEventListener('input', syncWaLink);

    document.querySelectorAll('.lc-tpl').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (!input) return;
        input.value = btn.getAttribute('data-tpl') || '';
        input.focus();
        syncWaLink();
      });
    });

    btnCopy?.addEventListener('click', async () => {
      const text = syncWaLink();
      try {
        await navigator.clipboard.writeText(text);
        btnCopy.innerHTML = '<i class="bx bx-check me-1"></i> Tersalin';
        setTimeout(() => {
          btnCopy.innerHTML = '<i class="bx bx-copy me-1"></i> Salin Teks';
        }, 1500);
      } catch (e) {}
    });
  })();
</script>
@endsection