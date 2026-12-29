@if($canManage)
<div class="modal fade" id="modalTambahRomantik" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow" style="border-radius:8px;overflow:hidden;">
      <form method="POST" action="{{ route('master.acuan_romantik.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-header d-flex align-items-center justify-content-between px-4 py-3"
             style="background:linear-gradient(125deg,#23864B 0%,#34A060 100%);color:#fff;">
          <h6 class="modal-title text-white fw-bold mb-0">Tambah Acuan Romantik</h6>
          <button type="button" class="bps-modal-close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-4"><label class="form-label small fw-semibold">Kode Romantik</label><input type="text" name="kode_romantik" class="form-control form-control-sm" maxlength="30" required></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Tahun</label><input type="number" name="tahun" class="form-control form-control-sm" value="2026" min="2020" max="2099"></div>
            <div class="col-md-5"><label class="form-label small fw-semibold">Instansi / OPD</label><input type="text" name="instansi_opd" class="form-control form-control-sm" maxlength="120"></div>
            <div class="col-12"><label class="form-label small fw-semibold">Judul Kegiatan</label><input type="text" name="judul_kegiatan" class="form-control form-control-sm" maxlength="150" required></div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Upload PDF Romantik (Opsional, maks. 10 MB)</label>
              <input type="file" name="file_pdf" accept="application/pdf" class="form-control form-control-sm">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Link Eksternal (Opsional)</label>
              <input type="url" name="link_dokumen" class="form-control form-control-sm" maxlength="100" placeholder="https://...">
            </div>
            <div class="col-md-5"><label class="form-label small fw-semibold">Status Rekomendasi</label>
              <select name="status_rekomendasi" class="form-select form-select-sm">
                <option value="Terdaftar">Terdaftar</option>
                <option value="Disetujui">Disetujui</option>
                <option value="Revisi">Revisi</option>
              </select>
            </div>
            <div class="col-md-7"><label class="form-label small fw-semibold">Catatan</label><input type="text" name="catatan" class="form-control form-control-sm"></div>
            <div class="col-12">
              <div class="form-check">
                <input type="hidden" name="aktif" value="0">
                <input type="checkbox" name="aktif" value="1" id="add_aktif_romantik" class="form-check-input" checked>
                <label for="add_aktif_romantik" class="form-check-label small">Aktif</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer px-4 py-3" style="background:#F7FBF8;">
          <button type="button" class="btn btn-rmt-outline btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-rmt-green btn-sm px-4">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif
