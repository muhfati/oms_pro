<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class ProjectServiceRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $role_project_service_admin = Role::create(['name' => 'Project Service -Admin','guard_name' => 'web','created_by'=>1]);

        $role_project_service_project_manager = Role::create(['name' => 'Project Service -Project Manager','guard_name' => 'web','created_by'=>1]);
        
        $role_project_service_staff = Role::create(['name' => 'Project Service -Staff','guard_name' => 'web','created_by'=>1]);

        $role_project_service_accountant = Role::create(['name' => 'Project Service -Accountant','guard_name' => 'web','created_by'=>1]);

        $role_project_service_chief_accountant = Role::create(['name' => 'Project Service -Chief Accountant','guard_name' => 'web','created_by'=>1]);

        $role_project_service_head_of_department = Role::create(['name' => 'Project Service -Head of Department','guard_name' => 'web','created_by'=>1]);

        $role_project_service_me = Role::create(['name' => 'Project Service -Monitering and Evaluation','guard_name' => 'web','created_by'=>1]);

        $role_project_service_director = Role::create(['name' => 'Project Service -Director','guard_name' => 'web','created_by'=>1]);

        $role_project_service_procurement = Role::create(['name' => 'Project Service -Procurement','guard_name' => 'web','created_by'=>1]);

        $role_project_service_fund_source = Role::create(['name' => 'Project Service -Fund Source','guard_name' => 'web','created_by'=>1]);
        
        $permissions_project_service_manager =  Permission::whereIn('permissions.name',[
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
         
            'View Fund Source Type',
            'Create Fund Source Type',
            'Update Fund Source Type',
            'Delete Fund Source Type',

            'View Fund Source',
            'Create Fund Source',
            'Update Fund Source',
            'Delete Fund Source',
            
            'View Social Service Fund',
            'Create Social Service Fund',
            'Update Social Service Fund',
            'Delete Social Service Fund',

            'View Health Service Fund',
            'Create Health Service Fund',
            'Update Health Service Fund',
            'Delete Health Service Fund',

            'View Bank',
            'Create Bank',
            'Update Bank',
            'Delete Bank',

            'View Confidential Document',
            'Create Confidential Document',
            'Update Confidential Document',
            'Delete Confidential Document',
            'Recive Confidential Document',

            'View Location',
            'View Education Level',

            'View Upload Type',
            'Create Upload Type',
            'Update Upload Type',
            'Delete Upload Type',

            'View Organization',
            'Change Organization Logo',
            'View Admin Hierarchy',
            'View Relation',

            'View Payment Type',
            'Create Payment Type',
            'Update Payment Type',
            'Delete Payment Type',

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
                'Project Service -Admin',

                'View Training',
                'Create Training',
                'Update Training',
                'Delete Training',
  
            ])->pluck('id','id'
        );

        $permissions_project_service_project_manager =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Project Manager',

            'View Confidential Document',
            'Create Confidential Document',
            'Update Confidential Document',
            'Delete Confidential Document',
            'Recive Confidential Document',

            'View Location',
            'View Education Level',
            'View Upload Type',
            'View Organization',
            'Change Organization Logo',
            'View Admin Hierarchy',
            'View Relation',
            'View Payment Type',
            'View Fund Source Type',
            'View Fund Source',
            'View Social Service Fund',
            'View Health Service Fund',
            'View Bank',

            'Project Service',
                'View Project Type',
                'View Stage',
                'View Status',
                'View Vendor',
                'View Item',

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

            ])->pluck('id','id'
        );

        $permissions_project_service_staff =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Staff Officer',
            'View Admin Hierarchy',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Location',
            'View Project Type',
            'View Vendor',
            'View Stage',
            'View Status',
            'View Education Level',
            'View Item',
            'View Bank',
            'View Payment Type',

            'Project Service',
                'View Project',
                'View Project Activity',
                'View Project Sub Activity',
                'Create Project Sub Activity',
                'Update Project Sub Activity',
                'Delete Project Sub Activity',
                'Complete Project Sub Activity',
                'View Health Service Fund',
                'View Social Service Fund',
                'View Relation',
                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',

            ])->pluck('id','id'
        );

        $permissions_project_service_procurement =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Procurement Officer',
            'View Admin Hierarchy',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Location',
            'View Project Type',
            'View Vendor',
            'View Stage',
            'View Status',
            'View Education Level',
            'View Item',
            'View Bank',
            'View Payment Type',

            'Project Service',
                'View Project',
                'View Project Activity',
                'View Project Sub Activity',
                'Create Project Sub Activity',
                'Update Project Sub Activity',
                'Delete Project Sub Activity',
                'Complete Project Sub Activity',
                'View Health Service Fund',
                'View Social Service Fund',
                'View Relation',
                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',

            ])->pluck('id','id'
        );

        $permissions_project_service_head_of_department =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Head of Department',
            'View Admin Hierarchy',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Location',
            'View Project Type',
            'View Vendor',
            'Create Vendor',
            'Update Vendor',
            'Assign Vendor',
            'View Stage',
            'View Status',
            'View Item',
            'View Bank',
            'View Payment Type',
            'Project Service',
                'View Project',
                'View Project Activity',
                'Approve Project Sub Activity',
                'View Project Sub Activity',
                'Denied Project Sub Activity',
                'View Health Service Fund',
                'View Social Service Fund',
                'View Relation',
                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',

            ])->pluck('id','id'
        );

        $permissions_project_service_accountant =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Accountant Officer',
            'View Admin Hierarchy',
            'View Employment Type',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Location',
            'View Upload Type',
            'View Project Type',
            'View Vendor',
            'View Stage',
            'View Status',
            'View Item',
            'View Bank',
            'View Payment Type',
            'Project Service',
                'View Project',
                'View Project Activity',
                'Approve Project Activity',
                'Denied Project Activity',
                'View Project Sub Activity',
                'Approve Project Sub Activity',
                'Denied Project Sub Activity',
                

                'View Health Service Fund',
                'View Social Service Fund',
                'View Relation',

                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',
                'Recive Confidential Document',

            ])->pluck('id','id'
        );

        $permissions_project_service_chief_accountant =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Accountant Officer',
            'Chief Accountant',
            'View Admin Hierarchy',
            'View Employment Type',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Location',
            'View Upload Type',
            'View Project Type',
            'View Vendor',
            'View Stage',
            'View Status',
            'View Item',
            'View Bank',
            'View Payment Type',
            'Project Service',
                'View Project',
                'View Project Activity',
                'Approve Project Activity',
                'View Project Sub Activity',
                'Denied Project Activity',
                'Approve Project Sub Activity',
                'Denied Project Sub Activity',
                'Complete Project Main Activity',

                'View Health Service Fund',
                'View Social Service Fund',
                'View Relation',

                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',
                'Recive Confidential Document',

            ])->pluck('id','id'
        );

        $permissions_project_service_me =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'M&E Officer',
            'View Admin Hierarchy',
            'View Employment Type',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Location',
            'View Upload Type',
            'View Project Type',
            'View Vendor',
            'View Stage',
            'View Status',
            'View Leave Type',
            'View Item',
            'View Bank',
            'View Payment Type',
            'Project Service',
                'View Project',
                'View Project Activity',
                'Approve Project Activity',
                'Denied Project Activity',
                'Approve Project Sub Activity',
                'View Project Sub Activity',
                'Denied Project Sub Activity',
                'Complete Project Main Activity',

                'View Health Service Fund',
                'View Social Service Fund',
                'View Relation',

                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',
                'Recive Confidential Document',

            ])->pluck('id','id'
        );

        $permissions_project_service_director =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Director',
            'User Module',
            'View User',
            'View Logs',
            'Setup Module',
            'View Bank',
            'View Admin Hierarchy',
            'View Employment Type',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Education Level',
            'View Payment Type',
            'View Location',
            'View Item',
            'View Upload Type',
            'View Project Type',
            'View Project Sub Activity',
            'View Vendor',
            'View Stage',
            'View Status',
            'Project Service',
                'View Project',
                'View Project Activity',
                'Approve Project Activity',
                'Denied Project Activity',
                'Approve Project Sub Activity',
                'Denied Project Sub Activity',
                'Complete Project Main Activity',

                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',
                'Recive Confidential Document',

                'View Training',
                'Create Training',
                'Update Training',
                'Delete Training',

            ])->pluck('id','id'
        );

        $permissions_project_service_fund_source =  Permission::whereIn('permissions.name',[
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
                'Project Service',
                'View Health Service Fund',
                'View Social Service Fund',
                'View Relation',
                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',
                'Recive Confidential Document',

            ])->pluck('id','id'
        );

        $role_project_service_admin->syncPermissions($permissions_project_service_manager);
        $role_project_service_project_manager->syncPermissions($permissions_project_service_project_manager);
        $role_project_service_staff->syncPermissions($permissions_project_service_staff);
        $role_project_service_procurement->syncPermissions($permissions_project_service_procurement);
        $role_project_service_head_of_department->syncPermissions($permissions_project_service_head_of_department);
        $role_project_service_accountant->syncPermissions($permissions_project_service_accountant);
        $role_project_service_chief_accountant->syncPermissions($permissions_project_service_chief_accountant);
        $role_project_service_me->syncPermissions($permissions_project_service_me);
        $role_project_service_director->syncPermissions($permissions_project_service_director);
        $role_project_service_fund_source->syncPermissions($permissions_project_service_fund_source);

        
    }
}
