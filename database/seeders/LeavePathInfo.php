<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\FundSourceTypes;
use Illuminate\Support\Str;

class LeavePathInfo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        DB::table('leave_request_paths')->delete();

        $leave_request_paths = array(
            array('permision_name' => 'Staff Officer','sequence' => '0','leave_type_id' => '1','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Head of Department','sequence' => '1','leave_type_id' => '1','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'HR Officer','sequence' => '2','leave_type_id' => '1','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Director','sequence' => '3','leave_type_id' => '1','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Staff Officer','sequence' => '0','leave_type_id' => '2','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Head of Department','sequence' => '1','leave_type_id' => '2','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'HR Officer','sequence' => '2','leave_type_id' => '2','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Director','sequence' => '3','leave_type_id' => '2','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Staff Officer','sequence' => '0','leave_type_id' => '3','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Head of Department','sequence' => '1','leave_type_id' => '3','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'HR Officer','sequence' => '2','leave_type_id' => '3','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Director','sequence' => '3','leave_type_id' => '3','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Staff Officer','sequence' => '0','leave_type_id' => '4','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Head of Department','sequence' => '1','leave_type_id' => '4','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'HR Officer','sequence' => '2','leave_type_id' => '4','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Director','sequence' => '3','leave_type_id' => '4','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Staff Officer','sequence' => '0','leave_type_id' => '5','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Head of Department','sequence' => '1','leave_type_id' => '5','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'HR Officer','sequence' => '2','leave_type_id' => '5','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Director','sequence' => '3','leave_type_id' => '5','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Staff Officer','sequence' => '0','leave_type_id' => '6','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Head of Department','sequence' => '1','leave_type_id' => '6','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'HR Officer','sequence' => '2','leave_type_id' => '6','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Director','sequence' => '3','leave_type_id' => '6','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Staff Officer','sequence' => '0','leave_type_id' => '7','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Head of Department','sequence' => '1','leave_type_id' => '7','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'HR Officer','sequence' => '2','leave_type_id' => '7','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Director','sequence' => '3','leave_type_id' => '7','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
          );

          DB::table('leave_request_paths')->insert($leave_request_paths);
    }
    
}
