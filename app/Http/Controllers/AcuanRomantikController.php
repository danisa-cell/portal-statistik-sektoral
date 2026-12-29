<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AcuanRomantikController extends Controller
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
        if (Schema::hasTable('ms_acuan_romantik')) {
            $query = DB::table('ms_acuan_romantik')
                ->orderByDesc('tahun')
                ->orderByDesc('id_romantik');

            if ($q !== '') {
                $query->where(function ($sub) use ($q) {
                    $sub->where('kode_romantik', 'like', "%{$q}%")
                        ->orWhere('judul_kegiatan', 'like', "%{$q}%")
                        ->orWhere('instansi_opd', 'like', "%{$q}%");
                });
            }

            if (in_array($status, ['Terdaftar', 'Disetujui', 'Revisi'], true)) {
                $query->where('status_rekomendasi', $status);
            }

            $rows = $query->get();
        }

        return view('master.acuan_romantik', [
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
            'kode_romantik' => ['required', 'string', 'max:30', 'unique:ms_acuan_romantik,kode_romantik'],
            'tahun' => ['nullable', 'integer', 'min:2020', 'max:2099'],
            'judul_kegiatan' => ['required', 'string', 'max:150'],
            'instansi_opd' => ['nullable', 'string', 'max:120'],
            'status_rekomendasi' => ['required', Rule::in(['Terdaftar', 'Disetujui', 'Revisi'])],
            'link_dokumen' => ['nullable', 'url', 'max:100'],
            'file_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'catatan' => ['nullable', 'string'],
            'aktif' => ['nullable'],
        ]);

        $now = now();
        $filePdfPath = null;
        if ($request->hasFile('file_pdf')) {
            $filePdfPath = $request->file('file_pdf')->store('romantik', 'public');
        }

        $payload = [
            'kode_romantik' => strtoupper(trim($data['kode_romantik'])),
            'tahun' => ! empty($data['tahun']) ? (int) $data['tahun'] : (int) date('Y'),
            'judul_kegiatan' => trim($data['judul_kegiatan']),
            'instansi_opd' => isset($data['instansi_opd']) ? trim((string) $data['instansi_opd']) : null,
            'status_rekomendasi' => $data['status_rekomendasi'],
            'link_dokumen' => isset($data['link_dokumen']) ? trim((string) $data['link_dokumen']) : null,
            'catatan' => isset($data['catatan']) ? trim((string) $data['catatan']) : null,
            'aktif' => $request->boolean('aktif', true),
        ];

        if (Schema::hasColumn('ms_acuan_romantik', 'file_pdf')) {
            $payload['file_pdf'] = $filePdfPath;
        }
        if (Schema::hasColumn('ms_acuan_romantik', 'dibuat_pada')) {
            $payload['dibuat_pada'] = $now;
        }
        if (Schema::hasColumn('ms_acuan_romantik', 'diperbarui_pada')) {
            $payload['diperbarui_pada'] = $now;
        }

        DB::table('ms_acuan_romantik')->insert($payload);

        return redirect()->route('master.acuan_romantik.index')
            ->with('success', 'Acuan Romantik berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        if (! $this->canManage($request)) {
            abort(403);
        }

        $existing = DB::table('ms_acuan_romantik')->where('id_romantik', $id)->first();
        if (! $existing) {
            return redirect()->route('master.acuan_romantik.index')
                ->with('error', 'Data acuan Romantik tidak ditemukan.');
        }

        $data = $request->validate([
            'kode_romantik' => [
                'required', 'string', 'max:30',
                Rule::unique('ms_acuan_romantik', 'kode_romantik')->ignore($id, 'id_romantik'),
            ],
            'tahun' => ['nullable', 'integer', 'min:2020', 'max:2099'],
            'judul_kegiatan' => ['required', 'string', 'max:150'],
            'instansi_opd' => ['nullable', 'string', 'max:120'],
            'status_rekomendasi' => ['required', Rule::in(['Terdaftar', 'Disetujui', 'Revisi'])],
            'link_dokumen' => ['nullable', 'url', 'max:100'],
            'file_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'catatan' => ['nullable', 'string'],
            'aktif' => ['nullable'],
        ]);

        $payload = [
            'kode_romantik' => strtoupper(trim($data['kode_romantik'])),
            'tahun' => ! empty($data['tahun']) ? (int) $data['tahun'] : (int) date('Y'),
            'judul_kegiatan' => trim($data['judul_kegiatan']),
            'instansi_opd' => isset($data['instansi_opd']) ? trim((string) $data['instansi_opd']) : null,
            'status_rekomendasi' => $data['status_rekomendasi'],
            'link_dokumen' => isset($data['link_dokumen']) ? trim((string) $data['link_dokumen']) : null,
            'catatan' => isset($data['catatan']) ? trim((string) $data['catatan']) : null,
            'aktif' => $request->boolean('aktif'),
        ];

        if ($request->hasFile('file_pdf') && Schema::hasColumn('ms_acuan_romantik', 'file_pdf')) {
            if (! empty($existing->file_pdf)) {
                Storage::disk('public')->delete($existing->file_pdf);
            }
            $payload['file_pdf'] = $request->file('file_pdf')->store('romantik', 'public');
        }

        if (Schema::hasColumn('ms_acuan_romantik', 'diperbarui_pada')) {
            $payload['diperbarui_pada'] = now();
        }

        DB::table('ms_acuan_romantik')->where('id_romantik', $id)->update($payload);

        return redirect()->route('master.acuan_romantik.index')
            ->with('success', 'Acuan Romantik berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id)
    {
        if (! $this->canManage($request)) {
            abort(403);
        }

        $row = DB::table('ms_acuan_romantik')->where('id_romantik', $id)->first();
        if (! $row) {
            return redirect()->route('master.acuan_romantik.index')
                ->with('error', 'Data acuan Romantik tidak ditemukan.');
        }

        if (! empty($row->file_pdf)) {
            Storage::disk('public')->delete($row->file_pdf);
        }

        $label = trim(($row->kode_romantik ?? '') . ' - ' . ($row->judul_kegiatan ?? ''), ' -');
        DB::table('ms_acuan_romantik')->where('id_romantik', $id)->delete();

        return redirect()->route('master.acuan_romantik.index')
            ->with('deleted', "Acuan {$label} berhasil dihapus.");
    }
}
