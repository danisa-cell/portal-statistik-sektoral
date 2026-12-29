@if($canManage)
<div class="modal fade" id="modalEditRomantik" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow" style="border-radius:8px;overflow:hidden;">
      <form id="formEditRomantik" method="POST" action="" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="modal-header d-flex align-items-center justify-content-between px-4 py-3"
             style="background:linear-gradient(125deg,#23864B 0%,#34A060 100%);color:#fff;">
          <h6 class="modal-title text-white fw-bold mb-0">Edit Acuan Romantik</h6>
          <button type="button" class="bps-modal-close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-4"><label class="form-label small fw-semibold">Kode Romantik</label><input type="text" name="kode_romantik" id="edit_kode_romantik" class="form-control form-control-sm" maxlength="30" required></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Tahun</label><input type="number" name="tahun" id="edit_tahun_romantik" class="form-control form-control-sm" min="2020" max="2099"></div>
            <div class="col-md-5"><label class="form-label small fw-semibold">Instansi / OPD</label><input type="text" name="instansi_opd" id="edit_instansi_opd" class="form-control form-control-sm" maxlength="120"></div>
            <div class="col-12"><label class="form-label small fw-semibold">Judul Kegiatan</label><input type="text" name="judul_kegiatan" id="edit_judul_kegiatan" class="form-control form-control-sm" maxlength="150" required></div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Ganti PDF Romantik (Opsional, maks. 10 MB)</label>
              <input type="file" name="file_pdf" accept="application/pdf" class="form-control form-control-sm">
              <div class="form-text small" id="edit_info_pdf"></div>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Link Eksternal (Opsional)</label>
              <input type="url" name="link_dokumen" id="edit_link_dokumen" class="form-control form-control-sm" maxlength="100" placeholder="https://...">
            </div>
            <div class="col-md-5"><label class="form-label small fw-semibold">Status Rekomendasi</label>
              <select name="status_rekomendasi" id="edit_status_rekomendasi" class="form-select form-select-sm">
                <option value="Terdaftar">Terdaftar</option>
                <option value="Disetujui">Disetujui</option>
                <option value="Revisi">Revisi</option>
              </select>
            </div>
            <div class="col-md-7"><label class="form-label small fw-semibold">Catatan</label><input type="text" name="catatan" id="edit_catatan_romantik" class="form-control form-control-sm"></div>
            <div class="col-12">
              <div class="form-check">
                <input type="hidden" name="aktif" value="0">
                <input type="checkbox" name="aktif" value="1" id="edit_aktif_romantik" class="form-check-input">
                <label for="edit_aktif_romantik" class="form-check-label small">Aktif</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer px-4 py-3" style="background:#F7FBF8;">
          <button type="button" class="btn btn-rmt-outline btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-rmt-green btn-sm px-4">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif
