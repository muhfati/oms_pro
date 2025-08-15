<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\FundSourceTypes;
use Illuminate\Support\Str;

class DefaultHealthServiceFundInfo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        DB::table('health_service_funds')->delete();

        $health_service_funds = array(
            array('hsf_name' => 'Zanzibar Health Service Fund','uuid' => Str::uuid(), 'hsf_code' => 'ZHSF', 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now())
          );

          DB::table('health_service_funds')->insert($health_service_funds);
    }
    
}
