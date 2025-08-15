<div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
    <div class="card-body p-4 d-flex flex-column">
        <div class="d-flex align-items-center mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background-color: rgba(1, 93, 196, 0.1);">
                {{-- <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: {{ $primaryColor }}; width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21 20 13.713M21 12c0 2.324-.65 4.54-1.782 6.368M10.5 19.875c-2.4-.734-4.326-2.585-5.511-4.903M5.25 10.713L11.42 4.5m-6.17 6.213L5.25 10.713a9 9 0 1 1 14.454 2.06M10.5 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg> --}}
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: {{ $primaryColor }}; width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>

            </div>
            <h5 class="card-title text-muted fw-bold mb-0" style="font-size: 1rem;">Top Services</h5>
        </div>

        <div class="table-responsive flex-grow-1" style="min-height: 150px; overflow-y: auto;"> <table class="table table-hover table-sm mb-0 border">
                <thead>
                    <tr style="background-color: {{ $primaryColor }};">
                        <th scope="col" class="text-white">Service Category</th>
                        <th scope="col" class="text-white">Customers</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($topServices as $service)
                    <tr>
                        <td class="fw-bold">{{ $service['category'] }}</td>
                        <td>{{ $service['customers'] }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" class="text-center text-muted py-4">No top services data found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 text-end">
            <a href="#" class="btn btn-sm text-white d-inline-flex align-items-center justify-content-center"
               style="background-color: {{ $primaryColor }}; border-color: {{ $primaryColor }}; min-width: 120px; height: 38px;">
                View All Services &nbsp;
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4" style="width: 1rem; height: 1rem; vertical-align: middle;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" />
                </svg>
            </a>
        </div>
    </div>
</div>