<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\FundSourceTypes;
use Illuminate\Support\Str;

class DefaultDepreciationTypeInfo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        DB::table('depreciation_types')->delete();

        $depreciation_types = array(
            array('depreciation_name' => 'Straight-Line','uuid' => Str::uuid(), 'description' => 'Equal depreciation each year', 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('depreciation_name' => 'Declining Balance','uuid' => Str::uuid(), 'description' =>'Accelerated depreciation method', 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('depreciation_name' => 'Sum-of-the-Years-Digits','uuid' => Str::uuid(), 'description' => 'Depreciation weighted toward earlier years', 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now())


          );

          DB::table('depreciation_types')->insert($depreciation_types);
    }
    
}
