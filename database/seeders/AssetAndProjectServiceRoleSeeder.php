<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AssetAndProjectServiceRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $role_asset_and_project_service_admin = Role::create(['name' => 'Asset And Project Service -Admin','guard_name' => 'web','created_by'=>1]);

        $role_asset_and_project_staff = Role::create(['name' => 'Asset And Project Service -Staff','guard_name' => 'web','created_by'=>1]);

        $role_asset_and_project_project_manager = Role::create(['name' => 'Asset And Project Service -Project Manager','guard_name' => 'web','created_by'=>1]);

        $role_asset_and_project_accountant = Role::create(['name' => 'Asset And Project Service -Accountant','guard_name' => 'web','created_by'=>1]);

        $role_asset_and_project_chief_accountant = Role::create(['name' => 'Asset And Project Service -Chief Accountant','guard_name' => 'web','created_by'=>1]);

        $role_asset_and_project_head_of_department = Role::create(['name' => 'Asset And Project Service -Head of Department','guard_name' => 'web','created_by'=>1]);

        $role_asset_and_project_me = Role::create(['name' => 'Asset And Project Service -Monitering and Evaluation','guard_name' => 'web','created_by'=>1]);

        $role_asset_and_project_director = Role::create(['name' => 'Asset And Project Service -Director','guard_name' => 'web','created_by'=>1]);

        $role_asset_and_project_procurement = Role::create(['name' => 'Asset And Project Service -Procurement','guard_name' => 'web','created_by'=>1]);



        $permissions_asset_and_project_service_admin =  Permission::whereIn('permissions.name',[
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

            'View Social Service Fund',
            'Create Social Service Fund',
            'Update Social Service Fund',
            'Delete Social Service Fund',

            'View Health Service Fund',
            'Create Health Service Fund',
            'Update Health Service Fund',
            'Delete Health Service Fund',

            'View Upload Type',
            'Create Upload Type',
            'Update Upload Type',
            'Delete Upload Type',

            'View Location',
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

            'Project Module',
                'View Project Type',
                'Create Project Type',
                'Update Project Type',
                'Delete Project Type',

                'View Stage',
                'View Status',

                'View Vendor',
                'Create Vendor',
                'Update Vendor',
                'Delete Vendor',

                'View Item',
                'Create Item',
                'Update Item',
                'Delete Item',

                'View Project',
                'Create Project',
                'Update Project',
                'Delete Project',

                'View Project Sub Activity',
                'Create Project Sub Activity',
                'Update Project Sub Activity',
                'Delete Project Sub Activity',

                'View Project Activity',
                'Create Project Activity',
                'Update Project Activity',
                'Delete Project Activity',

                'Approve Project Sub Activity',
                'Denied Project Sub Activity',

                'Approve Project Activity',
                'Denied Project Activity',

                'Complete Project Activity',
                'Assign Vendor',
                'Complete Project Sub Activity',
                'Complete Project Main Activity',
                'Asset and Project Service -Admin',
                'View Training',
                'Create Training',
                'Update Training',
                'Delete Training',
  
            ])->pluck('id','id'
        );


        $permissions_asset_and_project_procurement =  Permission::whereIn('permissions.name',[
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
            'View Stage',
            'View Status',
            'View Item',
            'View Project Type',
            'View Payment Type',
            'View Health Service Fund',
            'View Social Service Fund',
            'View Relation',
            'View Confidential Document',
            'Create Confidential Document',
            'Update Confidential Document',
            'Delete Confidential Document',
            'Recive Confidential Document',
                
            'Asset and Project Service',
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

                'View Project',
                'View Project Activity',
                'View Project Sub Activity',
                'Create Project Sub Activity',
                'Update Project Sub Activity',
                'Delete Project Sub Activity',
                'Complete Project Sub Activity',

            ])->pluck('id','id'
        );

        $permissions_asset_and_project_staff =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Staff Officer',
            'View Admin Hierarchy',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Contract Type',
            'View Location',
            'View Education Level',
            'View Vendor',
            'View Bank',
            'View Stage',
            'View Status',
            'View Item',
            'View Project Type',
            'View Payment Type',
            'View Health Service Fund',
            'View Social Service Fund',
            'View Relation',
            'View Confidential Document',
            'Create Confidential Document',
            'Update Confidential Document',
            'Delete Confidential Document',
            'Recive Confidential Document',

            'Asset and Project Service', 
                'View Project',
                'View Project Activity',
                'View Project Sub Activity',
                'Create Project Sub Activity',
                'Update Project Sub Activity',
                'Delete Project Sub Activity',
                'Complete Project Sub Activity',

            'Asset and Project Service',
                'View Asset Type',
                'View Transfer Type',
                'View Asset',

            ])->pluck('id','id'
        );

        $permissions_asset_and_project_head_of_department =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Head of Department',
            'View Admin Hierarchy',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Contract Type',
            'View Location',
            'View Education Level',
            'View Vendor',
            'View Bank',
            'View Stage',
            'View Status',
            'View Item',
            'View Project Type',
            'View Payment Type',
            'View Health Service Fund',
            'View Social Service Fund',
            'View Relation',
            'View Confidential Document',
            'Create Confidential Document',
            'Update Confidential Document',
            'Delete Confidential Document',
            'Recive Confidential Document',
            
            'Asset and Project Service',
                'View Project',
                'View Project Activity',
                'Approve Project Sub Activity',
                'View Project Sub Activity',
                'Denied Project Sub Activity',

            'Asset and Project Service',
                'View Asset Type',
                'View Transfer Type',
                'View Asset',


            ])->pluck('id','id'
        );

        $permissions_asset_and_project_me =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'M&E Officer',
            'View Admin Hierarchy',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Contract Type',
            'View Location',
            'View Education Level',
            'View Vendor',
            'View Bank',
            'View Stage',
            'View Status',
            'View Item',
            'View Project Type',
            'View Payment Type',
            'View Health Service Fund',
            'View Social Service Fund',
            'View Relation',
            'View Confidential Document',
            'Create Confidential Document',
            'Update Confidential Document',
            'Delete Confidential Document',
            'Recive Confidential Document',

            'Asset and Project Service',
                'View Project',
                'View Project Activity',
                'Approve Project Activity',
                'Denied Project Activity',
                'Approve Project Sub Activity',
                'View Project Sub Activity',
                'Denied Project Sub Activity',
                'Complete Project Main Activity',

            'Asset and Project Service',
                'View Asset Type',
                'View Transfer Type',
                'View Asset',


            ])->pluck('id','id'
        );

        $permissions_asset_and_project_accountant =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Accountant Officer',
            'View Admin Hierarchy',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Contract Type',
            'View Location',
            'View Education Level',
            'View Vendor',
            'View Bank',
            'View Stage',
            'View Status',
            'View Item',
            'View Project Type',
            'View Payment Type',
            'View Health Service Fund',
            'View Social Service Fund',
            'View Relation',
            'View Confidential Document',
            'Create Confidential Document',
            'Update Confidential Document',
            'Delete Confidential Document',
            'Recive Confidential Document',

            'Asset and Project Service',
                'View Project',
                'View Project Activity',
                'Approve Project Activity',
                'Denied Project Activity',
                'View Project Sub Activity',
                'Approve Project Sub Activity',
                'Denied Project Sub Activity',

            'Asset and Project Service',
                'View Asset Type',
                'View Transfer Type',
                'View Asset',

            ])->pluck('id','id'
        );

        $permissions_asset_and_project_chief_accountant =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Accountant Officer',
            'Chief Accountant',
            'View Admin Hierarchy',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Contract Type',
            'View Location',
            'View Education Level',
            'View Vendor',
            'View Bank',
            'View Stage',
            'View Status',
            'View Item',
            'View Project Type',
            'View Payment Type',
            'View Health Service Fund',
            'View Social Service Fund',
            'View Relation',
            'View Confidential Document',
            'Create Confidential Document',
            'Update Confidential Document',
            'Delete Confidential Document',
            'Recive Confidential Document',

            'Asset and Project Service',
                'View Project',
                'View Project Activity',
                'Approve Project Activity',
                'View Project Sub Activity',
                'Denied Project Activity',
                'Approve Project Sub Activity',
                'Denied Project Sub Activity',
                'Complete Project Main Activity',

            'Asset and Project Service',
                'View Asset Type',
                'View Transfer Type',
                'View Asset',

            ])->pluck('id','id'
        );

        $permissions_asset_and_project_project_manager =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Project Manager',

            'View Admin Hierarchy',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Contract Type',
            'View Location',
            'View Education Level',
            'View Vendor',
            'View Bank',
            'View Stage',
            'View Status',
            'View Item',
            'View Project Type',
            'View Payment Type',
            'View Health Service Fund',
            'View Social Service Fund',
            'View Relation',
            'View Confidential Document',
            'Create Confidential Document',
            'Update Confidential Document',
            'Delete Confidential Document',
            'Recive Confidential Document',

            'Asset and Project Service',
                'View Project',
                'Create Project',
                'Update Project',
                'Delete Project',

                'View Project Sub Activity',
                'Create Project Sub Activity',
                'Update Project Sub Activity',
                'Delete Project Sub Activity',

                'View Project Activity',
                'Create Project Activity',
                'Update Project Activity',
                'Delete Project Activity',

                'Approve Project Sub Activity',
                'Denied Project Sub Activity',

                'Approve Project Activity',
                'Denied Project Activity',

                'Complete Project Activity',
                'Assign Vendor',
                'Complete Project Sub Activity',
                'Complete Project Main Activity',

                'View Training',
                'Create Training',
                'Update Training',
                'Delete Training',

                'View Asset Type',
                'View Transfer Type',
                'View Asset',

            ])->pluck('id','id'
        );

        $permissions_asset_and_project_director =  Permission::whereIn('permissions.name',[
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
            'View Contract Type',
            'View Location',
            'View Education Level',
            'View Vendor',
            'View Bank',
            'View Stage',
            'View Status',
            'View Item',
            'View Project Type',
            'View Payment Type',
            'View Health Service Fund',
            'View Social Service Fund',
            'View Relation',
            'View Confidential Document',
            'Create Confidential Document',
            'Update Confidential Document',
            'Delete Confidential Document',
            'Recive Confidential Document',

            'Project Module',
                'View Project',
                'View Project Activity',
                'Approve Project Activity',
                'Denied Project Activity',
                'Approve Project Sub Activity',
                'Denied Project Sub Activity',
                'Complete Project Main Activity',

            'Asset Module',
                'View Asset Type',
                'View Transfer Type',
                'View Asset',

                'Asset and Project Service',

                'View Training',
                'Create Training',
                'Update Training',
                'Delete Training',

            ])->pluck('id','id'
        );



        $role_asset_and_project_service_admin->syncPermissions($permissions_asset_and_project_service_admin);

        $role_asset_and_project_director->syncPermissions($permissions_asset_and_project_director);
        $role_asset_and_project_project_manager->syncPermissions($permissions_asset_and_project_project_manager);
        $role_asset_and_project_chief_accountant->syncPermissions($permissions_asset_and_project_chief_accountant);
        $role_asset_and_project_accountant->syncPermissions($permissions_asset_and_project_accountant);
        $role_asset_and_project_me->syncPermissions($permissions_asset_and_project_me);
        $role_asset_and_project_head_of_department->syncPermissions($permissions_asset_and_project_head_of_department);
        $role_asset_and_project_staff->syncPermissions($permissions_asset_and_project_staff);
        $role_asset_and_project_procurement->syncPermissions($permissions_asset_and_project_procurement);
    }
}
