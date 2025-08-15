<div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
    <div class="card-body p-4 d-flex flex-column">
        <div class="d-flex align-items-center mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background-color: rgba(1, 93, 196, 0.1);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: {{ $primaryColor }}; width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                </svg>
            </div>
            <h5 class="card-title text-muted fw-bold mb-0" style="font-size: 1rem;">Recent Orders</h5>
        </div>

        <div class="table-responsive flex-grow-1" style="min-height: 150px;">
            <table class="table table-hover table-sm mb-0 border"> {{-- Added 'border' class for table borders --}}
                <thead>
                    <tr style="background-color: {{ $primaryColor }};"> {{-- Background color for heading --}}
                        <th scope="col" class="text-white">ID</th> {{-- Text color for heading --}}
                        <th scope="col" class="text-white">Service</th>
                        <th scope="col" class="text-white">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentOrders as $order)
                    <tr>
                        <td class="fw-bold">{{ $order['id'] }}</td>
                        <td>{{ $order['service'] }}</td>
                        <td>
                            <span class="badge {{ $statusColors[$order['status']] ?? 'bg-secondary text-white' }} px-2 py-1">
                                {{ ucfirst($order['status']) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">No recent orders found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 text-end">
            <a href="#" class="btn btn-sm text-white d-inline-flex align-items-center justify-content-center"
               style="background-color: {{ $primaryColor }}; border-color: {{ $primaryColor }}; min-width: 120px; height: 38px;"> {{-- Fixed min-width and height --}}
                View All Orders &nbsp;
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4" style="width: 1rem; height: 1rem; vertical-align: middle;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" />
                </svg>
            </a>
        </div>
    </div>
</div>
