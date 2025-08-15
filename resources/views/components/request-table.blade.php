<div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
    <div class="card-body p-4 d-flex flex-column">
        <div class="d-flex align-items-center mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background-color: rgba(1, 93, 196, 0.1);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: {{ $primaryColor }}; width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.852l.708-2.836a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.852l.708-2.836a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.852l.708-2.836a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.852l.708-2.836a.75.75 0 011.063.852l-.708 2.836c.074.1.2.146.326.11l2.083-.728a.75.75 0 00.55-.705V6.375c0-.621-.504-1.125-1.125-1.125H4.125A1.125 1.125 0 003 6.375v14.25c0 .621.504 1.125 1.125 1.125h.5c.073 0 .146-.01.218-.028a4.125 4.125 0 005.163 1.966c.219-.071.4-.2.544-.36z" />
                </svg>
            </div>
            <h5 class="card-title text-muted fw-bold mb-0" style="font-size: 1rem;">REQUESTS</h5>
        </div>

        <div class="table-responsive flex-grow-1" style="min-height: 150px;">
            <table class="table table-hover table-sm mb-0 border">
                <thead>
                    <tr style="background-color: {{ $primaryColor }};">
                        <th scope="col" class="text-white text-nowrap">Name</th>
                        <th scope="col" class="text-white text-nowrap">Request Type</th>
                        <th scope="col" class="text-white text-nowrap">Date Of Request</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($requests as $request)
                    <tr>
                        <td class="fw-bold text-nowrap">{{ $request['name'] }}</td>
                        <td class="text-nowrap">{{ $request['request_type'] }}</td>
                        <td class="text-nowrap">{{ $request['date_of_request'] }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">No request data found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 text-end" x-data="{ open: false }">
            <button @click="open = true" class="btn btn-sm text-white d-inline-flex align-items-center justify-content-center"
               style="background-color: {{ $primaryColor }}; border-color: {{ $primaryColor }}; min-width: 120px; height: 38px;">
                View All Requests &nbsp;
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4" style="width: 1rem; height: 1rem; vertical-align: middle;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" />
                </svg>
            </button>

            <div x-show="open" @click.away="open = false" class="position-absolute end-0 bg-white border rounded shadow-sm p-3" style="z-index: 1000; width: 250px;">
                <h6 class="mb-3 text-muted">View Requests By Type:</h6>
                <ul class="list-unstyled mb-0">
                    <li><a href="/getLeaveRequest" class="btn btn-link text-decoration-none text-dark fw-bold w-100 text-start py-2" @click="open = false">Leave Requests</a></li>
                    <li><a href="/advanceSalaryRequest" class="btn btn-link text-decoration-none text-dark fw-bold w-100 text-start py-2" @click="open = false">Advance Salary Requests</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>