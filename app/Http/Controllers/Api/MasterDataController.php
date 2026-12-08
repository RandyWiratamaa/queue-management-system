<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MasterDataService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    public function __construct(private readonly MasterDataService $masterData)
    {
    }

    public function services(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'category_id' => 'sometimes|integer|min:1',
            'search' => 'sometimes|string|max:100',
            'per_page' => 'sometimes|integer|min:1|max:100',
        ]);

        return response()->json([
            'success' => true,
            'data' => $this->masterData->getServices($filters),
        ]);
    }

    public function service(int $id): JsonResponse
    {
        $service = $this->masterData->findService($id);

        if (!$service) {
            return response()->json([
                'success' => false,
                'message' => 'Layanan tidak ditemukan.',
            ], 404);
        }

        return response()->json(['success' => true, 'data' => $service]);
    }

    public function categories(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->masterData->getCategories(),
        ]);
    }

    public function counters(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->masterData->getCounters(),
        ]);
    }

    public function doctors(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'search' => 'sometimes|string|max:100',
            'per_page' => 'sometimes|integer|min:1|max:100',
        ]);

        return response()->json([
            'success' => true,
            'data' => $this->masterData->getDoctors($filters),
        ]);
    }

    public function patient(string $rm): JsonResponse
    {
        $patient = $this->masterData->findPatient($rm);

        if (!$patient) {
            return response()->json([
                'success' => false,
                'message' => 'Pasien tidak ditemukan.',
            ], 404);
        }

        return response()->json(['success' => true, 'data' => $patient]);
    }

    public function registrations(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'date' => 'sometimes|date_format:Y-m-d',
            'no_rkm_medis' => 'sometimes|string|max:15',
            'kd_poli' => 'sometimes|string|max:5',
            'per_page' => 'sometimes|integer|min:1|max:100',
        ]);

        return response()->json([
            'success' => true,
            'data' => $this->masterData->getRegistrations($filters),
        ]);
    }
}
