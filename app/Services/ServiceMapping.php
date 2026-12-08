<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class ServiceMapping
{
    /**
     * Memetakan tabel inti SIK ke tabel QMS dan menampilkan status
     * sinkronisasi pendaftaran untuk tanggal yang diminta.
     */
    public function getTableMappingPreview(?string $date = null): array
    {
        $date = $date ?: now()->toDateString();

        $qmsServices = DB::connection('mysql')
            ->table('qms_services')
            ->select('id', 'name', 'khanza_kd_poli')
            ->get()
            ->keyBy('khanza_kd_poli');

        $qmsQueues = DB::connection('mysql')
            ->table('qms_queues')
            ->whereDate('queue_date', $date)
            ->select('id', 'queue_number', 'status', 'khanza_no_rawat')
            ->get()
            ->keyBy('khanza_no_rawat');

        $registrations = DB::connection('khanza')
            ->table('reg_periksa as rp')
            ->leftJoin('pasien as p', 'rp.no_rkm_medis', '=', 'p.no_rkm_medis')
            ->leftJoin('poliklinik as poli', 'rp.kd_poli', '=', 'poli.kd_poli')
            ->leftJoin('dokter as d', 'rp.kd_dokter', '=', 'd.kd_dokter')
            ->whereDate('rp.tgl_registrasi', $date)
            ->select([
                'rp.no_rawat', 'rp.no_reg', 'rp.tgl_registrasi', 'rp.jam_reg',
                'rp.no_rkm_medis', 'p.nm_pasien', 'rp.kd_poli', 'poli.nm_poli',
                'rp.kd_dokter', 'd.nm_dokter', 'rp.stts',
            ])
            ->orderBy('rp.jam_reg')
            ->get()
            ->map(function ($row) use ($qmsServices, $qmsQueues) {
                $service = $qmsServices->get($row->kd_poli);
                $queue = $qmsQueues->get($row->no_rawat);
                $row->qms_queue_id = $queue->id ?? null;
                $row->queue_number = $queue->queue_number ?? null;
                $row->qms_status = $queue->status ?? null;
                $row->qms_service_id = $service->id ?? null;
                $row->qms_service_name = $service->name ?? null;
                $row->mapping_status = $queue
                    ? 'mapped'
                    : ($service ? 'service_mapped' : 'service_not_mapped');

                return $row;
            });

        return [
            'date' => $date,
            'table_mappings' => [
                [
                    'sik_table' => 'poliklinik',
                    'qms_table' => 'qms_services',
                    'join' => 'poliklinik.kd_poli = qms_services.khanza_kd_poli',
                    'purpose' => 'Menghubungkan poli SIK dengan layanan antrean QMS.',
                ],
                [
                    'sik_table' => 'reg_periksa',
                    'qms_table' => 'qms_queues',
                    'join' => 'reg_periksa.no_rawat = qms_queues.khanza_no_rawat',
                    'purpose' => 'Menghubungkan pendaftaran SIK dengan tiket antrean QMS.',
                ],
                [
                    'sik_table' => 'pasien',
                    'qms_table' => 'qms_queues',
                    'join' => 'pasien.no_rkm_medis = qms_queues.khanza_no_rkm_medis',
                    'purpose' => 'Mencocokkan identitas pasien pada antrean.',
                ],
                [
                    'sik_table' => 'dokter',
                    'qms_table' => 'qms_queues',
                    'join' => 'reg_periksa.kd_dokter = dokter.kd_dokter; qms_queues.service_id = qms_services.id',
                    'purpose' => 'Informasi dokter disertakan dari pendaftaran; QMS mengelompokkan antrean melalui layanan.',
                ],
            ],
            'total_registrations' => $registrations->count(),
            'mapped' => $registrations->where('mapping_status', 'mapped')->count(),
            'service_mapped' => $registrations->where('mapping_status', 'service_mapped')->count(),
            'service_not_mapped' => $registrations->where('mapping_status', 'service_not_mapped')->count(),
            'data' => $registrations,
        ];
    }

    /**
     * Mengambil seluruh poliklinik Khanza
     * dan mencocokkannya dengan layanan QMS.
     */
    public function getMappingPreview()
    {
        $poliklinik = DB::connection('khanza')
            ->table('poliklinik')
            ->select('kd_poli', 'nm_poli')
            ->orderBy('nm_poli')
            ->get();

        $services = DB::connection('mysql')
            ->table('qms_services')
            ->select([
                'id',
                'code',
                'name',
                'queue_prefix',
                'khanza_kd_poli',
                'is_active'
            ])
            ->get();

        $mapping = $services
            ->filter(fn($item) => !empty($item->khanza_kd_poli))
            ->groupBy('khanza_kd_poli');

        return $poliklinik->map(function ($poli) use ($mapping) {

            $matches = $mapping->get($poli->kd_poli, collect());

            if ($matches->count() === 0) {
                $status = 'not_mapped';
            } elseif ($matches->count() > 1) {
                $status = 'duplicate';
            } else {
                $status = 'mapped';
            }

            return [
                'kd_poli' => $poli->kd_poli,
                'nm_poli' => $poli->nm_poli,
                'mapping_status' => $status,

                'qms_services' => $matches->map(function ($service) {
                    return [
                        'id' => $service->id,
                        'code' => $service->code,
                        'name' => $service->name,
                        'queue_prefix' => $service->queue_prefix,
                        'is_active' => (bool) $service->is_active
                    ];
                })->values()
            ];
        });
    }

    /**
     * Mengambil layanan QMS berdasarkan kode poli Khanza.
     */
    public function findByPoliCode(string $kdPoli)
    {
        $services = DB::connection('mysql')
            ->table('qms_services')
            ->where('khanza_kd_poli', $kdPoli)
            ->where('is_active', 1)
            ->get();

        if ($services->count() > 1) {
            throw new RuntimeException(
                'Terdapat lebih dari satu layanan QMS untuk kode poli ' . $kdPoli
            );
        }

        return $services->first();
    }
}
