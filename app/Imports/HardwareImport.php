<?php

namespace App\Imports;

use App\Models\Hardware;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class HardwareImport implements ToCollection, WithHeadingRow
{
    public $userId;
    public $departemenId;
    public $kondisi;

    protected $requiredColumns = [
        'ip_address',
        'nama_pc',
        'jenis',
    ];

    public function __construct($userId, $departemenId, $kondisi)
    {
        $this->userId = $userId;
        $this->departemenId = $departemenId;
        $this->kondisi = $kondisi;
    }

    public function collection(Collection $rows)
    {
        if ($rows->isEmpty()) {
            throw ValidationException::withMessages([
                'file' => 'File Excel kosong atau tidak memiliki data.'
            ]);
        }

        // ✅ Ambil header dari baris pertama (keys)
        $header = array_keys($rows->first()->toArray());

        // ✅ Cek semua kolom wajib ada
        foreach ($this->requiredColumns as $col) {
            if (!in_array($col, $header)) {
                throw ValidationException::withMessages([
                    'file' => "Kolom '$col' tidak ditemukan atau salah penulisan pada header Excel!",
                ]);
            }
        }

        foreach ($rows as $index => $row) {
            // Ambil isi per kolom
            $ipAddress = $row['ip_address'] ?? null;
            $namaPc    = $row['nama_pc'] ?? null;
            $jenis     = $row['jenis'] ?? null;

            // 🧹 Trim semua value agar lebih rapi
            $ipAddress = trim((string) $ipAddress);
            $namaPc    = trim((string) $namaPc);
            $jenis     = trim(strtolower((string) $jenis));

            // ⏭️ Skip baris kosong (jika semua kolom kosong)
            if (empty($ipAddress) && empty($namaPc) && empty($jenis)) {
                continue;
            }

            // 🚨 Validasi isi per baris
            if (empty($ipAddress)) {
                throw ValidationException::withMessages([
                    'file' => 'The IP Address field is required at row ' . ($index + 1),
                ]);
            }

            if (empty($namaPc)) {
                throw ValidationException::withMessages([
                    'file' => 'Nama PC tidak boleh kosong pada baris ke-' . ($index + 1),
                ]);
            }

            if (empty($jenis)) {
                throw ValidationException::withMessages([
                    'file' => 'The Device field is required at row ' . ($index + 1),
                ]);
            }

            // ✅ Validasi jenis harus sesuai pilihan
            $allowedJenis = ['pc', 'laptop', 'server', 'printer'];
            if (!in_array($jenis, $allowedJenis)) {
                throw ValidationException::withMessages([
                    'file' => "Nilai jenis '{$jenis}' tidak valid pada baris ke-" . ($index + 1) .
                            ". Hanya boleh: " . implode(', ', $allowedJenis)
                ]);
            }

            // ✅ Simpan ke database
            Hardware::create([
                'ip_address'     => $ipAddress,
                'nama_pc'        => $namaPc,
                'jenis'          => $jenis,
                'memori'         => $row['memori'] ?? null,
                'merk'           => $row['merk'] ?? null,
                'kondisi'        => $this->kondisi,
                'user_id'        => $this->userId,
                'departemen_id'  => $this->departemenId,
            ]);
        }
    }

    // 👇 ini penting untuk abaikan huruf besar kecil di header
    public function headingRow(): int
    {
        return 1; // header ada di baris pertama
    }
}
