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

class RentalAssetExport implements FromCollection,WithHeadings
{
     protected $asset_type_id;

    public function __construct($asset_type_id)
    {
        $this->asset_type_id = $asset_type_id;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
        if($this->asset_type_id == 'Not Selected')
        {
            // $array = [];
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
                ->join('rental_assets', 'rental_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                ->join('rental_peoples', 'rental_peoples.rental_asset_id', '=', 'rental_assets.rental_asset_id')
                ->leftJoin('software_assets', 'software_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                ->select([
                    'asset_types.type_name',
                    'assets.asset_name',
                    'assets.model_number',
                    'asset_registrations.serial_number',
                    'asset_registrations.registration_number',
                    'asset_registrations.purchase_cost',
                    'asset_registrations.unit',
                    'asset_registrations.purchase_date',
                    'asset_registrations.warrant_end_date',
                    'fund_sources.source_name',
                    'vendors.vendor_name',
                    'asset_registrations.asset_description',
                    'conditions.condition_name',
                    'admin_hierarchies.admin_hierarchy_name',
                    'asset_specifications.ram_capacity',
                    'asset_specifications.disk_capacity',
                    'asset_specifications.cpu_capacity',
                    DB::raw("CONCAT(c.first_name, ' ', c.middle_name, ' ', c.last_name) as created_by_name"),
                    DB::raw("CONCAT(ast.first_name, ' ', ast.middle_name, ' ', ast.last_name) as assigned_user_name"),
                    'projects.project_name',
                    'asset_registrations.salvage_value',
                    'asset_registrations.useful_life',
                    'rental_peoples.first_name as rental_first_name',
                    'rental_peoples.middle_name as rental_middle_name',
                    'rental_peoples.last_name as rental_last_name',
                    'rental_assets.rent_period',
                    'rental_assets.rent_cost',
                    'rental_assets.rent_si_unit',
                    'rental_assets.rent_start_date',
                    'rental_assets.rent_end_date',
                ])
                ->where('asset_registrations.is_rental', true)
                ->where('asset_registrations.organization_id', $organization_id)
                // ->where('asset_types.uuid', $this->asset_type_id)
                ->whereNull('asset_departments.deleted_at')
                ->whereNull('asset_conditions.deleted_at')
                ->whereNull('asset_registrations.deleted_at')
                ->whereNull('rental_assets.deleted_at')
                ->whereNull('rental_peoples.deleted_at')
                ->whereNull('assets.deleted_at')
                ->get();
        }
        else{
                 // $array = [];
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
                ->join('rental_assets', 'rental_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                ->join('rental_peoples', 'rental_peoples.rental_asset_id', '=', 'rental_assets.rental_asset_id')
                ->leftJoin('software_assets', 'software_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                ->select([
                    'asset_types.type_name',
                    'assets.asset_name',
                    'assets.model_number',
                    'asset_registrations.serial_number',
                    'asset_registrations.registration_number',
                    'asset_registrations.purchase_cost',
                    'asset_registrations.unit',
                    'asset_registrations.purchase_date',
                    'asset_registrations.warrant_end_date',
                    'fund_sources.source_name',
                    'vendors.vendor_name',
                    'asset_registrations.asset_description',
                    'conditions.condition_name',
                    'admin_hierarchies.admin_hierarchy_name',
                    'asset_specifications.ram_capacity',
                    'asset_specifications.disk_capacity',
                    'asset_specifications.cpu_capacity',
                    DB::raw("CONCAT(c.first_name, ' ', c.middle_name, ' ', c.last_name) as created_by_name"),
                    DB::raw("CONCAT(ast.first_name, ' ', ast.middle_name, ' ', ast.last_name) as assigned_user_name"),
                    'projects.project_name',
                    'asset_registrations.salvage_value',
                    'asset_registrations.useful_life',
                    'rental_peoples.first_name as rental_first_name',
                    'rental_peoples.middle_name as rental_middle_name',
                    'rental_peoples.last_name as rental_last_name',
                    'rental_assets.rent_period',
                    'rental_assets.rent_cost',
                    'rental_assets.rent_si_unit',
                    'rental_assets.rent_start_date',
                    'rental_assets.rent_end_date',
                ])
                ->where('asset_registrations.is_rental', true)
                ->where('asset_registrations.organization_id', $organization_id)
                ->where('asset_types.uuid', $this->asset_type_id)
                ->whereNull('asset_departments.deleted_at')
                ->whereNull('asset_conditions.deleted_at')
                ->whereNull('asset_registrations.deleted_at')
                ->whereNull('rental_assets.deleted_at')
                ->whereNull('rental_peoples.deleted_at')
                ->whereNull('assets.deleted_at')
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
            'Fund Source',
            'Vendor Name',
            'Asset Description',
            'Condition',
            'Department Name',
            'RAM Capacity',
            'Disk Capacity',
            'CPU Capacity',
            'Created By',
            'Assigned User',
            'Project Name',
            'Salvage Value',
            'Useful Life',
            'Rental First Name',
            'Rental Middle Name',
            'Rental Last Name',
            'Rent Period',
            'Rent Cost',
            'Rent SI Unit',
            'Rent Start Date',
            'Rent End Date',
        ];
    }
}
