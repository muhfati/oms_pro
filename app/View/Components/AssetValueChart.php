<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AssetValueChart extends Component
{
    public $labels;
    public $digitalAssetData;
    public $physicalAssetData;
    public $primaryColor;
    public $secondaryColor;
    public $lightPrimaryColor;
    public $lightSecondaryColor;
    public $gradientStartColorDigital;
    public $gradientEndColorDigital;
    public $gradientStartColorPhysical;
    public $gradientEndColorPhysical;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->primaryColor = '#015dc4';
        $this->secondaryColor = '#0be40b';

        // Lighter shades for lines/borders
        $this->lightPrimaryColor = 'rgba(1, 93, 196, 0.9)'; // For Digital Asset Line
        $this->lightSecondaryColor = 'rgba(11, 228, 11, 0.9)'; // For Physical Asset Line

        $this->gradientStartColorDigital = 'rgba(1, 93, 196, 0.3)'; // Lighter for fill
        $this->gradientEndColorDigital = 'rgba(1, 93, 196, 0)';

        $this->gradientStartColorPhysical = 'rgba(11, 228, 11, 0.3)'; // Lighter for fill
        $this->gradientEndColorPhysical = 'rgba(11, 228, 11, 0)';

        // Get the organization ID of the logged-in user
        $organizationId = DB::table('user_hierarchies')
            ->where('user_id', Auth::id())
            ->whereNull('deleted_at')
            ->value('organization_id');

        // Initialize monthly data arrays
        $digitalAssets = array_fill(0, 12, 0);
        $physicalAssets = array_fill(0, 12, 0);

        // Get current year
        $currentYear = Carbon::now()->year;

        // Query digital assets (asset_type_id = 2)
        $digitalData = DB::table('asset_registrations')
            ->select(
                DB::raw('EXTRACT(MONTH FROM purchase_date) as month'),
                DB::raw('COALESCE(SUM(purchase_cost), 0) as total_value')
            )
            ->where('asset_type_id', 2) // Digital assets
            ->when($organizationId, function ($query) use ($organizationId) {
                return $query->where('organization_id', $organizationId);
            })
            ->whereYear('purchase_date', $currentYear)
            ->whereNull('deleted_at')
            ->groupBy(DB::raw('EXTRACT(MONTH FROM purchase_date)'))
            ->orderBy('month')
            ->get();

        // Populate digital assets data
        foreach ($digitalData as $data) {
            $digitalAssets[(int)$data->month - 1] = (float)$data->total_value;
        }

        // Query physical assets (asset_type_id = 1)
        $physicalData = DB::table('asset_registrations')
            ->select(
                DB::raw('EXTRACT(MONTH FROM purchase_date) as month'),
                DB::raw('COALESCE(SUM(purchase_cost), 0) as total_value')
            )
            ->where('asset_type_id', 1) // Physical assets
            ->when($organizationId, function ($query) use ($organizationId) {
                return $query->where('organization_id', $organizationId);
            })
            ->whereYear('purchase_date', $currentYear)
            ->whereNull('deleted_at')
            ->groupBy(DB::raw('EXTRACT(MONTH FROM purchase_date)'))
            ->orderBy('month')
            ->get();

        // Populate physical assets data
        foreach ($physicalData as $data) {
            $physicalAssets[(int)$data->month - 1] = (float)$data->total_value;
        }

        $this->labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $this->digitalAssetData = $digitalAssets;
        $this->physicalAssetData = $physicalAssets;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.asset-value-chart');
    }
}