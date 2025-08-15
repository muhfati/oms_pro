<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AssetServiceRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $role_asset_service_manager = Role::create(['name' => 'Asset Service -Admin','guard_name' => 'web','created_by'=>1]);

        $role_asset_service_procurement = Role::create(['name' => 'Asset Service -Procurement','guard_name' => 'web','created_by'=>1]);

        $role_asset_service_staff = Role::create(['name' => 'Asset Service -Staff','guard_name' => 'web','created_by'=>1]);

        $role_asset_service_accountant = Role::create(['name' => 'Asset Service -Accountant','guard_name' => 'web','created_by'=>1]);

        $role_asset_service_chief_accountant = Role::create(['name' => 'Asset Service -Chief Accountant','guard_name' => 'web','created_by'=>1]);

        $role_asset_service_head_of_department = Role::create(['name' => 'Asset Service -Head of Department','guard_name' => 'web','created_by'=>1]);

        $role_asset_service_me = Role::create(['name' => 'Asset Service -Monitering and Evaluation','guard_name' => 'web','created_by'=>1]);

        $role_asset_service_director = Role::create(['name' => 'Asset Service -Director','guard_name' => 'web','created_by'=>1]);

        $role_asset_service_fund_source = Role::create(['name' => 'Asset Service -Fund Source','guard_name' => 'web','created_by'=>1]);


        $permissions_asset_service_procurement =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Procurement Officer',
            'View Admin Hierarchy',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Contract Type',
            'View Location',
            'View Education Level',
            'View Vendor',
            'View Bank',
            'View Payment Type',

                'View Health Service Fund',
                'View Social Service Fund',
                'View Relation',
                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',
                'Recive Confidential Document',
                
            'Asset Service',
                'View Asset Type',
                'View Transfer Type',
                'View Asset',
                'Create Asset',
                'Update Asset',
                'Delete Asset',
                'Transfer Asset',
                'Assign Staff Asset',
                'Remove Staff Asset',
                'View Condition',
                
                'View Depreciation Type',
                'Create Depreciation Type',
                'Update Depreciation Type',
                'Delete Depreciation Type',

            ])->pluck('id','id'
        );

        $permissions_asset_service_manager =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'View Permission',
            'Staff Officer',
            'Project Manager',
            'Head of Department',
            'Accountant Officer',
            'Chief Accountant',
            'M&E Officer',
            'HR Officer',
            'Procurement Officer',
            'Fund Source',
            'Director',

            'User Module',
            'Setup Module',

            'View User',
            'Create User',
            'Update User',
            'Delete User',
            'View Logs',

            'View Role',
            'Create Role',
            'Update Role',
            'Delete Role',

            'View Bank',
            'Create Bank',
            'Update Bank',
            'Delete Bank',

            'View Confidential Document',
            'Create Confidential Document',
            'Update Confidential Document',
            'Delete Confidential Document',
            'Recive Confidential Document',

            'View Fund Source Type',
            'Create Fund Source Type',
            'Update Fund Source Type',
            'Delete Fund Source Type',

            'View Fund Source',
            'Create Fund Source',
            'Update Fund Source',
            'Delete Fund Source',

            'Create Payment Type',
            'Update Payment Type',
            'Delete Payment Type',
            'View Payment Type',
            'View Vendor',
            'Create Vendor',
            'Update Vendor',
            'Delete Vendor',

            'View Social Service Fund',
            'Create Social Service Fund',
            'Update Social Service Fund',
            'Delete Social Service Fund',

            'View Health Service Fund',
            'Create Health Service Fund',
            'Update Health Service Fund',
            'Delete Health Service Fund',

            'View Location',
            'View Upload Type',
            'View Education Level',
            'View Relation',
            'View Organization',
            'Change Organization Logo',
            'View Admin Hierarchy',

          

            'Asset Module',
                'View Asset Type',
                'Create Asset Type',
                'Update Asset Type',
                'Delete Asset Type',

                'View Transfer Type',
                'Create Transfer Type',
                'Update Transfer Type',
                'Delete Transfer Type',

                'View Asset',
                'Create Asset',
                'Update Asset',
                'Delete Asset',

                'Transfer Asset',
                'Assign Staff Asset',
                'Remove Staff Asset',
                'Maintenances Asset',

                'View Condition',
                'Create Condition',
                'Update Condition',
                'Delete Condition',

                'View Depreciation Type',
                'Asset Service -Admin',
  
            ])->pluck('id','id'
        );

        $permissions_asset_service_staff =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Staff Officer',
            'View Admin Hierarchy',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Location',
            'View Vendor',
            'View Education Level',
            'View Bank',
            'View Payment Type',
                'View Health Service Fund',
                'View Social Service Fund',
                'View Relation',
                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',
                'View Asset Type',
                'View Transfer Type',
                'View Asset',
                 'Asset Service',

            ])->pluck('id','id'
        );

        $permissions_asset_service_head_of_department =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Head of Department',
            'View Admin Hierarchy',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Location',
            'View Vendor',
            'View Education Level',
            'View Bank',
            'View Payment Type',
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
                'Asset Service',

            ])->pluck('id','id'
        );

        $permissions_asset_service_accountant =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Accountant Officer',
            'View Admin Hierarchy',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Location',
            'View Vendor',
            'View Education Level',
            'View Bank',
            'View Payment Type',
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
                'Asset Service',

            ])->pluck('id','id'
        );

        $permissions_asset_service_chief_accountant =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Accountant Officer',
            'Chief Accountant',
            'View Admin Hierarchy',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Location',
            'View Vendor',
            'View Education Level',
            'View Bank',
            'View Payment Type',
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
                'Asset Service',

            ])->pluck('id','id'
        );

        $permissions_asset_service_me =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'M&E Officer',
            'View Admin Hierarchy',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Location',
            'View Vendor',
            'View Education Level',
            'View Bank',
            'View Payment Type',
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
                 'Asset Service',

            ])->pluck('id','id'
        );

        $permissions_asset_service_director =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Director',
            'User Module',
            'View User',
            'View Logs',

            'View Admin Hierarchy',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Location',
            'View Vendor',
            'View Education Level',
            'View Bank',
            'View Payment Type',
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
                'Asset Service',
                'Asset Module',

            ])->pluck('id','id'
        );

        $permissions_asset_service_fund_source =  Permission::whereIn('permissions.name',[
            'Dashboard',
                'User Profile',
                'Change Password',
                'Fund Source',
                'View Admin Hierarchy',
                'View Organization',
                'View Fund Source Type',
                'View Fund Source',
                'View Location',
                'View Vendor',
                'View Education Level',
                'View Bank',
                'View Payment Type',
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
                    'Asset Service',


            ])->pluck('id','id'
        );

        $role_asset_service_manager->syncPermissions($permissions_asset_service_manager);
        $role_asset_service_procurement->syncPermissions($permissions_asset_service_procurement);
        $role_asset_service_staff->syncPermissions($permissions_asset_service_staff);
        $role_asset_service_head_of_department->syncPermissions($permissions_asset_service_head_of_department);
        $role_asset_service_accountant->syncPermissions($permissions_asset_service_accountant);
        $role_asset_service_chief_accountant->syncPermissions($permissions_asset_service_chief_accountant);
        $role_asset_service_me->syncPermissions($permissions_asset_service_me);
        $role_asset_service_director->syncPermissions($permissions_asset_service_director);
        $role_asset_service_fund_source->syncPermissions($permissions_asset_service_fund_source);
    }
}
