<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProjectValueChart extends Component
{
    public $labels;
    public $fundsData;
    public $projectsData;
    public $primaryColor;
    public $secondaryColor;
    public $lightPrimaryColor;
    public $lightSecondaryColor;

    public function __construct()
    {
        $this->primaryColor = '#015dc4';
        $this->secondaryColor = '#0be40b';
        $this->lightPrimaryColor = 'rgba(1, 93, 196, 0.5)';
        $this->lightSecondaryColor = 'rgba(11, 228, 11, 0.5)';

        $organizationId = DB::table('user_hierarchies')
            ->where('user_id', Auth::id())
            ->whereNull('deleted_at')
            ->value('organization_id');

        $fundsRaised = array_fill(0, 12, 0);
        $projectsCount = array_fill(0, 12, 0);
        $currentYear = Carbon::now()->year;

        // Get funding data from project_fund_sources
        $fundsData = DB::table('project_fund_sources')
            ->join('projects', 'project_fund_sources.project_id', '=', 'projects.project_id')
            ->select(
                DB::raw('EXTRACT(MONTH FROM fund_start_date) as month'),
                DB::raw('SUM(fund_source_budget) as total_funds')
            )
            ->when($organizationId, function($query) use ($organizationId) {
                return $query->where('projects.organization_id', $organizationId);
            })
            ->whereYear('fund_start_date', $currentYear)
            ->whereNull('project_fund_sources.deleted_at')
            ->groupBy(DB::raw('EXTRACT(MONTH FROM fund_start_date)'))
            ->orderBy('month')
            ->get();

        foreach ($fundsData as $data) {
            $fundsRaised[(int)$data->month - 1] = $data->total_funds;
        }

        // Get project counts
        $projectsData = DB::table('projects')
            ->select(
                DB::raw('EXTRACT(MONTH FROM start_date) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->when($organizationId, function($query) use ($organizationId) {
                return $query->where('organization_id', $organizationId);
            })
            ->whereYear('start_date', $currentYear)
            ->groupBy(DB::raw('EXTRACT(MONTH FROM start_date)'))
            ->orderBy('month')
            ->get();

        foreach ($projectsData as $data) {
            $projectsCount[(int)$data->month - 1] = $data->count;
        }

        $this->labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $this->fundsData = $fundsRaised;
        $this->projectsData = $projectsCount;
    }

    public function render()
    {
        return view('components.project-value-chart');
    }
}