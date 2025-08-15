<?php

namespace App\Imports;

use App\Models\Vendor;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VendorImport implements ToModel, WithValidation, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $user_id = auth()->user()->id;

        $vendorName = $row['vendor_name'];
        $organization_name = $row['organization_name'];

        $organizations = DB::table('organizations')
                    ->select('organization_id')
                    ->whereRaw('LOWER(organization_name) = ?', [strtolower($organization_name)])->first();


        if ($organizations) 
        {
            $organization_id = $organizations->organization_id;

            $check_value = DB::select("SELECT vendor_name FROM vendors WHERE LOWER(vendor_name) = LOWER('$vendorName')  AND organization_id = '$organization_id'");

            if(sizeof($check_value) == 0)
            {
                return new Vendor([ 
                    'uuid' => Str::uuid(),
                    'vendor_name'=> $row['vendor_name'],
                    'email' => $row['email'],
                    'phone_number'=> $row['phone_number'],
                    'vendor_address'=> $row['address'],
                    'organization_id'=> $organization_id,
                    'created_by' => $user_id
                ]);
            }
            return null;
        }
        else{
            return null; // Skip this row
        }
    }

    public function rules():array{
        return [
            '*.vendor_name' =>['required'],
            '*.email' =>['required'],
            '*.phone_number' =>['required'],
            '*.address'=>['required'],
            '*.organization_name'=>['required'],
        ];
    }
}
