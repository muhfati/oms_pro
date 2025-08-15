<?php

namespace App\Imports;

use App\Models\Stages;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class StageImport implements ToModel, WithValidation, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $user_id = auth()->user()->id;

        $stageName = $row['stage_name'];

        $check_value = DB::select("SELECT stage_name FROM stages WHERE LOWER(stage_name) = LOWER('$stageName')");

        if(sizeof($check_value) == 0)
        {
            return new Stages([
                'uuid' => Str::uuid(),
                'stage_name' => $row['stage_name'],
                'stage_code' => $row['stage_code'],
                'created_by' => $user_id
            ]);
        }
        return null;
    }

    public function rules():array{
        return [
            '*.stage_name' => ['unique:stages'],
            '*.stage_code' => ['required']
        ];
    }
}
