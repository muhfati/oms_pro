<div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
    <div class="card-body p-4 d-flex flex-column">
        <div class="d-flex align-items-center mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background-color: rgba(1, 93, 196, 0.1);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: {{ $primaryColor }}; width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5M9 11.25v1.5M12 9v3.75m3-6v6" />
                </svg>
            </div>
            <h5 class="card-title text-muted fw-bold mb-0" style="font-size: 1rem;">OVERHEAD</h5>
        </div>

        <div class="table-responsive flex-grow-1" style="min-height: 150px;">
            <table class="table table-hover table-sm mb-0 border"> 
                <thead>
                    <tr style="background-color: {{ $primaryColor }};"> 
                        <th scope="col" class="text-white text-nowrap">EMPLOYEE ID</th>
                        <th scope="col" class="text-white text-nowrap">FULL NAME</th>
                        <th scope="col" class="text-white text-nowrap">DEPARTMENT</th>
                        <th scope="col" class="text-white text-nowrap">POSITION</th>
                        <th scope="col" class="text-white text-nowrap">EMP. STATUS</th> 
                        <th scope="col" class="text-white text-nowrap">TIME IN</th>
                        <th scope="col" class="text-white text-nowrap">TIME OUT</th>
                        <th scope="col" class="text-white text-nowrap">ATT. STATUS</th> 
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                    <tr>
                        <td class="fw-bold text-nowrap">{{ $employee['id'] }}</td>
                        <td class="text-nowrap">{{ $employee['full_name'] }}</td>
                        <td class="text-nowrap">{{ $employee['department'] }}</td>
                        <td class="text-nowrap">{{ $employee['position'] }}</td>
                        <td>
                            <span class="badge {{ $employeeStatusColors[$employee['employee_status']] ?? 'bg-secondary text-white' }} px-2 py-1">
                                {{ strtoupper($employee['employee_status']) }}
                            </span>
                        </td>
                        <td class="text-nowrap">{{ $employee['time_in'] }}</td>
                        <td class="text-nowrap">{{ $employee['time_out'] }}</td>
                        <td>
                            <span class="badge {{ $attendanceStatusColors[$employee['attendance_status']] ?? 'bg-secondary text-white' }} px-2 py-1">
                                {{ strtoupper($employee['attendance_status']) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No employee data found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 text-end">
            <a href="/account" class="btn btn-sm text-white d-inline-flex align-items-center justify-content-center"
               style="background-color: {{ $primaryColor }}; border-color: {{ $primaryColor }}; min-width: 120px; height: 38px;">
                View All Employees &nbsp;
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4" style="width: 1rem; height: 1rem; vertical-align: middle;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" />
                </svg>
            </a>
        </div>
    </div>
</div>