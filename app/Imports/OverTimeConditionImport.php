<?php

namespace App\Imports;

use App\Models\OverTimeCondition;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OverTimeConditionImport implements ToModel, WithValidation, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $user_id = auth()->user()->id;
        $organization_name = $row['organization_name'];
        $overTimeCode = $row['over_time_code'];

        $check_value = DB::table('organizations')
                    ->select('organization_id')
                    ->whereRaw('LOWER(organization_name) = ?', [strtolower($organization_name)])->first();

        if ($check_value) {
            $organization_id = $check_value->organization_id;

            $check_value = DB::select("SELECT over_time_code FROM over_time_conditions WHERE LOWER(over_time_code) = LOWER('$overTimeCode') AND organization_id = '$organization_id'");

            if(sizeof($check_value) == 0)
            {
                return new UploadType([ 
                    'uuid' => Str::uuid(),
                    'over_time_code'=> $row['over_time_code'],
                    'over_time_percentage'=> $row['over_time_percentage'],
                    'over_time_hour' => $row['over_time_hour'],
                    'organization_id' => $organization_id,
                    'created_by' => $user_id
                ]);  
            }  

            return null; 
        }else{
            return null; // Skip this row
        }
    }

    public function rules():array{
        return [
            '*.over_time_code' =>['required'],
            '*.over_time_percentage' =>['required'],
            '*.over_time_hour' =>['required'],
            '*.organization_name' =>['required'],
        ];
    }
}
