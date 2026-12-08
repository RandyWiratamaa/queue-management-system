<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MasterDataController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\ServiceMappingController;

Route::prefix('v1')->group(function () {

    Route::get('/services', [MasterDataController::class, 'services']);
    Route::get('/services/{id}', [MasterDataController::class, 'service'])
        ->whereNumber('id');
    Route::get('/categories', [MasterDataController::class, 'categories']);
    Route::get('/counters', [MasterDataController::class, 'counters']);
    Route::get('/doctors', [MasterDataController::class, 'doctors']);
    Route::get('/patients/{rm}', [MasterDataController::class, 'patient']);
    Route::get('/registrations', [MasterDataController::class, 'registrations']);

    Route::get(
        '/table-mappings/preview',
        [ServiceMappingController::class, 'tablePreview']
    );

    Route::get(
        '/service-mappings/preview',
        [ServiceMappingController::class, 'preview']
    );

    Route::get(
        '/service-mappings/{kdPoli}',
        [ServiceMappingController::class, 'show']
    );

});

Route::prefix('khanza')->group(function () {

    Route::get('/pasien', [
        PatientController::class,
        'search'
    ]);

    Route::get('/pendaftaran/{noRkmMedis}', [
        PatientController::class,
        'registrations'
    ]);

});
