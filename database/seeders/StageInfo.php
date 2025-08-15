<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StageInfo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        DB::table('stages')->delete();

        $stages = array(
            array('stage_name' => 'Initialization','stage_code' => 'INITIALIZATION','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('stage_name' => 'Requirement and Design','stage_code' => 'REQUIREMENT AND DESIGN','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('stage_name' => 'Implementation','stage_code' => 'IMPLEMENTATION','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('stage_name' => 'Testing','stage_code' => 'TESTING','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('stage_name' => 'Training','stage_code' => 'TRAINING','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('stage_name' => 'Paylot','stage_code' => 'PAYLOT','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('stage_name' => 'Lauch','stage_code' => 'LAUNCH','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now())
            
          );

          DB::table('stages')->insert($stages);
    }
    
}
