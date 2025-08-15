<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class HrAndAssetServiceRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $role_hr_and_asset_service_admin = Role::create(['name' => 'Human Resource And Asset Service -Admin','guard_name' => 'web','created_by'=>1]);

        $role_hr_service_hr = Role::create(['name' => 'Human Resource And Asset Service -Human Resource','guard_name' => 'web','created_by'=>1]);

        $role_hr_and_asset_service_procurement = Role::create(['name' => 'Human Resource And Asset Service -Procurement','guard_name' => 'web','created_by'=>1]);

        $role_hr_and_asset_service_staff = Role::create(['name' => 'Human Resource And Asset Service -Staff','guard_name' => 'web','created_by'=>1]);

        $role_hr_and_asset_service_accountant = Role::create(['name' => 'Human Resource And Asset Service -Accountant','guard_name' => 'web','created_by'=>1]);

        $role_hr_and_asset_service_chief_accountant = Role::create(['name' => 'Human Resource And Asset Service -Chief Accountant','guard_name' => 'web','created_by'=>1]);

        $role_hr_and_asset_service_head_of_department = Role::create(['name' => 'Human Resource And Asset Service -Head of Department','guard_name' => 'web','created_by'=>1]);

        $role_hr_and_asset_service_me = Role::create(['name' => 'Human Resource And Asset Service -Monitering and Evaluation','guard_name' => 'web','created_by'=>1]);

        $role_hr_and_asset_service_director = Role::create(['name' => 'Human Resource And Asset Service -Director','guard_name' => 'web','created_by'=>1]);

        $role_hr_and_asset_service_fund_source = Role::create(['name' => 'Human Resource And Asset Service -Fund Source','guard_name' => 'web','created_by'=>1]);


        $permissions_hr_and_asset_service_admin =  Permission::whereIn('permissions.name',[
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
            'View Organization',
            'Change Organization Logo',
            'View Admin Hierarchy',
            'View Relation',
            'View Payment Type',

            'HR Module',
                'View Employment Type',
                'Create Employment Type',
                'Update Employment Type',
                'Delete Employment Type',

                'View Contract Type',
                'Create Contract Type',
                'Update Contract Type',
                'Delete Contract Type',

                'View Over Time Condition',
                'Create Over Time Condition',
                'Update Over Time Condition',
                'Delete Over Time Condition',

                'Create Leave Type',
                'Update Leave Type',
                'Delete Leave Type',
                'View Leave Type',
    
                'Create Leave Condition',
                'Update Leave Condition',
                'Delete Leave Condition',
                'View Leave Condition',

                'Create Leave Request',
                'Update Leave Request',
                'Delete Leave Request',
                'View Leave Request',
        
                'Approve Leave Request',
                'Denied Leave Request',

                'View Salary Scale',
                'Create Salary Scale',
                'Update Salary Scale',
                'Delete Salary Scale',

                'View Salary Slip',
                'Create Salary Slip',
                'Update Salary Slip',
                'Delete Salary Slip',

                'View Tax Deduction',
                'Create Tax Deduction',
                'Update Tax Deduction',
                'Delete Tax Deduction',

                'View Advance Salary Request',
                'Create Advance Salary Request',
                'Update Advance Salary Request',
                'Delete Advance Salary Request',

                'Approve Advance Salary Request',
                'Denied Advance Salary Request',

                'View Advertisement',
                'Create Advertisement',
                'Update Advertisement',
                'Delete Advertisement',

                'View Application',
                'Create Application',
                'Update Application',
                'Delete Application',

                'View Program',
                'Create Program',
                'Update Program',
                'Delete Program',

                'Publish Advertisement',
                'Schedule Exam',
                'create Exam Result',
                'View Attendance',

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
                'HR and Asset Service -Admin',
  
            ])->pluck('id','id'
        );

        $permissions_hr_and_asset_service_hr =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'HR Officer',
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

            'HR and Asset Service',
                'View Employment Type',
                'Create Employment Type',
                'Update Employment Type',
                'Delete Employment Type',

                'View Contract Type',
                'Create Contract Type',
                'Update Contract Type',
                'Delete Contract Type',

                'View Over Time Condition',
                'Create Over Time Condition',
                'Update Over Time Condition',
                'Delete Over Time Condition',

                'Create Leave Type',
                'Update Leave Type',
                'Delete Leave Type',
                'View Leave Type',
    
                'Create Leave Condition',
                'Update Leave Condition',
                'Delete Leave Condition',
                'View Leave Condition',

                'Create Leave Request',
                'Update Leave Request',
                'Delete Leave Request',
                'View Leave Request',
        
                'Approve Leave Request',
                'Denied Leave Request',

                'View Salary Scale',
                // 'Create Salary Scale',
                // 'Update Salary Scale',
                // 'Delete Salary Scale',

                'View Salary Slip',
                // 'Create Salary Slip',
                // 'Update Salary Slip',
                // 'Delete Salary Slip',

                'View Tax Deduction',
                'Create Tax Deduction',
                'Update Tax Deduction',
                'Delete Tax Deduction',

                'View Advance Salary Request',
                'Create Advance Salary Request',
                'Update Advance Salary Request',
                'Delete Advance Salary Request',

                'Approve Advance Salary Request',
                'Denied Advance Salary Request',

                'View Advertisement',
                'Create Advertisement',
                'Update Advertisement',
                'Delete Advertisement',

                'View Application',
                'Create Application',
                'Update Application',
                'Delete Application',

                'View Program',
                'Create Program',
                'Update Program',
                'Delete Program',

                'Publish Advertisement',
                'Schedule Exam',
                'create Exam Result',

                'View Asset Type',
                'View Transfer Type',
                'View Asset',
                'View Attendance',
                
            ])->pluck('id','id'
        );

        $permissions_hr_and_asset_service_staff =  Permission::whereIn('permissions.name',[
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

            ])->pluck('id','id'
        );

        $permissions_hr_and_asset_service_procurement =  Permission::whereIn('permissions.name',[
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

            'HR and Asset Service',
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
                'View Attendance',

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

        $permissions_hr_and_asset_service_accountant =  Permission::whereIn('permissions.name',[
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

                'Approve Advance Salary Request',
                'Denied Advance Salary Request',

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

            ])->pluck('id','id'
        );

        $permissions_hr_and_asset_service_chief_accountant =  Permission::whereIn('permissions.name',[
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

                'Approve Advance Salary Request',
                'Denied Advance Salary Request',
                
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
                'Create Salary Slip',
                'Update Salary Slip',
                'Delete Salary Slip',
                'View Attendance',
                'HR and Asset Service',


            ])->pluck('id','id'
        );

        $permissions_hr_and_asset_service_me =  Permission::whereIn('permissions.name',[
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

        $permissions_hr_and_asset_service_fund_source =  Permission::whereIn('permissions.name',[
            'Dashboard',
                'User Profile',
                'Change Password',
                'Fund Source',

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
                'View Salary Scale',
                'View Salary Slip',
                'View Health Service Fund',
                'View Social Service Fund',
                'View Tax Deduction',
                'View Relation',
                'View Advance Salary Request',
                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',
                'Recive Confidential Document',
                'View Asset Type',
                'View Transfer Type',
                'View Asset',
                'HR and Asset Service',

            ])->pluck('id','id'
        );


        $role_hr_and_asset_service_admin->syncPermissions($permissions_hr_and_asset_service_admin);


        $role_hr_and_asset_service_staff->syncPermissions($permissions_hr_and_asset_service_staff);
        $role_hr_and_asset_service_procurement->syncPermissions($permissions_hr_and_asset_service_procurement);
        $role_hr_and_asset_service_head_of_department->syncPermissions($permissions_hr_and_asset_service_head_of_department);
        $role_hr_and_asset_service_accountant->syncPermissions($permissions_hr_and_asset_service_accountant);
        $role_hr_and_asset_service_chief_accountant->syncPermissions($permissions_hr_and_asset_service_chief_accountant);
        $role_hr_and_asset_service_me->syncPermissions($permissions_hr_and_asset_service_me);
        $role_hr_and_asset_service_director->syncPermissions($permissions_hr_and_asset_service_director);
        $role_hr_and_asset_service_fund_source->syncPermissions($permissions_hr_and_asset_service_fund_source);
        $role_hr_service_hr->syncPermissions($permissions_hr_and_asset_service_hr);
        
    }
}
