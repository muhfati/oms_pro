<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PayrollTable extends Component
{
    public $payrolls;
    public $payrollStatusColors;
    public $primaryColor;

    public function __construct()
    {
        $this->primaryColor = '#015dc4';
        $this->payrollStatusColors = [
            'UNPAID' => 'bg-warning text-dark',
            'PAID_COMPLETED' => 'bg-success text-white',
        ];

        $organizationId = DB::table('user_hierarchies')
            ->where('user_id', Auth::id())
            ->whereNull('deleted_at')
            ->value('organization_id');

        $this->payrolls = DB::table('staffs as s')
            ->join('users as u', 's.user_id', '=', 'u.id')
            ->join('user_hierarchies as uh', 'u.id', '=', 'uh.user_id')
            ->leftJoin('staff_salary_scales as sss', 's.staff_id', '=', 'sss.staff_id')
            ->leftJoin('salary_scales as ss', 'sss.salary_scale_id', '=', 'ss.salary_scale_id')
            ->select(
                's.staff_id',
                's.payroll_no as payroll_id',
                DB::raw("CONCAT(u.first_name, ' ', u.last_name) as employee_name"),
                'uh.title as position',
                'uh.employment_date',
                'ss.salary_amount as base_salary',
                'ss.tax_percent',
                'ss.ssf_percent',
                'ss.hsf_percent'
            )
            ->where('uh.organization_id', $organizationId)
            ->whereNull('s.deleted_at')
            ->whereNull('uh.deleted_at')
            ->whereNull('sss.deleted_at')
            ->orderBy('uh.employment_date', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                // Get stipends from staff_stipends
                $stipendPercent = DB::table('staff_stipends')
                    ->where('staff_id', $item->staff_id)
                    ->whereNull('deleted_at')
                    ->avg('allowance_percent') ?? 0;

                // Calculate payments
                $baseSalary = $item->base_salary ?? 0;
                $stipendAmount = $baseSalary * ($stipendPercent / 100);
                $grossPay = $baseSalary + $stipendAmount;

                // Calculate deductions (using only tax, ssf, hsf from salary_scales)
                $taxAmount = $grossPay * ($item->tax_percent / 100);
                $ssfAmount = $grossPay * ($item->ssf_percent / 100);
                $hsfAmount = $grossPay * ($item->hsf_percent / 100);
                $totalDeduction = $taxAmount + $ssfAmount + $hsfAmount;

                $hasDeductions = DB::table('staff_deductions')
                    ->where('staff_id', $item->staff_id)
                    ->whereNull('deleted_at')
                    ->exists();

                $status = $hasDeductions ? 'PAID_COMPLETED' : 'UNPAID';

                return [
                    'payroll_id' => $item->payroll_id,
                    'employee_name' => $item->employee_name,
                    'position' => $item->position,
                    'employment_date' => $item->employment_date,
                    'gross_pay' => $grossPay,
                    'total_bonus' => 'N/A',
                    'total_deduction' => $totalDeduction,
                    'net_pay' => $grossPay - $totalDeduction,
                    'status' => $status
                ];
            })
            ->toArray();
    }

    public function render()
    {
        return view('components.payroll-table');
    }
}