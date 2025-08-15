<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Relationship;
use Illuminate\Support\Str;

class RelationshipInfo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('relationships')->delete();

        $relationships = array(
            array('uuid' => Str::uuid(),  'relation_name' => 'Spouse', 'relation_code' => 'SP001','created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('uuid' => Str::uuid(),  'relation_name' => 'Biological Child', 'relation_code' => 'BI002','created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('uuid' => Str::uuid(),  'relation_name' => 'Parent', 'relation_code' => 'PR003','created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('uuid' => Str::uuid(),  'relation_name' => 'Adopted Child', 'relation_code' => 'AD004','created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('uuid' => Str::uuid(),  'relation_name' => 'Cared Child', 'relation_code' => 'CR005','created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
        );

        DB::table('relationships')->insert($relationships);
    }
}
