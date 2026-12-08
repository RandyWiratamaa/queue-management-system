<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;

class KhanzaIntegrationService
{
    /**
     * Menguji koneksi database Khanza.
     */
    public function testConnection()
    {
        try {
            DB::connection('khanza')->getPdo();

            return [
                'success' => true,
                'message' => 'Koneksi database Khanza berhasil.'
            ];

        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Pencarian pasien berdasarkan nomor rekam medis.
     */
    public function searchPatient(string $noRkmMedis)
    {
        return DB::connection('khanza')
            ->table('pasien')
            ->where('no_rkm_medis', $noRkmMedis)
            ->first();
    }

    /**
     * Mengambil data pendaftaran pasien.
     */
    public function getRegistrations(string $noRkmMedis)
    {
        return DB::connection('khanza')
            ->table('reg_periksa as rp')
            ->leftJoin(
                'poliklinik as p',
                'rp.kd_poli',
                '=',
                'p.kd_poli'
            )
            ->leftJoin(
                'dokter as d',
                'rp.kd_dokter',
                '=',
                'd.kd_dokter'
            )
            ->where('rp.no_rkm_medis', $noRkmMedis)
            ->select([
                'rp.no_rawat',
                'rp.no_rkm_medis',
                'rp.tgl_registrasi',
                'rp.jam_reg',
                'rp.kd_poli',
                'p.nm_poli',
                'rp.kd_dokter',
                'd.nm_dokter',
                'rp.stts',
                'rp.status_lanjut'
            ])
            ->orderByDesc('rp.tgl_registrasi')
            ->orderByDesc('rp.jam_reg')
            ->limit(20)
            ->get();
    }
}