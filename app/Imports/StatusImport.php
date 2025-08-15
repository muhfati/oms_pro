<?php

namespace App\Imports;

use App\Models\Statuses;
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

        $statusName = $row['status_name'];

        $check_value = DB::select("SELECT status_name FROM statuses WHERE LOWER(status_name) = LOWER('$statusName')");

        if(sizeof($check_value) == 0)
        {
            return new Statuses([
                'uuid' => Str::uuid(),
                'status_name' => $row['status_name'],
                'status_code' => $row['status_code'],
                'created_by' => $user_id
            ]);
        }
        return null;
    }

    public function rules():array{
        return [
            '*.status_name' => ['unique:statuses'],
            '*.status_code' => ['required']
        ];
    }
}
