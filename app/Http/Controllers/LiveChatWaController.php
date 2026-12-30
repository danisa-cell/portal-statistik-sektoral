<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LiveChatWaController extends Controller
{
    public function index(Request $request)
    {
        $selectedOpd = trim((string) $request->query('opd', 'BPS Kota Madiun'));

        $contacts = collect([
            (object) [
                'nama' => 'Helpdesk BPS Kota Madiun',
                'instansi' => 'BPS Kota Madiun',
                'role' => 'Admin BPS / Pembina',
                'wa' => '628110000000',
            ],
            (object) [
                'nama' => 'Walidata Kominfo',
                'instansi' => 'Diskominfo Kota Madiun',
                'role' => 'Pemeriksa & INDAH',
                'wa' => '628110000001',
            ],
            (object) [
                'nama' => 'Dinas Lingkungan Hidup',
                'instansi' => 'DLH Kota Madiun',
                'role' => 'Produsen Data / OPD',
                'wa' => '628110000002',
            ],
        ]);

        if (Schema::hasTable('ms_opd')) {
            $opdRows = DB::table('ms_opd')->limit(35)->get();
            if ($opdRows->isNotEmpty()) {
                $contacts = $opdRows->map(function ($o) {
                    $namaOpd = trim((string) ($o->nama_opd ?? $o->nama ?? 'OPD Kota Madiun'));
                    $rawWa = preg_replace('/\D+/', '', (string) ($o->no_wa ?? $o->telepon ?? $o->no_hp ?? ''));
                    if ($rawWa !== '' && str_starts_with($rawWa, '0')) {
                        $rawWa = '62' . substr($rawWa, 1);
                    }
                    return (object) [
                        'nama' => $namaOpd,
                        'instansi' => $namaOpd,
                        'role' => 'Produsen Data / OPD',
                        'wa' => $rawWa !== '' ? $rawWa : '628110000000',
                    ];
                })->prepend((object) [
                    'nama' => 'Helpdesk BPS Kota Madiun',
                    'instansi' => 'BPS Kota Madiun',
                    'role' => 'Admin BPS / Pembina',
                    'wa' => '628110000000',
                ])->values();
            }
        }

        if (Schema::hasTable('tr_kontak_chat')) {
            $tambahan = DB::table('tr_kontak_chat')->orderBy('nama')->get()->map(fn ($k) => (object) [
                'id_kontak' => $k->id,
                'nama' => $k->nama,
                'instansi' => $k->nama,
                'role' => $k->role,
                'wa' => $k->wa,
            ]);
            $contacts = $contacts->concat($tambahan)->values();
        }

        $activeContact = $contacts->firstWhere('instansi', $selectedOpd) ?? $contacts->first();
        $targetInstansi = $activeContact?->instansi ?? 'BPS Kota Madiun';

        $messages = collect();
        if (Schema::hasTable('tr_komunikasi_chat')) {
            $q = DB::table('tr_komunikasi_chat');
            if (Schema::hasColumn('tr_komunikasi_chat', 'tujuan')) {
                $q->where(function ($sub) use ($targetInstansi) {
                    $sub->where('tujuan', $targetInstansi)
                        ->orWhere('tujuan', 'Semua OPD');
                });
            }
            $orderCol = Schema::hasColumn('tr_komunikasi_chat', 'id_chat') ? 'id_chat' : 'id';
            $messages = $q->orderByDesc($orderCol)
                ->limit(80)
                ->get()
                ->reverse()
                ->values()
                ->map(function ($m) {
                    return (object) [
                        'pengirim' => (string) ($m->pengirim ?? 'Pengguna'),
                        'tujuan' => (string) ($m->tujuan ?? 'BPS Kota Madiun'),
                        'pesan' => (string) ($m->pesan ?? ''),
                        'waktu' => isset($m->created_at) ? substr((string) $m->created_at, 0, 16) : now()->format('Y-m-d H:i'),
                        'is_self' => (bool) ($m->is_self ?? true),
                    ];
                });
        } else {
            $sessionMsgs = $request->session()->get('bps_live_chat_messages', []);
            if (empty($sessionMsgs)) {
                $sessionMsgs = [
                    [
                        'pengirim' => 'Admin BPS Kota Madiun',
                        'tujuan' => 'Semua OPD',
                        'pesan' => 'Halo, gunakan kanal ini untuk koordinasi pemeriksaan metadata, revisi MS-Kegiatan/MS-Variabel/MS-Indikator, atau lanjut ke WhatsApp resmi.',
                        'waktu' => now()->format('Y-m-d H:i'),
                        'is_self' => false,
                    ],
                ];
            }
            $messages = collect($sessionMsgs)
                ->filter(fn($m) => in_array(($m['tujuan'] ?? 'Semua OPD'), [$targetInstansi, 'Semua OPD'], true))
                ->map(fn($m) => (object) $m)
                ->values();
        }

        return view('chat.index', [
            'contacts' => $contacts,
            'activeContact' => $activeContact,
            'messages' => $messages,
            'canManage' => $this->canManage($request),
            'roles' => $this->daftarRole(),
        ]);
    }

    private function daftarRole()
    {
        return Schema::hasTable('ms_role')
            ? DB::table('ms_role')->orderBy('nama_role')->pluck('nama_role')
            : collect();
    }

    private function canManage(Request $request): bool
    {
        $user = $request->user();
        if (! $user || empty($user->id_role) || ! Schema::hasTable('ms_role')) {
            return false;
        }

        $role = DB::table('ms_role')->where('id_role', $user->id_role)->value('nama_role');
        $role = str_replace(' ', '_', strtoupper(trim((string) $role)));

        return in_array($role, ['SUPERADMIN', 'ADMIN_BPS', 'ADMIN_KOMINFO'], true);
    }

    public function storeKontak(Request $request)
    {
        abort_unless($this->canManage($request), 403);

        $request->merge(['wa' => preg_replace('/[\s\-]+/', '', (string) $request->input('wa'))]);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:50', 'unique:tr_kontak_chat,nama'],
            'role' => ['required', 'string', 'max:20', \Illuminate\Validation\Rule::in($this->daftarRole()->all())],
            'wa' => ['required', 'string', 'regex:/^(\+?62|0)8[0-9]{8,11}$/'],
        ]);

        $wa = preg_replace('/\D+/', '', $data['wa']);
        if (str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        }

        DB::table('tr_kontak_chat')->insert([
            'nama' => trim($data['nama']),
            'role' => trim($data['role']),
            'wa' => $wa,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Kontak berhasil ditambahkan.');
    }

    public function destroyKontak(Request $request, int $id)
    {
        abort_unless($this->canManage($request), 403);

        DB::table('tr_kontak_chat')->where('id', $id)->delete();

        return back()->with('success', 'Kontak berhasil dihapus.');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tujuan' => ['required', 'string', 'max:120'],
            'pesan' => ['required', 'string', 'max:1500'],
        ]);

        $user = auth()->user();
        $pengirim = trim((string) ($user?->nama ?? $user?->name ?? 'Admin BPS Kota Madiun'));
        $waktuFull = now()->format('Y-m-d H:i');
        $waktuJam = now()->format('H:i');

        if (Schema::hasTable('tr_komunikasi_chat')) {
            $insert = [
                'pengirim' => $pengirim,
                'tujuan' => $data['tujuan'],
                'pesan' => $data['pesan'],
                'is_self' => 1,
                'created_at' => now(),
            ];
            if (Schema::hasColumn('tr_komunikasi_chat', 'id_pengirim') && $user) {
                $insert['id_pengirim'] = $user->id ?? $user->id_user ?? $user->id_pengguna ?? null;
            }
            if (Schema::hasColumn('tr_komunikasi_chat', 'updated_at')) {
                $insert['updated_at'] = now();
            }
            DB::table('tr_komunikasi_chat')->insert($insert);
        } else {
            $msgs = $request->session()->get('bps_live_chat_messages', [
                [
                    'pengirim' => 'Admin BPS Kota Madiun',
                    'tujuan' => 'Semua OPD',
                    'pesan' => 'Halo, gunakan kanal ini untuk koordinasi pemeriksaan metadata, revisi MS-Kegiatan/MS-Variabel/MS-Indikator, atau lanjut ke WhatsApp resmi.',
                    'waktu' => $waktuFull,
                    'is_self' => false,
                ],
            ]);
            $msgs[] = [
                'pengirim' => $pengirim,
                'tujuan' => $data['tujuan'],
                'pesan' => $data['pesan'],
                'waktu' => $waktuFull,
                'is_self' => true,
            ];
            $request->session()->put('bps_live_chat_messages', $msgs);
        }

        $successText = 'Pesan tersimpan ke riwayat koordinasi ' . $data['tujuan'] . '.';

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $successText,
                'pengirim' => $pengirim,
                'tujuan' => $data['tujuan'],
                'pesan' => $data['pesan'],
                'waktu' => $waktuJam,
                'waktu_full' => $waktuFull,
            ], 201);
        }

        return back();
    }
}