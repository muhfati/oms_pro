<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProjectCharts extends Component
{
    public $labels;
    public $ongoingProjectsData;
    public $completedProjectsData;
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
        $this->lightPrimaryColor = 'rgba(1, 93, 196, 0.7)';
        $this->lightSecondaryColor = 'rgba(1, 93, 196, 0.4)';

        // Get the organization ID of the logged-in user
        $organizationId = DB::table('user_hierarchies')
            ->where('user_id', Auth::id())
            ->whereNull('deleted_at')
            ->value('organization_id');

        // Initialize monthly data arrays
        $ongoingProjects = array_fill(0, 12, 0);
        $completedProjects = array_fill(0, 12, 0);

        // Get current year
        $currentYear = Carbon::now()->year;

        // Query ongoing projects (status = 'on going') 
        $ongoingData = DB::table('projects')
            ->select(DB::raw('EXTRACT(MONTH FROM start_date) as month'), DB::raw('COUNT(*) as count'))
            ->where('status', 'IN_PROGRESS')
            ->when($organizationId, function ($query) use ($organizationId) {
                return $query->where('organization_id', $organizationId);
            })
            ->whereYear('start_date', $currentYear)
            ->groupBy(DB::raw('EXTRACT(MONTH FROM start_date)'))
            ->orderBy('month')
            ->get();

        // Populate ongoing projects data
        foreach ($ongoingData as $data) {
            $ongoingProjects[(int)$data->month - 1] = $data->count;
        }

        // Query completed projects (status = 'completed')
        $completedData = DB::table('projects')
            ->select(DB::raw('EXTRACT(MONTH FROM start_date) as month'), DB::raw('COUNT(*) as count'))
            ->where('status', 'COMPLETED')
            ->when($organizationId, function ($query) use ($organizationId) {
                return $query->where('organization_id', $organizationId);
            })
            ->whereYear('start_date', $currentYear)
            ->groupBy(DB::raw('EXTRACT(MONTH FROM start_date)'))
            ->orderBy('month')
            ->get();

        // Populate completed projects data
        foreach ($completedData as $data) {
            $completedProjects[(int)$data->month - 1] = $data->count;
        }

        $this->labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $this->ongoingProjectsData = $ongoingProjects;
        $this->completedProjectsData = $completedProjects;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.project-charts');
    }
}