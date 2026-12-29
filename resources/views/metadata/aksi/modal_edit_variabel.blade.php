@if($canEdit)
<style>
  .bps-modal-edit .modal-dialog {
    max-width: 1080px;
    margin: 1.25rem auto;
  }
  .bps-modal-edit .modal-content {
    display: flex;
    flex-direction: column;
    max-height: calc(100vh - 2.5rem);
    overflow: hidden;
    border: 1.5px solid #146C1E;
    border-radius: 10px;
    background: #FFFFFF;
  }
  .bps-modal-edit .modal-form-shell {
    display: flex;
    flex-direction: column;
    flex: 1 1 auto;
    min-height: 0;
    overflow: hidden;
  }
  .bps-modal-edit .modal-header {
    flex: 0 0 auto;
    background: #146C1E !important;
    color: #FFFFFF !important;
    padding: 12px 18px;
    border-bottom: none;
  }
  .bps-modal-edit .modal-body {
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto;
    padding: 16px 18px;
    background: #F9FCF9;
  }
  .bps-modal-edit .modal-footer {
    flex: 0 0 auto;
    padding: 10px 18px;
    background: #FFFFFF;
    border-top: 1px solid #C8DEC9;
  }
  .bps-modal-edit .form-label,
  .bps-modal-edit .form-check-label,
  .bps-modal-edit .bps-opt-pill {
    text-transform: none !important;
    letter-spacing: 0 !important;
  }
  .bps-modal-edit .bps-section-card {
    background: #FFFFFF;
    border: 1px solid #C8DEC9;
    border-radius: 8px;
    padding: 12px 14px;
  }
  .bps-modal-edit .bps-edit-textarea {
    resize: vertical;
    min-height: 68px;
    line-height: 1.5;
  }
</style>

<div class="modal fade bps-modal-edit" id="modalEditVariabel" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg">
      <form id="formEditVariabel" method="POST" action="" enctype="multipart/form-data" class="modal-form-shell">
        @csrf
        @method('PUT')
        <input type="hidden" name="_form_type" value="edit">

        <div class="modal-header d-flex align-items-center justify-content-between gap-2">
          <h6 class="modal-title text-white fw-bold mb-0" id="modalEditVarJudul">Edit Baris MS-Variabel</h6>
          <button type="button" class="btn-close btn-close-white m-0" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <div class="modal-body">
          <div class="row g-3">
            <div class="col-12">
              <div class="bps-section-card">
                <div class="row g-2">
                  <div class="col-6 col-sm-3 col-md-2">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(1)</span> No.</label>
                    <input type="number" min="1" name="nomor_variabel" id="edit_var_nomor" class="form-control form-control-sm" required>
                  </div>
                  <div class="col-12 col-sm-9 col-md-6">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(2)</span> Nama Variabel</label>
                    <input name="nama_variabel" id="edit_var_nama" class="form-control form-control-sm" required>
                  </div>
                  <div class="col-12 col-md-4">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(3)</span> Alias</label>
                    <input name="alias" id="edit_var_alias" class="form-control form-control-sm">
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="bps-section-card">
                <div class="row g-3">
                  <div class="col-12">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(4)</span> Konsep</label>
                    <textarea name="konsep" id="edit_var_konsep" class="form-control form-control-sm bps-edit-textarea" rows="2"></textarea>
                  </div>
                  <div class="col-12">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(5)</span> Definisi</label>
                    <textarea name="definisi" id="edit_var_definisi" class="form-control form-control-sm bps-edit-textarea" rows="3"></textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="bps-section-card">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(6)</span> Referensi Pemilihan</label>
                    <textarea name="referensi_pemilihan" id="edit_var_ref_pilih" class="form-control form-control-sm bps-edit-textarea" rows="2"></textarea>
                  </div>
                  <div class="col-md-3">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(7)</span> Referensi Waktu</label>
                    <input name="referensi_waktu" id="edit_var_ref_waktu" class="form-control form-control-sm">
                  </div>
                  <div class="col-md-3">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(8)</span> Tipe Data</label>
                    <input name="tipe_data" id="edit_var_tipe_data" list="listTipeDataBps" class="form-control form-control-sm">
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="bps-section-card">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(9)</span> Klasifikasi Isian</label>
                    <textarea name="klasifikasi_isian" id="edit_var_klasifikasi" class="form-control form-control-sm bps-edit-textarea" rows="3"></textarea>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(10)</span> Aturan Validasi</label>
                    <textarea name="aturan_validasi" id="edit_var_validasi" class="form-control form-control-sm bps-edit-textarea" rows="3"></textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="bps-section-card">
                <div class="row g-3 align-items-center">
                  <div class="col-md-8">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(11)</span> Kalimat Pertanyaan</label>
                    <textarea name="kalimat_pertanyaan" id="edit_var_pertanyaan" class="form-control form-control-sm bps-edit-textarea" rows="2"></textarea>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-semibold d-block mb-1"><span class="bps-no">(12)</span> Dapat Diakses Umum?</label>
                    <div class="d-flex flex-wrap gap-2">
                      <label class="bps-opt-pill">
                        <input type="radio" name="akses_umum" value="1" id="edit_var_akses_1" class="form-check-input mt-0">
                        <span>Ya <strong class="text-success">- 1</strong></span>
                      </label>
                      <label class="bps-opt-pill">
                        <input type="radio" name="akses_umum" value="2" id="edit_var_akses_2" class="form-check-input mt-0">
                        <span>Tidak <strong class="text-success">- 2</strong></span>
                      </label>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="bps-section-card">
                <div class="row g-3 align-items-end">
                  <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Kode SDSN / DNA BPS</label>
                    <input name="kode_sdsn" id="edit_var_kode_sdsn" class="form-control form-control-sm">
                  </div>
                  <div class="col-md-5">
                    <label class="form-label small fw-semibold mb-1">Ganti Berkas Dasar (PDF/DOC/DOCX, maks. 5 MB)</label>
                    <input type="file" name="berkas_dasar" id="edit_var_berkas" class="form-control form-control-sm" accept=".pdf,.doc,.docx">
                    <div id="edit_var_berkas_wrap" class="small mt-1" style="display: none;">
                      <span class="text-muted">Saat ini: <strong id="edit_var_berkas_info"></strong></span>
                      <label class="ms-2 text-danger" style="cursor: pointer;">
                        <input type="checkbox" name="hapus_berkas" value="1" id="edit_var_hapus_berkas" class="form-check-input me-1"> Hapus berkas
                      </label>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-check mb-1">
                      <input class="form-check-input" type="checkbox" name="sesuai_sdsn" value="1" id="edit_var_sesuai_sdsn">
                      <label class="form-check-label small fw-semibold" for="edit_var_sesuai_sdsn">Sesuai SDSN / DNA BPS</label>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer d-flex justify-content-end gap-2">
          <button type="button" class="btn btn-outline-secondary btn-sm bps-btn-normal" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success btn-sm px-4 bps-btn-normal">
            <i class="bx bx-save me-1"></i> Simpan Perubahan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif
