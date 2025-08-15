<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AssetAndProjectServiceFundSourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        $role_asset_and_project_fund_source = Role::create(['name' => 'Asset And Project Service -Fund Source','guard_name' => 'web','created_by'=>1]);

        $permissions_asset_and_project_fund_source =  Permission::whereIn('permissions.name',[
            'Dashboard',
                'User Profile',
                'Change Password',
                'Fund Source',
                'View Admin Hierarchy',
                'View Organization',
                'View Fund Source Type',
                'View Fund Source',
                'View Location',
                'View Project Type',
                'View Vendor',
                'View Stage',
                'View Status',
                'View Item',
                'View Payment Type',
                'Project Module',
                'View Project',
                'View Project Activity',
                'View Project Sub Activity',
                'View Bank',

                'View Health Service Fund',
                'View Social Service Fund',
                'View Relation',
                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',
                'Recive Confidential Document',
                'View Asset Type',
                'View Transfer Type',
                 'View Asset',
                'Asset and Project Service',

                'View Training',

            ])->pluck('id','id'
        );

        $role_asset_and_project_fund_source->syncPermissions($permissions_asset_and_project_fund_source);
    }
}
