<?php

namespace App\Imports;

use App\Models\FundSource;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FundSourceImport implements ToModel, WithValidation, WithHeadingRow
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
        $type_name = $row['fund_source_type_name'];
        $sourceName = $row['source_name'];

        $organizations = DB::table('organizations')
                    ->select('organization_id')
                    ->whereRaw('LOWER(organization_name) = ?', [strtolower($organization_name)])->first();

        $fund_source_types = DB::table('fund_source_types')
                    ->select('fund_source_type_id')
                    ->whereRaw('LOWER(type_name) = ?', [strtolower($type_name)])->first();

        if ($organizations && $fund_source_types) 
        {
            $organization_id = $organizations->organization_id;
            $fund_source_type_id = $fund_source_types->fund_source_type_id;

            $check_value = DB::select("SELECT source_name FROM fund_sources WHERE LOWER(source_name) = LOWER('$sourceName') AND organization_id = '$organization_id'");

            if(sizeof($check_value) == 0)
            {
                return new FundSource([ 
                    'uuid' => Str::uuid(),
                    'source_name'=> $row['source_name'],
                    'source_email' => $row['source_email'],
                    'source_phone_number'=> $row['source_phone_number'],
                    'fund_source_type_id' => $fund_source_type_id,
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
            '*.source_name' =>['required'],
            '*.source_email' =>['required'],
            '*.source_phone_number' =>['required'],
            '*.fund_source_type_name' =>['required'],
            '*.organization_name' =>['required'],
        ];
    }
}
