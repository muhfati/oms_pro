<div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
    <div class="card-body p-4 d-flex flex-column">
        <div class="d-flex align-items-center mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background-color: rgba(1, 93, 196, 0.1);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: {{ $primaryColor }}; width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                </svg>
            </div>
            <h5 class="card-title text-muted fw-bold mb-0" style="font-size: 1rem;">CONTRACTS NEARLY EXPIRED</h5>
        </div>

        <div class="table-responsive flex-grow-1" style="min-height: 150px;">
            <table class="table table-hover table-sm mb-0 border">
                <thead>
                    <tr style="background-color: {{ $primaryColor }};">
                        <th scope="col" class="text-white text-nowrap">NAME</th>
                        <th scope="col" class="text-white text-nowrap">POSITION</th>
                        <th scope="col" class="text-white text-nowrap">CONTRACT END DATE</th>
                        <th scope="col" class="text-white text-nowrap">DAYS REMAINING</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($nearlyExpiredContracts as $contract)
                    <tr>
                        <td class="fw-bold text-nowrap">{{ $contract['name'] }}</td>
                        <td class="text-nowrap">{{ $contract['position'] }}</td>
                        <td class="text-nowrap">{{ \Carbon\Carbon::parse($contract['contract_end_date'])->format('M d, Y') }}</td>
                        <td class="text-nowrap">
                            @if ($contract['days_remaining'] <= 0)
                                <span class="badge bg-danger text-white px-2 py-1">EXPIRED</span>
                            @elseif ($contract['days_remaining'] <= 30)
                                <span class="badge bg-warning text-dark px-2 py-1">{{ $contract['days_remaining'] }} Days</span>
                            @else
                                <span class="badge bg-info text-dark px-2 py-1">{{ $contract['days_remaining'] }} Days</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">No contracts nearly expired.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 text-end">
            <a href="#" class="btn btn-sm text-white d-inline-flex align-items-center justify-content-center"
               style="background-color: {{ $primaryColor }}; border-color: {{ $primaryColor }}; min-width: 120px; height: 38px;">
                View All Contracts &nbsp;
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4" style="width: 1rem; height: 1rem; vertical-align: middle;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" />
                </svg>
            </a>
        </div>
    </div>
</div>