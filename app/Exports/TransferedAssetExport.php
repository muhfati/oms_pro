<?php

namespace App\Exports;

use App\Models\Asset;
use App\Models\AssetRegistration;
use App\Models\RentalAsset;
use App\Models\RentalPerson;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Http\Controllers\MVC\Setup\GeneralController;
use DB;

class TransferedAssetExport implements FromCollection, WithHeadings
{
    protected $asset_type_id;

    public function __construct($asset_type_id)
    {
        $this->asset_type_id = $asset_type_id;
    }

    public function collection()
    {
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;

        if($this->asset_type_id == 'Not Selected')
        {
            return DB::table('assets')
                    ->join('users as c', 'c.id', '=', 'assets.created_by')
                    ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                    ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                    ->join('projects', 'projects.project_id', '=', 'asset_registrations.project_id')
                    ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                    ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                    ->join('asset_conditions', 'asset_conditions.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                    ->join('conditions', 'conditions.condition_id', '=', 'asset_conditions.condition_id')
                    ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'asset_registrations.fund_source_id')
                    ->join('vendors', 'vendors.vendor_id', '=', 'asset_registrations.vendor_id')
                    ->leftJoin('asset_specifications', 'asset_specifications.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                    ->leftJoin('staff_assets', 'staff_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                    ->leftJoin('users as ast', 'ast.id', '=', 'staff_assets.user_id')
                    ->join('depreciation_types', 'depreciation_types.depreciation_type_id', '=', 'asset_registrations.depreciation_type_id')
                    ->leftJoin('asset_link_devices', 'asset_link_devices.link_device', '=', 'asset_registrations.asset_registration_id')
                    ->leftJoin('software_assets', 'software_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                    ->select(
                        'asset_types.type_name',
                        'assets.asset_name',
                        'assets.model_number',
                        'asset_registrations.serial_number',
                        'asset_registrations.registration_number',
                        'asset_registrations.purchase_cost',
                        'asset_registrations.unit',
                        'asset_registrations.purchase_date',
                        'asset_registrations.warrant_end_date',
                        'conditions.condition_name',
                        'admin_hierarchies.admin_hierarchy_name',
                        'asset_departments.start_date',
                        'asset_specifications.ram_capacity',
                        'asset_specifications.disk_capacity',
                        'asset_specifications.cpu_capacity',
                        'projects.project_name',
                        'fund_sources.source_name',
                        'vendors.vendor_name',
                        'asset_registrations.salvage_value',
                        'asset_registrations.useful_life',
                        DB::raw('COUNT(asset_departments.asset_department_id) as dept_count')
                    )
                    ->where('asset_registrations.organization_id', $organization_id)
                    // ->where('asset_types.uuid', $this->asset_type_id)
                    ->whereNull('asset_departments.deleted_at')
                    ->groupBy(
                        'assets.uuid',
                        'assets.asset_name',
                        'assets.asset_id',
                        'assets.model_number',
                        'users.first_name',
                        'users.middle_name',
                        'users.last_name',
                        'asset_types.type_name',
                        'asset_registrations.serial_number',
                        'asset_registrations.registration_number',
                        'admin_hierarchies.admin_hierarchy_name',
                        'asset_registrations.deleted_at',
                        'asset_registrations.asset_registration_id'
                    )
                    ->having(DB::raw('COUNT(asset_departments.asset_department_id)'), '>=', 2)
                    ->get();
        }
        else{
            return DB::table('assets')
                ->join('users as c', 'c.id', '=', 'assets.created_by')
                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                ->join('projects', 'projects.project_id', '=', 'asset_registrations.project_id')
                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                ->join('asset_conditions', 'asset_conditions.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                ->join('conditions', 'conditions.condition_id', '=', 'asset_conditions.condition_id')
                ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'asset_registrations.fund_source_id')
                ->join('vendors', 'vendors.vendor_id', '=', 'asset_registrations.vendor_id')
                ->leftJoin('asset_specifications', 'asset_specifications.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                ->leftJoin('staff_assets', 'staff_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                ->leftJoin('users as ast', 'ast.id', '=', 'staff_assets.user_id')
                ->join('depreciation_types', 'depreciation_types.depreciation_type_id', '=', 'asset_registrations.depreciation_type_id')
                ->leftJoin('asset_link_devices', 'asset_link_devices.link_device', '=', 'asset_registrations.asset_registration_id')
                ->leftJoin('software_assets', 'software_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                ->select(
                    'asset_types.type_name',
                    'assets.asset_name',
                    'assets.model_number',
                    'asset_registrations.serial_number',
                    'asset_registrations.registration_number',
                    'asset_registrations.purchase_cost',
                    'asset_registrations.unit',
                    'asset_registrations.purchase_date',
                    'asset_registrations.warrant_end_date',
                    'conditions.condition_name',
                    'admin_hierarchies.admin_hierarchy_name',
                    'asset_departments.start_date',
                    'asset_specifications.ram_capacity',
                    'asset_specifications.disk_capacity',
                    'asset_specifications.cpu_capacity',
                    'projects.project_name',
                    'fund_sources.source_name',
                    'vendors.vendor_name',
                    'asset_registrations.salvage_value',
                    'asset_registrations.useful_life',
                    DB::raw('COUNT(asset_departments.asset_department_id) as dept_count')
                )
                ->where('asset_registrations.organization_id', $organization_id)
                ->where('asset_types.uuid', $this->asset_type_id)
                ->whereNull('asset_departments.deleted_at')
                ->groupBy(
                    'assets.uuid',
                    'assets.asset_name',
                    'assets.asset_id',
                    'assets.model_number',
                    'users.first_name',
                    'users.middle_name',
                    'users.last_name',
                    'asset_types.type_name',
                    'asset_registrations.serial_number',
                    'asset_registrations.registration_number',
                    'admin_hierarchies.admin_hierarchy_name',
                    'asset_registrations.deleted_at',
                    'asset_registrations.asset_registration_id'
                )
                ->having(DB::raw('COUNT(asset_departments.asset_department_id)'), '>=', 2)
                ->get();
        }
    }

    public function headings(): array
    {
        return [
            'Asset Type',
            'Asset Name',
            'Model Number',
            'Serial Number',
            'Registration Number',
            'Purchase Cost',
            'Unit',
            'Purchase Date',
            'Warrant End Date',
            'Condition',
            'Department Name',
            'Start Date',
            'RAM Capacity',
            'Disk Capacity',
            'CPU Capacity',
            'Project Name',
            'Fund Source',
            'Vendor Name',
            'Salvage Value',
            'Useful Life',
        ];
    }
}

