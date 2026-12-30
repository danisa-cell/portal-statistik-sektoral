@if($canManage)
<div class="modal fade" id="modalTambahPengguna" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow" style="border-radius:8px;overflow:hidden;">
      <form method="POST" action="{{ route('manajemen_pengguna.store') }}">
        @csrf
        <div class="modal-header d-flex align-items-center justify-content-between px-4 py-3"
             style="background:linear-gradient(125deg,#23864B 0%,#34A060 100%);color:#fff;">
          <h6 class="modal-title text-white fw-bold mb-0">Tambah Pengguna</h6>
          <button type="button" class="bps-modal-close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label small fw-semibold">NIP (Login)</label>
            <input type="text" name="nip" class="form-control form-control-sm" maxlength="30" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control form-control-sm" maxlength="120" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Password Awal</label>
            <input type="password" name="password" class="form-control form-control-sm" minlength="6" required>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Role</label>
              <select name="id_role" class="form-select form-select-sm" required>
                @foreach($roles as $role)
                  <option value="{{ $role->id_role }}">{{ $role->nama_role }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Instansi / OPD (Opsional)</label>
              <select name="id_opd" class="form-select form-select-sm">
                <option value="">-- BPS / Kominfo --</option>
                @foreach($opds as $opd)
                  <option value="{{ $opd->id_opd }}">{{ $opd->nama_opd }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="form-check">
            <input type="hidden" name="aktif" value="0">
            <input type="checkbox" name="aktif" value="1" id="add_aktif_pengguna" class="form-check-input" checked>
            <label for="add_aktif_pengguna" class="form-check-label small">Aktif</label>
          </div>
        </div>
        <div class="modal-footer px-4 py-3" style="background:#F7FBF8;">
          <button type="button" class="btn btn-mp-outline btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-mp-green btn-sm px-4">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif
