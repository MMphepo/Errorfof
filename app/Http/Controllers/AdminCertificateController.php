<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

class AdminCertificateController extends Controller
{
    public function search()
    {
        return view('certificates.search');
    }

    public function lookup(Request $request)
    {
        $request->validate([
            'certificate_id' => 'required|string|min:1'
        ]);

        $certificate = Certificate::where('certificate_id', $request->certificate_id)->first();

        return view('certificates.search', ['certificate' => $certificate, 'searched' => true]);
    }
}
