@if($canManage)
<div class="modal fade" id="modalTambahPeriode" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow" style="border-radius:8px;overflow:hidden;">
      <form method="POST" action="{{ route('master.periode_tenggat.store') }}">
        @csrf
        <div class="modal-header px-4 py-3" style="background:linear-gradient(125deg,#23864B 0%,#34A060 100%);color:#fff;">
          <h6 class="modal-title text-white fw-bold mb-0">Tambah Periode &amp; Tenggat</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-4"><label class="form-label small fw-semibold">Kode Periode</label><input type="text" name="kode_periode" class="form-control form-control-sm" maxlength="20" placeholder="2026-TA" required></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Tahun</label><input type="number" name="tahun" class="form-control form-control-sm" value="2026" min="2020" max="2099" required></div>
            <div class="col-md-5"><label class="form-label small fw-semibold">Nama Periode</label><input type="text" name="nama_periode" class="form-control form-control-sm" maxlength="25" placeholder="Periode 2026" required></div>

            <div class="col-md-6"><label class="form-label small fw-semibold">Mulai Input OPD</label><input type="date" name="tgl_mulai_opd" class="form-control form-control-sm"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Tenggat Setor OPD</label><input type="date" name="tgl_tenggat_opd" class="form-control form-control-sm"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Tenggat Review BPS</label><input type="date" name="tgl_tenggat_bps" class="form-control form-control-sm"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Tenggat Entry INDAH</label><input type="date" name="tgl_tenggat_indah" class="form-control form-control-sm"></div>

            <div class="col-md-4"><label class="form-label small fw-semibold">Toleransi (Hari)</label><input type="number" name="toleransi_hari" class="form-control form-control-sm" value="0" min="0" max="60"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Status</label>
              <select name="status" class="form-select form-select-sm">
                <option value="draft">Draft</option>
                <option value="aktif">Aktif</option>
                <option value="ditutup">Ditutup</option>
              </select>
            </div>
            <div class="col-md-4 d-flex flex-column justify-content-end gap-1">
              <div class="form-check">
                <input type="hidden" name="auto_lock" value="0">
                <input type="checkbox" name="auto_lock" value="1" id="add_auto_lock" class="form-check-input" checked>
                <label for="add_auto_lock" class="form-check-label small">Kunci otomatis lewat tenggat</label>
              </div>
              <div class="form-check">
                <input type="hidden" name="aktif" value="0">
                <input type="checkbox" name="aktif" value="1" id="add_aktif_periode" class="form-check-input" checked>
                <label for="add_aktif_periode" class="form-check-label small">Aktif</label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer px-4 py-3" style="background:#F7FBF8;">
          <button type="button" class="btn btn-prd-outline btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-prd-green btn-sm px-4">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif
