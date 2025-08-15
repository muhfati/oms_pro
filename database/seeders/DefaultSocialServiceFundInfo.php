<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\FundSourceTypes;
use Illuminate\Support\Str;

class DefaultSocialServiceFundInfo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        DB::table('social_service_funds')->delete();

        $social_service_funds = array(
            array('ssf_name' => 'Zanzibar Social Service Fund','uuid' => Str::uuid(), 'ssf_code' => 'ZSSF', 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now())
          );

          DB::table('social_service_funds')->insert($social_service_funds);
    }
    
}
