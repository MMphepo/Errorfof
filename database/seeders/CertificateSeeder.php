<?php

namespace Database\Seeders;

use App\Models\Certificate;
use Illuminate\Database\Seeder;

class CertificateSeeder extends Seeder
{
    public function run(): void
    {
        Certificate::create([
            'certificate_id' => 'P001',
            'owner_name' => 'Blessings Tamanga',
            'course' => 'Laravel Developer',
            'issued_at' => now()
        ]);

        Certificate::create([
            'certificate_id' => 'P002',
            'owner_name' => 'Jabulani Nyirenda',
            'course' => 'Oracledb',
            'issued_at' => now()->subMonths(2)
        ]);

        Certificate::create([
            'certificate_id' => 'P003',
            'owner_name' => 'Meylai Mphepo',
            'course' => 'Flutter developer',
            'issued_at' => now()->subMonths(4)
        ]);
    }
}
