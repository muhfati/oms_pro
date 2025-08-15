<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\FundSourceTypes;
use Illuminate\Support\Str;

class PaymentTypeInfo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        DB::table('payment_types')->delete();

        $payment_types = array(
            array('payment_type_name' => 'Cash','payment_type_code' => 'CS001','uuid' => Str::uuid(), 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),
            array('payment_type_name' => 'Mobile Network','payment_type_code' => 'MN002','uuid' => Str::uuid(),  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now()),

        );

          DB::table('payment_types')->insert($payment_types);
    }
    
}
