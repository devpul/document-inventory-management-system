<?php

namespace Database\Seeders;

use Exception;
use App\Models\Hardware;
use App\Models\HardwareSpec;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class HardwareSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try{
            $hardware = Hardware::create([
                'user_id' => 31, // MIH
                'departemen_id' => 1, //IT
                'device_type' => 'laptop', 
                'brand' => 'Lenovo', 
                'model' => 'Thinkpad T14 Gen2', 
                'serial_number' => 'SN-LNV-0001',
                'purchase_date' => '2024-04-10',
                'waranty_expiry' => '2027-04-10',
                'status' => 'active',
                'condition' => 'normal',
            ]);

            HardwareSpec::create([
                'hardware_id' => $hardware->id,
                'cpu' => 'Intel i5-1135G7',
                'memory' => '16 GB',
                'storage' => '512 GB SSD',
                'os_version' => 'Windows 11 Pro',
                'gpu' => 'Intel Iris Xe',
                'ip_address' => '10.10.1.15',
                'mac_address' => '00-1A-XX-45-11-01',
            ]);

            echo "✅ Berhasil seeding data ke database!";
        }catch(Exception $e){
            echo 'gagal ' . $e->getMessage();
        }
    }
}
