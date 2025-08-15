<?php

namespace App\Imports;

use App\Models\StageStatuses;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class StageStatusImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $user_id = auth()->user()->id;

         $stage_name = $row['stage_name'];
         $status_name = $row['status_name'];

         $data = DB::table('stages')
                    ->select('stages.stage_id')
                    ->where('stages.stage_name', '=',$stage_name)
                    ->get(); 

        $statuses = DB::table('statuses')
                    ->select('statuses.status_id')
                    ->where('statuses.status_name', '=',$status_name)
                    ->get(); 

        $stage_id = $data[0]->stage_id; 
        $status_id = $statuses[0]->status_id; 

        return new StageStatuses([
            'uuid' => Str::uuid(),
            'stage_id' => $stage_id,
            'status_id' => $status_id,
            'created_by' => $user_id
        ]);
    }
}
