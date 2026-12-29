@if($canManage)
<div class="modal fade" id="modalTambahOpd" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content border-0 shadow" style="border-radius:8px;overflow:hidden;">
      <form method="POST" action="{{ route('master.opd_pembina.store') }}">
        @csrf
        <div class="modal-header d-flex align-items-center justify-content-between px-4 py-3"
             style="background:linear-gradient(125deg,#23864B 0%,#34A060 100%);color:#FFFFFF;border-bottom:1px solid rgba(255,255,255,0.2);">
          <h6 class="modal-title text-white fw-bold mb-0 d-flex align-items-center gap-2">
            <i class="bx bx-plus-circle fs-5"></i>
            <span>Tambah Data OPD &amp; Pembina</span>
          </h6>
          <button type="button"
                  class="btn btn-sm d-inline-flex align-items-center justify-content-center"
                  data-bs-dismiss="modal"
                  aria-label="Tutup"
                  style="width:30px;height:30px;border-radius:6px;background:rgba(255,255,255,0.18);color:#FFFFFF;border:1px solid rgba(255,255,255,0.35);padding:0;">
            <i class="bx bx-x fs-5"></i>
          </button>
        </div>

        <div class="modal-body p-4" style="background:#FFFFFF;">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold" for="create_kode_opd" style="color:#133824;">Kode OPD</label>
              <input type="text" name="kode_opd" id="create_kode_opd" value="{{ old('kode_opd') }}"
                     class="form-control form-control-sm" maxlength="20" required style="border-radius:6px;">
            </div>
            <div class="col-md-8">
              <label class="form-label small fw-semibold" for="create_nama_opd" style="color:#133824;">Nama OPD</label>
              <input type="text" name="nama_opd" id="create_nama_opd" value="{{ old('nama_opd') }}"
                     class="form-control form-control-sm" maxlength="90" required style="border-radius:6px;">
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-semibold" for="create_email_opd" style="color:#133824;">Email OPD</label>
              <input type="email" name="email_opd" id="create_email_opd" value="{{ old('email_opd') }}"
                     class="form-control form-control-sm" maxlength="80" style="border-radius:6px;">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold" for="create_telepon_opd" style="color:#133824;">Telepon OPD</label>
              <input type="text" name="telepon_opd" id="create_telepon_opd" value="{{ old('telepon_opd') }}"
                     class="form-control form-control-sm" maxlength="20" style="border-radius:6px;">
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold" for="create_alamat_opd" style="color:#133824;">Alamat OPD</label>
              <input type="text" name="alamat_opd" id="create_alamat_opd" value="{{ old('alamat_opd') }}"
                     class="form-control form-control-sm" maxlength="120" style="border-radius:6px;">
            </div>

            <div class="col-12 pt-1">
              <div class="pb-1 border-bottom" style="border-color:#DCEBE1 !important;">
                <span class="small fw-bold text-uppercase" style="color:#23864B;letter-spacing:0.05em;">Narahubung OPD</span>
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold" for="create_narahubung_nama" style="color:#133824;">Nama Narahubung</label>
              <input type="text" name="narahubung_nama" id="create_narahubung_nama" value="{{ old('narahubung_nama') }}"
                     class="form-control form-control-sm" maxlength="60" style="border-radius:6px;">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold" for="create_narahubung_jabatan" style="color:#133824;">Jabatan</label>
              <input type="text" name="narahubung_jabatan" id="create_narahubung_jabatan" value="{{ old('narahubung_jabatan') }}"
                     class="form-control form-control-sm" maxlength="60" style="border-radius:6px;">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold" for="create_narahubung_wa" style="color:#133824;">No. WhatsApp</label>
              <input type="text" name="narahubung_wa" id="create_narahubung_wa" value="{{ old('narahubung_wa') }}"
                     class="form-control form-control-sm" maxlength="20" placeholder="08xxxxxxxxxx" style="border-radius:6px;">
            </div>

            <div class="col-12 pt-1">
              <div class="pb-1 border-bottom" style="border-color:#DCEBE1 !important;">
                <span class="small fw-bold text-uppercase" style="color:#23864B;letter-spacing:0.05em;">Pembina Teknis BPS</span>
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold" for="create_tim_pembina_bps" style="color:#133824;">Tim Pembina BPS</label>
              <input type="text" name="tim_pembina_bps" id="create_tim_pembina_bps" value="{{ old('tim_pembina_bps') }}"
                     class="form-control form-control-sm" maxlength="50" style="border-radius:6px;">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold" for="create_pembina_nama" style="color:#133824;">Nama Pembina</label>
              <input type="text" name="pembina_bps_nama" id="create_pembina_nama" value="{{ old('pembina_bps_nama') }}"
                     class="form-control form-control-sm" maxlength="60" style="border-radius:6px;">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold" for="create_pembina_nip" style="color:#133824;">NIP Pembina</label>
              <input type="text" name="pembina_bps_nip" id="create_pembina_nip" value="{{ old('pembina_bps_nip') }}"
                     class="form-control form-control-sm" maxlength="18" style="border-radius:6px;">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold" for="create_pembina_wa" style="color:#133824;">WA Pembina</label>
              <input type="text" name="pembina_bps_wa" id="create_pembina_wa" value="{{ old('pembina_bps_wa') }}"
                     class="form-control form-control-sm" maxlength="20" style="border-radius:6px;">
            </div>
            <div class="col-md-8 d-flex align-items-end">
              <div class="form-check">
                <input type="hidden" name="aktif" value="0">
                <input class="form-check-input" type="checkbox" name="aktif" value="1" id="create_aktif_opd" {{ old('aktif', '1') ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold" for="create_aktif_opd" style="color:#133824;">OPD Aktif</label>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer px-4 py-3" style="background:#F7FBF8;border-top:1px solid #DCEBE1;">
          <button type="button" class="btn btn-opd-outline btn-sm px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-opd-green btn-sm px-4">Simpan OPD</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif
