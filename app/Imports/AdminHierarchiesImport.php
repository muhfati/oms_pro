<?php

namespace App\Imports;

use App\Models\AdminHierarchy;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;
use DB;

class AdminHierarchiesImport implements ToModel, WithValidation, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $user = auth()->user();
        $user_id = $user ? $user->id : 1;
        $organization_name = $row['organization_name'];

        $check_value = DB::table('organizations')
                    ->select('organization_id')
                    ->whereRaw('LOWER(organization_name) = ?', [strtolower($organization_name)])
                    ->first();

        $is_working_area = $row['is_working_area'];

        if($is_working_area == "True"){
            $is_working_area = true;
        }
        else{
            $is_working_area = false;
        }

        if ($check_value) {
            $organization_id = $check_value->organization_id;
            $existingData = AdminHierarchy::where('admin_hierarchy_id', $row['admin_hierarchy_id'])->first();

            if (!$existingData) {
                return new AdminHierarchy([
                    'uuid' => Str::uuid(),
                    'admin_hierarchy_id' => $row['admin_hierarchy_id'],
                    'admin_hierarchy_name' => $row['admin_hierarchy_name'],
                    'organization_id' => $organization_id,
                    'parent_id' => $row['parent_id'],
                    'is_working_area'=>$is_working_area,
                    'created_by' => $user_id
                ]);
                return null; 
            }        
        }else{
            return null; 
        }

    }

    public function rules():array{
        return [
            '*.admin_hierarchy_id' =>['unique:admin_hierarchies'],
            '*.admin_hierarchy_name' =>['required'],
            '*.organization_name' =>['required']
        ];
    }
}
