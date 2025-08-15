<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AllServiceRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $role_all_service_admin = Role::create(['name' => 'All Service -Admin','guard_name' => 'web','created_by'=>1]);

        $role_all_service_staff = Role::create(['name' => 'All Service -Staff','guard_name' => 'web','created_by'=>1]);

        $role_all_service_accountant = Role::create(['name' => 'All Service -Accountant','guard_name' => 'web','created_by'=>1]);

        $role_all_service_chief_accountant = Role::create(['name' => 'All Service -Chief Accountant','guard_name' => 'web','created_by'=>1]);

        $role_all_service_head_of_department = Role::create(['name' => 'All Service -Head of Department','guard_name' => 'web','created_by'=>1]);

        $role_all_service_me = Role::create(['name' => 'All Service -Monitering and Evaluation','guard_name' => 'web','created_by'=>1]);

        $role_all_service_director = Role::create(['name' => 'All Service -Director','guard_name' => 'web','created_by'=>1]);

        $role_all_service_procurement = Role::create(['name' => 'All Service -Procurement','guard_name' => 'web','created_by'=>1]);

        $role_all_service_fund_source = Role::create(['name' => 'All Service -Fund Source','guard_name' => 'web','created_by'=>1]);

        $role_all_service_hr = Role::create(['name' => 'All Service -Human Resource','guard_name' => 'web','created_by'=>1]);

        $role_all_service_project_manager = Role::create(['name' => 'All Service -Project Manager','guard_name' => 'web','created_by'=>1]);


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
  
            ])->pluck('id','id'
        );

        $permissions_all_service_staff =  Permission::whereIn('permissions.name',[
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
            'View Project Type',
            'View Vendor',
            'View Stage',
            'View Status',
            'View Education Level',
            'View Item',
            'View Bank',
            'View Payment Type',
                'All Services',
                'View Project',
                'View Project Activity',
                'View Project Sub Activity',
                'Create Project Sub Activity',
                'Update Project Sub Activity',
                'Delete Project Sub Activity',
                'Complete Project Sub Activity',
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
                'View Asset Type',
                'View Transfer Type',
                'View Asset',
                'View Depreciation Type',

                'View Advertisement',

                'View Program',
                'View Application',

                'Create Application',
                'Update Application',
                'Delete Application',

            ])->pluck('id','id'
        );

        $permissions_all_service_procurement =  Permission::whereIn('permissions.name',[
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
            'View Project Type',
            'View Education Level',
            'View Vendor',
            'View Stage',
            'View Status',
            'View Item',
            'View Bank',
            'View Payment Type',
            'All Services',
                'View Project',
                'View Project Activity',
                'View Project Sub Activity',
                'Create Project Sub Activity',
                'Update Project Sub Activity',
                'Delete Project Sub Activity',
                'Complete Project Sub Activity',
                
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

                'View Advertisement',
                'View Program',
                'View Application',

                'Create Application',
                'Update Application',
                'Delete Application',

            ])->pluck('id','id'
        );

        $permissions_all_service_project_manager =  Permission::whereIn('permissions.name',[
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
            'View Over Time Condition',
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
            'All Services',
                'View Project',
                'Create Project',
                'Update Project',
                'Delete Project',
                'View Project Activity',
                'Create Project Activity',
                'Update Project Activity',
                'Delete Project Activity',
                'Complete Project Activity',
                'Approve Project Sub Activity',
                'Denied Project Sub Activity',
                'View Project Sub Activity',
                'Complete Project Main Activity',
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
                'View Asset Type',
                'View Transfer Type',
                'View Asset',

                'View Depreciation Type',

                'View Advertisement',
                'View Program',
                'View Application',

                'Create Application',
                'Update Application',
                'Delete Application',

            ])->pluck('id','id'
        );

        $permissions_all_service_head_of_department =  Permission::whereIn('permissions.name',[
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
            'All Services',
                'View Project',
                'View Project Activity',
                'Approve Project Sub Activity',
                'View Project Sub Activity',
                'Denied Project Sub Activity',
                'Create Leave Request',
                'Update Leave Request',
                'Delete Leave Request',
                'View Leave Request',
                'Approve Leave Request',
                'Denied Leave Request',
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
                'View Asset Type',
                'View Transfer Type',
                'View Asset',
                'View Condition',
                'View Depreciation Type',

                'View Advertisement',

                'Create Application',
                'Update Application',
                'Delete Application',

            ])->pluck('id','id'
        );

        $permissions_all_service_accountant =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'Accountant Officer',
            'View Admin Hierarchy',
            'View Employment Type',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Contract Type',
            'View Location',
            'View Over Time Condition',
            'View Upload Type',
            'View Project Type',
            'View Vendor',
            'View Stage',
            'View Status',
            'View Item',
            'View Bank',
            'View Payment Type',
            'All Services',
                'View Project',
                'View Project Activity',
                'Approve Project Activity',
                'Denied Project Activity',
                'View Project Sub Activity',
                'Approve Project Sub Activity',
                'Denied Project Sub Activity',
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
                'View Asset Type',
                'View Transfer Type',
                'View Asset',
                'View Condition',
                'View Depreciation Type',

                'View Advertisement',

                'Create Application',
                'Update Application',
                'Delete Application',

            ])->pluck('id','id'
        );

        $permissions_all_service_chief_accountant =  Permission::whereIn('permissions.name',[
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
            'View Contract Type',
            'View Location',
            'View Over Time Condition',
            'View Upload Type',
            'View Project Type',
            'View Vendor',
            'View Stage',
            'View Status',
            'View Item',
            'View Bank',
            'View Payment Type',
            'All Services',
                'View Project',
                'View Project Activity',
                'Approve Project Activity',
                'View Project Sub Activity',
                'Denied Project Activity',
                'Approve Project Sub Activity',
                'Denied Project Sub Activity',
                'Complete Project Main Activity',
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
                'View Asset Type',
                'View Transfer Type',
                'View Asset',
                'View Depreciation Type',

                'View Advertisement',
                'View Program',
                'View Application',

                'Create Application',
                'Update Application',
                'Delete Application',

            ])->pluck('id','id'
        );
                
        $permissions_all_service_me =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'M&E Officer',
            'View Admin Hierarchy',
            'View Employment Type',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Contract Type',
            'View Location',
            'View Over Time Condition',
            'View Upload Type',
            'View Project Type',
            'View Vendor',
            'View Stage',
            'View Status',
            'View Leave Type',
            'View Item',
            'View Bank',
            'View Payment Type',
            'All Services',
                'View Project',
                'View Project Activity',
                'Approve Project Activity',
                'Denied Project Activity',
                'Approve Project Sub Activity',
                'View Project Sub Activity',
                'Denied Project Sub Activity',
                'Complete Project Main Activity',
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
                'View Asset Type',
                'View Transfer Type',
                'View Asset',
                'View Condition',
                'View Depreciation Type',
                'View Advertisement',
                'View Program',
                'View Application',
                 
                'Create Application',
                'Update Application',
                'Delete Application',

            ])->pluck('id','id'
        );

        $permissions_all_service_director =  Permission::whereIn('permissions.name',[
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
            'View Contract Type',
            'View Location',
            'View Over Time Condition',
            'View Item',
            'View Upload Type',
            'View Project Type',
            'View Project Sub Activity',
            'View Vendor',
            'View Stage',
            'View Status',
            'View Leave Type',
            'View Leave Condition',
            'Project Module',
                'View Project',
                'View Project Activity',
                'Approve Project Activity',
                'Denied Project Activity',
                'Approve Project Sub Activity',
                'Denied Project Sub Activity',
                'Complete Project Main Activity',
            'HR Module',
                'Create Leave Request',
                'Update Leave Request',
                'Delete Leave Request',
                'View Leave Request',
                'Approve Leave Request',
                'Denied Leave Request',
                'View Salary Scale',
                'View Salary Slip',

                'View Health Service Fund',
                'View Social Service Fund',
                'View Tax Deduction',
                'View Relation',
                'View Advance Salary Request',
                'Approve Advance Salary Request',
                'Denied Advance Salary Request',

                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',
                'Recive Confidential Document',

            'Asset Module',
                'View Asset Type',
                'View Transfer Type',
                'View Asset',

                'Transfer Asset',
                'Assign Staff Asset',
                'Remove Staff Asset',
                'View Condition',
                'View Depreciation Type',
                'View Advertisement',
                
                'View Program',
                'View Application',

                'Create Application',
                'Update Application',
                'Delete Application',


            ])->pluck('id','id'
        );

        $permissions_all_service_fund_source =  Permission::whereIn('permissions.name',[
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
                'All Services',
                'View Health Service Fund',
                'View Social Service Fund',
                'View Tax Deduction',
                'View Relation',
                'View Confidential Document',
                'Create Confidential Document',
                'Update Confidential Document',
                'Delete Confidential Document',
                'Recive Confidential Document',

                'View Asset Type',
                'View Transfer Type',
                'View Asset',
                'View Condition',
                'View Depreciation Type',


            ])->pluck('id','id'
        );

        $permissions_all_service_hr =  Permission::whereIn('permissions.name',[
            'Dashboard',
            'User Profile',
            'Change Password',
            'HR Officer',
            'View Admin Hierarchy',
            'View Organization',
            'View Fund Source Type',
            'View Fund Source',
            'View Contract Type',
            'View Location',
            'View Over Time Condition',
            'View Project Type',
            'View Vendor',
            'View Stage',
            'View Status',
            'View Leave Type',
            'View Payment Type',
            'View Education Level',
            'View Employment Type',
            'View Bank',
            'All Services',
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
                'View User',
                'Create User',
                'Update User',
                'Delete User',
                'View Logs',

                'View Tax Deduction',
                'Create Tax Deduction',
                'Update Tax Deduction',
                'Delete Tax Deduction',

                'View Social Service Fund',
                'Create Social Service Fund',
                'Update Social Service Fund',
                'Delete Social Service Fund',

                'View Health Service Fund',
                'Create Health Service Fund',
                'Update Health Service Fund',
                'Delete Health Service Fund',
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

                'View Asset Type',
                'View Transfer Type',
                'View Asset',

                'View Depreciation Type',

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
                
            ])->pluck('id','id'
        );

        $role_all_service_admin->syncPermissions($permissions_all_service_admin);
        $role_all_service_staff->syncPermissions($permissions_all_service_staff);
        $role_all_service_accountant->syncPermissions($permissions_all_service_accountant);
        $role_all_service_chief_accountant->syncPermissions($permissions_all_service_chief_accountant);
        $role_all_service_head_of_department->syncPermissions($permissions_all_service_head_of_department);
        $role_all_service_me->syncPermissions($permissions_all_service_me);
        $role_all_service_director->syncPermissions($permissions_all_service_director);
        $role_all_service_procurement->syncPermissions($permissions_all_service_procurement);
        $role_all_service_fund_source->syncPermissions($permissions_all_service_fund_source);
        $role_all_service_project_manager->syncPermissions($permissions_all_service_project_manager);
        $role_all_service_hr->syncPermissions($permissions_all_service_hr);
        
        
        
       
       
        
    }
}
