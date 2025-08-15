<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class OverheadTable extends Component
{
    public $employees;
    public $employeeStatusColors;
    public $attendanceStatusColors;
    public $primaryColor;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->primaryColor = '#015dc4';

        // Status color mappings
        $this->employeeStatusColors = [
            'active' => 'bg-success text-white',
            'onleave' => 'bg-warning text-dark',
            'inactive' => 'bg-secondary text-white',
            'terminated' => 'bg-danger text-white',
        ];

        $this->attendanceStatusColors = [
            'absent' => 'bg-danger text-white',
            'leave' => 'bg-info text-dark',
            'late' => 'bg-warning text-dark',
            'present' => 'bg-success text-white',
            'N/A' => 'bg-light text-dark',
        ];

        // Get employees data
        $this->employees = $this->getOrganizationEmployees();
    }

    /**
     * Get employees filtered by organization
     */
    private function getOrganizationEmployees(): array
    {
        // Get organization ID exactly as specified
        $organizationId = DB::table('user_hierarchies')
            ->where('user_id', Auth::user()->id)
            ->whereNull('deleted_at')
            ->value('organization_id');

        if (!$organizationId) {
            return [];
        }

        // Main employee data query
        return DB::table('staffs as s')
            ->join('users as u', 's.user_id', '=', 'u.id')
            ->join('user_hierarchies as uh', function($join) use ($organizationId) {
                $join->on('u.id', '=', 'uh.user_id')
                    ->where('uh.organization_id', $organizationId)
                    ->whereNull('uh.deleted_at');
            })
            ->leftJoin('admin_hierarchies as ah', function($join) {
                $join->on('uh.admin_hierarchy_id', '=', 'ah.admin_hierarchy_id')
                    ->whereNull('ah.deleted_at');
            })
            ->select([
                's.payroll_no as id',
                DB::raw("CONCAT(u.first_name, ' ', u.last_name) as full_name"),
                DB::raw("COALESCE(ah.admin_hierarchy_name, 'General') as department"),
                'uh.title as position',
                DB::raw("LOWER(COALESCE(uh.status, 'active')) as employee_status")
            ])
            ->whereNull('s.deleted_at')
            ->whereNull('u.deleted_at')
            ->orderBy('u.last_name')
            ->orderBy('u.first_name')
            ->get()
            ->map(function ($employee) {
                return [
                    'id' => $employee->id,
                    'full_name' => $employee->full_name,
                    'department' => $employee->department,
                    'position' => $employee->position,
                    'employee_status' => $employee->employee_status,
                    'time_in' => 'N/A',
                    'time_out' => 'N/A',
                    'attendance_status' => 'N/A'
                ];
            })
            ->toArray();
    }

    /**
     * Render the component
     */
    public function render()
    {
        return view('components.overhead-table');
    }
}