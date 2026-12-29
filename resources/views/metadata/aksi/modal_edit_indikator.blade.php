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

<div class="modal fade bps-modal-edit" id="modalEditIndikator" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg">
      <form id="formEditIndikator" method="POST" action="" class="modal-form-shell">
        @csrf
        @method('PUT')
        <input type="hidden" name="_form_type" value="edit">

        <div class="modal-header d-flex align-items-center justify-content-between gap-2">
          <h6 class="modal-title text-white fw-bold mb-0" id="modalEditIndJudul">Edit Baris MS-Indikator</h6>
          <button type="button" class="btn-close btn-close-white m-0" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <div class="modal-body">
          <div class="row g-3">
            <div class="col-12">
              <div class="bps-section-card">
                <div class="row g-2">
                  <div class="col-6 col-sm-3 col-md-2">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(1)</span> No.</label>
                    <input type="number" min="1" name="nomor_indikator" id="edit_ind_nomor" class="form-control form-control-sm" required>
                  </div>
                  <div class="col-12 col-sm-9 col-md-6">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(2)</span> Nama Indikator</label>
                    <input name="nama_indikator" id="edit_ind_nama" class="form-control form-control-sm" required>
                  </div>
                  <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(7)</span> Ukuran</label>
                    <input name="ukuran" id="edit_ind_ukuran" class="form-control form-control-sm">
                  </div>
                  <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(8)</span> Satuan</label>
                    <input name="satuan" id="edit_ind_satuan" class="form-control form-control-sm">
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="bps-section-card">
                <div class="row g-3">
                  <div class="col-12">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(3)</span> Konsep</label>
                    <textarea name="konsep" id="edit_ind_konsep" class="form-control form-control-sm bps-edit-textarea" rows="2"></textarea>
                  </div>
                  <div class="col-12">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(4)</span> Definisi</label>
                    <textarea name="definisi" id="edit_ind_definisi" class="form-control form-control-sm bps-edit-textarea" rows="2"></textarea>
                  </div>
                  <div class="col-12">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(5)</span> Interpretasi</label>
                    <textarea name="interpretasi" id="edit_ind_interpretasi" class="form-control form-control-sm bps-edit-textarea" rows="2"></textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="bps-section-card">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(6)</span> Metode / Rumus Penghitungan</label>
                    <textarea name="metode_rumus" id="edit_ind_rumus" class="form-control form-control-sm bps-edit-textarea" rows="2"></textarea>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(9)</span> Klasifikasi Penyajian</label>
                    <textarea name="klasifikasi_penyajian" id="edit_ind_klasifikasi" class="form-control form-control-sm bps-edit-textarea" rows="2"></textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="bps-section-card d-flex flex-wrap align-items-center justify-content-between gap-2 py-2">
                <div class="small fw-semibold"><span class="bps-no">(10)</span> Apakah Kolom (2) Indikator Komposit?</div>
                <div class="d-flex flex-wrap gap-2">
                  <label class="bps-opt-pill">
                    <input type="radio" name="komposit" value="1" id="edit_ind_komposit_1" class="form-check-input mt-0 bps-edit-komp-radio">
                    <span>Ya <strong class="text-success">- 1</strong></span>
                  </label>
                  <label class="bps-opt-pill">
                    <input type="radio" name="komposit" value="2" id="edit_ind_komposit_2" class="form-check-input mt-0 bps-edit-komp-radio">
                    <span>Tidak <strong class="text-success">- 2</strong></span>
                  </label>
                </div>
              </div>
            </div>

            <div class="col-lg-6">
              <div class="bps-cond-box h-100" id="editBoxIndPembangun">
                <div class="small fw-bold text-success mb-2">Jika Kolom (10) = 1 — Indikator Pembangun</div>
                <div class="mb-2">
                  <label class="form-label small fw-semibold mb-1"><span class="bps-no">(11)</span> Publikasi Ketersediaan</label>
                  <input name="indikator_pembangunan" id="edit_ind_kol11" class="form-control form-control-sm">
                </div>
                <div>
                  <label class="form-label small fw-semibold mb-1"><span class="bps-no">(12)</span> Nama Indikator Pembangun</label>
                  <input name="variabel_pembangunan" id="edit_ind_kol12" class="form-control form-control-sm">
                </div>
              </div>
            </div>

            <div class="col-lg-6">
              <div class="bps-cond-box h-100" id="editBoxVarPembangun">
                <div class="small fw-bold text-success mb-2">Jika Kolom (10) = 2 — Variabel Pembangun</div>
                <div class="row g-2">
                  <div class="col-sm-6">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(13)</span> Kegiatan Penghasil</label>
                    <input name="level_estimasi" id="edit_ind_kol13" class="form-control form-control-sm">
                  </div>
                  <div class="col-sm-6">
                    <label class="form-label small fw-semibold mb-1">
                      <span class="bps-no">(14)</span> Kode Keg. (petugas)
                      @unless($isBps)<i class="bx bx-lock-alt text-muted ms-1"></i>@endunless
                    </label>
                    <input name="kode_kegiatan_kol14" id="edit_ind_kol14"
                           class="form-control form-control-sm {{ !$isBps ? 'bps-col-locked' : '' }}"
                           placeholder="{{ $isBps ? 'Isi kode BPS' : 'Terkunci (BPS)' }}" @disabled(!$isBps)>
                  </div>
                  <div class="col-12">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(15)</span> Nama Variabel Pembangun</label>
                    <input name="publikasi_nama" id="edit_ind_kol15" class="form-control form-control-sm">
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="bps-section-card">
                <div class="row g-3 align-items-center">
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold mb-1"><span class="bps-no">(16)</span> Level Estimasi</label>
                    <input name="publikasi_kode_keg" id="edit_ind_kol16" class="form-control form-control-sm">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold d-block mb-1"><span class="bps-no">(17)</span> Dapat Diakses Umum?</label>
                    <div class="d-flex flex-wrap gap-2">
                      <label class="bps-opt-pill">
                        <input type="radio" name="akses_umum" value="1" id="edit_ind_akses_1" class="form-check-input mt-0">
                        <span>Ya <strong class="text-success">- 1</strong></span>
                      </label>
                      <label class="bps-opt-pill">
                        <input type="radio" name="akses_umum" value="2" id="edit_ind_akses_2" class="form-check-input mt-0">
                        <span>Tidak <strong class="text-success">- 2</strong></span>
                      </label>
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
