<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class ProjectAndHrServiceRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $role_project_and_hr_service_admin = Role::create(['name' => 'Project And Human Resource Service -Admin','guard_name' => 'web','created_by'=>1]);

        $role_project_and_hr_service_hr = Role::create(['name' => 'Project And Human Rsource Service -Human Resource','guard_name' => 'web','created_by'=>1]);

        $role_project_and_hr_staff = Role::create(['name' => 'Project And Human Resource Service -Staff','guard_name' => 'web','created_by'=>1]);

        $role_project_and_hr_project_manager = Role::create(['name' => 'Project And Human Resource Service -Project Manager','guard_name' => 'web','created_by'=>1]);

        $role_project_and_hr_accountant = Role::create(['name' => 'Project And Human Resource Service -Accountant','guard_name' => 'web','created_by'=>1]);

        $role_project_and_hr_chief_accountant = Role::create(['name' => 'Project And Human Resource Service -Chief Accountant','guard_name' => 'web','created_by'=>1]);

        $role_project_and_hr_head_of_department = Role::create(['name' => 'Project And Human Resource Service -Head of Department','guard_name' => 'web','created_by'=>1]);

        $role_project_and_hr_me = Role::create(['name' => 'Project And Human Resource Service -Monitering and Evaluation','guard_name' => 'web','created_by'=>1]);

        $role_project_and_hr_director = Role::create(['name' => 'Project And Human Resource Service -Director','guard_name' => 'web','created_by'=>1]);

        $role_project_and_hr_procurement = Role::create(['name' => 'Project And Human Resource Service -Procurement','guard_name' => 'web','created_by'=>1]);

        $role_project_and_hr_fund_source = Role::create(['name' => 'Project And Human Resource Service -Fund Sourc','guard_name' => 'web','created_by'=>1]);


        
        $permissions_project_and_hr_service_manager =  Permission::whereIn('permissions.name',[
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

        $permissions_project_and_hr_service_hr =  Permission::whereIn('permissions.name',[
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

            'Project and HR Service',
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
                'View Attendance',
                
            ])->pluck('id','id'
        );

        $permissions_project_and_hr_service_staff =  Permission::whereIn('permissions.name',[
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
                'View Project Sub Activity',
                'Create Project Sub Activity',
                'Update Project Sub Activity',
                'Delete Project Sub Activity',
                'Complete Project Sub Activity',

            ])->pluck('id','id'
        );

        $permissions_project_and_hr_service_procurement =  Permission::whereIn('permissions.name',[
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
                'View Project Sub Activity',
                'Create Project Sub Activity',
                'Update Project Sub Activity',
                'Delete Project Sub Activity',
                'Complete Project Sub Activity',

            ])->pluck('id','id'
        );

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

        $permissions_project_and_hr_service_accountant =  Permission::whereIn('permissions.name',[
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
                'View Advance Salary Request',
                'Create Advance Salary Request',
                'Update Advance Salary Request',
                'Delete Advance Salary Request',
                'Approve Advance Salary Request',
                'Denied Advance Salary Request',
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


            ])->pluck('id','id'
        );

        $permissions_project_and_hr_service_chief_accountant =  Permission::whereIn('permissions.name',[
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
                'Approve Advance Salary Request',
                'Denied Advance Salary Request',
                'View Advertisement',
                'View Program',
                'View Application',
                'Create Application',
                'Update Application',
                'Delete Application',

                'View Salary Slip',
                'Create Salary Slip',
                'Update Salary Slip',
                'Delete Salary Slip',
                'View Attendance',

            'Project and HR Service',
                'View Project',
                'View Project Activity',
                'Approve Project Activity',
                'Denied Project Activity',
                'Approve Project Sub Activity',
                'Denied Project Sub Activity',
                'Complete Project Main Activity',


            ])->pluck('id','id'
        );

        $permissions_project_and_hr_service_me =  Permission::whereIn('permissions.name',[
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

                'View Training',
                'Create Training',
                'Update Training',
                'Delete Training',

            ])->pluck('id','id'
        );

        $permissions_project_and_hr_service_fund_source =  Permission::whereIn('permissions.name',[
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
                
            'Project Module',
                'View Project',
                'View Project Activity',
                'View Project Sub Activity',

            ])->pluck('id','id'
        );

        $permissions_project_and_hr_service_project_manager =  Permission::whereIn('permissions.name',[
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
            'View Attendance',

            'Project Module',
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

                'View Training',
                'Create Training',
                'Update Training',
                'Delete Training',

            ])->pluck('id','id'
        );
        
        $role_project_and_hr_service_admin->syncPermissions($permissions_project_and_hr_service_manager);

        $role_project_and_hr_service_hr->syncPermissions($permissions_project_and_hr_service_hr);
        $role_project_and_hr_staff->syncPermissions($permissions_project_and_hr_service_staff);
        $role_project_and_hr_procurement->syncPermissions($permissions_project_and_hr_service_procurement);
        $role_project_and_hr_head_of_department->syncPermissions($permissions_project_and_hr_service_head_of_department);
        $role_project_and_hr_accountant->syncPermissions($permissions_project_and_hr_service_accountant);
        $role_project_and_hr_chief_accountant->syncPermissions($permissions_project_and_hr_service_chief_accountant);
        $role_project_and_hr_me->syncPermissions($permissions_project_and_hr_service_me);
        $role_project_and_hr_director->syncPermissions($permissions_project_and_hr_service_director);
        $role_project_and_hr_fund_source->syncPermissions($permissions_project_and_hr_service_fund_source);
        $role_project_and_hr_project_manager->syncPermissions($permissions_project_and_hr_service_project_manager);
        
    }
}
