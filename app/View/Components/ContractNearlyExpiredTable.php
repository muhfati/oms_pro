<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ContractNearlyExpiredTable extends Component
{
    public $nearlyExpiredContracts;
    public $primaryColor;
    public $thresholdDays;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->primaryColor = '#015dc4';
        $this->thresholdDays = 90;

        $this->nearlyExpiredContracts = $this->getNearlyExpiredContracts();
    }

    /**
     * Fetches nearly expired contracts from the database for the user's organization
     *
     * @return array
     */
    private function getNearlyExpiredContracts(): array
    {
        $currentDate = Carbon::now('Africa/Dar_es_Salaam');
        
        // Get the organization ID of the logged-in user
        $organizationId = DB::table('user_hierarchies')
            ->where('user_id', Auth::id())
            ->whereNull('deleted_at')
            ->value('organization_id');

        if (!$organizationId) {
            return []; // Return empty array if user has no organization
        }

        $contracts = DB::table('user_hierarchies as uh')
            ->join('users as u', 'uh.user_id', '=', 'u.id')
            ->join('staffs as s', 'uh.user_id', '=', 's.user_id')
            ->select(
                DB::raw("CONCAT(u.first_name, ' ', u.last_name) as name"),
                'uh.title as position',
                'uh.contract_end_date',
                DB::raw("DATE_PART('day', uh.contract_end_date::timestamp - '{$currentDate->toDateString()}'::timestamp) as days_remaining")
            )
            ->where('uh.organization_id', $organizationId)
            ->whereNotNull('uh.contract_end_date')
            ->whereNull('uh.deleted_at')
            ->where('uh.contract_end_date', '<=', $currentDate->copy()->addDays($this->thresholdDays))
            ->orderBy('uh.contract_end_date', 'asc')
            ->limit(3)
            ->get()
            ->toArray();

        return array_map(function ($contract) {
            return [
                'name' => $contract->name,
                'position' => $contract->position,
                'contract_end_date' => $contract->contract_end_date,
                'days_remaining' => (int)$contract->days_remaining
            ];
        }, $contracts);
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.contract-nearly-expired-table');
    }
}