<?php
namespace App\Imports;

use App\Models\VehicleType;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class VehicleTypesImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return VehicleType::updateOrCreate(
            ['model' => $row['type_name']],
            []
        );
    }
}
