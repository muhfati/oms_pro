<?php

namespace App\Imports;

use App\Models\FundSourceTypes;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FundSourceTypeImport implements ToModel, WithValidation, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $user_id = auth()->user()->id;

        $typeName = $row['type_name'];

        $check_value = DB::select("SELECT type_name FROM fund_source_types WHERE LOWER(type_name) = LOWER('$typeName')");

        if(sizeof($check_value) == 0)
        {
            return new FundSourceTypes([ 
                'uuid' => Str::uuid(),
                'type_name'=> $row['type_name'],
                'type_name_code' => $row['type_name_code'],
                'created_by' => $user_id
            ]);
        }
        return null;
    }

    public function rules():array{
        return [
            '*.type_name' =>['unique:fund_source_types'],
            '*.type_name_code' =>['required'],
        ];
    }
}
