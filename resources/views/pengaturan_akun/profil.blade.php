@extends('layouts.app')

@section('content')
@php
  $parts = preg_split('/\s+/', trim((string) ($user->nama ?? '')));
  $initials = strtoupper(
      mb_substr($parts[0] ?? 'A', 0, 1) . (isset($parts[1]) ? mb_substr($parts[1], 0, 1) : '')
  );
  $hasEmail = \Illuminate\Support\Facades\Schema::hasColumn('ms_pengguna', 'email');
  $hasWa = \Illuminate\Support\Facades\Schema::hasColumn('ms_pengguna', 'no_whatsapp');
  $isAktif = isset($user->status)
      ? (strtolower((string) $user->status) === 'aktif')
      : (bool) ($user->aktif ?? true);
@endphp

<style>
  .bps-prof-banner {
    background: #FFFFFF;
    color: #133824;
    border-radius: 6px;
    padding: 18px 22px;
    border: 1px solid #C5DEC9;
    border-left: 4px solid #23864B;
    box-shadow: 0 2px 8px rgba(19, 56, 36, 0.04);
  }
  .bps-prof-banner .bps-eyebrow {
    font-size: .70rem;
    font-weight: 700;
    letter-spacing: .07em;
    text-transform: uppercase;
    color: #23864B;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 6px;
  }
  .bps-prof-card {
    background: #FFFFFF;
    border: 1px solid #C5DEC9;
    border-top: 3px solid #23864B;
    border-radius: 6px;
    padding: 20px;
  }
  .bps-avatar {
    width: 82px;
    height: 82px;
    border-radius: 50%;
    background: #EAF6EE;
    border: 2px solid #8CC6A2;
    color: #1B6E3D;
    font-size: 1.65rem;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  .bps-sec-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    background: #F4FAF6;
    border: 1px solid #C5DEC9;
    border-radius: 6px;
    padding: 11px 14px;
    color: #133824;
    font-weight: 600;
    font-size: .88rem;
  }
  .bps-sec-row:hover {
    background: #E8F5EC;
    border-color: #23864B;
  }
  .bps-sec-left {
    display: inline-flex;
    align-items: center;
    gap: 10px;
  }
  .bps-key-badge {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: #E3F2E8;
    border: 1.5px solid #23864B;
    color: #165B33;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 1rem;
  }
  .bps-input-addon {
    background: #F4FAF6;
    border-color: #C5DEC9;
    color: #23864B;
  }
  .bps-form-control {
    border-color: #C5DEC9;
    border-radius: 6px;
  }
  .bps-form-control:focus {
    border-color: #23864B;
    box-shadow: 0 0 0 .2rem rgba(35, 134, 75, .15);
  }
  .btn-bps-primary {
    background: #23864B;
    color: #FFFFFF;
    border: 1px solid #1E7541;
    border-radius: 6px;
    font-weight: 600;
  }
  .btn-bps-primary:hover {
    background: #1E7541;
    color: #FFFFFF;
  }
  .btn-bps-cancel {
    background: #FFFFFF;
    color: #133824;
    border: 1px solid #C5DEC9;
    border-radius: 6px;
    font-weight: 600;
  }
  .bps-modal-pwd-header {
    background: #165B33 !important;
    color: #FFFFFF !important;
  }
  .bps-modal-pwd-header .modal-title {
    color: #FFFFFF !important;
  }
  .pwd-field::-ms-reveal,
  .pwd-field::-ms-clear,
  .pwd-field::-webkit-credentials-auto-fill-button {
    display: none !important;
  }
</style>

<div class="container-fluid py-3">
  {{-- Banner Header (gaya Manajemen Pengguna) --}}
  <div class="bps-prof-banner mb-3">
    <div class="bps-eyebrow">
      <i class="bx bx-id-card"></i> Pengaturan Akun · BPS Kota Madiun
    </div>
    <h4 class="mb-1 fw-bold" style="color:#133824;">Manajemen Profil Akses</h4>
    <div class="small text-muted">Pusat kendali identitas, NIP login, dan keamanan akun pada Portal Metadata Statistik Sektoral.</div>
  </div>

  {{-- Alert --}}
  @if(session('success') || session('error'))
    <div class="alert {{ session('error') ? 'alert-danger' : 'alert-success' }} py-2 px-3 small mb-3" style="border-radius:6px;">
      {{ session('error') ?? session('success') }}
    </div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger py-2 px-3 small mb-3" style="border-radius:6px;">
      <ul class="mb-0 ps-3">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="row g-3">
    {{-- Kolom Kiri: Ringkasan Akun & Keamanan --}}
    <div class="col-lg-4">
      <div class="bps-prof-card text-center h-100 d-flex flex-column justify-content-between">
        <div>
          <div class="bps-avatar mx-auto mb-3">{{ $initials }}</div>
          <h5 class="fw-bold mb-1" style="color:#133824;">{{ $user->nama }}</h5>
          <div class="small text-muted mb-2">NIP: <span class="fw-semibold text-dark">{{ $user->nip }}</span></div>

          <div class="d-flex justify-content-center flex-wrap gap-2 mb-3">
            <span class="badge px-3 py-2" style="background:#EAF6EE;color:#1B6E3D;border:1px solid #9AD0AE;">
              <i class="bx bx-shield-quarter me-1"></i> {{ $roleName }}
            </span>
            @if($isAktif)
              <span class="badge bg-success px-3 py-2">Aktif</span>
            @else
              <span class="badge bg-secondary px-3 py-2">Tidak Aktif</span>
            @endif
          </div>

          <div class="small text-muted border-top pt-3 mb-3" style="border-color:#E1EFE6!important;">
            <div class="text-uppercase fw-bold mb-1" style="font-size:.68rem;letter-spacing:.06em;color:#23864B;">Instansi / Unit</div>
            <div class="fw-semibold text-dark">{{ $namaOpd }}</div>
          </div>
        </div>

        <div class="text-start border-top pt-3" style="border-color:#E1EFE6!important;">
          <div class="text-uppercase fw-bold mb-2" style="font-size:.68rem;letter-spacing:.06em;color:#23864B;">Keamanan Akun</div>
          <button type="button" class="bps-sec-row" data-bs-toggle="modal" data-bs-target="#modalUbahPassword">
            <span class="bps-sec-left">
              <span class="bps-key-badge"><i class="bx bx-key"></i></span>
              <span>Ubah Kata Sandi</span>
            </span>
            <i class="bx bx-chevron-right fs-5"></i>
          </button>
        </div>
      </div>
    </div>

    {{-- Kolom Kanan: Form Identitas --}}
    <div class="col-lg-8">
      <div class="bps-prof-card h-100">
        <div class="d-flex align-items-center gap-2 pb-3 mb-3 border-bottom" style="border-color:#E1EFE6!important;">
          <i class="bx bx-edit fs-5" style="color:#23864B;"></i>
          <div>
            <h6 class="fw-bold mb-0" style="color:#133824;">Perbarui Data Identitas</h6>
            <small class="text-muted">NIP digunakan sebagai identitas login utama dan tidak dapat diubah mandiri.</small>
          </div>
        </div>

        <form method="POST" action="{{ route('akun.profil.update') }}" id="formProfilBps">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label class="form-label small fw-bold text-uppercase" style="color:#133824;">NIP (Login Utama)</label>
            <div class="input-group">
              <span class="input-group-text bps-input-addon"><i class="bx bx-id-card"></i></span>
              <input type="text" class="form-control bps-form-control bg-light" value="{{ $user->nip }}" readonly>
            </div>
          </div>

          <div class="mb-3">
            <label for="profil_nama" class="form-label small fw-bold text-uppercase" style="color:#133824;">Nama Lengkap <span class="text-danger">*</span></label>
            <div class="input-group">
              <span class="input-group-text bps-input-addon"><i class="bx bx-user"></i></span>
              <input type="text" id="profil_nama" name="nama" class="form-control bps-form-control"
                     value="{{ old('nama', $user->nama) }}" required>
            </div>
          </div>

          @if($hasEmail)
            <div class="mb-3">
              <label for="profil_email" class="form-label small fw-bold text-uppercase" style="color:#133824;">Alamat Email Terdaftar</label>
              <div class="input-group">
                <span class="input-group-text bps-input-addon"><i class="bx bx-envelope"></i></span>
                <input type="email" id="profil_email" name="email" class="form-control bps-form-control"
                       value="{{ old('email', $user->email) }}" placeholder="nama@bps.go.id / instansi.go.id">
              </div>
            </div>
          @endif

          @if($hasWa)
            <div class="mb-4">
              <label for="profil_wa" class="form-label small fw-bold text-uppercase" style="color:#133824;">Nomor WhatsApp Koordinasi</label>
              <div class="input-group">
                <span class="input-group-text bps-input-addon"><i class="bx bxl-whatsapp"></i></span>
                <input type="text" id="profil_wa" name="no_whatsapp" class="form-control bps-form-control"
                       value="{{ old('no_whatsapp', $user->no_whatsapp) }}" placeholder="08xxxxxxxxxx">
              </div>
            </div>
          @endif

          <div class="d-flex justify-content-end gap-2 pt-2 border-top" style="border-color:#E1EFE6!important;">
            <a href="{{ route('beranda') }}" class="btn btn-bps-cancel px-3 py-2">Batalkan</a>
            <button type="submit" class="btn btn-bps-primary px-4 py-2">
              <i class="bx bx-save me-1"></i> Simpan Pembaruan Profil
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

{{-- Modal Pembaruan Kata Sandi --}}
<div class="modal fade" id="modalUbahPassword" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="{{ route('akun.password.update') }}" class="modal-content border-0" style="border-radius:8px;overflow:hidden;">
      @csrf
      @method('PUT')

      <div class="modal-header bps-modal-pwd-header py-3 px-4">
        <h6 class="modal-title fw-bold mb-0">
          <i class="bx bx-lock-alt me-1" style="color:#D8F3E2;"></i> Pembaruan Kata Sandi
        </h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      <div class="modal-body p-4">
        <div class="alert py-2 px-3 small mb-3 d-flex align-items-start gap-2"
             style="background:#EAF6EE;border:1px solid #A7D9B9;color:#133824;border-radius:6px;">
          <i class="bx bx-info-circle fs-5 mt-0" style="color:#23864B;"></i>
          <div>Kata sandi minimal 6 karakter. Gunakan kombinasi huruf, angka, atau simbol agar aman.</div>
        </div>

        <div class="mb-3">
          <label class="form-label small fw-bold text-uppercase" style="color:#133824;">Kata Sandi Saat Ini <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text bps-input-addon"><i class="bx bx-lock"></i></span>
            <input type="password" name="password_saat_ini" autocomplete="current-password"
                   data-lpignore="true" data-1p-ignore="true"
                   class="form-control bps-form-control pwd-field"
                   placeholder="Masukkan sandi Anda saat ini" required>
            <button type="button" class="btn btn-outline-secondary btn-toggle-pwd" tabindex="-1" aria-label="Tampilkan sandi">
              <i class="bx bx-show"></i>
            </button>
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label small fw-bold text-uppercase" style="color:#133824;">Kata Sandi Baru <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text bps-input-addon"><i class="bx bx-key"></i></span>
            <input type="password" name="password_baru" autocomplete="new-password"
                   data-lpignore="true" data-1p-ignore="true"
                   class="form-control bps-form-control pwd-field"
                   placeholder="Buat sandi baru" required>
            <button type="button" class="btn btn-outline-secondary btn-toggle-pwd" tabindex="-1" aria-label="Tampilkan sandi">
              <i class="bx bx-show"></i>
            </button>
          </div>
        </div>

        <div class="mb-1">
          <label class="form-label small fw-bold text-uppercase" style="color:#133824;">Konfirmasi Sandi Baru <span class="text-danger">*</span></label>
          <div class="input-group">
            <span class="input-group-text bps-input-addon"><i class="bx bx-check-shield"></i></span>
            <input type="password" name="password_baru_confirmation" autocomplete="new-password"
                   data-lpignore="true" data-1p-ignore="true"
                   class="form-control bps-form-control pwd-field"
                   placeholder="Ulangi sandi baru" required>
            <button type="button" class="btn btn-outline-secondary btn-toggle-pwd" tabindex="-1" aria-label="Tampilkan sandi">
              <i class="bx bx-show"></i>
            </button>
          </div>
        </div>
      </div>

      <div class="modal-footer px-4 py-3 bg-light">
        <button type="button" class="btn btn-bps-cancel px-3" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-bps-primary px-4">
          <i class="bx bx-check-circle me-1"></i> Simpan Sandi Baru
        </button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.btn-toggle-pwd').forEach((btn) => {
    btn.addEventListener('click', () => {
      const input = btn.closest('.input-group')?.querySelector('.pwd-field');
      const icon = btn.querySelector('i');
      if (!input) return;
      const isPwd = input.type === 'password';
      input.type = isPwd ? 'text' : 'password';
      if (icon) icon.className = isPwd ? 'bx bx-hide' : 'bx bx-show';
    });
  });

  @if($errors->has('password_saat_ini') || $errors->has('password_baru'))
    const modalEl = document.getElementById('modalUbahPassword');
    if (modalEl && window.bootstrap && bootstrap.Modal) {
      bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
  @endif
});
</script>
@endsection
