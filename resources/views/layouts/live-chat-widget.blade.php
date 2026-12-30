@php
  $widgetWa = '628110000000';
  $widgetTarget = 'BPS Kota Madiun';
  $widgetChatUrl = \Illuminate\Support\Facades\Route::has('chat.index')
      ? route('chat.index')
      : '/live-chat-wa';
  $widgetStoreUrl = \Illuminate\Support\Facades\Route::has('chat.store')
      ? route('chat.store')
      : '/live-chat-wa/kirim';
@endphp

<style>
  .bps-wa-fab {
    position: fixed;
    right: 22px;
    top: auto;
    bottom: 24px;
    z-index: 2000;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 15px;
    border-radius: 999px;
    background: linear-gradient(135deg, #23864B 0%, #16A34A 100%);
    color: #FFFFFF;
    border: 1px solid rgba(255, 255, 255, 0.45);
    box-shadow: 0 8px 20px rgba(21, 128, 61, 0.28);
    font-weight: 700;
    font-size: 0.82rem;
    cursor: pointer;
    user-select: none;
    transition: transform 0.14s ease, box-shadow 0.14s ease;
  }
  .bps-wa-fab:hover {
    transform: translateY(-1px);
    box-shadow: 0 12px 24px rgba(21, 128, 61, 0.36);
    color: #FFFFFF;
  }
  .bps-wa-fab i,
  .bps-wa-fab span {
    pointer-events: none;
  }
  .bps-chat-drawer {
    position: fixed;
    right: 22px;
    top: auto;
    bottom: 80px;
    width: 360px;
    max-width: calc(100vw - 32px);
    z-index: 2010;
    background: #FFFFFF;
    border: 1px solid #CBE4D3;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 18px 42px rgba(19, 56, 36, 0.22);
    display: none;
  }
  .bps-chat-drawer.open {
    display: block;
  }
  .bps-chat-drawer-head {
    background: linear-gradient(125deg, #23864B 0%, #2FA35D 100%);
    color: #FFFFFF;
    padding: 12px 15px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    cursor: grab;
    user-select: none;
  }
  .bps-chat-drawer-head:active {
    cursor: grabbing;
  }
  .bps-chat-drawer-body {
    padding: 14px;
    background: #F7FBF8;
  }
</style>

<!-- Floating Bubble (pojok kanan atas, bisa digeser) -->
<button type="button" id="bpsFabToggle" class="bps-wa-fab" aria-label="Buka Pesan langsung & WA">
  <i class="bx bx-chat fs-5"></i>
  <span>Chat &amp; WA</span>
</button>

<!-- Popup / Drawer Mini (bisa digeser lewat header) -->
<div id="bpsChatDrawer" class="bps-chat-drawer" role="dialog" aria-label="Live Chat & WA Cepat">
  <div class="bps-chat-drawer-head" id="bpsDrawerDragHandle">
    <div>
      <div class="fw-bold small" id="bpsDrawerTitle">Live Chat &amp; WA</div>
      <div style="font-size:0.70rem;opacity:0.92;" id="bpsDrawerSub">Koordinasi cepat OPD &amp; BPS · Geser header</div>
    </div>
    <div class="d-flex align-items-center gap-1">
      <a href="{{ $widgetChatUrl }}" class="btn btn-sm py-0 px-2 text-white"
         style="background:rgba(255,255,255,0.20);border-radius:6px;font-size:0.72rem;" title="Buka halaman penuh">
        Penuh
      </a>
      <button type="button" id="bpsDrawerClose" class="btn btn-sm py-0 px-1 text-white border-0 bg-transparent" aria-label="Tutup">
        <i class="bx bx-x fs-4"></i>
      </button>
    </div>
  </div>

  <div class="bps-chat-drawer-body">
    <form method="POST" action="{{ $widgetStoreUrl }}" id="bpsDrawerForm">
      @csrf
      <div class="mb-2">
        <label class="form-label small fw-semibold mb-1" style="color:#133824;">Tujuan Instansi / OPD</label>
        <input type="text" name="tujuan" id="bpsDrawerTujuan" class="form-control form-control-sm"
               style="background:#FFFFFF;border-color:#CBE4D3;"
               value="{{ $widgetTarget }}" required>
      </div>

      <div class="mb-2">
        <label class="form-label small fw-semibold mb-1" style="color:#133824;">Pesan Koordinasi</label>
        <textarea name="pesan" id="bpsDrawerPesan" rows="3" class="form-control form-control-sm"
                  style="background:#FFFFFF;border-color:#CBE4D3;"
                  placeholder="Tulis pengingat revisi, tenggat, atau status INDAH..." required></textarea>
      </div>

      <div class="d-flex gap-2">
        <button type="submit" class="btn btn-sm text-white fw-semibold flex-fill"
                style="background:#23864B;border-color:#1E7541;border-radius:7px;">
          <i class="bx bx-send me-1"></i> Simpan Chat
        </button>
        <a id="bpsDrawerWaLink"
           href="https://wa.me/{{ $widgetWa }}?text={{ rawurlencode('Halo BPS Kota Madiun, koordinasi portal metadata.') }}"
           target="_blank" rel="noopener"
           class="btn btn-sm fw-semibold flex-fill"
           style="background:#DCFCE7;color:#15803D;border:1px solid #86EFAC;border-radius:7px;">
          <i class="bx bxl-whatsapp me-1"></i> Kirim WA
        </a>
      </div>
    </form>
  </div>
</div>

<script>
  (function () {
    const fab = document.getElementById('bpsFabToggle');
    const drawer = document.getElementById('bpsChatDrawer');
    const handle = document.getElementById('bpsDrawerDragHandle');
    const closeBtn = document.getElementById('bpsDrawerClose');
    const titleEl = document.getElementById('bpsDrawerTitle');
    const subEl = document.getElementById('bpsDrawerSub');
    const tujuanInput = document.getElementById('bpsDrawerTujuan');
    const pesanInput = document.getElementById('bpsDrawerPesan');
    const waLink = document.getElementById('bpsDrawerWaLink');

    let currentWa = @json($widgetWa);
    let fabJustDragged = false;

    function refreshWaHref() {
      const target = (tujuanInput && tujuanInput.value.trim()) || 'BPS Kota Madiun';
      const text = (pesanInput && pesanInput.value.trim())
        ? pesanInput.value.trim()
        : `Halo ${target}, koordinasi Portal Metadata BPS Kota Madiun.`;
      if (waLink) {
        waLink.href = `https://wa.me/${currentWa}?text=${encodeURIComponent(text)}`;
      }
    }

    function positionDrawerNearFab() {
      if (!fab || !drawer) return;
      const rect = fab.getBoundingClientRect();
      const dw = drawer.offsetWidth || 360;
      const dh = drawer.offsetHeight || 290;
      const left = Math.min(Math.max(16, rect.right - dw), window.innerWidth - dw - 16);
      let top = rect.bottom + 10;
      if (top + dh > window.innerHeight - 16) {
        top = Math.max(16, rect.top - dh - 12);
      }
      drawer.style.left = `${left}px`;
      drawer.style.top = `${top}px`;
      drawer.style.right = 'auto';
      drawer.style.bottom = 'auto';
    }

    window.openBpsChatPopup = function (opts = {}) {
      const nama = opts.nama || opts.tujuan || 'BPS Kota Madiun';
      const tujuan = opts.tujuan || nama;
      const wa = String(opts.wa || '628110000000').replace(/\D+/g, '') || '628110000000';
      const pesan = opts.pesan || '';

      currentWa = wa;
      if (titleEl) titleEl.textContent = `Chat · ${nama}`;
      if (subEl) subEl.textContent = `WA: ${wa} · Tersimpan ke riwayat`;
      if (tujuanInput) tujuanInput.value = tujuan;
      if (pesanInput) pesanInput.value = pesan;
      refreshWaHref();

      if (drawer) {
        drawer.classList.add('open');
        positionDrawerNearFab();
      }
      if (pesanInput) pesanInput.focus();
    };

    function toggleDrawer() {
      if (!drawer) return;
      const willOpen = !drawer.classList.contains('open');
      drawer.classList.toggle('open', willOpen);
      refreshWaHref();
      if (willOpen) positionDrawerNearFab();
    }

    fab?.addEventListener('click', (e) => {
      e.preventDefault();
      if (fabJustDragged) {
        fabJustDragged = false;
        return;
      }
      toggleDrawer();
    });

    (function enableMouseDrag(el, target, markDragged) {
      if (!el || !target) return;
      let active = false, moved = false, sx = 0, sy = 0, ol = 0, ot = 0;

      target.addEventListener('mousedown', (e) => {
        if (e.button !== 0 || e.target.closest('button, a')) return;
        active = true;
        moved = false;
        const r = el.getBoundingClientRect();
        sx = e.clientX; sy = e.clientY; ol = r.left; ot = r.top;
      });

      document.addEventListener('mousemove', (e) => {
        if (!active) return;
        const dx = e.clientX - sx, dy = e.clientY - sy;
        if (Math.abs(dx) > 6 || Math.abs(dy) > 6) moved = true;
        if (!moved) return;
        const maxL = Math.max(12, window.innerWidth - el.offsetWidth - 12);
        const maxT = Math.max(12, window.innerHeight - el.offsetHeight - 12);
        el.style.left = `${Math.min(Math.max(12, ol + dx), maxL)}px`;
        el.style.top = `${Math.min(Math.max(12, ot + dy), maxT)}px`;
        el.style.right = 'auto';
        el.style.bottom = 'auto';
      });

      document.addEventListener('mouseup', () => {
        if (!active) return;
        active = false;
        if (moved && typeof markDragged === 'function') {
          markDragged();
          setTimeout(() => { fabJustDragged = false; }, 120);
        }
      });
    })(fab, fab, () => { fabJustDragged = true; });

    (function enableDrawerDrag() {
      if (!drawer || !handle) return;
      let active = false, sx = 0, sy = 0, ol = 0, ot = 0;

      handle.addEventListener('mousedown', (e) => {
        if (e.button !== 0 || e.target.closest('button, a')) return;
        active = true;
        const r = drawer.getBoundingClientRect();
        sx = e.clientX; sy = e.clientY; ol = r.left; ot = r.top;
      });

      document.addEventListener('mousemove', (e) => {
        if (!active) return;
        const maxL = Math.max(12, window.innerWidth - drawer.offsetWidth - 12);
        const maxT = Math.max(12, window.innerHeight - drawer.offsetHeight - 12);
        drawer.style.left = `${Math.min(Math.max(12, ol + (e.clientX - sx)), maxL)}px`;
        drawer.style.top = `${Math.min(Math.max(12, ot + (e.clientY - sy)), maxT)}px`;
        drawer.style.right = 'auto';
        drawer.style.bottom = 'auto';
      });

      document.addEventListener('mouseup', () => { active = false; });
    })();

    closeBtn?.addEventListener('click', (e) => {
      e.preventDefault();
      drawer?.classList.remove('open');
    });

    tujuanInput?.addEventListener('input', refreshWaHref);
    pesanInput?.addEventListener('input', refreshWaHref);

    document.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-bps-chat]');
      if (!btn) return;
      e.preventDefault();
      window.openBpsChatPopup({
        nama: btn.getAttribute('data-nama') || btn.getAttribute('data-tujuan') || 'BPS Kota Madiun',
        tujuan: btn.getAttribute('data-tujuan') || 'BPS Kota Madiun',
        wa: btn.getAttribute('data-wa') || '628110000000',
        pesan: btn.getAttribute('data-pesan') || '',
      });
    });
  })();
</script>

@include('chat.ajax_send')