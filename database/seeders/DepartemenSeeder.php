<?php

namespace Database\Seeders;

use App\Models\Departemen;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DepartemenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // default 5 values
        Departemen::insert([
            [
                'nama_departemen' => 'IT',
                'deskripsi' => 'Information Technology',
            ],
            [
                'nama_departemen' => 'HR',
                'deskripsi' => 'Human Resources',
            ],
            [
                'nama_departemen' => 'FN',
                'deskripsi' => 'FINANCE',
            ],
            [
                'nama_departemen' => 'MKT',
                'deskripsi' => 'Marketing',
            ],
            [
                'nama_departemen' => 'SLS',
                'deskripsi' => 'Sales',
            ],
        ]); 
    }
}
