<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\FundSourceTypes;
use Illuminate\Support\Str;

class AdvanceSalaryPathInfo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        DB::table('advance_salary_request_paths')->delete();

        $advance_salary_request_paths = array(
            array('permision_name' => 'Staff Officer','sequence' => '0','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'HR Officer','sequence' => '1','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Chief Accountant','sequence' => '2','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('permision_name' => 'Director','sequence' => '3','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
          );

          DB::table('advance_salary_request_paths')->insert($advance_salary_request_paths);
    }
    
}
