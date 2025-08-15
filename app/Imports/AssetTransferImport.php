<?php

namespace App\Imports;

use App\Models\AssetDepartment;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Str;
use App\Enums\Status;
use DB;

class AssetTransferImport implements ToModel, WithValidation, WithHeadingRow
{
    
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $user_id = auth()->user()->id;

        $registration_number = $row['registration_number'];
        $admin_hierarchy_name = $row['department_name'];

        $organizationDetails = new GeneralController();
        $organizationData = $organizationDetails->getUserOrganizationDetails();

        if (!$organizationData || empty($organizationData[0]->organization_id)) {
            return null;
        }

        $organization_id = $organizationData[0]->organization_id;

        $adminHierarchy = DB::table('admin_hierarchies')
                            ->whereRaw('LOWER(admin_hierarchy_name) = ?', [strtolower($admin_hierarchy_name)])
                            ->where('organization_id', $organization_id)
                            ->first();

        if (!$adminHierarchy) {
            return null;
        }

        $data = DB::table('asset_registrations')
                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                ->select('asset_departments.asset_department_id', 'asset_departments.asset_registration_id')
                ->where('asset_registrations.registration_number', '=', $registration_number)
                ->where('asset_registrations.organization_id', '=', $organization_id)
                ->whereNull('asset_registrations.deleted_at')
                ->whereNull('asset_departments.deleted_at')
                ->first();

        if (!$data) {
            return null;
        }

        $delete = AssetDepartment::find($data->asset_department_id);
        if ($delete) {
            $delete->delete();
        }

        try{
            return new AssetDepartment([
                'uuid' => Str::uuid(),
                'start_date' => $row['received_date'],
                'admin_hierarchy_id' => $adminHierarchy->admin_hierarchy_id,
                'receive_comment' => $row['receive_comment'],
                'asset_registration_id' => $data->asset_registration_id,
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

    public function rules():array{
        return [
            '*.registration_number' =>['required'],
            '*.department_name' =>['required'],
            '*.received_date' =>['required'],
            '*.receive_comment' =>['required'],
        ];
    }
}
