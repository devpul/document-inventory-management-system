<?php

namespace App\Imports;

use App\Models\Software;
use App\Models\LicenseRegistration;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class SoftwareImport implements ToCollection, WithHeadingRow
{
    protected $userId;

    protected $importResult = [
        'success' => 0,
        'skipped' => 0,
    ];

    public function __construct($userId)
    {
        $this->userId = $userId;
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
                $normalizedRow = collect($row)->mapWithKeys(function ($value, $key) {
                    $key = strtolower(trim($key));
                    $value = trim((string) $value);
                    return [$key => $value === '' ? null : $value];
                });

                // Ambil data utama dari Excel
                $softwareName   = $normalizedRow['software_name'] ?? null;
                $owner          = $normalizedRow['owner'] ?? null;
                $vendorName     = $normalizedRow['vendor_name'] ?? null;
                $category       = $normalizedRow['category'] ?? null;
                $licenseType    = strtolower($normalizedRow['license_type'] ?? 'perpetual');
                $edition        = $normalizedRow['edition'] ?? null;
                $version        = $normalizedRow['version'] ?? null;
                $platform       = strtolower($normalizedRow['platform'] ?? 'desktop');
                $licenseKey     = $normalizedRow['license_key'] ?? null;
                $qtyPurchased   = $normalizedRow['qty_purchased'] ?? null;
                $qtyAssigned    = $normalizedRow['qty_assigned'] ?? null;
                $startDate      = $normalizedRow['start_date'] ?? null;
                $expireDate     = $normalizedRow['expire_date'] ?? null;
                $cost           = $normalizedRow['cost'] ?? null;
                $status         = strtolower($normalizedRow['status'] ?? 'active');

                // Skip jika tidak ada software_name
                if (empty($softwareName)) {
                    $this->importResult['skipped']++;
                    continue;
                }

                // Validasi enum
                $allowedLicenseType = ['perpetual', 'subscription'];
                $allowedPlatform = ['desktop', 'cloud'];
                $allowedStatus = ['active', 'inactive'];

                if (!in_array($licenseType, $allowedLicenseType)) {
                    Log::warning("❌ License type '{$licenseType}' tidak valid di baris " . ($index + 2));
                    $this->importResult['skipped']++;
                    continue;
                }

                if (!in_array($platform, $allowedPlatform)) {
                    Log::warning("❌ Platform '{$platform}' tidak valid di baris " . ($index + 2));
                    $this->importResult['skipped']++;
                    continue;
                }

                if (!in_array($status, $allowedStatus)) {
                    Log::warning("❌ Status '{$status}' tidak valid di baris " . ($index + 2));
                    $this->importResult['skipped']++;
                    continue;
                }

                // Parse tanggal
                $startDate  = $this->parseDate($startDate);
                $expireDate = $this->parseDate($expireDate);

                // Simpan software
                $software = Software::create([
                    'user_id'        => $this->userId,
                    'owner'          => $owner,
                    'software_name'  => $softwareName,
                    'vendor_name'    => $vendorName,
                    'category'       => $category,
                    'license_type'   => $licenseType,
                    'edition'        => $edition,
                    'version'        => $version,
                    'platform'       => $platform,
                ]);

                // Simpan ke license_registration
                LicenseRegistration::create([
                    'software_id'    => $software->id,
                    'license_key'    => $licenseKey,
                    'qty_purchased'  => $qtyPurchased,
                    'qty_assigned'   => $qtyAssigned,
                    'start_date'     => $startDate,
                    'expire_date'    => $expireDate,
                    'cost'           => $cost,
                    'status'         => $status,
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

    private function parseDate($value)
    {
        if (empty($value)) return null;

        try {
            if (is_numeric($value)) {
                return Carbon::instance(
                    \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)
                )->format('Y-m-d');
            }

            $parsed = Carbon::parse($value);
            return $parsed->format('Y-m-d');
        } catch (\Exception $e) {
            Log::warning("⚠️ Format tanggal tidak valid: '{$value}'");
            return null;
        }
    }
}
