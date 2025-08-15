<?php

namespace App\Imports;

use App\Models\SalaryScales;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SalaryScalesImport implements ToModel, WithValidation, WithHeadingRow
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
        $sourceName = $row['source_name'];
        $scaleCode = $row['scale_code'];
        $educationLevelName = $row['education_level_name'];

        $organizations = DB::table('organizations')
                    ->select('organization_id')
                    ->whereRaw('LOWER(organization_name) = ?', [strtolower($organization_name)])->first();

        $fund_sources = DB::table('fund_sources')
                    ->select('fund_source_id')
                    ->whereRaw('LOWER(source_name) = ?', [strtolower($sourceName)])->first();


        $education_levels = DB::table('education_levels')
                            ->select('education_level_id')
                            ->whereRaw('LOWER(education_level_name) = ?', [strtolower($educationLevelName)])->first();

        if ($organizations && $fund_source_types && $education_levels) 
        {
            $organization_id = $organizations->organization_id;
            $fund_source_id = $fund_sources->fund_source_id;
            $education_level_id = $education_levels->education_level_id;

            $check_value = DB::select("SELECT scale_code FROM salary_scales WHERE LOWER(scale_code) = LOWER('$scaleCode') AND organization_id = '$organization_id'");

            if(sizeof($check_value) == 0)
            {
                return new SalaryScales([ 
                    'uuid' => Str::uuid(),
                    'scale_code'=> $row['scale_code'],
                    'salary_amount' => $row['salary_amount'],
                    'unit'=> $row['unit'],
                    'stipend_percent' => $stipend_percent,
                    'education_level_id' => $education_level_id,
                    'fund_source_id' => $fund_source_id,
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
            '*.scale_code' =>['required'],
            '*.salary_amount' =>['required'],
            '*.unit' =>['required'],
            '*.stipend_percent' =>['required'],
            '*.education_level_name' =>['required'],
            '*.source_name' =>['required'],
            '*.organization_name' =>['required'],
        ];
    }
}
