<?php
namespace App\Imports;

use App\Models\VehicleModel;
use App\Models\Manufacturer;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class VehicleModelsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $manufacturer = Manufacturer::where('id', $row['manufacturer_id'])->first();

if ($manufacturer) {
    VehicleModel::updateOrCreate(
        [
            'model' => $row['model'],
            'manufacturer_id' => $manufacturer->id
        ],
        []
    );
}

    }
}
