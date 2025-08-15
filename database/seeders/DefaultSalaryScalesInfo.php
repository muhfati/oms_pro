<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\FundSourceTypes;
use Illuminate\Support\Str;

class DefaultSalaryScalesInfo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        DB::table('salary_scales')->delete();

        $salary_scales = array(
            array('scale_code' => 'Default Code','salary_amount' => '0','unit'=>'TZS','stipend_percent'=>'0','education_level_id'=>'9','fund_source_id'=>'1','uuid' => Str::uuid(),'tax_percent' => 0,'ssf_id' => '1','ssf_percent' => 3.5,'hsf_id' => '1','hsf_percent' => 3.5, 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now())
          );

          DB::table('salary_scales')->insert($salary_scales);
    }
    
}
