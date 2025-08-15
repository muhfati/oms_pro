<?php

namespace App\Imports;

use App\Models\UploadType;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UploadTypeImport implements ToModel, WithValidation, WithHeadingRow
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
        $uploadTypeName = $row['upload_name'];

        $check_value = DB::table('organizations')
                    ->select('organization_id')
                    ->whereRaw('LOWER(organization_name) = ?', [strtolower($organization_name)])->first();

        if ($check_value) {
            $organization_id = $check_value->organization_id;

            $check_value = DB::select("SELECT upload_name FROM upload_types WHERE LOWER(upload_name) = LOWER('$uploadTypeName') AND organization_id = '$organization_id'");

            if(sizeof($check_value) == 0)
            {
                return new UploadType([ 
                    'uuid' => Str::uuid(),
                    'upload_name'=> $row['upload_name'],
                    'upload_code' => $row['upload_code'],
                    'organization_id' => $organization_id,
                    'for_all'=> false,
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
            '*.upload_name' =>['required'],
            '*.upload_code' =>['required'],
            '*.organization_name' =>['required'],
        ];
    }
}
