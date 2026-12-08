<?php

namespace App\Services;

use App\Models\Qms\Counter;
use App\Models\Qms\Service;
use App\Models\Qms\ServiceCategory;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class MasterDataService
{
    public function getServices(array $filters = []): LengthAwarePaginator
    {
        return Service::query()
            ->with('category:id,code,name')
            ->where('is_active', true)
            ->when(isset($filters['category_id']), fn ($query) =>
                $query->where('category_id', $filters['category_id']))
            ->when(isset($filters['search']), function ($query) use ($filters) {
                $search = $filters['search'];
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate($filters['per_page'] ?? 20);
    }

    public function findService(int $id): ?Service
    {
        return Service::query()
            ->with([
                'category:id,code,name,description',
                'counters' => fn ($query) => $query
                    ->where('qms_counters.is_active', true)
                    ->wherePivot('is_active', true)
                    ->orderBy('qms_counters.name'),
            ])
            ->where('is_active', true)
            ->find($id);
    }

    public function getCategories(): \Illuminate\Support\Collection
    {
        return ServiceCategory::query()
            ->where('is_active', true)
            ->withCount(['services' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function getCounters(): \Illuminate\Support\Collection
    {
        return Counter::query()
            ->where('is_active', true)
            ->with(['services' => fn ($query) => $query
                ->where('qms_services.is_active', true)
                ->wherePivot('is_active', true)
                ->orderBy('qms_services.sort_order')])
            ->orderBy('name')
            ->get();
    }

    public function findPatient(string $medicalRecordNumber): ?object
    {
        return DB::connection('khanza')
            ->table('pasien')
            ->select([
                'no_rkm_medis',
                'nm_pasien',
                'jk',
                'tgl_lahir',
                'no_tlp',
            ])
            ->where('no_rkm_medis', $medicalRecordNumber)
            ->first();
    }

    public function getDoctors(array $filters = []): LengthAwarePaginator
    {
        return DB::connection('khanza')
            ->table('dokter')
            ->where('status', '1')
            ->when(isset($filters['search']), fn ($query) =>
                $query->where('nm_dokter', 'like', '%' . $filters['search'] . '%'))
            ->select('kd_dokter', 'nm_dokter', 'jk', 'kd_sps')
            ->orderBy('nm_dokter')
            ->paginate($filters['per_page'] ?? 20);
    }

    public function getRegistrations(array $filters = []): LengthAwarePaginator
    {
        return DB::connection('khanza')
            ->table('reg_periksa as rp')
            ->leftJoin('pasien as p', 'rp.no_rkm_medis', '=', 'p.no_rkm_medis')
            ->leftJoin('poliklinik as poli', 'rp.kd_poli', '=', 'poli.kd_poli')
            ->leftJoin('dokter as d', 'rp.kd_dokter', '=', 'd.kd_dokter')
            ->when(isset($filters['date']), fn ($query) =>
                $query->whereDate('rp.tgl_registrasi', $filters['date']))
            ->when(isset($filters['no_rkm_medis']), fn ($query) =>
                $query->where('rp.no_rkm_medis', $filters['no_rkm_medis']))
            ->when(isset($filters['kd_poli']), fn ($query) =>
                $query->where('rp.kd_poli', $filters['kd_poli']))
            ->select([
                'rp.no_rawat',
                'rp.no_reg',
                'rp.tgl_registrasi',
                'rp.jam_reg',
                'rp.no_rkm_medis',
                'p.nm_pasien',
                'rp.kd_poli',
                'poli.nm_poli',
                'rp.kd_dokter',
                'd.nm_dokter',
                'rp.stts',
                'rp.status_lanjut',
            ])
            ->orderByDesc('rp.tgl_registrasi')
            ->orderByDesc('rp.jam_reg')
            ->paginate($filters['per_page'] ?? 20);
    }
}
