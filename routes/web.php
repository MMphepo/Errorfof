<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminCertificateController;

Route::get('/', function () {
    return view('welcome');
});

// Test routes
Route::get('/test', function () {
    return response()->json(['status' => 'OK']);
});

Route::get('/test-certs', function () {
    try {
        $certs = \App\Models\Certificate::all();
        return response()->json(['count' => count($certs), 'certs' => $certs]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// Certificate Search Routes
Route::get('/admin/certificates/search', [AdminCertificateController::class, 'search'])->name('certificates.search');
Route::post('/admin/certificates/lookup', [AdminCertificateController::class, 'lookup'])->name('certificates.lookup');
