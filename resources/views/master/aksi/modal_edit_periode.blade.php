@if($canManage)
<div class="modal fade" id="modalEditPeriode" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow" style="border-radius:8px;overflow:hidden;">
      <form id="formEditPeriode" method="POST" action="">
        @csrf @method('PUT')
        <div class="modal-header px-4 py-3" style="background:linear-gradient(125deg,#23864B 0%,#34A060 100%);color:#fff;">
          <h6 class="modal-title text-white fw-bold mb-0">Edit Periode &amp; Tenggat</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-4"><label class="form-label small fw-semibold">Kode Periode</label><input type="text" name="kode_periode" id="edit_kode_periode" class="form-control form-control-sm" maxlength="20" required></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Tahun</label><input type="number" name="tahun" id="edit_tahun" class="form-control form-control-sm" min="2020" max="2099" required></div>
            <div class="col-md-5"><label class="form-label small fw-semibold">Nama Periode</label><input type="text" name="nama_periode" id="edit_nama_periode" class="form-control form-control-sm" maxlength="25" required></div>

            <div class="col-md-6"><label class="form-label small fw-semibold">Mulai Input OPD</label><input type="date" name="tgl_mulai_opd" id="edit_tgl_mulai_opd" class="form-control form-control-sm"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Tenggat Setor OPD</label><input type="date" name="tgl_tenggat_opd" id="edit_tgl_tenggat_opd" class="form-control form-control-sm"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Tenggat Review BPS</label><input type="date" name="tgl_tenggat_bps" id="edit_tgl_tenggat_bps" class="form-control form-control-sm"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Tenggat Entry INDAH</label><input type="date" name="tgl_tenggat_indah" id="edit_tgl_tenggat_indah" class="form-control form-control-sm"></div>

            <div class="col-md-4"><label class="form-label small fw-semibold">Toleransi (Hari)</label><input type="number" name="toleransi_hari" id="edit_toleransi_hari" class="form-control form-control-sm" min="0" max="60"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Status</label>
              <select name="status" id="edit_status_periode" class="form-select form-select-sm">
                <option value="draft">Draft</option>
                <option value="aktif">Aktif</option>
                <option value="ditutup">Ditutup</option>
              </select>
            </div>
            <div class="col-md-4 d-flex flex-column justify-content-end gap-1">
              <div class="form-check">
                <input type="hidden" name="auto_lock" value="0">
                <input type="checkbox" name="auto_lock" value="1" id="edit_auto_lock" class="form-check-input">
                <label for="edit_auto_lock" class="form-check-label small">Kunci otomatis lewat tenggat</label>
              </div>
              <div class="form-check">
                <input type="hidden" name="aktif" value="0">
                <input type="checkbox" name="aktif" value="1" id="edit_aktif_periode" class="form-check-input">
                <label for="edit_aktif_periode" class="form-check-label small">Aktif</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer px-4 py-3" style="background:#F7FBF8;">
          <button type="button" class="btn btn-prd-outline btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-prd-green btn-sm px-4">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif
