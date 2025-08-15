<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\FundSourceTypes;
use Illuminate\Support\Str;

class LeaveConditionsInfo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        DB::table('leave_conditions')->delete();

        $leave_conditions = array(
            array('condition_name' => 'Annual Leave','leave_allowance' => '150000','unit' =>'TZS','number_of_day' => '30','leave_type_id' => '1','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('condition_name' => 'Maternity Leave','leave_allowance' => '100000','unit' =>'TZS','number_of_day' => '90','leave_type_id' => '2','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('condition_name' => 'Paternity Leave','leave_allowance' => '100000','unit' =>'TZS','number_of_day' => '7','leave_type_id' => '3','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('condition_name' => 'Sick Leave','leave_allowance' => '100000','unit' =>'TZS','number_of_day' => '30','leave_type_id' => '4','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('condition_name' => 'Study Leave','leave_allowance' => '50000','unit' =>'TZS','number_of_day' => '360','leave_type_id' => '5','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('condition_name' => 'Emergency Leave','leave_allowance' => '50000','unit' =>'TZS','number_of_day' => '7','leave_type_id' => '6','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('condition_name' => 'Leave Without Pay','leave_allowance' => '0','unit' =>'TZS','number_of_day' => '360','leave_type_id' => '7','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('condition_name' => 'Active','leave_allowance' => '0','unit' =>'TZS','number_of_day' => '360','leave_type_id' => '8','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),

          );

          DB::table('leave_conditions')->insert($leave_conditions);
    }
    
}
