<?php

namespace App\Imports;

use App\Models\ActivityItems;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ItemsImport implements ToModel, WithValidation, WithHeadingRow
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
        $itemName = $row['item_name'];

        $organizations = DB::table('organizations')
                    ->select('organization_id')
                    ->whereRaw('LOWER(organization_name) = ?', [strtolower($organization_name)])->first();


        if ($organizations) 
        {
            $organization_id = $organizations->organization_id;

            $check_value = DB::select("SELECT item_name FROM items WHERE LOWER(item_name) = LOWER('$itemName') AND organization_id = '$organization_id'");

            if(sizeof($check_value) == 0)
            {
                return new ActivityItems([ 
                    'uuid' => Str::uuid(),
                    'item_name'=> $row['item_name'],
                    'item_code' => $row['item_code'],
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
            '*.item_name' =>['required'],
            '*.item_code' =>['required'],
            '*.organization_name' =>['required'],
        ];
    }
}
