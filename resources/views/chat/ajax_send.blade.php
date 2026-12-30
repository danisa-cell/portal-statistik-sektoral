<script>
(function () {
  if (window.__bpsChatAjax) return;
  window.__bpsChatAjax = true;

  const scrollBawah = () => {
    const t = document.getElementById('chatThread');
    if (t) t.scrollTop = t.scrollHeight;
  };
  document.addEventListener('DOMContentLoaded', scrollBawah);

  function tambahBubble(pesan) {
    const thread = document.getElementById('chatThread');
    if (!thread) return null;

    const row = document.createElement('div');
    row.className = 'lc-msg-row self';
    row.innerHTML = '<div class="lc-bubble"><div class="isi"></div>' +
      '<div class="lc-meta"><span></span> <i class="bx bx-time-five"></i></div></div>';
    row.querySelector('.isi').textContent = pesan;
    row.querySelector('.lc-meta span').textContent =
      new Date().toTimeString().slice(0, 5);
    const foto = document.createElement('div');
    foto.className = 'lc-msg-avatar';
    foto.style.cssText = 'background:#D9FDD3;color:#15803D;';
    foto.textContent = thread.dataset.inisial || 'AB';
    row.appendChild(foto);
    thread.appendChild(row);
    scrollBawah();
    return row;
  }

  // Dipasang di window (capture) agar submit biasa dan handler lama tidak ikut jalan
  window.addEventListener('submit', async (e) => {
    const form = e.target;
    if (!['lcComposerForm', 'bpsDrawerForm'].includes(form.id)) return;
    e.preventDefault();
    e.stopImmediatePropagation();

    const input = form.querySelector('[name="pesan"]');
    const pesan = input.value.trim();
    if (!pesan) return;

    const data = new FormData(form);
    const aktif = document.querySelector('#lcComposerForm [name="tujuan"]');
    const row = aktif && aktif.value === data.get('tujuan') ? tambahBubble(pesan) : null;

    input.value = '';
    input.focus();

    try {
      const res = await fetch(form.action, {
        method: 'POST',
        body: data,
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      });
      if (res.status !== 201) throw new Error('HTTP ' + res.status);

      if (row) row.querySelector('.lc-meta i').className = 'bx bx-check-double check-ok';
      if (form.id === 'bpsDrawerForm') {
        const sub = document.getElementById('bpsDrawerSub');
        if (sub) sub.textContent = 'Pesan tersimpan ✓';
      }
    } catch (err) {
      row?.remove();
      if (!input.value) input.value = pesan;
      alert('Pesan gagal dikirim (' + err.message + '). Coba lagi.');
    }
  }, true);
})();
</script>