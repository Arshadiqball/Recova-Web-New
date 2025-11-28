<?php
namespace App\Imports;

use App\Models\SkinColors;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ColorsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        
        // This will insert if not exists, or update if exists
        return SkinColors::updateOrCreate(
                ['name' => $row['name']], // Unique key
                [
                    'color' => $row['code'] ?? null,
                     // default if missing
                ]
            );
    }
}
