<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use DB;

class FundSourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create a new procurement role
        $role_fund_source = Role::create([
            'name' => 'FUND SOURCE ROLE',
            'guard_name' => 'web',
            'created_by' => 1
        ]);

        // Fetch permissions for procurement role
        $permissions_fund_source = Permission::whereIn('name', [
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
        ])->pluck('id')->toArray(); // Get only the array of IDs


        $role_fund_source->syncPermissions($permissions_fund_source);
    }
}
