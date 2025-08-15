<?php

namespace App\Imports;

use App\Models\Asset;
use App\Enums\Status;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AssertBrandImport implements ToModel, WithValidation, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $auto_id = random_int(100000, 999999);
        $user_id = auth()->id();
        $year = date("Y");
    
        $type_name = $row['asset_type_name'];
        $model_number = $row['model_number'];
    
        $organizationDetails = new GeneralController();
        $organizationData = $organizationDetails->getUserOrganizationDetails();
    
        if (empty($organizationData)) {
            return null;
        }
    
        $organization_id = $organizationData[0]->organization_id;
        $abbreviation = $organizationData[0]->abraviation;
    
        $assetType = DB::table('asset_types')
            ->whereRaw('LOWER(type_name) = ?', [strtolower($type_name)])
            ->first();
    
        if (!$assetType) {
            return null;
        }
    
        $existingAsset = DB::table('assets')
            ->whereRaw('LOWER(model_number) = ?', [strtolower($model_number)])
            ->where('organization_id', $organization_id)
            ->first();
    
        if ($existingAsset) {
            return null;
        }
        else{
            
            return new Asset([
                'uuid' => Str::uuid(),
                'asset_name' => $row['asset_name'],
                'model_number' => $model_number,
                'asset_type_id' => $assetType->asset_type_id,
                'organization_id' => $organization_id,
                'created_by' => $user_id
            ]);
        }
    }

    public function rules():array{
        return [
            '*.model_number' =>['unique:assets'],
            '*.asset_type_name' =>['required'],
            '*.asset_name' =>['required'],
        ];
    }
}
