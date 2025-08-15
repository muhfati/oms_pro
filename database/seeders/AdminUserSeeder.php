<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::create([

            'id'=> 1, 
            'first_name' => 'Super', 
            'middle_name' => 'User', 
            'last_name' => 'Administrator', 
            'address' => 'Kikwajuni',
            'gender' => 'Male',
            'phone_no' => '0777555551',
            'email' => 'info@eopsenter.co.tz',
            'date_of_birth' => '1990-10-30', 
            'password' => bcrypt('Admin@123')

        ]);

        $role = Role::create(['name' => 'ROLE ADMIN','guard_name' => 'web','created_by'=>1]);

        $permissions = Permission::pluck('id','id')->all();

        $role->syncPermissions($permissions);
        
        $user->assignRole([$role->id]);
    }
}
