@if($canReview)
<div class="modal fade" id="modalPeriksaMetadata" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow" style="border-radius:8px;overflow:hidden;">
      <form id="formPeriksaMetadata" method="POST" action="">
        @csrf @method('PUT')
        <div class="modal-header d-flex align-items-center justify-content-between px-4 py-3"
             style="background:linear-gradient(125deg,#23864B 0%,#34A060 100%);color:#fff;">
          <h6 class="modal-title text-white fw-bold mb-0">Pemeriksaan &amp; Keputusan</h6>
          <button type="button" class="bps-modal-close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <div class="small text-muted">Kegiatan</div>
            <div class="fw-bold" id="prv_judul_kegiatan" style="color:#133824;">-</div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Keputusan Pemeriksaan</label>
            <select name="keputusan" id="prv_keputusan" class="form-select form-select-sm" required>
              <option value="diteruskan_bps">Teruskan ke BPS (Cek Lanjutan)</option>
              @if($isBpsOrSuper)
                <option value="disetujui">ACC BPS (Siap Entry INDAH oleh Kominfo)</option>
              @endif
              <option value="revisi">Kembalikan untuk Revisi</option>
              <option value="menunggu">Menunggu</option>
            </select>
          </div>
          <div>
            <label class="form-label small fw-semibold">Catatan Pemeriksa / Revisi</label>
            <textarea name="catatan_pemeriksa" id="prv_catatan" rows="3" class="form-control form-control-sm"
                      placeholder="Catatan kesesuaian SDSN 2025, Acuan Romantik, atau bagian yang perlu direvisi..."></textarea>
          </div>
        </div>
        <div class="modal-footer px-4 py-3" style="background:#F7FBF8;">
          <button type="button" class="btn btn-prv-outline btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-prv-green btn-sm px-4">Simpan Keputusan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif
