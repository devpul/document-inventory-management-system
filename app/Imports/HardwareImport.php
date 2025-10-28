<?php

namespace App\Imports;

use App\Models\Hardware;
use App\Models\HardwareSpec;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class HardwareImport implements ToCollection, WithHeadingRow
{
    protected $userId;
    protected $departemenId;

    protected $importResult = [
        'success' => 0,
        'skipped' => 0,
    ];

    public function __construct($userId, $departemenId)
    {
        $this->userId = $userId;
        $this->departemenId = $departemenId;
    }

    public function collection(Collection $rows)
    {
        if ($rows->isEmpty()) {
            throw ValidationException::withMessages([
                'file' => 'File Excel kosong atau tidak memiliki data.'
            ]);
        }

        DB::beginTransaction();

        try {
            foreach ($rows as $index => $row) {
                // 🔹 Normalisasi key & value
                $normalizedRow = collect($row)->mapWithKeys(function ($value, $key) {
                    $key = strtolower(trim($key));
                    $value = trim((string) $value);
                    return [$key => $value === '' ? null : $value]; // kalau kosong → null
                });

                // 🔹 Ambil data
                $deviceType = strtolower($normalizedRow['device_type'] ?? '');
                $brand = $normalizedRow['brand'] ?? null;
                $model = $normalizedRow['model'] ?? null;
                $serialNumber = $normalizedRow['serial_number'] ?? null;
                $purchaseDate = $normalizedRow['purchase_date'] ?? null;
                $warrantyExpiry = $normalizedRow['waranty_expiry'] ?? null;
                $status = strtolower($normalizedRow['status'] ?? 'active');
                $condition = strtolower($normalizedRow['condition'] ?? 'normal');

                // 🔹 Skip jika semua kolom utama kosong
                if (empty($deviceType) && empty($brand) && empty($model) && empty($serialNumber)) {
                    $this->importResult['skipped']++;
                    continue;
                }

                // 🔹 Validasi enum
                $allowedDevice = ['laptop', 'pc', 'printer', 'server', 'mouse', 'keyboard'];
                $allowedStatus = ['active', 'repair', 'spare'];
                $allowedCondition = ['normal', 'minor issue', 'major issue'];

                if (!in_array($deviceType, $allowedDevice)) {
                    Log::warning("❌ Device type '{$deviceType}' tidak valid di baris " . ($index + 2));
                    $this->importResult['skipped']++;
                    continue;
                }

                if (!in_array($status, $allowedStatus)) {
                    Log::warning("❌ Status '{$status}' tidak valid di baris " . ($index + 2));
                    $this->importResult['skipped']++;
                    continue;
                }

                if (!in_array($condition, $allowedCondition)) {
                    Log::warning("❌ Condition '{$condition}' tidak valid di baris " . ($index + 2));
                    $this->importResult['skipped']++;
                    continue;
                }

                // 🔹 Parse tanggal (kalau null → tetap null)
                $purchaseDate = $this->parseDate($purchaseDate);
                $warrantyExpiry = $this->parseDate($warrantyExpiry);

                // 🔹 Simpan ke tabel hardware
                $hardware = Hardware::create([
                    'user_id' => $this->userId,
                    'departemen_id' => $this->departemenId,
                    'device_type' => $deviceType,
                    'brand' => $brand,
                    'model' => $model,
                    'serial_number' => $serialNumber,
                    'purchase_date' => $purchaseDate,
                    'waranty_expiry' => $warrantyExpiry,
                    'status' => $status,
                    'condition' => $condition,
                ]);

                // 🔹 Simpan ke tabel hardware_spec
                HardwareSpec::create([
                    'hardware_id' => $hardware->id,
                    'cpu' => $normalizedRow['cpu'] ?? null,
                    'memory' => $normalizedRow['memory'] ?? null,
                    'storage' => $normalizedRow['storage'] ?? null,
                    'os_version' => $normalizedRow['os_version'] ?? null,
                    'gpu' => $normalizedRow['gpu'] ?? null,
                    'ip_address' => $normalizedRow['ip_address'] ?? null,
                    'mac_address' => $normalizedRow['mac_address'] ?? null,
                ]);

                $this->importResult['success']++;
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw ValidationException::withMessages([
                'file' => 'Terjadi kesalahan saat import: ' . $e->getMessage()
            ]);
        }

        Log::info("✅ Import selesai: {$this->importResult['success']} baris sukses, {$this->importResult['skipped']} dilewati.");
    }

    public function headingRow(): int
    {
        return 1;
    }

    // 🔹 Fungsi bantu parse tanggal
    private function parseDate($value)
    {
        if (empty($value)) return null;

        try {
            // Excel date numeric
            if (is_numeric($value)) {
                return Carbon::instance(
                    \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)
                )->format('Y-m-d');
            }

            // String date biasa
            $parsed = Carbon::parse($value);
            return $parsed->format('Y-m-d');
        } catch (\Exception $e) {
            Log::warning("⚠️ Format tanggal tidak valid: '{$value}'");
            return null;
        }
    }
}
