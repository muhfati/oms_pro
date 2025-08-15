<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class RecentProjectsUpdate extends Component
{
    public $recentProjectUpdates;
    public $statusColors;
    public $primaryColor;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->primaryColor = '#015dc4';

        $this->statusColors = [
            'in_progress' => 'bg-info text-dark',
            'rejected' => 'bg-danger text-white',
            'approved' => 'bg-success text-white',
            'paid' => 'bg-primary text-white',
            'unpaid' => 'bg-warning text-dark',
            'completed' => 'bg-success text-white',
            'on_hold' => 'bg-warning text-dark',
            'delayed' => 'bg-danger text-white',
            'review' => 'bg-primary text-white',
            'planning' => 'bg-secondary text-white',
        ];

        $organizationId = DB::table('user_hierarchies')
            ->where('user_id', Auth::id())
            ->whereNull('deleted_at')
            ->value('organization_id');

        $this->recentProjectUpdates = DB::table('projects as p')
            ->join('project_stage_activities as psa', 'p.project_id', '=', 'psa.project_id')
            ->where('p.organization_id', $organizationId)
            ->whereNull('p.deleted_at')
            ->whereNull('psa.deleted_at')
            ->orderBy('psa.created_at', 'desc')
            ->limit(8) 
            ->select([
                'p.project_id as id',
                'p.project_name as name',
                'p.project_code as code',
                'p.uuid',
                'psa.activity_name as main_activity',
                DB::raw('(SELECT activity_name FROM project_stage_activities WHERE parent_id = psa.proj_stage_activity_id LIMIT 1) as sub_activity'),
                'psa.created_at as submission_date',
                'psa.total_budget as budget',
                'psa.status',
            ])
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->code,
                    'name' => $item->name,
                    'main_activity' => $item->main_activity ?? 'N/A',
                    'sub_activity' => $item->sub_activity ?? 'N/A',
                    'submission_date' => $item->submission_date ? date('Y-m-d', strtotime($item->submission_date)) : 'N/A',
                    'budget' => $item->budget ?? 0.00,
                    'status' => $item->status ?? 'in_progress',
                    'project_tracking' => $item->uuid ? url("/allProjectDetails/{$item->uuid}") : null,
                ];
            })
            ->toArray();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.recent-projects-update');
    }
}