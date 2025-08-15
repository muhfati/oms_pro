<?php

namespace App\Imports;

use App\Models\EmploymentType;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EmploymentTypeImport implements ToModel, WithValidation, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $user_id = auth()->user()->id;

        $employmentTypeName = $row['employment_type_name'];

        $check_value = DB::select("SELECT employment_type_name FROM employment_types WHERE LOWER(employment_type_name) = LOWER('$employmentTypeName')");

        if(sizeof($check_value) == 0)
        {

            return new EmploymentType([ 
                'uuid' => Str::uuid(),
                'employment_type_name'=> $row['employment_type_name'],
                'employment_type_code' => $row['employment_type_code'],
                'created_by' => $user_id
            ]);
        }
        return null;
    }

    public function rules():array{
        return [
            '*.employment_type_name' =>['unique:employment_types'],
            '*.employment_type_code' =>['required']
        ];
    }
}
