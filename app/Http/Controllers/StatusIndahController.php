<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class StatusIndahController extends Controller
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

    private function canManageIndah(Request $request): bool
    {
        return in_array($this->currentRoleName($request), ['SUPERADMIN', 'ADMIN_KOMINFO', 'ADMIN_BPS'], true);
    }

    private function canOverrideAcc(Request $request): bool
    {
        return in_array($this->currentRoleName($request), ['SUPERADMIN', 'ADMIN_BPS'], true);
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $statusIndah = trim((string) $request->query('status_indah', ''));

        $rows = collect();
        $pengajuanAccOptions = collect();

        if (Schema::hasTable('tr_pengajuan_metadata')) {
            $hasOpdJoin = Schema::hasTable('ms_instansi_opd') && Schema::hasColumn('tr_pengajuan_metadata', 'id_opd');

            $query = DB::table('tr_pengajuan_metadata as p');
            if ($hasOpdJoin) {
                $query->leftJoin('ms_instansi_opd as o', 'p.id_opd', '=', 'o.id_opd');
            }

            $selects = ['p.*'];
            if ($hasOpdJoin) {
                $selects[] = 'o.nama_opd as nama_opd_join';
            }
            $query->select($selects);

            if (Schema::hasColumn('tr_pengajuan_metadata', 'id_pengajuan')) {
                $query->orderByDesc('p.id_pengajuan');
            }

            if ($q !== '') {
                $query->where(function ($sub) use ($q, $hasOpdJoin) {
                    $first = true;
                    if (Schema::hasColumn('tr_pengajuan_metadata', 'judul_kegiatan')) {
                        $sub->where('p.judul_kegiatan', 'like', "%{$q}%");
                        $first = false;
                    } elseif (Schema::hasColumn('tr_pengajuan_metadata', 'nama_kegiatan')) {
                        $sub->where('p.nama_kegiatan', 'like', "%{$q}%");
                        $first = false;
                    }
                    if ($hasOpdJoin) {
                        $first ? $sub->where('o.nama_opd', 'like', "%{$q}%") : $sub->orWhere('o.nama_opd', 'like', "%{$q}%");
                    }
                });
            }

            if ($statusIndah !== '' && Schema::hasColumn('tr_pengajuan_metadata', 'status_indah')) {
                $query->where('p.status_indah', $statusIndah);
            }

            $rows = $query->get();

            $optQuery = DB::table('tr_pengajuan_metadata');
            if (! $this->canOverrideAcc($request)) {
                if (Schema::hasColumn('tr_pengajuan_metadata', 'status_verifikasi')) {
                    $optQuery->where('status_verifikasi', 'disetujui');
                } elseif (Schema::hasColumn('tr_pengajuan_metadata', 'status')) {
                    $optQuery->where('status', 'disetujui');
                }
            }
            if (Schema::hasColumn('tr_pengajuan_metadata', 'id_pengajuan')) {
                $optQuery->orderByDesc('id_pengajuan');
            }
            $pengajuanAccOptions = $optQuery->get();
        }

        return view('metadata.status_indah', [
            'rows' => $rows,
            'pengajuanAccOptions' => $pengajuanAccOptions,
            'q' => $q,
            'statusIndah' => $statusIndah,
            'canManageIndah' => $this->canManageIndah($request),
            'canOverrideIndahAcc' => $this->canOverrideAcc($request),
        ]);
    }

    public function store(Request $request)
    {
        if (! $this->canManageIndah($request)) {
            abort(403);
        }

        if (! Schema::hasTable('tr_pengajuan_metadata')) {
            return redirect()->route('metadata.indah.index')
                ->with('error', 'Tabel pengajuan metadata belum tersedia.');
        }

        $data = $request->validate([
            'id_pengajuan' => ['required', 'integer', 'exists:tr_pengajuan_metadata,id_pengajuan'],
            'status_indah' => ['required', Rule::in(['belum_entry', 'proses_entry', 'selesai_entry', 'kendala'])],
            'id_indah_referensi' => ['nullable', 'string', 'max:60'],
            'catatan_indah' => ['nullable', 'string', 'max:1000'],
        ]);

        $row = DB::table('tr_pengajuan_metadata')->where('id_pengajuan', (int) $data['id_pengajuan'])->first();
        if (! $row) {
            return redirect()->route('metadata.indah.index')
                ->with('error', 'Data pengajuan metadata tidak ditemukan.');
        }

        $statusVerifikasi = (string) ($row->status_verifikasi ?? $row->status ?? '');
        if ($statusVerifikasi !== 'disetujui' && ! $this->canOverrideAcc($request)) {
            return redirect()->route('metadata.indah.index')
                ->with('error', 'Pengajuan belum mendapat ACC BPS sehingga belum bisa dicatat ke Status Entry INDAH.');
        }

        $now = now();
        $update = [];
        if (Schema::hasColumn('tr_pengajuan_metadata', 'status_indah')) {
            $update['status_indah'] = $data['status_indah'];
        }
        if (Schema::hasColumn('tr_pengajuan_metadata', 'id_indah_referensi')) {
            $update['id_indah_referensi'] = trim((string) ($data['id_indah_referensi'] ?? '')) ?: null;
        }
        if (Schema::hasColumn('tr_pengajuan_metadata', 'catatan_indah')) {
            $update['catatan_indah'] = trim((string) ($data['catatan_indah'] ?? '')) ?: null;
        }
        if (Schema::hasColumn('tr_pengajuan_metadata', 'tanggal_entry_indah')) {
            $update['tanggal_entry_indah'] = $now;
        }
        if (Schema::hasColumn('tr_pengajuan_metadata', 'updated_at')) {
            $update['updated_at'] = $now;
        }

        if (! empty($update)) {
            DB::table('tr_pengajuan_metadata')->where('id_pengajuan', $row->id_pengajuan)->update($update);
        }

        $suffix = ($statusVerifikasi !== 'disetujui' && $this->canOverrideAcc($request))
            ? ' (override Superadmin/BPS sebelum ACC)'
            : '';

        return redirect()->route('metadata.indah.index')
            ->with('success', "Catatan Status Entry INDAH untuk pengajuan #{$row->id_pengajuan} berhasil disimpan{$suffix}.");
    }

    public function update(Request $request, int $id)
    {
        if (! $this->canManageIndah($request)) {
            abort(403);
        }

        if (! Schema::hasTable('tr_pengajuan_metadata')) {
            return redirect()->route('metadata.indah.index')
                ->with('error', 'Tabel pengajuan metadata belum tersedia.');
        }

        $row = DB::table('tr_pengajuan_metadata')->where('id_pengajuan', $id)->first();
        if (! $row) {
            return redirect()->route('metadata.indah.index')
                ->with('error', 'Data pengajuan metadata tidak ditemukan.');
        }

        $statusVerifikasi = (string) ($row->status_verifikasi ?? $row->status ?? '');
        if ($statusVerifikasi !== 'disetujui' && ! $this->canOverrideAcc($request)) {
            return redirect()->route('metadata.indah.index')
                ->with('error', 'Belum bisa update Status Entry INDAH karena pengajuan belum mendapat ACC BPS.');
        }

        $data = $request->validate([
            'status_indah' => ['required', Rule::in(['belum_entry', 'proses_entry', 'selesai_entry', 'kendala'])],
            'id_indah_referensi' => ['nullable', 'string', 'max:60'],
            'catatan_indah' => ['nullable', 'string', 'max:1000'],
        ]);

        $now = now();
        $update = [];
        if (Schema::hasColumn('tr_pengajuan_metadata', 'status_indah')) {
            $update['status_indah'] = $data['status_indah'];
        }
        if (Schema::hasColumn('tr_pengajuan_metadata', 'id_indah_referensi')) {
            $update['id_indah_referensi'] = trim((string) ($data['id_indah_referensi'] ?? '')) ?: null;
        }
        if (Schema::hasColumn('tr_pengajuan_metadata', 'catatan_indah')) {
            $update['catatan_indah'] = trim((string) ($data['catatan_indah'] ?? '')) ?: null;
        }
        if (Schema::hasColumn('tr_pengajuan_metadata', 'tanggal_entry_indah')) {
            $update['tanggal_entry_indah'] = $data['status_indah'] === 'selesai_entry' ? $now : ($row->tanggal_entry_indah ?? $now);
        }
        if (Schema::hasColumn('tr_pengajuan_metadata', 'updated_at')) {
            $update['updated_at'] = $now;
        }

        if (! empty($update)) {
            DB::table('tr_pengajuan_metadata')->where('id_pengajuan', $id)->update($update);
        }

        $suffix = ($statusVerifikasi !== 'disetujui' && $this->canOverrideAcc($request))
            ? ' (override Superadmin/BPS sebelum ACC)'
            : '';

        return redirect()->route('metadata.indah.index')
            ->with('success', "Status Entry INDAH untuk pengajuan #{$id} berhasil diperbarui{$suffix}.");
    }

    public function destroy(Request $request, int $id)
    {
        if (! $this->canManageIndah($request)) {
            abort(403);
        }

        if (! Schema::hasTable('tr_pengajuan_metadata')) {
            return redirect()->route('metadata.indah.index')
                ->with('error', 'Tabel pengajuan metadata belum tersedia.');
        }

        $row = DB::table('tr_pengajuan_metadata')->where('id_pengajuan', $id)->first();
        if (! $row) {
            return redirect()->route('metadata.indah.index')
                ->with('error', 'Data pengajuan metadata tidak ditemukan.');
        }

        $update = [];
        if (Schema::hasColumn('tr_pengajuan_metadata', 'status_indah')) {
            $update['status_indah'] = 'belum_entry';
        }
        if (Schema::hasColumn('tr_pengajuan_metadata', 'id_indah_referensi')) {
            $update['id_indah_referensi'] = null;
        }
        if (Schema::hasColumn('tr_pengajuan_metadata', 'catatan_indah')) {
            $update['catatan_indah'] = null;
        }
        if (Schema::hasColumn('tr_pengajuan_metadata', 'tanggal_entry_indah')) {
            $update['tanggal_entry_indah'] = null;
        }
        if (Schema::hasColumn('tr_pengajuan_metadata', 'updated_at')) {
            $update['updated_at'] = now();
        }

        if (! empty($update)) {
            DB::table('tr_pengajuan_metadata')->where('id_pengajuan', $id)->update($update);
        }

        return redirect()->route('metadata.indah.index')
            ->with('deleted', "Catatan Entry INDAH untuk pengajuan #{$id} direset ke Belum Entry.");
    }
}
