<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\FundSourceTypes;
use Illuminate\Support\Str;

class LeaveTypeInfo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        DB::table('leave_types')->delete();

        $leave_types = array(
            array('leave_type_name' => 'Annual Leave','leave_type_code' => 'ANL001','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('leave_type_name' => 'Maternity Leave','leave_type_code' => 'MTL002','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('leave_type_name' => 'Paternity Leave','leave_type_code' => 'PTL003','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('leave_type_name' => 'Sick Leave','leave_type_code' => 'SKL004','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('leave_type_name' => 'Study Leave','leave_type_code' => 'STL005','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('leave_type_name' => 'Emergency Leave','leave_type_code' => 'EML006','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('leave_type_name' => 'Leave Without Pay','leave_type_code' => 'LWP006','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('leave_type_name' => 'Active','leave_type_code' => 'ACT007','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),

          );

          DB::table('leave_types')->insert($leave_types);
    }
    
}
