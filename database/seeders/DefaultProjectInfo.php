<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DefaultProjectInfo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $projects = array(
            array('project_name' => 'Default Project','project_code' => 'DFLT001','uuid' => Str::uuid(), 'start_date'=>'10-05-2020','end_date'=>'10-05-2020', 'admin_hierarchy_id'=>'100000011', 'proj_type_id'=>5,'status'=> 'SUBMITED','created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
       
          );

          DB::table('projects')->insert($projects);
    }
    
}
