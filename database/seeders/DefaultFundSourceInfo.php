<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\FundSourceTypes;
use Illuminate\Support\Str;

class DefaultFundSourceInfo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        DB::table('fund_sources')->delete();

        $fund_sources = array(
            array('source_name' => 'Default Source','source_email' => 'info@default.com','source_phone_number'=>'0799999910','fund_source_type_id'=>'5','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now())
          );

          DB::table('fund_sources')->insert($fund_sources);
    }
    
}
