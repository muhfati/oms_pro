<?php

namespace App\Imports;

use App\Models\GeographicalLocation;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GeographicalLocationImport implements ToModel, WithValidation, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $user_id = auth()->user()->id;

        return new GeographicalLocation([
            'location_id'=> $row['location_id'],
            'location_name' => $row['location_name'],
            'parent_id' => $row['parent_id'],
            'created_by' => $user_id,
            'lable' => $row['lable'],
        ]);
    }

    public function rules():array{
        return [
            '*.location_id' =>['unique:geographical_locations'],
            '*.location_name' =>['required'],
            '*.parent_id' =>['required'],
            '*.lable' =>['required'],
        ];
    }
}
