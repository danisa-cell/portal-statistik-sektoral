<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class MetadataPengajuanController extends Controller
{
    public function edit($pengajuanId)
    {
        return redirect()->route('metadata.ms_kegiatan', $pengajuanId);
    }

    public function msKegiatan($pengajuanId)
    {
        return view('metadata.ms_kegiatan', $this->baseData($pengajuanId));
    }

    public function msVariabel($pengajuanId)
    {
        $data = $this->baseData($pengajuanId);
        $data['variabelList'] = DB::table('tr_ms_variabel')
            ->where('id_pengajuan', $pengajuanId)
            ->orderBy('nomor_variabel')
            ->get();

        return view('metadata.ms_variabel', $data);
    }

    public function msIndikator($pengajuanId)
    {
        $data = $this->baseData($pengajuanId);
        $data['indikatorList'] = DB::table('tr_ms_indikator')
            ->where('id_pengajuan', $pengajuanId)
            ->orderBy('nomor_indikator')
            ->get();

        return view('metadata.ms_indikator', $data);
    }

    public function saveKegiatan(Request $request, $pengajuanId)
    {
        $this->ensureEditable($pengajuanId);
        $isBps = $this->isBpsUser();

        $data = $request->validate([
            'tahun_kegiatan' => ['nullable', 'integer', 'min:2020', 'max:2035'],
            'judul_kegiatan' => ['required', 'string', 'max:255'],
            'kode_kegiatan_petugas' => ['nullable', 'string', 'max:50'],
            'cara_pengumpulan_data' => ['nullable', 'integer', 'in:1,2,3,4'],
            'sektor_kegiatan' => ['nullable', 'integer', 'min:1', 'max:22'],
            'jenis_kegiatan' => ['nullable', 'integer', 'in:1,2,3'],
            'rekomendasi_bps' => ['nullable', 'integer', 'in:1,2'],
            'identitas_rekomendasi' => ['nullable', 'string', 'max:255'],
            'instansi_penyelenggara' => ['nullable', 'string', 'max:255'],
            'alamat_penyelenggara' => ['nullable', 'string'],
            'telepon_penyelenggara' => ['nullable', 'string', 'max:50'],
            'faksimile_penyelenggara' => ['nullable', 'string', 'max:50'],
            'email_penyelenggara' => ['nullable', 'string', 'max:150'],
            'eselon1' => ['nullable', 'string', 'max:255'],
            'eselon2' => ['nullable', 'string', 'max:255'],
            'pj_jabatan' => ['nullable', 'string', 'max:255'],
            'pj_alamat' => ['nullable', 'string'],
            'pj_telepon' => ['nullable', 'string', 'max:50'],
            'pj_faksimile' => ['nullable', 'string', 'max:50'],
            'pj_email' => ['nullable', 'string', 'max:150'],
            'latar_belakang' => ['nullable', 'string'],
            'tujuan_kegiatan' => ['nullable', 'string'],
            'jadwal_tahapan' => ['nullable', 'array'],
            'jadwal_tahapan.*.awal' => ['nullable', 'date'],
            'jadwal_tahapan.*.akhir' => ['nullable', 'date'],
            'variabel_ringkas' => ['nullable', 'array'],
            'variabel_ringkas.*.nama' => ['nullable', 'string', 'max:255'],
            'variabel_ringkas.*.konsep' => ['nullable', 'string'],
            'variabel_ringkas.*.definisi' => ['nullable', 'string'],
            'variabel_ringkas.*.referensi_waktu' => ['nullable', 'string', 'max:150'],
            'kegiatan_berulang' => ['nullable', 'integer', 'in:1,2'],
            'frekuensi_penyelenggaraan' => ['nullable', 'integer', 'min:1', 'max:8'],
            'tipe_pengumpulan_data' => ['nullable', 'integer', 'in:1,2,3'],
            'cakupan_wilayah' => ['nullable', 'integer', 'in:1,2'],
            'wilayah_kegiatan' => ['nullable', 'array'],
            'wilayah_kegiatan.*.provinsi' => ['nullable', 'string', 'max:100'],
            'wilayah_kegiatan.*.kab_kota' => ['nullable', 'string', 'max:100'],
            'metode_pengumpulan' => ['nullable', 'integer', 'min:0'],
            'metode_pengumpulan_lainnya' => ['nullable', 'string', 'max:255'],
            'sarana_pengumpulan' => ['nullable', 'integer', 'min:0'],
            'sarana_pengumpulan_lainnya' => ['nullable', 'string', 'max:255'],
            'unit_pengumpulan' => ['nullable', 'integer', 'min:0'],
            'unit_pengumpulan_lainnya' => ['nullable', 'string', 'max:255'],
            'jenis_rancangan_sampel' => ['nullable', 'integer', 'in:1,2'],
            'metode_pemilihan_tahap_akhir' => ['nullable', 'integer', 'in:1,2'],
            'metode_pemilihan_sampel' => ['nullable', 'integer', 'min:1', 'max:10'],
            'kerangka_sampel' => ['nullable', 'integer', 'in:1,2'],
            'fraksi_sampel' => ['nullable', 'string', 'max:100'],
            'sampling_error' => ['nullable', 'string', 'max:100'],
            'unit_sampel' => ['nullable', 'string', 'max:150'],
            'unit_observasi' => ['nullable', 'string', 'max:150'],
            'pilot_survey' => ['nullable', 'integer', 'in:1,2'],
            'metode_pemeriksaan' => ['nullable', 'integer', 'min:0'],
            'metode_pemeriksaan_lainnya' => ['nullable', 'string', 'max:255'],
            'penyesuaian_nonrespon' => ['nullable', 'integer', 'in:1,2'],
            'petugas_pengumpul' => ['nullable', 'integer', 'in:1,2,3'],
            'pendidikan_terendah' => ['nullable', 'integer', 'in:1,2,3,4'],
            'jumlah_supervisor' => ['nullable', 'integer', 'min:0'],
            'jumlah_enumerator' => ['nullable', 'integer', 'min:0'],
            'pelatihan_petugas' => ['nullable', 'integer', 'in:1,2'],
            'editing' => ['nullable', 'integer', 'in:1,2'],
            'coding' => ['nullable', 'integer', 'in:1,2'],
            'data_entry' => ['nullable', 'integer', 'in:1,2'],
            'validasi_pengolahan' => ['nullable', 'integer', 'in:1,2'],
            'metode_analisis' => ['nullable', 'integer', 'in:1,2,3'],
            'unit_analisis' => ['nullable', 'integer', 'min:0'],
            'unit_analisis_lainnya' => ['nullable', 'string', 'max:255'],
            'tingkat_penyajian' => ['nullable', 'integer', 'min:0'],
            'tingkat_penyajian_lainnya' => ['nullable', 'string', 'max:255'],
            'produk_hardcopy' => ['nullable', 'integer', 'in:1,2'],
            'produk_softcopy' => ['nullable', 'integer', 'in:1,2'],
            'produk_data_mikro' => ['nullable', 'integer', 'in:1,2'],
            'rilis_produk' => ['nullable', 'array'],
            'rilis_produk.*.judul' => ['nullable', 'string', 'max:255'],
            'rilis_produk.*.tanggal' => ['nullable', 'date'],
            'penandatangan_tempat' => ['nullable', 'string', 'max:100'],
            'penandatangan_tanggal' => ['nullable', 'date'],
            'penandatangan_jabatan' => ['nullable', 'string', 'max:255'],
            'penandatangan_nama' => ['nullable', 'string', 'max:150'],
            'penandatangan_pangkat' => ['nullable', 'string', 'max:150'],
            'penandatangan_nip' => ['nullable', 'string', 'max:50'],
        ]);

        $varRingkas = array_values(array_filter(
            $data['variabel_ringkas'] ?? [],
            fn ($row) => trim((string) ($row['nama'] ?? '')) !== ''
                || trim((string) ($row['konsep'] ?? '')) !== ''
                || trim((string) ($row['definisi'] ?? '')) !== ''
        ));

        $wilayah = array_values(array_filter(
            $data['wilayah_kegiatan'] ?? [],
            fn ($row) => trim((string) ($row['provinsi'] ?? '')) !== ''
                || trim((string) ($row['kab_kota'] ?? '')) !== ''
        ));

        $semuaAwal = array_filter(array_column($data['jadwal_tahapan'] ?? [], 'awal'));
        $semuaAkhir = array_filter(array_column($data['jadwal_tahapan'] ?? [], 'akhir'));
        $jadwalMulai = !empty($semuaAwal) ? min($semuaAwal) : null;
        $jadwalSelesai = !empty($semuaAkhir) ? max($semuaAkhir) : null;

        $existing = DB::table('tr_ms_kegiatan')
            ->where('id_pengajuan', $pengajuanId)
            ->first();

        $kodePetugas = $isBps
            ? ($data['kode_kegiatan_petugas'] ?? null)
            : ($existing->kode_kegiatan_petugas ?? null);

        $detailLama = $existing && !empty($existing->detail_blok_json)
            ? (json_decode($existing->detail_blok_json, true) ?: [])
            : [];

        $detailBlok = array_merge($detailLama, $data);
        $detailBlok['variabel_ringkas'] = $varRingkas;
        $detailBlok['wilayah_kegiatan'] = $wilayah;
        unset($detailBlok['judul_kegiatan'], $detailBlok['kode_kegiatan_petugas']);

        $payload = [
            'judul_kegiatan' => $data['judul_kegiatan'],
            'kode_kegiatan_petugas' => $kodePetugas,
            'jadwal_mulai' => $jadwalMulai,
            'jadwal_selesai' => $jadwalSelesai,
            'latar_belakang' => $data['latar_belakang'] ?? null,
            'tujuan_kegiatan' => $data['tujuan_kegiatan'] ?? null,
            'detail_blok_json' => json_encode($detailBlok),
            'diperbarui_pada' => now(),
        ];

        if ($existing) {
            DB::table('tr_ms_kegiatan')
                ->where('id_pengajuan', $pengajuanId)
                ->update($payload);
        } else {
            $payload['id_pengajuan'] = $pengajuanId;
            $payload['dibuat_pada'] = now();
            DB::table('tr_ms_kegiatan')->insert($payload);
        }

        return redirect()
            ->route('metadata.ms_kegiatan', $pengajuanId)
            ->with('success', 'MS-Kegiatan (Blok I–VIII lengkap) berhasil disimpan.');
    }

    public function storeVariabel(Request $request, $pengajuanId)
    {
        $this->ensureEditable($pengajuanId);
        $data = $this->validateVariabel($request);

        $pathBerkas = $request->hasFile('berkas_dasar')
            ? $request->file('berkas_dasar')->store("metadata/{$pengajuanId}/variabel", 'local')
            : null;

        $kodeSdsn = $data['kode_sdsn'] ?? $data['sds_kode'] ?? null;
        $sesuaiSdsn = $request->boolean('sesuai_sdsn') || $request->boolean('sesuai_sds');

        DB::table('tr_ms_variabel')->insert([
            'id_pengajuan' => $pengajuanId,
            'nomor_variabel' => $data['nomor_variabel'],
            'nama_variabel' => $data['nama_variabel'],
            'alias' => $data['alias'] ?? null,
            'konsep' => $data['konsep'] ?? null,
            'definisi' => $data['definisi'] ?? null,
            'referensi_pemilihan' => $data['referensi_pemilihan'] ?? null,
            'referensi_waktu' => $data['referensi_waktu'] ?? null,
            'tipe_data' => $data['tipe_data'] ?? null,
            'klasifikasi_isian' => $data['klasifikasi_isian'] ?? null,
            'aturan_validasi' => $data['aturan_validasi'] ?? null,
            'kalimat_pertanyaan' => $data['kalimat_pertanyaan'] ?? null,
            'akses_umum' => $data['akses_umum'] ?? 1,
            'kode_sdsn' => $kodeSdsn,
            'sesuai_sdsn' => $sesuaiSdsn,
            'berkas_dasar' => $pathBerkas,
            'dibuat_pada' => now(),
            'diperbarui_pada' => now(),
        ]);

        return redirect()
            ->route('metadata.ms_variabel', $pengajuanId)
            ->with('success', 'Baris MS-Variabel berhasil ditambahkan.');
    }

    public function updateVariabel(Request $request, $pengajuanId, $variabelId)
    {
        $this->ensureEditable($pengajuanId);

        $existing = DB::table('tr_ms_variabel')
            ->where('id_ms_variabel', $variabelId)
            ->where('id_pengajuan', $pengajuanId)
            ->first();

        abort_if(!$existing, 404, 'Data variabel tidak ditemukan.');

        $data = $this->validateVariabel($request);

        $pathBerkas = $existing->berkas_dasar;
        if ($request->boolean('hapus_berkas') && !empty($pathBerkas)) {
            Storage::disk('local')->delete($pathBerkas);
            $pathBerkas = null;
        }
        if ($request->hasFile('berkas_dasar')) {
            if (!empty($pathBerkas)) {
                Storage::disk('local')->delete($pathBerkas);
            }
            $pathBerkas = $request->file('berkas_dasar')->store("metadata/{$pengajuanId}/variabel", 'local');
        }

        $kodeSdsn = $data['kode_sdsn'] ?? $data['sds_kode'] ?? null;
        $sesuaiSdsn = $request->boolean('sesuai_sdsn') || $request->boolean('sesuai_sds');

        DB::table('tr_ms_variabel')
            ->where('id_ms_variabel', $variabelId)
            ->where('id_pengajuan', $pengajuanId)
            ->update([
                'nomor_variabel' => $data['nomor_variabel'],
                'nama_variabel' => $data['nama_variabel'],
                'alias' => $data['alias'] ?? null,
                'konsep' => $data['konsep'] ?? null,
                'definisi' => $data['definisi'] ?? null,
                'referensi_pemilihan' => $data['referensi_pemilihan'] ?? null,
                'referensi_waktu' => $data['referensi_waktu'] ?? null,
                'tipe_data' => $data['tipe_data'] ?? null,
                'klasifikasi_isian' => $data['klasifikasi_isian'] ?? null,
                'aturan_validasi' => $data['aturan_validasi'] ?? null,
                'kalimat_pertanyaan' => $data['kalimat_pertanyaan'] ?? null,
                'akses_umum' => $data['akses_umum'] ?? 1,
                'kode_sdsn' => $kodeSdsn,
                'sesuai_sdsn' => $sesuaiSdsn,
                'berkas_dasar' => $pathBerkas,
                'diperbarui_pada' => now(),
            ]);

        return redirect()
            ->route('metadata.ms_variabel', $pengajuanId)
            ->with('success', "Variabel \"{$data['nama_variabel']}\" berhasil diperbarui.");
    }

    public function destroyVariabel($pengajuanId, $variabelId)
    {
        $this->ensureEditable($pengajuanId);

        $existing = DB::table('tr_ms_variabel')
            ->where('id_ms_variabel', $variabelId)
            ->where('id_pengajuan', $pengajuanId)
            ->first();

        abort_if(!$existing, 404, 'Data variabel tidak ditemukan.');

        if (!empty($existing->berkas_dasar)) {
            Storage::disk('local')->delete($existing->berkas_dasar);
        }

        DB::table('tr_ms_variabel')
            ->where('id_ms_variabel', $variabelId)
            ->where('id_pengajuan', $pengajuanId)
            ->delete();

        return redirect()
            ->route('metadata.ms_variabel', $pengajuanId)
            ->with('success', "Variabel \"{$existing->nama_variabel}\" berhasil dihapus.");
    }

    public function storeIndikator(Request $request, $pengajuanId)
    {
        $this->ensureEditable($pengajuanId);
        $isBps = $this->isBpsUser();
        $data = $this->validateIndikator($request);

        DB::table('tr_ms_indikator')->insert([
            'id_pengajuan' => $pengajuanId,
            'nomor_indikator' => $data['nomor_indikator'],
            'nama_indikator' => $data['nama_indikator'],
            'konsep' => $data['konsep'] ?? null,
            'definisi' => $data['definisi'] ?? null,
            'interpretasi' => $data['interpretasi'] ?? null,
            'metode_rumus' => $data['metode_rumus'] ?? null,
            'ukuran' => $data['ukuran'] ?? null,
            'satuan' => $data['satuan'] ?? null,
            'klasifikasi_penyajian' => $data['klasifikasi_penyajian'] ?? null,
            'komposit' => $data['komposit'] ?? 2,
            'indikator_pembangunan' => $data['indikator_pembangunan'] ?? null,
            'variabel_pembangunan' => $data['variabel_pembangunan'] ?? null,
            'level_estimasi' => $data['level_estimasi'] ?? null,
            'kode_kegiatan_kol14' => $isBps ? ($data['kode_kegiatan_kol14'] ?? null) : null,
            'akses_umum' => $data['akses_umum'] ?? 1,
            'publikasi_nama' => $data['publikasi_nama'] ?? null,
            'publikasi_kode_keg' => $data['publikasi_kode_keg'] ?? null,
            'dibuat_pada' => now(),
            'diperbarui_pada' => now(),
        ]);

        return redirect()
            ->route('metadata.ms_indikator', $pengajuanId)
            ->with('success', 'Baris MS-Indikator berhasil ditambahkan.');
    }

    public function updateIndikator(Request $request, $pengajuanId, $indikatorId)
    {
        $this->ensureEditable($pengajuanId);
        $isBps = $this->isBpsUser();

        $existing = DB::table('tr_ms_indikator')
            ->where('id_ms_indikator', $indikatorId)
            ->where('id_pengajuan', $pengajuanId)
            ->first();

        abort_if(!$existing, 404, 'Data indikator tidak ditemukan.');

        $data = $this->validateIndikator($request);

        // Kolom (14) hanya boleh diubah oleh Admin BPS / Superadmin
        $kodeKol14 = $isBps
            ? ($data['kode_kegiatan_kol14'] ?? null)
            : $existing->kode_kegiatan_kol14;

        DB::table('tr_ms_indikator')
            ->where('id_ms_indikator', $indikatorId)
            ->where('id_pengajuan', $pengajuanId)
            ->update([
                'nomor_indikator' => $data['nomor_indikator'],
                'nama_indikator' => $data['nama_indikator'],
                'konsep' => $data['konsep'] ?? null,
                'definisi' => $data['definisi'] ?? null,
                'interpretasi' => $data['interpretasi'] ?? null,
                'metode_rumus' => $data['metode_rumus'] ?? null,
                'ukuran' => $data['ukuran'] ?? null,
                'satuan' => $data['satuan'] ?? null,
                'klasifikasi_penyajian' => $data['klasifikasi_penyajian'] ?? null,
                'komposit' => $data['komposit'] ?? 2,
                'indikator_pembangunan' => $data['indikator_pembangunan'] ?? null,
                'variabel_pembangunan' => $data['variabel_pembangunan'] ?? null,
                'level_estimasi' => $data['level_estimasi'] ?? null,
                'kode_kegiatan_kol14' => $kodeKol14,
                'akses_umum' => $data['akses_umum'] ?? 1,
                'publikasi_nama' => $data['publikasi_nama'] ?? null,
                'publikasi_kode_keg' => $data['publikasi_kode_keg'] ?? null,
                'diperbarui_pada' => now(),
            ]);

        return redirect()
            ->route('metadata.ms_indikator', $pengajuanId)
            ->with('success', "Indikator \"{$data['nama_indikator']}\" berhasil diperbarui.");
    }

    public function destroyIndikator($pengajuanId, $indikatorId)
    {
        $this->ensureEditable($pengajuanId);

        $existing = DB::table('tr_ms_indikator')
            ->where('id_ms_indikator', $indikatorId)
            ->where('id_pengajuan', $pengajuanId)
            ->first();

        abort_if(!$existing, 404, 'Data indikator tidak ditemukan.');

        DB::table('tr_ms_indikator')
            ->where('id_ms_indikator', $indikatorId)
            ->where('id_pengajuan', $pengajuanId)
            ->delete();

        return redirect()
            ->route('metadata.ms_indikator', $pengajuanId)
            ->with('success', "Indikator \"{$existing->nama_indikator}\" berhasil dihapus.");
    }

    public function copyPreviousYear(Request $request, $pengajuanId)
    {
        $this->ensureEditable($pengajuanId);

        $data = $request->validate([
            'sumber_id' => ['required', 'integer'],
        ]);

        $pengajuan = DB::table('tr_pengajuan_metadata')
            ->where('id_pengajuan', $pengajuanId)
            ->firstOrFail();

        $sumberValid = DB::table('tr_pengajuan_metadata')
            ->where('id_pengajuan', $data['sumber_id'])
            ->where('id_opd', $pengajuan->id_opd)
            ->where('id_pengajuan', '!=', $pengajuanId)
            ->exists();

        if (!$sumberValid) {
            return back()->with('error', 'Sumber pengajuan tahun sebelumnya tidak valid.');
        }

        $srcKegiatan = DB::table('tr_ms_kegiatan')
            ->where('id_pengajuan', $data['sumber_id'])
            ->first();

        if (!$srcKegiatan) {
            return back()->with('error', 'Metadata tahun sebelumnya tidak ditemukan.');
        }

        $srcDetail = json_decode($srcKegiatan->detail_blok_json ?? '{}', true) ?: [];
        unset($srcDetail['penandatangan_tanggal']);

        DB::transaction(function () use ($pengajuanId, $data, $srcKegiatan, $srcDetail) {
            $existing = DB::table('tr_ms_kegiatan')
                ->where('id_pengajuan', $pengajuanId)
                ->exists();

            $payloadKegiatan = [
                'judul_kegiatan' => $srcKegiatan->judul_kegiatan,
                'kode_kegiatan_petugas' => null,
                'jadwal_mulai' => null,
                'jadwal_selesai' => null,
                'latar_belakang' => $srcKegiatan->latar_belakang ?? ($srcDetail['latar_belakang'] ?? null),
                'tujuan_kegiatan' => $srcKegiatan->tujuan_kegiatan ?? ($srcDetail['tujuan_kegiatan'] ?? null),
                'detail_blok_json' => json_encode($srcDetail),
                'diperbarui_pada' => now(),
            ];

            if ($existing) {
                DB::table('tr_ms_kegiatan')
                    ->where('id_pengajuan', $pengajuanId)
                    ->update($payloadKegiatan);
            } else {
                $payloadKegiatan['id_pengajuan'] = $pengajuanId;
                $payloadKegiatan['dibuat_pada'] = now();
                DB::table('tr_ms_kegiatan')->insert($payloadKegiatan);
            }

            $berkasLama = DB::table('tr_ms_variabel')
                ->where('id_pengajuan', $pengajuanId)
                ->whereNotNull('berkas_dasar')
                ->pluck('berkas_dasar');
            foreach ($berkasLama as $path) {
                Storage::disk('local')->delete($path);
            }

            DB::table('tr_ms_variabel')->where('id_pengajuan', $pengajuanId)->delete();
            foreach (DB::table('tr_ms_variabel')->where('id_pengajuan', $data['sumber_id'])->get() as $v) {
                DB::table('tr_ms_variabel')->insert([
                    'id_pengajuan' => $pengajuanId,
                    'nomor_variabel' => $v->nomor_variabel,
                    'nama_variabel' => $v->nama_variabel,
                    'alias' => $v->alias,
                    'konsep' => $v->konsep,
                    'definisi' => $v->definisi,
                    'referensi_pemilihan' => $v->referensi_pemilihan,
                    'referensi_waktu' => null,
                    'tipe_data' => $v->tipe_data,
                    'klasifikasi_isian' => $v->klasifikasi_isian,
                    'aturan_validasi' => $v->aturan_validasi,
                    'kalimat_pertanyaan' => $v->kalimat_pertanyaan,
                    'akses_umum' => $v->akses_umum,
                    'kode_sdsn' => $v->kode_sdsn,
                    'sesuai_sdsn' => $v->sesuai_sdsn,
                    'dibuat_pada' => now(),
                    'diperbarui_pada' => now(),
                ]);
            }

            DB::table('tr_ms_indikator')->where('id_pengajuan', $pengajuanId)->delete();
            foreach (DB::table('tr_ms_indikator')->where('id_pengajuan', $data['sumber_id'])->get() as $ind) {
                DB::table('tr_ms_indikator')->insert([
                    'id_pengajuan' => $pengajuanId,
                    'nomor_indikator' => $ind->nomor_indikator,
                    'nama_indikator' => $ind->nama_indikator,
                    'konsep' => $ind->konsep,
                    'definisi' => $ind->definisi,
                    'interpretasi' => $ind->interpretasi,
                    'metode_rumus' => $ind->metode_rumus,
                    'ukuran' => $ind->ukuran,
                    'satuan' => $ind->satuan,
                    'klasifikasi_penyajian' => $ind->klasifikasi_penyajian,
                    'komposit' => $ind->komposit,
                    'indikator_pembangunan' => $ind->indikator_pembangunan,
                    'variabel_pembangunan' => $ind->variabel_pembangunan,
                    'level_estimasi' => $ind->level_estimasi,
                    'kode_kegiatan_kol14' => null,
                    'akses_umum' => $ind->akses_umum,
                    'publikasi_nama' => $ind->publikasi_nama,
                    'publikasi_kode_keg' => $ind->publikasi_kode_keg,
                    'dibuat_pada' => now(),
                    'diperbarui_pada' => now(),
                ]);
            }
        });

        return back()->with('success', 'Ketiga metadata berhasil disalin ke draf baru (jadwal, tanggal pengesahan, referensi waktu, & kode petugas dikosongkan).');
    }

    public function searchSdsn(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if ($q === '') {
            return response()->json(['items' => []]);
        }

        // Integrasi read-only API DNA BPS (fallback aman bila offline)
        try {
            $res = Http::timeout(4)->get('https://dna.web.bps.go.id/api/sdsn', ['q' => $q]);
            if ($res->ok()) {
                return response()->json($res->json());
            }
        } catch (\Throwable $e) {
            // abaikan saat pengujian lokal
        }

        return response()->json(['items' => []]);
    }

    public function submit($pengajuanId)
    {
        $this->ensureEditable($pengajuanId);

        $ok = DB::table('tr_ms_kegiatan')->where('id_pengajuan', $pengajuanId)->exists()
            && DB::table('tr_ms_variabel')->where('id_pengajuan', $pengajuanId)->exists()
            && DB::table('tr_ms_indikator')->where('id_pengajuan', $pengajuanId)->exists();

        if (!$ok) {
            return back()->with('error', 'Lengkapi MS-Kegiatan, MS-Variabel, dan MS-Indikator sebelum mengirim.');
        }

        DB::table('tr_pengajuan_metadata')
            ->where('id_pengajuan', $pengajuanId)
            ->update([
                'status' => 'SUBMIT',
                'dikunci_pada' => now(),
                'diperbarui_pada' => now(),
            ]);

        return back()->with('success', 'Pengajuan dikirim dan data dikunci.');
    }

    public function downloadForm($pengajuanId, string $format)
    {
        $format = strtolower($format);
        abort_unless(in_array($format, ['pdf', 'word'], true), 404);

        $data = $this->baseData($pengajuanId);
        $data['variabelList'] = DB::table('tr_ms_variabel')
            ->where('id_pengajuan', $pengajuanId)
            ->orderBy('nomor_variabel')
            ->get();
        $data['indikatorList'] = DB::table('tr_ms_indikator')
            ->where('id_pengajuan', $pengajuanId)
            ->orderBy('nomor_indikator')
            ->get();

        $tab = strtolower((string) request()->query('tab', 'kegiatan'));
        if (!in_array($tab, ['kegiatan', 'variabel', 'indikator'], true)) {
            $tab = 'kegiatan';
        }
        $data['exportTab'] = $tab;

        if ($format === 'word') {
            $viewName = match ($tab) {
                'variabel'  => 'metadata.export.word_variabel',
                'indikator' => 'metadata.export.word_indikator',
                default     => 'metadata.export.word_kegiatan',
            };
            $filename = "MS-{$tab}_{$pengajuanId}.doc";
            $html = view($viewName, $data)->render();

            return response($html, 200, [
                'Content-Type' => 'application/msword; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ]);
        }

        $viewName = match ($tab) {
            'variabel'  => 'metadata.export.pdf_variabel',
            'indikator' => 'metadata.export.pdf_indikator',
            default     => 'metadata.export.pdf_kegiatan',
        };

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView($viewName, $data)
                ->setPaper('a4', $tab === 'kegiatan' ? 'portrait' : 'landscape');

            return $pdf->download("MS-{$tab}_{$pengajuanId}.pdf");
        }

        return response(view($viewName, $data)->render(), 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }

    private function validateVariabel(Request $request): array
    {
        return $request->validate([
            'nomor_variabel' => ['required', 'integer', 'min:1'],
            'nama_variabel' => ['required', 'string', 'max:200'],
            'alias' => ['nullable', 'string', 'max:100'],
            'konsep' => ['nullable', 'string'],
            'definisi' => ['nullable', 'string'],
            'referensi_pemilihan' => ['nullable', 'string'],
            'referensi_waktu' => ['nullable', 'string', 'max:150'],
            'tipe_data' => ['nullable', 'string', 'max:60'],
            'klasifikasi_isian' => ['nullable', 'string'],
            'aturan_validasi' => ['nullable', 'string'],
            'kalimat_pertanyaan' => ['nullable', 'string'],
            'akses_umum' => ['nullable', 'integer', 'in:1,2'],
            'kode_sdsn' => ['nullable', 'string', 'max:50'],
            'sds_kode' => ['nullable', 'string', 'max:50'],
            'sesuai_sdsn' => ['nullable', 'boolean'],
            'sesuai_sds' => ['nullable', 'boolean'],
            'hapus_berkas' => ['nullable', 'boolean'],
            'berkas_dasar' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);
    }

    private function validateIndikator(Request $request): array
    {
        return $request->validate([
            'nomor_indikator' => ['required', 'integer', 'min:1'],
            'nama_indikator' => ['required', 'string', 'max:200'],
            'konsep' => ['nullable', 'string'],
            'definisi' => ['nullable', 'string'],
            'interpretasi' => ['nullable', 'string'],
            'metode_rumus' => ['nullable', 'string'],
            'ukuran' => ['nullable', 'string', 'max:120'],
            'satuan' => ['nullable', 'string', 'max:80'],
            'klasifikasi_penyajian' => ['nullable', 'string'],
            'komposit' => ['nullable', 'integer', 'in:1,2'],
            'indikator_pembangunan' => ['nullable', 'string', 'max:200'],
            'variabel_pembangunan' => ['nullable', 'string', 'max:200'],
            'level_estimasi' => ['nullable', 'string', 'max:120'],
            'kode_kegiatan_kol14' => ['nullable', 'string', 'max:50'],
            'akses_umum' => ['nullable', 'integer', 'in:1,2'],
            'publikasi_nama' => ['nullable', 'string', 'max:200'],
            'publikasi_kode_keg' => ['nullable', 'string', 'max:50'],
        ]);
    }

    private function baseData($pengajuanId): array
    {
        $pengajuan = DB::table('tr_pengajuan_metadata')
            ->where('id_pengajuan', $pengajuanId)
            ->firstOrFail();

        $isBps = $this->isBpsUser();
        $canEdit = in_array(strtoupper((string) $pengajuan->status), ['DRAFT', 'PERLU_PERBAIKAN'], true);

        $kegiatan = DB::table('tr_ms_kegiatan')
            ->where('id_pengajuan', $pengajuanId)
            ->first();

        $kegiatanMeta = $kegiatan && !empty($kegiatan->detail_blok_json)
            ? (json_decode($kegiatan->detail_blok_json, true) ?: [])
            : [];

        $versiSebelumnya = DB::table('tr_pengajuan_metadata')
            ->where('id_opd', $pengajuan->id_opd)
            ->where('id_pengajuan', '!=', $pengajuanId)
            ->orderByDesc('tahun')
            ->orderByDesc('versi')
            ->get();

        $jumlahVariabel = DB::table('tr_ms_variabel')->where('id_pengajuan', $pengajuanId)->count();
        $jumlahIndikator = DB::table('tr_ms_indikator')->where('id_pengajuan', $pengajuanId)->count();

        return compact(
            'pengajuan',
            'kegiatan',
            'kegiatanMeta',
            'versiSebelumnya',
            'jumlahVariabel',
            'jumlahIndikator',
            'canEdit',
            'isBps'
        );
    }

    private function isBpsUser(): bool
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        $namaRole = '';
        if (!empty($user->id_role)) {
            $namaRole = (string) (DB::table('ms_role')
                ->where('id_role', $user->id_role)
                ->value('nama_role') ?? '');
        }

        if ($namaRole === '' && !empty($user->role_kode)) {
            $namaRole = (string) $user->role_kode;
        }

        return in_array(strtoupper($namaRole), ['SUPERADMIN', 'ADMIN_BPS'], true);
    }

    private function ensureEditable($pengajuanId): void
    {
        $pengajuan = DB::table('tr_pengajuan_metadata')
            ->where('id_pengajuan', $pengajuanId)
            ->firstOrFail();

        if (!in_array(strtoupper((string) $pengajuan->status), ['DRAFT', 'PERLU_PERBAIKAN'], true)) {
            abort(403, 'Metadata terkunci.');
        }
    }
}
