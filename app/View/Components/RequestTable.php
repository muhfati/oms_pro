<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class RequestTable extends Component
{
    public $requests;
    public $primaryColor;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->primaryColor = '#015dc4';
        $this->requests = $this->getOrganizationRequests();
    }

    /**
     * Get requests filtered by user's organization
     *
     * @return array
     */
    private function getOrganizationRequests(): array
    {
        // Get the organization ID of the logged-in user
        $organizationId = DB::table('user_hierarchies')
            ->where('user_id', Auth::id())
            ->whereNull('deleted_at')
            ->value('organization_id');

        if (!$organizationId) {
            return []; // Return empty array if user has no organization
        }

        // Get advance salary requests for the organization
        $advanceRequests = DB::table('advance_salary_requests as asr')
            ->join('staffs as s', 'asr.staff_id', '=', 's.staff_id')
            ->join('users as u', 's.user_id', '=', 'u.id')
            ->join('user_hierarchies as uh', 'u.id', '=', 'uh.user_id')
            ->select(
                DB::raw("CONCAT(u.first_name, ' ', u.last_name) as name"),
                DB::raw("'Advance Salary Request' as request_type"),
                'asr.created_at as date_of_request'
            )
            ->where('uh.organization_id', $organizationId)
            ->whereNull('asr.deleted_at')
            ->whereNull('uh.deleted_at')
            ->orderBy('asr.created_at', 'desc')
            ->limit(3)
            ->get();

        // Get leave requests for the organization
        $leaveRequests = DB::table('leave_requests as lr')
            ->join('users as u', 'lr.user_id', '=', 'u.id')
            ->join('user_hierarchies as uh', 'u.id', '=', 'uh.user_id')
            ->select(
                DB::raw("CONCAT(u.first_name, ' ', u.last_name) as name"),
                DB::raw("'Leave Request' as request_type"),
                'lr.created_at as date_of_request'
            )
            ->where('uh.organization_id', $organizationId)
            ->whereNull('lr.deleted_at')
            ->whereNull('uh.deleted_at')
            ->orderBy('lr.created_at', 'desc')
            ->limit(3)
            ->get();

        // Combine, format, and sort requests
        return $advanceRequests->concat($leaveRequests)
            ->map(function ($item) {
                return [
                    'name' => $item->name,
                    'request_type' => $item->request_type,
                    // 'date_of_request' => $item->date_of_request->format('Y-m-d')
                    'date_of_request' => $item->date_of_request
                ];
            })
            ->sortByDesc('date_of_request')
            ->values()
            ->all();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.request-table');
    }
}