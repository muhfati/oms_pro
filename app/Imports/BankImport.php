<?php

namespace App\Imports;

use App\Models\Owner;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BankImport implements ToModel, WithValidation, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $user_id = auth()->user()->id;
        $bankName = $row['bank_name'];

        $check_value = DB::select("SELECT bank_name FROM banks WHERE LOWER(bank_name) = LOWER('$bankName')");

        if(sizeof($check_value) == 0)
        {
            return new Owner([ 
                'uuid' => Str::uuid(),
                'bank_name'=> $row['bank_name'],
                'abraviation' => $row['abraviation'],
                'bank_email' => $row['bank_email'],
                'bank_phone_no' => $row['bank_phone_no'],
                'address' => $row['address'],
                'parent_id' => $row['parent_id'],
                'created_by' => $user_id
            ]);
        }
        return null; // Skip this row
    }

    public function rules():array{
        return [
            '*.bank_name' =>['unique:banks'],
            '*.abraviation' =>['required'],
            '*.bank_phone_no' =>['required'],
            '*.bank_email' =>['required'],
            '*.address' =>['required']
        ];
    }
}
