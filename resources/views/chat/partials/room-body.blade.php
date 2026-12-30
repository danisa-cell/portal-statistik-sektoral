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

    @php
      $namaSaya = preg_split('/\s+/', trim((string) (auth()->user()?->nama ?? auth()->user()?->name ?? 'Admin BPS')));
      $inisialSaya = strtoupper(substr($namaSaya[0] ?? 'A', 0, 1) . substr($namaSaya[1] ?? '', 0, 1));
    @endphp
    <div class="lc-thread" id="chatThread" data-inisial="{{ $inisialSaya }}">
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
          @if($isSelf)
            <div class="lc-msg-avatar" style="background:#D9FDD3;color:#15803D;">{{ $mInit }}</div>
          @endif
        </div>
      @empty
        <div class="lc-date-pill">Belum ada pesan di kanal ini</div>
      @endforelse
    </div>

    <form method="POST" action="{{ route('chat.store') }}" class="lc-composer" id="lcComposerForm">
      @csrf
      <input type="hidden" name="tujuan" value="{{ $activeContact->instansi ?? 'BPS Kota Madiun' }}">

      <div class="d-flex flex-wrap align-items-center gap-1 mb-2">
        <span style="font-size:0.72rem;font-weight:600;color:#667781;" class="me-1">Pesan Cepat:</span>
        <button type="button" class="lc-tpl" data-tpl="Mohon tindak lanjut revisi metadata MS-Variabel / MS-Indikator ya.">
          Revisi Metadata
        </button>
        <button type="button" class="lc-tpl" data-tpl="Pengingat batas waktu pengumpulan metadata & entry INDAH.">
          Tenggat Waktu
        </button>
        <button type="button" class="lc-tpl" data-tpl="Metadata sudah ACC BPS, mohon pantau status entry INDAH.">
          ACC INDAH
        </button>
      </div>

      <div class="d-flex align-items-center gap-2">
        <input type="text" id="chatInput" name="pesan" class="form-control border-0"
               style="background:#FFFFFF;border-radius:10px;padding:10px 14px;box-shadow:0 1px 1px rgba(17,27,33,0.06);"
               placeholder="Ketik pesan untuk {{ $activeContact->instansi }}..." required>
        <button type="submit" id="lcSendBtn"
                class="btn text-white d-flex align-items-center justify-content-center"
                style="width:42px;height:42px;border-radius:999px;background:#23864B;border:none;flex-shrink:0;"
                title="Kirim">
          <i class="bx bx-send fs-5"></i>
        </button>
      </div>
    </form>
  </div>
</div>

@include('chat.ajax_send')

<style>
  /* Bubble berekor ala WhatsApp */
  .lc-thread .lc-bubble {
    position: relative; overflow: visible !important;
    border-radius: 12px !important; box-shadow: 0 1px 1px rgba(17,27,33,.15);
  }
  .lc-thread .lc-msg-row { margin-bottom: 8px; }
  .lc-thread .lc-bubble::after {
    content: ""; position: absolute; top: 0; width: 10px; height: 13px; background: inherit;
  }
  .lc-thread .lc-msg-row.self .lc-bubble { border-top-right-radius: 0 !important; margin-right: 8px; }
  .lc-thread .lc-msg-row.self .lc-bubble::after { right: -8px; clip-path: polygon(0 0, 100% 0, 0 100%); }
  .lc-thread .lc-msg-row:not(.self) .lc-bubble { border-top-left-radius: 0 !important; margin-left: 8px; }
  .lc-thread .lc-msg-row:not(.self) .lc-bubble::after { left: -8px; clip-path: polygon(0 0, 100% 0, 100% 100%); }
</style>

<style>
  .lc-thread .lc-msg-row { display: flex; align-items: flex-start; gap: 6px; }
  .lc-thread .lc-msg-row.self { justify-content: flex-end; }
  .lc-thread .lc-msg-avatar {
    width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: .72rem; font-weight: 700;
  }
</style>
<style>
  /* Foto di sisi luar: kita di kanan, balasan di kiri */
  .lc-thread .lc-msg-row { flex-direction: row !important; align-self: stretch !important; width: 100%; max-width: 100% !important; margin-left: 0 !important; }
  .lc-thread .lc-msg-row.self { justify-content: flex-end !important; }
  .lc-thread .lc-msg-row:not(.self) { justify-content: flex-start !important; }
  .lc-thread .lc-msg-row.self .lc-msg-avatar { order: 2; }
  .lc-thread .lc-msg-row:not(.self) .lc-msg-avatar { order: -1; }
  .lc-thread .lc-bubble { max-width: 75%; }
</style>