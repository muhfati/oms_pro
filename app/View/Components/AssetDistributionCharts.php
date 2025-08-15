<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AssetDistributionCharts extends Component
{
    public $labels;
    public $physicalAssetsData;
    public $digitalAssetsData;
    public $primaryColor;
    public $secondaryColor;
    public $lightPrimaryColor;
    public $lightSecondaryColor;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->primaryColor = '#015dc4';
        $this->secondaryColor = '#0be40b';
        $this->lightPrimaryColor = 'rgba(11, 228, 11, 0.7)';
        $this->lightSecondaryColor = 'rgba(11, 228, 11, 0.4)';

        // Get the organization ID of the logged-in user
        $organizationId = DB::table('user_hierarchies')
            ->where('user_id', Auth::id())
            ->whereNull('deleted_at')
            ->value('organization_id');

        if (!$organizationId) {
            // If no organization found, initialize empty data
            $this->labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            $this->physicalAssetsData = array_fill(0, 12, 0);
            $this->digitalAssetsData = array_fill(0, 12, 0);
            return;
        }

        // Initialize monthly data arrays
        $physicalAssets = array_fill(0, 12, 0);
        $digitalAssets = array_fill(0, 12, 0);

        // Get current year
        $currentYear = Carbon::now()->year;

        // Query physical assets (asset_type_id = 1) for the organization
        $physicalData = DB::table('assets')
            ->select(
                DB::raw('EXTRACT(MONTH FROM created_at) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->where('asset_type_id', 1) // Physical assets
            ->where('organization_id', $organizationId) // Filter by organization
            ->whereYear('created_at', $currentYear)
            ->whereNull('deleted_at')
            ->groupBy(DB::raw('EXTRACT(MONTH FROM created_at)'))
            ->orderBy('month')
            ->get();

        // Populate physical assets data
        foreach ($physicalData as $data) {
            $physicalAssets[(int)$data->month - 1] = $data->count;
        }

        // Query digital assets (asset_type_id = 2) for the organization
        $digitalData = DB::table('assets')
            ->select(
                DB::raw('EXTRACT(MONTH FROM created_at) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->where('asset_type_id', 2) // Digital assets
            ->where('organization_id', $organizationId) // Filter by organization
            ->whereYear('created_at', $currentYear)
            ->whereNull('deleted_at')
            ->groupBy(DB::raw('EXTRACT(MONTH FROM created_at)'))
            ->orderBy('month')
            ->get();

        // Populate digital assets data
        foreach ($digitalData as $data) {
            $digitalAssets[(int)$data->month - 1] = $data->count;
        }

        $this->labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $this->physicalAssetsData = $physicalAssets;
        $this->digitalAssetsData = $digitalAssets;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.asset-distribution-charts');
    }
}