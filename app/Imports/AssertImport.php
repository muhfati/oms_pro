<?php

namespace App\Imports;

use App\Models\Asset;
use App\Models\AssetRegistration;
use App\Models\AssetSpecification;
use App\Models\AssetCondition;
use App\Models\AssetDepartment;
use App\Enums\Status;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AssertImport implements ToModel, WithValidation, WithHeadingRow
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
        $source_name = $row['fund_source_name'];
        $model_number = $row['model_number'];
        $vendor_name = $row['vendor_name'];
        $condition_name = $row['condition_name'];
        $admin_hierarchy_name = $row['department_name'];
        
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
           
        if ($existingAsset) 
        {
            $fundSource = DB::table('fund_sources')
                            ->whereRaw('LOWER(source_name) = ?', [strtolower($source_name)])
                            ->where('organization_id', $organization_id)
                            ->first();
    
            $vendor = DB::table('vendors')
                        ->whereRaw('LOWER(vendor_name) = ?', [strtolower($vendor_name)])
                        ->where('organization_id', $organization_id)
                        ->first();
        
            $condition = DB::table('conditions')
                        ->whereRaw('LOWER(condition_name) = ?', [strtolower($condition_name)])
                        ->where('organization_id', $organization_id)
                        ->first();
        
            $adminHierarchy = DB::table('admin_hierarchies')
                            ->whereRaw('LOWER(admin_hierarchy_name) = ?', [strtolower($admin_hierarchy_name)])
                            ->where('organization_id', $organization_id)
                            ->first();
                           
            if (!$fundSource || !$vendor || !$condition || !$adminHierarchy) {
                return null;
            }
            
            $assetId = $existingAsset->asset_id;
           
            try
            {
                $registration = AssetRegistration::create([
                    'uuid' => Str::uuid(),
                    'serial_number' => $row['serial_number'],
                    'registration_number' => "{$abbreviation}/{$model_number}/{$auto_id}/{$year}",
                    'purchase_cost' => $row['purchase_cost'],
                    'unit' => $row['unit'],
                    'purchase_date' => $row['purchase_date'],
                    'warrant_end_date' => $row['warrant_end_date'],
                    'asset_type_id' => $assetType->asset_type_id,
                    'asset_id' => $assetId,
                    'fund_source_id' => $fundSource->fund_source_id,
                    'vendor_id' => $vendor->vendor_id,
                    'organization_id' => $organization_id,
                    'created_by' => $user_id
                ]);
        
                if ($assetType->asset_type_id == 1) {
                    AssetSpecification::create([
                        'uuid' => Str::uuid(),
                        'ram_capacity' => $row['ram_capacity'],
                        'disk_capacity' => $row['disk_capacity'],
                        'cpu_capacity' => $row['cpu_capacity'],
                        'asset_registration_id' => $registration->asset_registration_id,
                        'created_by' => $user_id
                    ]);
                }
            
                AssetCondition::create([
                    'uuid' => Str::uuid(),
                    'start_date' => $row['condition_start_date'],
                    'condition_id' => $condition->condition_id,
                    'asset_registration_id' => $registration->asset_registration_id,
                    'created_by' => $user_id
                ]);
            
                return new AssetDepartment([
                    'uuid' => Str::uuid(),
                    'start_date' => $row['received_date'],
                    'admin_hierarchy_id' => $adminHierarchy->admin_hierarchy_id,
                    'receive_comment' => Status::received->value,
                    'asset_registration_id' => $registration->asset_registration_id,
                    'created_by' => $user_id
                ]);
            }
            catch (Exception $e)
            {
                dd($e->getMessage());
                $errorResponse = [
                   'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=>$e->getMessage()
                ];

                return response()->json($errorResponse);
            }
            
        }
        else{
            
            $fundSource = DB::table('fund_sources')
                            ->whereRaw('LOWER(source_name) = ?', [strtolower($source_name)])
                            ->where('organization_id', $organization_id)
                            ->first();
    
            $vendor = DB::table('vendors')
                        ->whereRaw('LOWER(vendor_name) = ?', [strtolower($vendor_name)])
                        ->where('organization_id', $organization_id)
                        ->first();
        
            $condition = DB::table('conditions')
                            ->whereRaw('LOWER(condition_name) = ?', [strtolower($condition_name)])
                            ->where('organization_id', $organization_id)
                            ->first();
        
            $adminHierarchy = DB::table('admin_hierarchies')
                                ->whereRaw('LOWER(admin_hierarchy_name) = ?', [strtolower($admin_hierarchy_name)])
                                ->where('organization_id', $organization_id)
                                ->first();
        
            if (!$fundSource || !$vendor || !$condition || !$adminHierarchy) {
                return null;
            }
            try{
                $asset = Asset::create([
                    'uuid' => Str::uuid(),
                    'asset_name' => $row['asset_name'],
                    'model_number' => $model_number,
                    'asset_type_id' => $assetType->asset_type_id,
                    'organization_id' => $organization_id,
                    'created_by' => $user_id
                ]);
            
                $registration = AssetRegistration::create([
                    'uuid' => Str::uuid(),
                    'serial_number' => $row['serial_number'],
                    'registration_number' => "{$abbreviation}/{$model_number}/{$auto_id}/{$year}",
                    'purchase_cost' => $row['purchase_cost'],
                    'unit' => $row['unit'],
                    'purchase_date' => $row['purchase_date'],
                    'warrant_end_date' => $row['warrant_end_date'],
                    'asset_type_id' => $assetType->asset_type_id,
                    'asset_id' => $asset->asset_id,
                    'fund_source_id' => $fundSource->fund_source_id,
                    'vendor_id' => $vendor->vendor_id,
                    'organization_id' => $organization_id,
                    'created_by' => $user_id
                ]);
            
                if ($assetType->asset_type_id == 1) {
                    AssetSpecification::create([
                        'uuid' => Str::uuid(),
                        'ram_capacity' => $row['ram_capacity'],
                        'disk_capacity' => $row['disk_capacity'],
                        'cpu_capacity' => $row['cpu_capacity'],
                        'asset_registration_id' => $registration->asset_registration_id,
                        'created_by' => $user_id
                    ]);
                }
            
                AssetCondition::create([
                    'uuid' => Str::uuid(),
                    'start_date' => $row['condition_start_date'],
                    'condition_id' => $condition->condition_id,
                    'asset_registration_id' => $registration->asset_registration_id,
                    'created_by' => $user_id
                ]);
            
                return new AssetDepartment([
                    'uuid' => Str::uuid(),
                    'start_date' => $row['received_date'],
                    'admin_hierarchy_id' => $adminHierarchy->admin_hierarchy_id,
                    'receive_comment' => Status::received->value,
                    'asset_registration_id' => $registration->asset_registration_id,
                    'created_by' => $user_id
                ]);
            }
            catch (Exception $e){
                dd($e->getMessage());
                $errorResponse = [
                   'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=>$e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
    }

    public function rules():array{
        return [
            // '*.model_number' =>['unique:assets'],
            '*.model_number' =>['required'],
            '*.serial_number' =>['unique:asset_registrations'],
            '*.asset_type_name' =>['required'],
            '*.fund_source_name' =>['required'],
            '*.vendor_name' =>['required'],
            '*.condition_name' =>['required'],
            '*.department_name' =>['required'],
            '*.asset_name' =>['required'],
            '*.purchase_cost' =>['required'],
            '*.purchase_date' =>['required'],
            '*.unit' =>['required'],
            // '*.condition_start_date' =>['required'],
            // '*.received_date' =>['required'],
            '*.warrant_end_date' =>['required'],
        ];
    }
}
