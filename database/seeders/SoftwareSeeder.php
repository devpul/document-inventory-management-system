<?php

namespace Database\Seeders;

use App\Models\LicenseRegistration;
use App\Models\Software;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SoftwareSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $software = Software::create([
            'user_id' => 31,
            'departemen_id' => 2,
            'software_name' => 'Windows 11 Pro',
            'vendor_name' => 'Microsoft',
            'category' => 'OS',
            'license_type' => 'perpetual',
            'edition' => 'Pro',
            'version' => '11',
            'platform' => 'desktop',
        ]);

        LicenseRegistration::create([
            'software_id' => $software->id,
            'license_key' => 'WIN11-XXXX-AAAA',
            'qty_purchased' => 20,
            'qty_assigned' => 18,
            'start_date' => '2024-01-01',
            'expire_date' => '2029-01-01',
            'cost' => 45000000,
            'status' => 'active',
        ]);
    }
}
