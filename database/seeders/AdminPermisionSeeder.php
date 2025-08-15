<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;


class AdminPermisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $role_all_service_admin = Role::where('name', 'All Service -Admin')->first();
        $role_asset_and_project_service_admin = Role::where('name', 'Asset And Project Service -Admin')->first();
        $role_asset_service_admin = Role::where('name', 'Asset Service -Admin')->first();
        $role_hr_and_asset_service_admin = Role::where('name', 'Human Rsource And Asset Service -Admin')->first();
        $role_hr_service_admin = Role::where('name', 'Human Rsource Service -Admin')->first();
        $role_project_and_hr_service_admin = Role::where('name', 'Project And Human Resource Service -Admin')->first();
        $role_project_service_admin = Role::where('name', 'Project Service -Admin')->first();

        $permissions_all_service_admin =  Permission::whereIn('permissions.name',[
            'Dashboard',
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
                'View User',
                'Create User',
                'Update User',
                'Delete User',
                'View Logs',

                'View Role',
                'Create Role',
                'Update Role',
                'Delete Role',

                'View Permission',
                'User Profile',
                'Change Password',

            'Setup Module',
                'View Location',
                'Create Location',
                'Update Location',
                'Delete Location',

                'View Upload Type',
                'Create Upload Type',
                'Update Upload Type',
                'Delete Upload Type',

                'View Education Level',
                'Create Education Level',
                'Update Education Level',
                'Delete Education Level',

                'View Bank',
                'Create Bank',
                'Update Bank',
                'Delete Bank',

                'View Organization',
                'Create Organization',
                'Update Organization',
                'Delete Organization',
                'Change Organization Logo',

                'View Admin Hierarchy',
                'Create Admin Hierarchy',
                'Update Admin Hierarchy',
                'Delete Admin Hierarchy',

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

                'View Relation',
                'Create Relation',
                'Update Relation',
                'Delete Relation',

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

           'Project Module',

                'View Project Type',
                'Create Project Type',
                'Update Project Type',
                'Delete Project Type',

                'View Stage',
                'Create Stage',
                'Update Stage',
                'Delete Stage',

                'View Status',
                'Create Status',
                'Update Status',
                'Delete Status',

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
                'Create Depreciation Type',
                'Update Depreciation Type',
                'Delete Depreciation Type',

                'All Services -Admin',

                'View Training',
                'Create Training',
                'Update Training',
                'Delete Training',
  
            ])->pluck('id','id'
        );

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

        $permissions_asset_service_admin =  Permission::whereIn('permissions.name',[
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

        $permissions_hr_service_admin =  Permission::whereIn('permissions.name',[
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
                'HR Service -Admin'
  
            ])->pluck('id','id'
        );

        $permissions_project_and_hr_service_admin =  Permission::whereIn('permissions.name',[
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

            'View Upload Type',
            'Create Upload Type',
            'Update Upload Type',
            'Delete Upload Type',

            'View Location',
            'View Education Level',
            'View Organization',
            'Change Organization Logo',
            'View Admin Hierarchy',
            'View Relation',
            'View Payment Type',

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
                'Project and HR Service -Admin',

                'View Training',
                'Create Training',
                'Update Training',
                'Delete Training',
  
            ])->pluck('id','id'
        );

        $permissions_project_service_admin =  Permission::whereIn('permissions.name',[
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


        $role_all_service_admin->syncPermissions($permissions_all_service_admin);
        $role_asset_and_project_service_admin->syncPermissions($permissions_asset_and_project_service_admin);
        $role_asset_service_admin->syncPermissions($permissions_asset_service_admin);
        $role_hr_and_asset_service_admin->syncPermissions($permissions_hr_and_asset_service_admin);
        $role_hr_service_admin->syncPermissions($permissions_hr_service_admin);
        $role_project_and_hr_service_admin->syncPermissions($permissions_project_and_hr_service_admin);
        $role_project_service_admin->syncPermissions($permissions_project_service_admin);









    }
}
