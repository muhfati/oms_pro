<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\FundSourceTypes;
use Illuminate\Support\Str;

class DefaultAdminHierarchInfo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $admin_hierarchies = array(
            array('admin_hierarchy_id' => '100000011','uuid' => Str::uuid(), 'admin_hierarchy_name' => 'Default Admin Hierarchy','parent_id'=>0, 'is_working_area'=> false, 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now())
          );

          DB::table('admin_hierarchies')->insert($admin_hierarchies);
    }
    
}
