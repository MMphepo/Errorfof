<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function verify(Request $request)
    {
        // 1️⃣ Validate input
        $request->validate([
            'certificate_id' => 'required|string'
        ]);

        // 2️⃣ Search certificate
        $certificate = Certificate::where(
            'certificate_id',
            $request->certificate_id
        )->first();

        // 3️⃣ Return response
        if (!$certificate) {
            return response()->json([
                'valid' => false,
                'message' => 'Certificate not found'
            ], 404);
        }

        return response()->json([
            'valid' => true,
            'data' => $certificate
        ], 200);
    }
}
