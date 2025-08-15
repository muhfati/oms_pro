<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\UploadTypes;
use Illuminate\Support\Str;

class UploadTypeInfo extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('upload_types')->delete();

        $upload_types = array(
            array('upload_code'=> '10000101','uuid' => Str::uuid(), 'upload_name' => 'Birth Certificate','for_all' => 0, 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000102','uuid' => Str::uuid(), 'upload_name' => 'Passport Size','for_all' => 0, 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000103','uuid' => Str::uuid(), 'upload_name' => 'Certificate File','for_all' => 0, 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000104','uuid' => Str::uuid(), 'upload_name' => 'Transcript File','for_all' => 0, 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000105','uuid' => Str::uuid(), 'upload_name' => 'Identification File','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000106','uuid' => Str::uuid(), 'upload_name' => 'Job Description Document','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000107','uuid' => Str::uuid(), 'upload_name' => 'Contract Document', 'for_all' => 0, 'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000108','uuid' => Str::uuid(), 'upload_name' => 'Director Activity Report','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000109','uuid' => Str::uuid(), 'upload_name' => 'Funcd Source Contract','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000110','uuid' => Str::uuid(), 'upload_name' => 'Vendor Contract','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000111','uuid' => Str::uuid(), 'upload_name' => 'Sub Activity Financial Report','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000112','uuid' => Str::uuid(), 'upload_name' => 'Main Activity Budget','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000113','uuid' => Str::uuid(), 'upload_name' => 'M&E Activity Report','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000114','uuid' => Str::uuid(), 'upload_name' => 'Project Manager Activity Report','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000115','uuid' => Str::uuid(), 'upload_name' => 'Chief Accountant Activity Report','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000116','uuid' => Str::uuid(), 'upload_name' => 'Sub Activity Request Document','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000117','uuid' => Str::uuid(), 'upload_name' => 'Payment Receipt','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000118','uuid' => Str::uuid(), 'upload_name' => 'Sub Activity Narrative Report','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000119','uuid' => Str::uuid(), 'upload_name' => 'Quarterly Report','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000120','uuid' => Str::uuid(), 'upload_name' => 'Annual Report','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000121','uuid' => Str::uuid(), 'upload_name' => 'Organization Logo','for_all' => 1,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000122','uuid' => Str::uuid(), 'upload_name' => 'Advance Salary Request Document','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000123','uuid' => Str::uuid(), 'upload_name' => 'Secretariat Document','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000124','uuid' => Str::uuid(), 'upload_name' => 'Confidential Document','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000125','uuid' => Str::uuid(), 'upload_name' => 'Asset Image','for_all' => 2,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000126','uuid' => Str::uuid(), 'upload_name' => 'Maintenance Document','for_all' => 2,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000127','uuid' => Str::uuid(), 'upload_name' => 'Warrant or Rent Document','for_all' => 2,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),
            array('upload_code'=> '10000128','uuid' => Str::uuid(), 'upload_name' => 'Sale Document','for_all' => 0,  'created_by' => '1', 'created_at' => \Carbon\Carbon::now(), 'updated_at' => \Carbon\Carbon::now() ),

            
        );

        DB::table('upload_types')->insert($upload_types);
    } 
    
}
