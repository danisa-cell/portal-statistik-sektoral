@if($canManage)
<div class="modal fade" id="modalEditPengguna" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow" style="border-radius:8px;overflow:hidden;">
      <form id="formEditPengguna" method="POST" action="">
        @csrf @method('PUT')
        <div class="modal-header d-flex align-items-center justify-content-between px-4 py-3"
             style="background:linear-gradient(125deg,#23864B 0%,#34A060 100%);color:#fff;">
          <h6 class="modal-title text-white fw-bold mb-0">Edit Pengguna</h6>
          <button type="button" class="bps-modal-close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label small fw-semibold">NIP (Login)</label>
            <input type="text" name="nip" id="edit_nip_pengguna" class="form-control form-control-sm" maxlength="30" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Nama Lengkap</label>
            <input type="text" name="nama" id="edit_nama_pengguna" class="form-control form-control-sm" maxlength="120" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Password Baru (Kosongkan jika tidak diganti)</label>
            <input type="password" name="password" id="edit_password_pengguna" class="form-control form-control-sm" minlength="6">
          </div>
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Role</label>
              <select name="id_role" id="edit_id_role_pengguna" class="form-select form-select-sm" required>
                @foreach($roles as $role)
                  <option value="{{ $role->id_role }}">{{ $role->nama_role }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Instansi / OPD (Opsional)</label>
              <select name="id_opd" id="edit_id_opd_pengguna" class="form-select form-select-sm">
                <option value="">-- BPS / Kominfo --</option>
                @foreach($opds as $opd)
                  <option value="{{ $opd->id_opd }}">{{ $opd->nama_opd }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="form-check">
            <input type="hidden" name="aktif" value="0">
            <input type="checkbox" name="aktif" value="1" id="edit_aktif_pengguna" class="form-check-input">
            <label for="edit_aktif_pengguna" class="form-check-label small">Aktif</label>
          </div>
        </div>
        <div class="modal-footer px-4 py-3" style="background:#F7FBF8;">
          <button type="button" class="btn btn-mp-outline btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-mp-green btn-sm px-4">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif
