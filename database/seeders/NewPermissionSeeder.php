<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class NewPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permissions = [
            'All Services -Admin',
            'Project and HR Service -Admin',
            'Asset and Project Service -Admin',
            'HR and Asset Service -Admin',
            'Project Service -Admin',
            'Asset Service -Admin',
            'HR Service -Admin',

            'View Training',
            'Create Training',
            'Update Training',
            'Delete Training',
        ];

        foreach ($permissions as $permission) {
 
            Permission::create(['name' => $permission]);
 
        }
    }
}
