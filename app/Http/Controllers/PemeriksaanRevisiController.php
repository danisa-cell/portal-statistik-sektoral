<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class PemeriksaanRevisiController extends Controller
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
                return str_replace(' ', '_', strtoupper(trim((string) $role)));
            }
        }

        return str_replace(' ', '_', strtoupper(trim((string) ($user->role ?? ''))));
    }

    private function canReview(Request $request): bool
    {
        return in_array($this->currentRoleName($request), ['SUPERADMIN', 'ADMIN_BPS', 'ADMIN_KOMINFO'], true);
    }

    private function isBpsOrSuper(Request $request): bool
    {
        return in_array($this->currentRoleName($request), ['SUPERADMIN', 'ADMIN_BPS'], true);
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $rows = collect();
        if (Schema::hasTable('tr_pengajuan_metadata')) {
            $query = DB::table('tr_pengajuan_metadata as p');

            $hasOpdJoin = Schema::hasTable('ms_instansi_opd') && Schema::hasColumn('tr_pengajuan_metadata', 'id_opd');
            if ($hasOpdJoin) {
                $query->leftJoin('ms_instansi_opd as o', 'p.id_opd', '=', 'o.id_opd');
            }

            $selects = ['p.*'];
            if ($hasOpdJoin) {
                $selects[] = 'o.nama_opd as nama_opd_join';
            }
            $query->select($selects);

            if (Schema::hasColumn('tr_pengajuan_metadata', 'updated_at')) {
                $query->orderByDesc('p.updated_at');
            } elseif (Schema::hasColumn('tr_pengajuan_metadata', 'id_pengajuan')) {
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
                    if (Schema::hasColumn('tr_pengajuan_metadata', 'tahun')) {
                        $first ? $sub->where('p.tahun', 'like', "%{$q}%") : $sub->orWhere('p.tahun', 'like', "%{$q}%");
                        $first = false;
                    }
                    if ($hasOpdJoin) {
                        $first ? $sub->where('o.nama_opd', 'like', "%{$q}%") : $sub->orWhere('o.nama_opd', 'like', "%{$q}%");
                    }
                });
            }

            if ($status !== '') {
                if (Schema::hasColumn('tr_pengajuan_metadata', 'status_verifikasi')) {
                    $query->where('p.status_verifikasi', $status);
                } elseif (Schema::hasColumn('tr_pengajuan_metadata', 'status')) {
                    $query->where('p.status', $status);
                }
            }

            $rows = $query->get();
        }

        return view('metadata.pemeriksaan_revisi', [
            'rows' => $rows,
            'q' => $q,
            'status' => $status,
            'roleName' => $this->currentRoleName($request),
            'canReview' => $this->canReview($request),
            'isBpsOrSuper' => $this->isBpsOrSuper($request),
        ]);
    }

    public function destroy(Request $request, int $id)
    {
        abort_unless($this->isBpsOrSuper($request), 403);

        $row = DB::table('tr_pengajuan_metadata')->where('id_pengajuan', $id)->first();
        abort_if(! $row, 404);

        if (($row->status_verifikasi ?? $row->status ?? '') === 'disetujui') {
            return back()->with('error', 'Data yang sudah di-ACC tidak boleh dihapus.');
        }

        DB::table('tr_pengajuan_metadata')->where('id_pengajuan', $id)->delete();

        return back()->with('success', 'Pengajuan berhasil dihapus.');
    }

    public function review(Request $request, int $id)
    {
        if (! $this->canReview($request)) {
            abort(403);
        }

        if (! Schema::hasTable('tr_pengajuan_metadata')) {
            return redirect()->route('metadata.pemeriksaan.index')
                ->with('error', 'Tabel pengajuan metadata belum tersedia.');
        }

        $existing = DB::table('tr_pengajuan_metadata')->where('id_pengajuan', $id)->first();
        if (! $existing) {
            return redirect()->route('metadata.pemeriksaan.index')
                ->with('error', 'Data pengajuan metadata tidak ditemukan.');
        }

        $data = $request->validate([
            'keputusan' => ['required', Rule::in(['diteruskan_bps', 'disetujui', 'revisi', 'menunggu'])],
            'catatan_pemeriksa' => ['nullable', 'string', 'max:1000'],
        ]);

        $role = $this->currentRoleName($request);
        $keputusan = $data['keputusan'];

        if ($keputusan === 'disetujui' && $role === 'ADMIN_KOMINFO') {
            $keputusan = 'diteruskan_bps';
        }

        $catatan = trim((string) ($data['catatan_pemeriksa'] ?? ''));
        $now = now();

        $update = [];
        if (Schema::hasColumn('tr_pengajuan_metadata', 'status_verifikasi')) {
            $update['status_verifikasi'] = $keputusan;
        }
        if (Schema::hasColumn('tr_pengajuan_metadata', 'status')) {
            $update['status'] = match ($keputusan) {
                'disetujui' => 'disetujui',
                'revisi' => 'revisi',
                'diteruskan_bps' => 'diperiksa_bps',
                default => 'diajukan',
            };
        }
        if (Schema::hasColumn('tr_pengajuan_metadata', 'catatan_revisi')) {
            $update['catatan_revisi'] = $catatan !== '' ? $catatan : null;
        }
        if (Schema::hasColumn('tr_pengajuan_metadata', 'diperiksa_oleh')) {
            $update['diperiksa_oleh'] = $request->user()?->id_user ?? $request->user()?->id;
        }
        if (Schema::hasColumn('tr_pengajuan_metadata', 'diperiksa_pada')) {
            $update['diperiksa_pada'] = $now;
        }
        if (Schema::hasColumn('tr_pengajuan_metadata', 'updated_at')) {
            $update['updated_at'] = $now;
        }

        if (! empty($update)) {
            DB::table('tr_pengajuan_metadata')->where('id_pengajuan', $id)->update($update);
        }

        if (Schema::hasTable('tr_riwayat_revisi')) {
            $log = [];
            if (Schema::hasColumn('tr_riwayat_revisi', 'id_pengajuan')) {
                $log['id_pengajuan'] = $id;
            }
            if (Schema::hasColumn('tr_riwayat_revisi', 'status_tujuan')) {
                $log['status_tujuan'] = $keputusan;
            } elseif (Schema::hasColumn('tr_riwayat_revisi', 'status')) {
                $log['status'] = $keputusan;
            }
            if (Schema::hasColumn('tr_riwayat_revisi', 'catatan')) {
                $log['catatan'] = $catatan !== '' ? $catatan : "Keputusan {$keputusan} oleh {$role}";
            }
            if (Schema::hasColumn('tr_riwayat_revisi', 'id_user')) {
                $log['id_user'] = $request->user()?->id_user ?? $request->user()?->id;
            }
            if (Schema::hasColumn('tr_riwayat_revisi', 'created_at')) {
                $log['created_at'] = $now;
            }
            if (! empty($log)) {
                DB::table('tr_riwayat_revisi')->insert($log);
            }
        }

        $pesan = match ($keputusan) {
            'diteruskan_bps' => "Pengajuan #{$id} diteruskan ke BPS untuk pengecekan lanjutan.",
            'disetujui' => "Pengajuan #{$id} di-ACC BPS dan siap diproses Kominfo di Status Entry INDAH.",
            'revisi' => "Pengajuan #{$id} dikembalikan untuk revisi.",
            default => "Pengajuan #{$id} ditandai menunggu.",
        };

        return redirect()->route('metadata.pemeriksaan.index')->with('success', $pesan);
    }
}