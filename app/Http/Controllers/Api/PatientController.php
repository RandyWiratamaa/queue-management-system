<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\KhanzaIntegrationService;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    protected $khanza;

    public function __construct(KhanzaIntegrationService $khanza)
    {
        $this->khanza = $khanza;
    }

    public function search(Request $request)
    {
        $request->validate([
            'no_rkm_medis' => 'required|string|max:20'
        ]);

        $pasien = $this->khanza->searchPatient(
            $request->no_rkm_medis
        );

        if (!$pasien) {
            return response()->json([
                'success' => false,
                'message' => 'Pasien tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data pasien ditemukan.',
            'data' => $pasien
        ]);
    }

    public function registrations(string $noRkmMedis)
    {
        $data = $this->khanza->getRegistrations($noRkmMedis);

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}