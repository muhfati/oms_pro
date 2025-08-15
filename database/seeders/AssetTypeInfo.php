<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\FundSourceTypes;
use Illuminate\Support\Str;

class AssetTypeInfo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        DB::table('asset_types')->delete();
        
        $asset_types = array(
            array('type_name' => 'Physical','type_code' => 'PH00001','uuid' => Str::uuid(), 'parent_id' => null,'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('type_name' => 'Digital','type_code' => 'DG00001','uuid' => Str::uuid(),'parent_id' => null, 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('type_name' => 'Accessories','type_code' => 'ACC00004','uuid' => Str::uuid(), 'parent_id' => '1', 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('type_name' => 'Electronic','type_code' => 'ELC00001','uuid' => Str::uuid(), 'parent_id' => '1', 'uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('type_name' => 'Furniture','type_code' => 'FNT00002','uuid' => Str::uuid(), 'parent_id' => '1', 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('type_name' => 'Vehicles','type_code' => 'VHC00003','uuid' => Str::uuid(), 'parent_id' => '1', 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('type_name' => 'Software','type_code' => 'SFT00004','uuid' => Str::uuid(), 'parent_id' => '2','created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
          );

          DB::table('asset_types')->insert($asset_types);
    }
    
}
