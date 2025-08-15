<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;

class OtherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Fetch the existing role using the Role model
        $role_manager = Role::where('name', 'ORGANIZATION ADMIN ROLE')->first();

        // Create a new procurement role
        $role_procurement = Role::create([
            'name' => 'PROCUREMENT ROLE',
            'guard_name' => 'web',
            'created_by' => 1
        ]);

        // Fetch permissions for procurement role
        $permissions_procurement = Permission::whereIn('name', [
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
            'View Vendor',
            'View Stage',
            'View Status',
            'View Item',
            'View Payment Type',
            'Project Module',
            'View Project',
            'View Project Activity',
            'View Project Sub Activity',
            'Create Project Sub Activity',
            'Update Project Sub Activity',
            'Delete Project Sub Activity',
            'Complete Project Sub Activity',
            'Leave Module',
            'Create Leave Request',
            'Update Leave Request',
            'Delete Leave Request',
            'View Leave Request',
            'View Leave Type',
            'View Leave Condition',
        ])->pluck('id')->toArray(); // Get only the array of IDs

        // Fetch permissions for manager role
        $permissions_manager = Permission::whereIn('name', [
            'Change Organization Logo',
        ])->pluck('id')->toArray();

        // Assign permissions only if the role exists
        if ($role_manager) {
            $role_manager->syncPermissions($permissions_manager);
        }

        $role_procurement->syncPermissions($permissions_procurement);
    }
}
