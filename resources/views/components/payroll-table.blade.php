<div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
    <div class="card-body p-4 d-flex flex-column">
        <div class="d-flex align-items-center mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background-color: rgba(1, 93, 196, 0.1);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: {{ $primaryColor }}; width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z" />
                </svg>
            </div>
            <h5 class="card-title text-muted fw-bold mb-0" style="font-size: 1rem;">PAYROLL</h5>
        </div>

        <div class="table-responsive flex-grow-1" style="min-height: 150px;">
            <table class="table table-hover table-sm mb-0 border">
                <thead>
                    <tr style="background-color: {{ $primaryColor }};">
                        <th scope="col" class="text-white text-nowrap">PAYROLL ID</th>
                        <th scope="col" class="text-white text-nowrap">EMPLOYEE NAME</th>
                        <th scope="col" class="text-white text-nowrap">POSITION</th>
                        <th scope="col" class="text-white text-nowrap">EMPLOYMENT DATE</th>
                        <th scope="col" class="text-white text-nowrap">GROSS PAY</th>
                        <th scope="col" class="text-white text-nowrap">TOTAL BONUS</th>
                        <th scope="col" class="text-white text-nowrap">TOTAL DEDUCTION</th>
                        <th scope="col" class="text-white text-nowrap">NET PAY</th>
                        <th scope="col" class="text-white text-nowrap">STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payrolls as $payroll)
                    <tr>
                        <td class="fw-bold text-nowrap">{{ $payroll['payroll_id'] }}</td>
                        <td class="text-nowrap">{{ $payroll['employee_name'] }}</td>
                        <td class="text-nowrap">{{ $payroll['position'] }}</td>
                        <td class="text-nowrap">{{ $payroll['employment_date'] }}</td>
                        <td class="text-nowrap">TSh {{ number_format($payroll['gross_pay'], 2) }}</td>
                        <td class="text-nowrap">TSh {{ $payroll['total_bonus'] }}</td>
                        <td class="text-nowrap">TSh {{ number_format($payroll['total_deduction'], 2) }}</td>
                        <td class="text-nowrap">TSh {{ number_format($payroll['net_pay'], 2) }}</td>
                        <td>
                            <span class="badge {{ $payrollStatusColors[$payroll['status']] ?? 'bg-secondary text-white' }} px-2 py-1">
                                {{ strtoupper($payroll['status']) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">No payroll data found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 text-end">
            <a href="/payroll" class="btn btn-sm text-white d-inline-flex align-items-center justify-content-center"
               style="background-color: {{ $primaryColor }}; border-color: {{ $primaryColor }}; min-width: 120px; height: 38px;">
                View All Payrolls &nbsp;
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4" style="width: 1rem; height: 1rem; vertical-align: middle;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" />
                </svg>
            </a>
        </div>
    </div>
</div>