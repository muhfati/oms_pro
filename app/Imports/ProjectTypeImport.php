<?php

namespace App\Imports;

use App\Models\ProjectTypes;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProjectTypeImport implements ToModel, WithValidation, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $user_id = auth()->user()->id;

        $projectTypeName = $row['project_type_name'];

        $check_value = DB::select("SELECT project_type_name FROM project_types WHERE LOWER(project_type_name) = LOWER('$projectTypeName')");

        if(sizeof($check_value) == 0)
        {
            return new Stages([
                'uuid' => Str::uuid(),
                'project_type_name' => $row['project_type_name'],
                'created_by' => $user_id
            ]);
        }
        return null;
    }

    public function rules():array{
        return [
            '*.project_type_name' => ['unique:project_types']
        ];
    }
}
