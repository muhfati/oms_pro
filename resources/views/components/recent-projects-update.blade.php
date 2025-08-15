<div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
    <div class="card-body p-4 d-flex flex-column">
        <div class="d-flex align-items-center mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background-color: rgba(1, 93, 196, 0.1);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: {{ $primaryColor }}; width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75" />
                </svg>
            </div>
            <h5 class="card-title text-muted fw-bold mb-0" style="font-size: 1rem;">Recent Project Request Updates</h5>
        </div>

        <div class="table-responsive flex-grow-1" style="min-height: 150px;">
            <table class="table table-hover table-sm mb-0 border">
                <thead>
                    <tr style="background-color: {{ $primaryColor }};">
                        <th scope="col" class="text-white">Project ID</th>
                        <th scope="col" class="text-white">Project Name</th>
                        <th scope="col" class="text-white">Main Activity</th>
                        <th scope="col" class="text-white">Sub Activity</th>
                        <th scope="col" class="text-white">Submission Date</th>
                        <th scope="col" class="text-white">Budget</th>
                        <th scope="col" class="text-white">Status</th>
                        <th scope="col" class="text-white">Tracking</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentProjectUpdates as $project)
                    <tr>
                        <td class="fw-bold">{{ $project['id'] }}</td>
                        <td>{{ $project['name'] }}</td>
                        <td>{{ $project['main_activity'] }}</td>
                        <td>{{ $project['sub_activity'] }}</td>
                        <td>{{ \Carbon\Carbon::parse($project['submission_date'])->format('M d, Y') }}</td> {{-- Formats date --}}
                        <td>{{ number_format($project['budget'], 2) }}</td> {{-- Formats budget --}}
                        <td>
                            <span class="badge {{ $statusColors[$project['status']] ?? 'bg-secondary text-white' }} px-2 py-1">
                                {{ ucfirst(str_replace('_', ' ', $project['status'])) }}
                            </span>
                        </td>
                        <td>
                            @if ($project['project_tracking'])
                                <a href="{{ $project['project_tracking'] }}" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-1">Track</a>
                            @else
                                N/A
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No recent project updates found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 text-end">
            <a href="/projects" class="btn btn-sm text-white d-inline-flex align-items-center justify-content-center"
               style="background-color: {{ $primaryColor }}; border-color: {{ $primaryColor }}; min-width: 120px; height: 38px;">
                View All Updates &nbsp;
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4" style="width: 1rem; height: 1rem; vertical-align: middle;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" />
                </svg>
            </a>
        </div>
    </div>
</div>