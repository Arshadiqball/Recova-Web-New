<?php
namespace App\Imports;

use App\Models\Manufacturer;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ManufacturersImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // This will insert if not exists, or update if exists
        return Manufacturer::updateOrCreate(
                ['name' => $row['name']], // Unique key
                [
                    'country' => $row['country'] ?? null,
                    'logo'    => $row['logo'] ?? 'default-logo.png' // default if missing
                ]
            );
    }
}
