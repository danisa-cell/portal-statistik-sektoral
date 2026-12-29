<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'nip'      => ['required', 'string', 'max:45'],
            'password' => ['required', 'string', 'max:64'],
        ], [
            'nip.required'      => 'NIP wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $identitas = trim($credentials['nip']);
        $remember  = $request->boolean('remember');

        // 1. Cari akun berdasarkan NIP (fallback email jika format email valid)
        $pengguna = Pengguna::query()
            ->where('nip', $identitas)
            ->when(
                filter_var($identitas, FILTER_VALIDATE_EMAIL),
                fn ($query) => $query->orWhere('email', $identitas)
            )
            ->first();

        // 2. Verifikasi kredensial
        if (! $pengguna || ! Hash::check($credentials['password'], (string) $pengguna->password)) {
            return back()
                ->withInput($request->only('nip', 'remember'))
                ->withErrors(['nip' => 'NIP atau kata sandi tidak sesuai.']);
        }

        // 3. Cek status aktif sesuai alur UC01
        if ($pengguna->status !== 'Aktif') {
            return back()
                ->withInput($request->only('nip', 'remember'))
                ->withErrors(['nip' => 'Akun tidak aktif. Hubungi Admin BPS Kota Madiun.']);
        }

        Auth::login($pengguna, $remember);
        $request->session()->regenerate();

        // 4. Catat riwayat login ke tr_log_audit (tidak memblokir login jika gagal)
        try {
            DB::table('tr_log_audit')->insert([
                'id_pengguna' => $pengguna->id_pengguna,
                'aksi'        => 'Login',
                'tabel'       => 'ms_pengguna',
                'id_record'   => (string) $pengguna->id_pengguna,
                'ip_address'  => $request->ip(),
                'user_agent'  => mb_substr((string) $request->userAgent(), 0, 100),
                'created_at'  => now(),
            ]);
        } catch (\Throwable $e) {
            Log::warning('Gagal mencatat audit log login: ' . $e->getMessage());
        }

        // 5. Identifikasi peran dari ms_role dan arahkan ke beranda
        $role = strtoupper((string) (
            DB::table('ms_role')
                ->where('id_role', $pengguna->id_role)
                ->value('nama_role') ?? ''
        ));

        $targetRoute = route('beranda');

        return match ($role) {
            'SUPERADMIN', 'ADMIN_BPS' => redirect()->intended($targetRoute),
            'ADMIN_KOMINFO'           => redirect()->intended($targetRoute),
            'ADMIN_OPD'               => redirect()->intended($targetRoute),
            default                   => redirect()->intended($targetRoute),
        };
    }

    public function logout(Request $request): RedirectResponse
    {
        $idPengguna = Auth::id();

        if ($idPengguna) {
            try {
                DB::table('tr_log_audit')->insert([
                    'id_pengguna' => $idPengguna,
                    'aksi'        => 'Logout',
                    'tabel'       => 'ms_pengguna',
                    'id_record'   => (string) $idPengguna,
                    'ip_address'  => $request->ip(),
                    'user_agent'  => mb_substr((string) $request->userAgent(), 0, 100),
                    'created_at'  => now(),
                ]);
            } catch (\Throwable $e) {
                Log::warning('Gagal mencatat audit log logout: ' . $e->getMessage());
            }
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
