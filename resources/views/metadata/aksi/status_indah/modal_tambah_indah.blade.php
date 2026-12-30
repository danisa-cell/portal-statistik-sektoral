@if($canManageIndah)
<div class="modal fade" id="modalTambahIndah" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow" style="border-radius:8px;overflow:hidden;">
      <form method="POST" action="{{ route('metadata.indah.store') }}">
        @csrf
        <div class="modal-header d-flex align-items-center justify-content-between px-4 py-3"
             style="background:linear-gradient(125deg,#23864B 0%,#34A060 100%);color:#fff;">
          <h6 class="modal-title text-white fw-bold mb-0">Catat Status Entry INDAH</h6>
          <button type="button" class="bps-modal-close" data-bs-dismiss="modal" aria-label="Tutup">&times;</button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Pengajuan (Sudah ACC BPS)</label>
            <select name="id_pengajuan" class="form-select form-select-sm" required>
              <option value="">-- Pilih Pengajuan --</option>
              @foreach($pengajuanAccOptions as $opt)
                <option value="{{ $opt->id_pengajuan }}">
                  #{{ $opt->id_pengajuan }} — {{ $opt->judul_kegiatan ?? $opt->nama_kegiatan ?? 'Metadata' }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Status Entry INDAH</label>
            <select name="status_indah" class="form-select form-select-sm" required>
              <option value="proses_entry">Proses Entry</option>
              <option value="selesai_entry">Selesai Entry</option>
              <option value="kendala">Kendala</option>
              <option value="belum_entry">Belum Entry</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">ID / Kode Referensi INDAH (Opsional)</label>
            <input type="text" name="id_indah_referensi" class="form-control form-control-sm" maxlength="60">
          </div>
          <div>
            <label class="form-label small fw-semibold">Catatan Monitoring INDAH</label>
            <textarea name="catatan_indah" rows="2" class="form-control form-control-sm"></textarea>
          </div>
        </div>
        <div class="modal-footer px-4 py-3" style="background:#F7FBF8;">
          <button type="button" class="btn btn-outline-success btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm text-white fw-semibold px-4" style="background:#258A4E;border-radius:6px;">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif
