<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class NotifikasiTenggatController extends Controller
{
    public function index(Request $request)
    {
        $filter = trim((string) $request->query('filter', 'semua'));

        $periodeRows = collect();
        if (Schema::hasTable('ms_periode_tenggat')) {
            $q = DB::table('ms_periode_tenggat');
            if (Schema::hasColumn('ms_periode_tenggat', 'tanggal_tenggat')) {
                $q->orderBy('tanggal_tenggat');
            } elseif (Schema::hasColumn('ms_periode_tenggat', 'id_periode')) {
                $q->orderByDesc('id_periode');
            }

            $today = Carbon::today();
            $periodeRows = $q->get()->map(function ($p) use ($today) {
                $rawDate = $p->tanggal_tenggat ?? $p->batas_akhir ?? $p->tgl_tenggat ?? null;
                $sisaHari = null;
                $labelWaktu = 'Belum diatur';
                $warna = 'secondary';

                if ($rawDate) {
                    try {
                        $due = Carbon::parse($rawDate)->startOfDay();
                        $sisaHari = $today->diffInDays($due, false);
                        if ($sisaHari < 0) {
                            $labelWaktu = 'Lewat ' . abs($sisaHari) . ' hari';
                            $warna = 'danger';
                        } elseif ($sisaHari === 0) {
                            $labelWaktu = 'Hari ini';
                            $warna = 'danger';
                        } elseif ($sisaHari <= 7) {
                            $labelWaktu = 'H-' . $sisaHari;
                            $warna = 'warning';
                        } else {
                            $labelWaktu = 'H-' . $sisaHari;
                            $warna = 'success';
                        }
                    } catch (\Throwable $e) {
                        $labelWaktu = (string) $rawDate;
                    }
                }

                $p->sisa_hari = $sisaHari;
                $p->label_waktu = $labelWaktu;
                $p->warna_badge = $warna;
                return $p;
            });
        }

        $notifRows = collect();
        if (Schema::hasTable('tr_pengajuan_metadata')) {
            $q = DB::table('tr_pengajuan_metadata as p');

            $selects = ['p.*'];
            if (Schema::hasTable('ms_opd') && Schema::hasColumn('tr_pengajuan_metadata', 'id_opd')) {
                $opdCol = Schema::hasColumn('ms_opd', 'nama_opd')
                    ? 'o.nama_opd'
                    : (Schema::hasColumn('ms_opd', 'nama') ? 'o.nama' : null);
                if ($opdCol) {
                    $q->leftJoin('ms_opd as o', 'o.id_opd', '=', 'p.id_opd');
                    $selects[] = DB::raw("{$opdCol} as nama_opd_join");
                }
            }

            if (Schema::hasTable('ms_kegiatan') && Schema::hasColumn('tr_pengajuan_metadata', 'id_kegiatan')) {
                $kegCol = Schema::hasColumn('ms_kegiatan', 'judul_kegiatan')
                    ? 'k.judul_kegiatan'
                    : (Schema::hasColumn('ms_kegiatan', 'nama_kegiatan') ? 'k.nama_kegiatan' : null);
                if ($kegCol) {
                    $q->leftJoin('ms_kegiatan as k', 'k.id_kegiatan', '=', 'p.id_kegiatan');
                    $selects[] = DB::raw("{$kegCol} as judul_kegiatan_join");
                }
            }

            $q->select($selects);

            if (Schema::hasColumn('tr_pengajuan_metadata', 'id_pengajuan')) {
                $q->orderByDesc('p.id_pengajuan');
            }

            $notifRows = $q->limit(25)->get()->map(function ($r) {
                $stVerif = strtolower((string) ($r->status_verifikasi ?? $r->status ?? 'menunggu'));
                $stIndah = strtolower((string) ($r->status_indah ?? 'belum_entry'));

                $rawJudul = trim((string) (
                    $r->judul_kegiatan_join
                    ?? $r->judul_kegiatan
                    ?? $r->nama_kegiatan
                    ?? ''
                ));
                $opdLabel = trim((string) ($r->nama_opd_join ?? $r->nama_opd ?? ''));
                $tahunLabel = trim((string) ($r->tahun ?? date('Y')));

                if ($rawJudul === '' || preg_match('/^pengajuan\s*#?\d*$/i', $rawJudul)) {
                    $judul = $opdLabel !== ''
                        ? "Metadata {$opdLabel} ({$tahunLabel})"
                        : "Metadata Statistik Sektoral ({$tahunLabel})";
                } else {
                    $judul = preg_replace('/\s*#?\d+$/', '', $rawJudul) ?: $rawJudul;
                }

                if ($stVerif === 'revisi') {
                    $kategori = 'revisi';
                    $tipe = 'Revisi Diperlukan';
                    $icon = 'bx-error-circle';
                    $accent = '#DC2626';
                    $bg = '#FEF2F2';
                    $pesan = "{$judul} memerlukan perbaikan sesuai catatan pemeriksa.";
                    $isPending = true;
                } elseif ($stVerif === 'disetujui') {
                    $kategori = 'acc';
                    $tipe = $stIndah === 'selesai_entry' ? 'Selesai Entry INDAH' : 'Disetujui (ACC BPS)';
                    $icon = 'bx-check-circle';
                    $accent = '#23864B';
                    $bg = '#ECFDF3';
                    $pesan = $stIndah === 'selesai_entry'
                        ? "{$judul} sudah ACC BPS dan selesai entry INDAH."
                        : "{$judul} sudah mendapat ACC BPS dan siap dipantau di Status Entry INDAH.";
                    $isPending = $stIndah !== 'selesai_entry';
                } else {
                    $kategori = 'menunggu';
                    $tipe = 'Menunggu ACC BPS';
                    $icon = 'bx-time-five';
                    $accent = '#B45309';
                    $bg = '#FFFBEB';
                    $pesan = "{$judul} sedang menunggu pemeriksaan dan persetujuan BPS.";
                    $isPending = true;
                }

                return (object) [
                    'id' => $r->id_pengajuan,
                    'judul' => $judul,
                    'tipe' => $tipe,
                    'kategori' => $kategori,
                    'pesan' => $pesan,
                    'icon' => $icon,
                    'accent' => $accent,
                    'bg' => $bg,
                    'is_pending' => $isPending,
                    'waktu' => isset($r->updated_at) ? substr((string) $r->updated_at, 0, 16) : (isset($r->created_at) ? substr((string) $r->created_at, 0, 16) : '-'),
                ];
            });
        }

        if ($filter === 'pending') {
            $notifRows = $notifRows->where('is_pending', true)->values();
        } elseif (in_array($filter, ['menunggu', 'revisi', 'acc'], true)) {
            $notifRows = $notifRows->where('kategori', $filter)->values();
        }

        return view('notifikasi.index', [
            'filter' => $filter,
            'periodeRows' => $periodeRows,
            'notifRows' => $notifRows,
        ]);
    }
}
