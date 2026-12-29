<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class PeriodeTenggatController extends Controller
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

    private function canManage(Request $request): bool
    {
        return in_array($this->currentRoleName($request), ['SUPERADMIN', 'ADMIN_BPS'], true);
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $rows = collect();
        if (Schema::hasTable('ms_periode_metadata')) {
            $query = DB::table('ms_periode_metadata')
                ->orderByDesc('tahun')
                ->orderByDesc('id_periode');

            if ($q !== '') {
                $query->where(function ($sub) use ($q) {
                    $sub->where('kode_periode', 'like', "%{$q}%")
                        ->orWhere('nama_periode', 'like', "%{$q}%")
                        ->orWhere('tahun', 'like', "%{$q}%");
                });
            }

            if (in_array($status, ['draft', 'aktif', 'ditutup'], true)) {
                $query->where('status', $status);
            }

            $rows = $query->get();
        }

        return view('master.periode_tenggat', [
            'rows' => $rows,
            'q' => $q,
            'status' => $status,
            'canManage' => $this->canManage($request),
        ]);
    }

    public function store(Request $request)
    {
        if (! $this->canManage($request)) {
            abort(403);
        }

        $data = $request->validate([
            'kode_periode' => ['required', 'string', 'max:20', 'unique:ms_periode_metadata,kode_periode'],
            'tahun' => ['required', 'integer', 'min:2020', 'max:2099'],
            'nama_periode' => ['required', 'string', 'max:25'],
            'tgl_mulai_opd' => ['nullable', 'date'],
            'tgl_tenggat_opd' => ['nullable', 'date', 'after_or_equal:tgl_mulai_opd'],
            'tgl_tenggat_bps' => ['nullable', 'date'],
            'tgl_tenggat_indah' => ['nullable', 'date'],
            'toleransi_hari' => ['nullable', 'integer', 'min:0', 'max:60'],
            'status' => ['required', Rule::in(['draft', 'aktif', 'ditutup'])],
            'auto_lock' => ['nullable'],
            'aktif' => ['nullable'],
        ]);

        $now = now();
        $isAktifStatus = $data['status'] === 'aktif';
        $hasUpdatedAt = Schema::hasColumn('ms_periode_metadata', 'diperbarui_pada');

        DB::transaction(function () use ($request, $data, $now, $isAktifStatus, $hasUpdatedAt) {
            if ($isAktifStatus) {
                $update = ['status' => 'ditutup'];
                if ($hasUpdatedAt) {
                    $update['diperbarui_pada'] = $now;
                }
                DB::table('ms_periode_metadata')
                    ->where('status', 'aktif')
                    ->update($update);
            }

            $payload = [
                'kode_periode' => strtoupper(trim($data['kode_periode'])),
                'tahun' => (int) $data['tahun'],
                'nama_periode' => trim($data['nama_periode']),
                'tgl_mulai_opd' => $data['tgl_mulai_opd'] ?? null,
                'tgl_tenggat_opd' => $data['tgl_tenggat_opd'] ?? null,
                'tgl_tenggat_bps' => $data['tgl_tenggat_bps'] ?? null,
                'tgl_tenggat_indah' => $data['tgl_tenggat_indah'] ?? null,
                'toleransi_hari' => (int) ($data['toleransi_hari'] ?? 0),
                'auto_lock' => $request->boolean('auto_lock', true),
                'status' => $data['status'],
                'aktif' => $request->boolean('aktif', true),
            ];

            if (Schema::hasColumn('ms_periode_metadata', 'dibuat_pada')) {
                $payload['dibuat_pada'] = $now;
            }
            if ($hasUpdatedAt) {
                $payload['diperbarui_pada'] = $now;
            }

            DB::table('ms_periode_metadata')->insert($payload);
        });

        return redirect()->route('master.periode_tenggat.index')
            ->with('success', 'Periode & tenggat berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        if (! $this->canManage($request)) {
            abort(403);
        }

        $existing = DB::table('ms_periode_metadata')->where('id_periode', $id)->first();
        if (! $existing) {
            return redirect()->route('master.periode_tenggat.index')
                ->with('error', 'Data periode tidak ditemukan.');
        }

        $data = $request->validate([
            'kode_periode' => [
                'required', 'string', 'max:20',
                Rule::unique('ms_periode_metadata', 'kode_periode')->ignore($id, 'id_periode'),
            ],
            'tahun' => ['required', 'integer', 'min:2020', 'max:2099'],
            'nama_periode' => ['required', 'string', 'max:25'],
            'tgl_mulai_opd' => ['nullable', 'date'],
            'tgl_tenggat_opd' => ['nullable', 'date', 'after_or_equal:tgl_mulai_opd'],
            'tgl_tenggat_bps' => ['nullable', 'date'],
            'tgl_tenggat_indah' => ['nullable', 'date'],
            'toleransi_hari' => ['nullable', 'integer', 'min:0', 'max:60'],
            'status' => ['required', Rule::in(['draft', 'aktif', 'ditutup'])],
            'auto_lock' => ['nullable'],
            'aktif' => ['nullable'],
        ]);

        $now = now();
        $hasUpdatedAt = Schema::hasColumn('ms_periode_metadata', 'diperbarui_pada');

        DB::transaction(function () use ($request, $id, $data, $now, $hasUpdatedAt) {
            if ($data['status'] === 'aktif') {
                $reset = ['status' => 'ditutup'];
                if ($hasUpdatedAt) {
                    $reset['diperbarui_pada'] = $now;
                }
                DB::table('ms_periode_metadata')
                    ->where('id_periode', '!=', $id)
                    ->where('status', 'aktif')
                    ->update($reset);
            }

            $payload = [
                'kode_periode' => strtoupper(trim($data['kode_periode'])),
                'tahun' => (int) $data['tahun'],
                'nama_periode' => trim($data['nama_periode']),
                'tgl_mulai_opd' => $data['tgl_mulai_opd'] ?? null,
                'tgl_tenggat_opd' => $data['tgl_tenggat_opd'] ?? null,
                'tgl_tenggat_bps' => $data['tgl_tenggat_bps'] ?? null,
                'tgl_tenggat_indah' => $data['tgl_tenggat_indah'] ?? null,
                'toleransi_hari' => (int) ($data['toleransi_hari'] ?? 0),
                'auto_lock' => $request->boolean('auto_lock'),
                'status' => $data['status'],
                'aktif' => $request->boolean('aktif'),
            ];

            if ($hasUpdatedAt) {
                $payload['diperbarui_pada'] = $now;
            }

            DB::table('ms_periode_metadata')
                ->where('id_periode', $id)
                ->update($payload);
        });

        return redirect()->route('master.periode_tenggat.index')
            ->with('success', 'Periode & tenggat berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id)
    {
        if (! $this->canManage($request)) {
            abort(403);
        }

        $row = DB::table('ms_periode_metadata')->where('id_periode', $id)->first();
        if (! $row) {
            return redirect()->route('master.periode_tenggat.index')
                ->with('error', 'Data periode tidak ditemukan.');
        }

        $label = trim(($row->kode_periode ?? '') . ' - ' . ($row->nama_periode ?? ''), ' -');

        DB::table('ms_periode_metadata')->where('id_periode', $id)->delete();

        return redirect()->route('master.periode_tenggat.index')
            ->with('deleted', "Periode {$label} berhasil dihapus.");
    }
}
