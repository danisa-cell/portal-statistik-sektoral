<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class PengaturanAkunController extends Controller
{
    private function currentRoleName(Request $request): string
    {
        $user = $request->user();
        if (! $user) {
            return '';
        }

        if (Schema::hasTable('ms_role') && ! empty($user->id_role)) {
            $role = DB::table('ms_role')->where('id_role', $user->id_role)->value('nama_role');
            if ($role) {
                return strtoupper((string) $role);
            }
        }

        return strtoupper((string) ($user->role ?? 'SUPERADMIN'));
    }

    private function canImpersonate(Request $request): bool
    {
        return in_array($this->currentRoleName($request), ['SUPERADMIN', 'ADMIN_BPS'], true);
    }

    private function resolveOpdTable(): ?string
    {
        if (Schema::hasTable('ms_opd')) {
            return 'ms_opd';
        }

        if (Schema::hasTable('ms_instansi_opd')) {
            return 'ms_instansi_opd';
        }

        return null;
    }

    public function profil(Request $request)
    {
        $user = $request->user();
        $roleName = $this->currentRoleName($request);

        $namaOpd = 'BPS / Kominfo';
        $opdTable = $this->resolveOpdTable();
        if ($opdTable && Schema::hasColumn('ms_pengguna', 'id_opd') && ! empty($user->id_opd)) {
            $namaOpd = DB::table($opdTable)->where('id_opd', $user->id_opd)->value('nama_opd') ?? $namaOpd;
        }

        return view('pengaturan_akun.profil', [
            'user' => $user,
            'roleName' => $roleName,
            'namaOpd' => $namaOpd,
            'canImpersonate' => $this->canImpersonate($request),
        ]);
    }

    public function updateProfil(Request $request)
    {
        $user = $request->user();
        $idPengguna = (int) $user->id_pengguna;

        $rules = [
            'nama' => ['required', 'string', 'max:120'],
        ];
        if (Schema::hasColumn('ms_pengguna', 'email')) {
            $rules['email'] = ['nullable', 'email', 'max:100', Rule::unique('ms_pengguna', 'email')->ignore($idPengguna, 'id_pengguna')];
        }
        if (Schema::hasColumn('ms_pengguna', 'no_whatsapp')) {
            $rules['no_whatsapp'] = ['nullable', 'string', 'max:20'];
        }

        $data = $request->validate($rules);

        $payload = [
            'nama' => trim($data['nama']),
        ];
        if (Schema::hasColumn('ms_pengguna', 'email')) {
            $payload['email'] = ! empty($data['email']) ? trim($data['email']) : null;
        }
        if (Schema::hasColumn('ms_pengguna', 'no_whatsapp')) {
            $payload['no_whatsapp'] = ! empty($data['no_whatsapp']) ? trim($data['no_whatsapp']) : null;
        }
        if (Schema::hasColumn('ms_pengguna', 'updated_at')) {
            $payload['updated_at'] = now();
        }

        DB::table('ms_pengguna')->where('id_pengguna', $idPengguna)->update($payload);

        return redirect()->route('akun.profil')->with('success', 'Profil akun berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();
        $idPengguna = (int) $user->id_pengguna;

        $data = $request->validate([
            'password_saat_ini' => ['required', 'string'],
            'password_baru' => ['required', 'string', 'min:6', 'max:100', 'confirmed'],
        ]);

        $currentHash = (string) DB::table('ms_pengguna')->where('id_pengguna', $idPengguna)->value('password');
        if (! Hash::check($data['password_saat_ini'], $currentHash)) {
            return back()->withErrors(['password_saat_ini' => 'Password saat ini tidak sesuai.']);
        }

        $payload = ['password' => Hash::make($data['password_baru'])];
        if (Schema::hasColumn('ms_pengguna', 'updated_at')) {
            $payload['updated_at'] = now();
        }

        DB::table('ms_pengguna')->where('id_pengguna', $idPengguna)->update($payload);

        return redirect()->route('akun.profil')->with('success', 'Password berhasil diubah.');
    }

    public function impersonateIndex(Request $request)
    {
        if (! $this->canImpersonate($request) || $request->session()->has('impersonator_id')) {
            abort(403);
        }

        $q = trim((string) $request->query('q', ''));
        $currentId = (int) $request->user()->id_pengguna;
        $opdTable = $this->resolveOpdTable();
        $hasOpdJoin = $opdTable !== null && Schema::hasColumn('ms_pengguna', 'id_opd');
        $hasRoleJoin = Schema::hasTable('ms_role') && Schema::hasColumn('ms_pengguna', 'id_role');

        $query = DB::table('ms_pengguna as u');

        if ($hasRoleJoin) {
            $query->leftJoin('ms_role as r', 'u.id_role', '=', 'r.id_role');
        }
        if ($hasOpdJoin) {
            $query->leftJoin($opdTable . ' as o', 'u.id_opd', '=', 'o.id_opd');
        }

        $selects = ['u.*'];
        $selects[] = $hasRoleJoin ? 'r.nama_role as nama_role_join' : DB::raw("'SUPERADMIN' as nama_role_join");
        if ($hasOpdJoin) {
            $selects[] = 'o.nama_opd as nama_opd_join';
        }

        $query->select($selects)->orderByDesc('u.id_pengguna');

        if ($q !== '') {
            $query->where(function ($sub) use ($q, $hasRoleJoin, $hasOpdJoin) {
                $sub->where('u.nama', 'like', "%{$q}%")
                    ->orWhere('u.nip', 'like', "%{$q}%");

                if ($hasRoleJoin) {
                    $sub->orWhere('r.nama_role', 'like', "%{$q}%");
                }
                if ($hasOpdJoin) {
                    $sub->orWhere('o.nama_opd', 'like', "%{$q}%");
                }
            });
        }

        $users = $query->get();
        $roleCounts = $users->groupBy(fn ($u) => strtoupper((string) ($u->nama_role_join ?? 'LAINNYA')));

        return view('pengaturan_akun.impersonate', [
            'users' => $users,
            'currentId' => $currentId,
            'q' => $q,
            'roleCounts' => $roleCounts,
        ]);
    }

    public function impersonateStart(Request $request)
    {
        if (! $this->canImpersonate($request) || $request->session()->has('impersonator_id')) {
            abort(403);
        }

        $data = $request->validate([
            'target_id' => ['required', 'integer'],
        ]);

        $currentId = (int) $request->user()->id_pengguna;
        $targetId = (int) $data['target_id'];

        if ($currentId === $targetId) {
            return back()->with('error', 'Kamu sudah login sebagai akun tersebut.');
        }

        $target = DB::table('ms_pengguna')->where('id_pengguna', $targetId)->first();
        if (! $target) {
            return back()->with('error', 'Akun target tidak ditemukan.');
        }

        $request->session()->put('impersonator_id', $currentId);
        Auth::loginUsingId($targetId);
        $request->session()->regenerate();

        return redirect()->route('beranda')
            ->with('success', "Berhasil beralih profil ke {$target->nama} ({$target->nip}).");
    }

    public function impersonateStop(Request $request)
    {
        $impersonatorId = (int) $request->session()->pull('impersonator_id', 0);
        if ($impersonatorId <= 0) {
            return redirect()->route('beranda');
        }

        $admin = DB::table('ms_pengguna')->where('id_pengguna', $impersonatorId)->first();
        if (! $admin) {
            return redirect()->route('login');
        }

        Auth::loginUsingId($impersonatorId);
        $request->session()->regenerate();

        return redirect()->route('beranda')
            ->with('success', 'Kembali ke akun Admin BPS.');
    }
}
