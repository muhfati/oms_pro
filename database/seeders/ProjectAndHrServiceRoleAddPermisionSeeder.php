<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;


class ProjectAndHrServiceRoleAddPermisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $role_project_and_hr_head_of_department = Role::where('name', 'Project And Human Resource Service -Head of Department')->first();
        $role_project_and_hr_director = Role::where('name', 'Project And Human Resource Service -Director')->first();
        $role_hr_service_head_of_department = Role::where('name', 'Human Resource Service -Head of Department')->first();
        $role_hr_service_director = Role::where('name', 'Human Resource Service -Director')->first();
        $role_hr_and_asset_service_director = Role::where('name', 'Human Resource And Asset Service -Director')->first();
        $role_hr_and_asset_service_head_of_department = Role::where('name', 'Human Resource And Asset Service -Head of Department')->first();

        $permissions_project_and_hr_service_head_of_department =  Permission::whereIn('permissions.name',[
            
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
            'View Over Time Condition',
            'View Vendor',
            'View Education Level',
            'View Bank',
            'View Confidential Document',
            'Create Confidential Document',
            'Update Confidential Document',
            'Delete Confidential Document',
            'Recive Confidential Document',
            'View Relation',
            'View Health Service Fund',
            'View Social Service Fund',
            'View Stage',
            'View Status',
            'View Payment Type',
                'Create Leave Request',
                'Update Leave Request',
                'Delete Leave Request',
                'View Leave Request',
                'View Leave Type',
                'View Leave Condition',
                'View Salary Scale',
                'View Salary Slip',
                'View Tax Deduction',
                'View Advance Salary Request',
                'Create Advance Salary Request',
                'Update Advance Salary Request',
                'Delete Advance Salary Request',
                'View Advertisement',
                'View Program',
                'View Application',
                'Create Application',
                'Update Application',
                'Delete Application',
                'View Attendance',

                'Project and HR Service',
                'View Project',
                'View Project Activity',
                'Approve Project Activity',
                'Denied Project Activity',
                'Approve Project Sub Activity',
                'Denied Project Sub Activity',
                'Complete Project Main Activity',

                'Denied Leave Request',
                'Approve Leave Request',

            ])->pluck('id','id'
        );

        $permissions_project_and_hr_service_director =  Permission::whereIn('permissions.name',[
            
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
            'View Over Time Condition',
            'View Vendor',
            'View Education Level',
            'View Bank',
            'View Confidential Document',
            'Create Confidential Document',
            'Update Confidential Document',
            'Delete Confidential Document',
            'Recive Confidential Document',
            'View Relation',
            'View Health Service Fund',
            'View Social Service Fund',
            'View Stage',
            'View Status',
            'View Payment Type',
            'HR Module',
                'Create Leave Request',
                'Update Leave Request',
                'Delete Leave Request',
                'View Leave Request',
                'View Leave Type',
                'View Leave Condition',
                'View Salary Scale',
                'View Salary Slip',
                'View Tax Deduction',
                'View Advance Salary Request',
                'Create Advance Salary Request',
                'Update Advance Salary Request',
                'Delete Advance Salary Request',
                'View Advertisement',
                'View Program',
                'View Application',
                'Create Application',
                'Update Application',
                'Delete Application',
                'View Attendance',
                

            'Project Module',
                'View Project',
                'View Project Activity',
                'Approve Project Activity',
                'Denied Project Activity',
                'Approve Project Sub Activity',
                'Denied Project Sub Activity',
                'Complete Project Main Activity',

                'Denied Leave Request',
                'Approve Leave Request',

            ])->pluck('id','id'
        );

        $permissions_hr_service_head_of_department =  Permission::whereIn('permissions.name',[
            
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
            'View Over Time Condition',
            'View Vendor',
            'View Education Level',
            'View Bank',
            'View Payment Type',
            'HR Service',
                'Create Leave Request',
                'Update Leave Request',
                'Delete Leave Request',
                'View Leave Request',
                'View Leave Type',
                'View Leave Condition',
                'View Salary Scale',
                'View Salary Slip',
                'View Health Service Fund',
                'View Social Service Fund',
                'View Tax Deduction',
                'View Relation',
                'View Advance Salary Request',
                'Create Advance Salary Request',
                'Update Advance Salary Request',
                'Delete Advance Salary Request',
                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',
                'Recive Confidential Document',

                'View Advertisement',
                'View Program',
                'View Application',
                'Create Application',
                'Update Application',
                'Delete Application',
                'View Attendance',

                'Denied Leave Request',
                'Approve Leave Request',
            ])->pluck('id','id'
        );

        $permissions_hr_service_director =  Permission::whereIn('permissions.name',[
            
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
            'View Over Time Condition',
            'View Vendor',
            'View Education Level',
            'View Bank',
            'View Payment Type',
            'HR Service',
                'Create Leave Request',
                'Update Leave Request',
                'Delete Leave Request',
                'View Leave Request',
                'View Leave Type',
                'View Leave Condition',
                'View Salary Scale',
                'View Salary Slip',
                'View Health Service Fund',
                'View Social Service Fund',
                'View Tax Deduction',
                'View Relation',
                'View Advance Salary Request',
                'Create Advance Salary Request',
                'Update Advance Salary Request',
                'Delete Advance Salary Request',
                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',
                'Recive Confidential Document',

                'View Advertisement',
                'View Program',
                'View Application',
                'Create Application',
                'Update Application',
                'Delete Application',
                'View Attendance',

                'Denied Leave Request',
                'Approve Leave Request',

            ])->pluck('id','id'
        );

        $permissions_hr_and_asset_service_head_of_department =  Permission::whereIn('permissions.name',[
           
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
            'View Over Time Condition',
            'View Vendor',
            'View Education Level',
            'View Bank',
            'View Payment Type',

                'Create Leave Request',
                'Update Leave Request',
                'Delete Leave Request',
                'View Leave Request',
                'View Leave Type',
                'View Leave Condition',
                'View Salary Scale',
                'View Salary Slip',
                'View Health Service Fund',
                'View Social Service Fund',
                'View Tax Deduction',
                'View Relation',
                'View Advance Salary Request',
                'Create Advance Salary Request',
                'Update Advance Salary Request',
                'Delete Advance Salary Request',
                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',
                'Recive Confidential Document',

                'View Advertisement',
                'View Program',
                'View Application',
                'Create Application',
                'Update Application',
                'Delete Application',

                'View Asset Type',
                'View Transfer Type',
                'View Asset',
                'View Attendance',
                'HR and Asset Service',

                'Denied Leave Request',
                'Approve Leave Request',

            ])->pluck('id','id'
        );

        $permissions_hr_and_asset_service_director =  Permission::whereIn('permissions.name',[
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
            'View Over Time Condition',
            'View Vendor',
            'View Education Level',
            'View Bank',
            'View Payment Type',
                'Create Leave Request',
                'Update Leave Request',
                'Delete Leave Request',
                'View Leave Request',
                'View Leave Type',
                'View Leave Condition',
                'View Salary Scale',
                'View Salary Slip',
                'View Health Service Fund',
                'View Social Service Fund',
                'View Tax Deduction',
                'View Relation',
                'View Advance Salary Request',
                'Create Advance Salary Request',
                'Update Advance Salary Request',
                'Delete Advance Salary Request',
                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',
                'Recive Confidential Document',

                'View Advertisement',
                'View Program',
                'View Application',
                'Create Application',
                'Update Application',
                'Delete Application',

                'View Asset Type',
                'View Transfer Type',
                'View Asset',
                'View Attendance',
                'HR and Asset Service',
                'HR Module',
                'Asset Module',

                'Denied Leave Request',
                'Approve Leave Request',

            ])->pluck('id','id'
        );

        $role_project_and_hr_head_of_department->syncPermissions($permissions_project_and_hr_service_head_of_department);
        $role_project_and_hr_director->syncPermissions($permissions_project_and_hr_service_director);
        $role_hr_service_director->syncPermissions($permissions_hr_service_director);
        $role_hr_service_head_of_department->syncPermissions($permissions_hr_service_head_of_department);
        $role_hr_and_asset_service_director->syncPermissions($permissions_hr_and_asset_service_director);
        $role_hr_and_asset_service_head_of_department->syncPermissions($permissions_hr_and_asset_service_head_of_department);




    }
}
