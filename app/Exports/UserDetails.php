<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;

class UserDetails implements FromCollection, WithHeadings
{
    protected $user_id;
    protected $password;

    public function __construct($user_id, $password)
    {
        $this->user_id = $user_id;
        $this->password = $password;
    }

    public function collection()
    {
        return DB::table('users')
            ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
            ->join('user_hierarchies','user_hierarchies.user_id','=','users.id')
            ->join('organizations','organizations.organization_id','=','user_hierarchies.organization_id')
            ->join('admin_hierarchies','admin_hierarchies.admin_hierarchy_id','=','user_hierarchies.admin_hierarchy_id')
            ->join('staffs', 'staffs.user_id', '=', 'users.id')
            ->select(
                'users.first_name',
                'users.last_name',
                'users.email',
                'users.phone_no',
                'users.gender',
                'users.address',
                DB::raw("'".$this->password."' as first_time_password"),
                'organizations.organization_name',
                'user_hierarchies.title',
                'roles.name as role'
            )
            ->where('roles.id', '!=', 1)
            ->where('users.id', '=', $this->user_id)
            ->distinct()
            ->get();
    }

    public function headings(): array
    {
        return [
            'First Name',
            'Last Name',
            'Email',
            'Phone Number',
            'Gender',
            'Address',
            'First Time Password',
            'Organization Name',
            'Title',
            'Role',
        ];
    }
}
