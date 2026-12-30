<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class ManajemenPenggunaController extends Controller
{
    private function opdTable(): ?string
    {
        if (Schema::hasTable('ms_opd')) {
            return 'ms_opd';
        }

        if (Schema::hasTable('ms_instansi_opd')) {
            return 'ms_instansi_opd';
        }

        return null;
    }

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

    private function canManage(Request $request): bool
    {
        return in_array($this->currentRoleName($request), ['SUPERADMIN', 'ADMIN_BPS'], true);
    }

    private function menuDefinitions(): array
    {
        return [
            ['key' => 'beranda', 'label' => 'Dashboard', 'desc' => 'Ringkasan metadata & progres OPD'],
            ['key' => 'master_opd', 'label' => 'Data OPD & Pembina', 'desc' => 'Master instansi OPD dan pembina BPS'],
            ['key' => 'master_periode', 'label' => 'Periode & Tenggat', 'desc' => 'Jadwal pengajuan & batas waktu'],
            ['key' => 'master_romantik', 'label' => 'Acuan Romantik', 'desc' => 'Referensi rekomendasi kegiatan statistik'],
            ['key' => 'manajemen_pengguna', 'label' => 'Manajemen Pengguna', 'desc' => 'Kelola akun NIP, role, dan hak akses'],
            ['key' => 'kegiatan', 'label' => 'Kegiatan Statistik', 'desc' => 'MS-Kegiatan, MS-Variabel, MS-Indikator'],
            ['key' => 'pemeriksaan', 'label' => 'Pemeriksaan & Revisi', 'desc' => 'Verifikasi Kominfo & ACC BPS'],
            ['key' => 'status_indah', 'label' => 'Status Entry INDAH', 'desc' => 'Monitoring manual entry INDAH'],
        ];
    }

    public function index(Request $request)
    {
        if (! $this->canManage($request)) {
            abort(403);
        }

        $q = trim((string) $request->query('q', ''));
        $roleFilter = (string) $request->query('id_role', '');
        $tab = $request->query('tab', 'data-pengguna') === 'hak-akses' ? 'hak-akses' : 'data-pengguna';
        $opdTable = $this->opdTable();

        $rows = collect();
        if (Schema::hasTable('ms_pengguna')) {
            $query = DB::table('ms_pengguna as u');

            $hasRoleJoin = Schema::hasTable('ms_role') && Schema::hasColumn('ms_pengguna', 'id_role');
            $hasOpdJoin = $opdTable !== null && Schema::hasColumn('ms_pengguna', 'id_opd');

            if ($hasRoleJoin) {
                $query->leftJoin('ms_role as r', 'u.id_role', '=', 'r.id_role');
            }
            if ($hasOpdJoin) {
                $query->leftJoin($opdTable . ' as o', 'u.id_opd', '=', 'o.id_opd');
            }

            $selects = ['u.*'];
            if ($hasRoleJoin) {
                $selects[] = 'r.nama_role as nama_role_join';
            }
            if ($hasOpdJoin) {
                $selects[] = 'o.nama_opd as nama_opd_join';
            }
            $query->select($selects);

            if (Schema::hasColumn('ms_pengguna', 'id_pengguna')) {
                $query->orderByDesc('u.id_pengguna');
            }

            if ($q !== '') {
                $query->where(function ($sub) use ($q, $hasOpdJoin) {
                    $sub->where('u.nama', 'like', "%{$q}%");
                    if (Schema::hasColumn('ms_pengguna', 'nip')) {
                        $sub->orWhere('u.nip', 'like', "%{$q}%");
                    }
                    if ($hasOpdJoin) {
                        $sub->orWhere('o.nama_opd', 'like', "%{$q}%");
                    }
                });
            }

            if ($roleFilter !== '' && Schema::hasColumn('ms_pengguna', 'id_role')) {
                $query->where('u.id_role', (int) $roleFilter);
            }

            $rows = $query->get();
        }

        $roles = Schema::hasTable('ms_role')
            ? DB::table('ms_role')->orderBy('id_role')->get()
            : collect();

        $opds = $opdTable !== null
            ? DB::table($opdTable)->orderBy('nama_opd')->get()
            : collect();

        $menuDefinitions = $this->menuDefinitions();
        $aksesMap = [];
        if (Schema::hasTable('ms_role_akses_menu')) {
            foreach (DB::table('ms_role_akses_menu')->get() as $a) {
                $aksesMap[(int) $a->id_role][(string) $a->menu_key] = (bool) $a->diizinkan;
            }
        }

        return view('manajemen_pengguna.index', [
            'rows' => $rows,
            'roles' => $roles,
            'opds' => $opds,
            'q' => $q,
            'roleFilter' => $roleFilter,
            'tab' => $tab,
            'menuDefinitions' => $menuDefinitions,
            'aksesMap' => $aksesMap,
            'canManage' => true,
        ]);
    }

    public function store(Request $request)
    {
        if (! $this->canManage($request)) {
            abort(403);
        }

        $data = $request->validate([
            'nip' => ['required', 'string', 'max:30', 'unique:ms_pengguna,nip'],
            'nama' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string', 'min:6', 'max:100'],
            'id_role' => ['required', 'integer'],
            'id_opd' => ['nullable', 'integer'],
            'aktif' => ['nullable'],
        ]);

        $now = now();
        $payload = [
            'nip' => trim($data['nip']),
            'nama' => trim($data['nama']),
            'password' => Hash::make($data['password']),
            'id_role' => (int) $data['id_role'],
        ];

        if (Schema::hasColumn('ms_pengguna', 'id_opd')) {
            $payload['id_opd'] = ! empty($data['id_opd']) ? (int) $data['id_opd'] : null;
        }
        if (Schema::hasColumn('ms_pengguna', 'status')) {
            $payload['status'] = $request->boolean('aktif', true) ? 'Aktif' : 'Tidak Aktif';
        } elseif (Schema::hasColumn('ms_pengguna', 'aktif')) {
            $payload['aktif'] = $request->boolean('aktif', true);
        }
        if (Schema::hasColumn('ms_pengguna', 'created_at')) {
            $payload['created_at'] = $now;
        }
        if (Schema::hasColumn('ms_pengguna', 'updated_at')) {
            $payload['updated_at'] = $now;
        }

        DB::table('ms_pengguna')->insert($payload);

        return redirect()->route('manajemen_pengguna.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        if (! $this->canManage($request)) {
            abort(403);
        }

        $existing = DB::table('ms_pengguna')->where('id_pengguna', $id)->first();
        if (! $existing) {
            return redirect()->route('manajemen_pengguna.index')
                ->with('error', 'Data pengguna tidak ditemukan.');
        }

        $data = $request->validate([
            'nip' => ['required', 'string', 'max:30', Rule::unique('ms_pengguna', 'nip')->ignore($id, 'id_pengguna')],
            'nama' => ['required', 'string', 'max:120'],
            'password' => ['nullable', 'string', 'min:6', 'max:100'],
            'id_role' => ['required', 'integer'],
            'id_opd' => ['nullable', 'integer'],
            'aktif' => ['nullable'],
        ]);

        $payload = [
            'nip' => trim($data['nip']),
            'nama' => trim($data['nama']),
            'id_role' => (int) $data['id_role'],
        ];

        if (Schema::hasColumn('ms_pengguna', 'id_opd')) {
            $payload['id_opd'] = ! empty($data['id_opd']) ? (int) $data['id_opd'] : null;
        }
        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }
        if (Schema::hasColumn('ms_pengguna', 'status')) {
            $payload['status'] = $request->boolean('aktif') ? 'Aktif' : 'Tidak Aktif';
        } elseif (Schema::hasColumn('ms_pengguna', 'aktif')) {
            $payload['aktif'] = $request->boolean('aktif');
        }
        if (Schema::hasColumn('ms_pengguna', 'updated_at')) {
            $payload['updated_at'] = now();
        }

        DB::table('ms_pengguna')->where('id_pengguna', $id)->update($payload);

        return redirect()->route('manajemen_pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id)
    {
        if (! $this->canManage($request)) {
            abort(403);
        }

        $currentId = (int) ($request->user()?->id_pengguna ?? 0);
        if ($currentId === $id) {
            return redirect()->route('manajemen_pengguna.index')
                ->with('error', 'Akun yang sedang dipakai login tidak bisa dihapus.');
        }

        $row = DB::table('ms_pengguna')->where('id_pengguna', $id)->first();
        if (! $row) {
            return redirect()->route('manajemen_pengguna.index')
                ->with('error', 'Data pengguna tidak ditemukan.');
        }

        DB::table('ms_pengguna')->where('id_pengguna', $id)->delete();

        return redirect()->route('manajemen_pengguna.index')
            ->with('deleted', "Pengguna {$row->nama} ({$row->nip}) berhasil dihapus.");
    }

    public function updateHakAkses(Request $request)
    {
        if (! $this->canManage($request)) {
            abort(403);
        }

        if (! Schema::hasTable('ms_role_akses_menu')) {
            return redirect()->route('manajemen_pengguna.index', ['tab' => 'hak-akses'])
                ->with('error', 'Tabel ms_role_akses_menu belum di-migrate.');
        }

        $matrix = (array) $request->input('matrix', []);
        $roleIds = Schema::hasTable('ms_role')
            ? DB::table('ms_role')->pluck('id_role')->map(fn ($v) => (int) $v)->all()
            : [];
        $validKeys = array_column($this->menuDefinitions(), 'key');
        $now = now();

        foreach ($roleIds as $roleId) {
            foreach ($validKeys as $key) {
                $allowed = ! empty($matrix[$roleId][$key]);
                DB::table('ms_role_akses_menu')->updateOrInsert(
                    ['id_role' => $roleId, 'menu_key' => $key],
                    ['diizinkan' => $allowed ? 1 : 0, 'updated_at' => $now, 'created_at' => $now]
                );
            }
        }

        return redirect()->route('manajemen_pengguna.index', ['tab' => 'hak-akses'])
            ->with('success', 'Matriks hak akses menu berhasil disimpan.');
    }
}
