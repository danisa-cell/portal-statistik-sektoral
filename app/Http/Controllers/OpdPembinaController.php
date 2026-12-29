<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OpdPembinaController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');

        $rows = DB::table('ms_opd')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('kode_opd', 'like', "%{$q}%")
                        ->orWhere('nama_opd', 'like', "%{$q}%")
                        ->orWhere('pembina_bps_nama', 'like', "%{$q}%")
                        ->orWhere('pembina_bps_nip', 'like', "%{$q}%");
                });
            })
            ->when($status === 'aktif', fn ($query) => $query->where('aktif', 1))
            ->when($status === 'nonaktif', fn ($query) => $query->where('aktif', 0))
            ->orderBy('nama_opd')
            ->get();

        return view('master.opd_pembina', [
            'rows' => $rows,
            'q' => $q,
            'status' => $status,
            'canManage' => $this->canManage(),
        ]);
    }

    public function store(Request $request)
    {
        $this->ensureCanManage();

        $data = $request->validate([
            'kode_opd' => ['required', 'string', 'max:40', 'unique:ms_opd,kode_opd'],
            'nama_opd' => ['required', 'string', 'max:200'],
            'alamat_opd' => ['nullable', 'string', 'max:255'],
            'email_opd' => ['nullable', 'email', 'max:150'],
            'pembina_bps_nama' => ['nullable', 'string', 'max:150'],
            'pembina_bps_nip' => ['nullable', 'string', 'max:40'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        DB::table('ms_opd')->insert([
            'kode_opd' => trim($data['kode_opd']),
            'nama_opd' => trim($data['nama_opd']),
            'alamat_opd' => $data['alamat_opd'] ?? null,
            'email_opd' => $data['email_opd'] ?? null,
            'pembina_bps_nama' => $data['pembina_bps_nama'] ?? null,
            'pembina_bps_nip' => $data['pembina_bps_nip'] ?? null,
            'aktif' => $request->boolean('aktif', true),
            'dibuat_pada' => now(),
            'diperbarui_pada' => now(),
        ]);

        return redirect()
            ->route('master.opd_pembina.index')
            ->with('success', 'Data OPD & Pembina berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $this->ensureCanManage();

        $existing = DB::table('ms_opd')->where('id_opd', $id)->first();
        abort_if(!$existing, 404, 'Data OPD tidak ditemukan.');

        $data = $request->validate([
            'kode_opd' => ['required', 'string', 'max:40', 'unique:ms_opd,kode_opd,' . $id . ',id_opd'],
            'nama_opd' => ['required', 'string', 'max:200'],
            'alamat_opd' => ['nullable', 'string', 'max:255'],
            'email_opd' => ['nullable', 'email', 'max:150'],
            'pembina_bps_nama' => ['nullable', 'string', 'max:150'],
            'pembina_bps_nip' => ['nullable', 'string', 'max:40'],
            'aktif' => ['nullable', 'boolean'],
        ]);

        DB::table('ms_opd')
            ->where('id_opd', $id)
            ->update([
                'kode_opd' => trim($data['kode_opd']),
                'nama_opd' => trim($data['nama_opd']),
                'alamat_opd' => $data['alamat_opd'] ?? null,
                'email_opd' => $data['email_opd'] ?? null,
                'pembina_bps_nama' => $data['pembina_bps_nama'] ?? null,
                'pembina_bps_nip' => $data['pembina_bps_nip'] ?? null,
                'aktif' => $request->boolean('aktif', false),
                'diperbarui_pada' => now(),
            ]);

        return redirect()
            ->route('master.opd_pembina.index')
            ->with('success', "OPD \"{$data['nama_opd']}\" berhasil diperbarui.");
    }

    public function destroy($id)
    {
        $this->ensureCanManage();

        $existing = DB::table('ms_opd')->where('id_opd', $id)->first();
        abort_if(!$existing, 404, 'Data OPD tidak ditemukan.');

        $dipakai = DB::table('tr_pengajuan_metadata')->where('id_opd', $id)->exists();
        if ($dipakai) {
            return back()->with('error', 'OPD tidak bisa dihapus karena sudah memiliki riwayat pengajuan metadata.');
        }

        DB::table('ms_opd')->where('id_opd', $id)->delete();

        return redirect()
            ->route('master.opd_pembina.index')
            ->with('success', "OPD \"{$existing->nama_opd}\" berhasil dihapus.");
    }

    private function canManage(): bool
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        $role = '';
        if (!empty($user->id_role)) {
            $role = (string) (DB::table('ms_role')->where('id_role', $user->id_role)->value('nama_role') ?? '');
        }
        if ($role === '' && !empty($user->role_kode)) {
            $role = (string) $user->role_kode;
        }

        return in_array(strtoupper($role), ['SUPERADMIN', 'ADMIN_BPS'], true);
    }

    private function ensureCanManage(): void
    {
        abort_unless($this->canManage(), 403, 'Hanya Admin BPS / Superadmin yang dapat mengubah Data OPD & Pembina.');
    }
}
