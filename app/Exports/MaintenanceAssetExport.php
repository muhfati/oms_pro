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

class MaintenanceAssetExport implements FromCollection, WithHeadings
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
                ->join('users', 'users.id', '=', 'assets.created_by')
                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                ->join('asset_maintenances', 'asset_maintenances.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                ->leftJoin('asset_specifications', 'asset_specifications.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                ->leftJoin('conditions', 'conditions.condition_id', '=', 'asset_registrations.condition_id')
                ->leftJoin('fund_sources', 'fund_sources.fund_source_id', '=', 'asset_registrations.fund_source_id')
                ->leftJoin('vendors', 'vendors.vendor_id', '=', 'asset_registrations.vendor_id')
                ->leftJoin('projects', 'projects.project_id', '=', 'asset_registrations.project_id')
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
                    'asset_maintenances.maintenance_date',
                    'asset_maintenances.maintenances_cost',
                    'asset_maintenances.replaceable_device',
                    'asset_maintenances.next_maint_date'
                )
                ->where('asset_registrations.organization_id', $organization_id)
                // ->where('asset_types.uuid', $this->asset_type_id)
                ->whereNull('asset_departments.deleted_at')
                ->groupBy(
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
                    'asset_maintenances.maintenance_date',
                    'asset_maintenances.maintenances_cost',
                    'asset_maintenances.replaceable_device',
                    'asset_maintenances.next_maint_date'
                )
                ->havingRaw('COUNT(asset_maintenances.asset_maintenance_id) >= 2')
                ->get();
        }
        else{
                return DB::table('assets')
                ->join('users', 'users.id', '=', 'assets.created_by')
                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                ->join('asset_maintenances', 'asset_maintenances.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                ->leftJoin('asset_specifications', 'asset_specifications.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                ->leftJoin('conditions', 'conditions.condition_id', '=', 'asset_registrations.condition_id')
                ->leftJoin('fund_sources', 'fund_sources.fund_source_id', '=', 'asset_registrations.fund_source_id')
                ->leftJoin('vendors', 'vendors.vendor_id', '=', 'asset_registrations.vendor_id')
                ->leftJoin('projects', 'projects.project_id', '=', 'asset_registrations.project_id')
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
                    'asset_maintenances.maintenance_date',
                    'asset_maintenances.maintenances_cost',
                    'asset_maintenances.replaceable_device',
                    'asset_maintenances.next_maint_date'
                )
                ->where('asset_registrations.organization_id', $organization_id)
                ->where('asset_types.uuid', $this->asset_type_id)
                ->whereNull('asset_departments.deleted_at')
                ->groupBy(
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
                    'asset_maintenances.maintenance_date',
                    'asset_maintenances.maintenances_cost',
                    'asset_maintenances.replaceable_device',
                    'asset_maintenances.next_maint_date'
                )
                ->havingRaw('COUNT(asset_maintenances.asset_maintenance_id) >= 2')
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
            'Maintenance Date',
            'Maintenance Cost',
            'Replaceable Device',
            'Next Maintenance Date',
        ];
    }
}

