<?php

namespace Database\Seeders;

use App\Models\Hardware;
use Exception;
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
            Hardware::create([
                // 'user_id' => 9, //abdul baria (admin)
                // 'departemen_id' => 1,  //IT
                // 'departemen_id' => 1,  //IT
                // 'departemen_id' => 1,  //IT
                // 'departemen_id' => 1,  //IT
                // 'departemen_id' => 1,  //IT
            ]);

            echo "✅ Berhasil seeding data ke database!";
        }catch(Exception $e){
            echo "Gagal seeding data!";
        }
    }
}
