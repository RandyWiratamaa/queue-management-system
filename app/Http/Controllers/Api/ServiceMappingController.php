<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ServiceMapping;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceMappingController extends Controller
{
    protected $mapping;

    public function __construct(ServiceMapping $mapping)
    {
        $this->mapping = $mapping;
    }

    /**
     * Menampilkan seluruh mapping poliklinik.
     */
    public function preview(): JsonResponse
    {
        $data = $this->mapping->getMappingPreview();

        return response()->json([
            'success' => true,
            'total_poli' => $data->count(),
            'mapped' => $data->where('mapping_status', 'mapped')->count(),
            'not_mapped' => $data->where('mapping_status', 'not_mapped')->count(),
            'duplicate' => $data->where('mapping_status', 'duplicate')->count(),
            'data' => $data
        ]);
    }

    /**
     * Menampilkan relasi tabel SIK-QMS dan status mapping pendaftaran.
     */
    public function tablePreview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => 'sometimes|date_format:Y-m-d',
        ]);

        return response()->json([
            'success' => true,
            ...$this->mapping->getTableMappingPreview($validated['date'] ?? null),
        ]);
    }

    /**
     * Mengambil mapping berdasarkan kode poli.
     */
    public function show(string $kdPoli): JsonResponse
    {
        $service = $this->mapping->findByPoliCode($kdPoli);

        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => 'Layanan QMS belum dipetakan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $service
        ]);
    }
}
