<?php

namespace App\Charts;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\MVC\Setup\GeneralController;

class ChartData
{
    public function public_project_main_activity()
    {
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;

        // Check if the user has permission
        if ((auth()->user()->can('Dashboard')) && !auth()->user()->hasRole('ROLE ADMIN')) 
        {

            // Query the projects
            $projects = DB::select("
                SELECT 
                    projects.project_name AS project_name,
                    COUNT(*) AS total_activity
                FROM projects
                INNER JOIN project_stage_activities 
                    ON project_stage_activities.project_id = projects.project_id
                WHERE projects.organization_id = '$organization_id' AND project_stage_activities.is_activity = true 
                AND project_stage_activities.deleted_at IS NULL
                GROUP BY projects.project_name
            ");

            // Formatting data for chart
            $project_names = [];
            $total_activities = [];

            foreach ($projects as $project) {
                $project_names[] = $project->project_name;
                $total_activities[] = $project->total_activity;
            }

            return [$total_activities, $project_names];
        }else{
            return response()->json(['message' => 'Unauthorized'], 403);
        }
    }

    public function public_main_activity_sub()
    {
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;

        if ((auth()->user()->can('Dashboard')) && !auth()->user()->hasRole('ROLE ADMIN')) 
        {
            $activities = DB::select("
                SELECT 
                    a.activity_name AS activity_name,
                    COUNT(s.proj_stage_activity_id) AS total_sub_activity
                FROM project_stage_activities a
                INNER JOIN project_stage_activities s 
                    ON a.proj_stage_activity_id = s.parent_id
                INNER JOIN projects p
                    ON a.project_id = p.project_id
                WHERE p.organization_id = '$organization_id' AND s.deleted_at IS NULL
                GROUP BY a.activity_name
            ");

            // Formatting data for chart
            $activity_names = [];
            $total_sub_activities = [];

            foreach ($activities as $activity) {
                $activity_names[] = $activity->activity_name;
                $total_sub_activities[] = $activity->total_sub_activity;
            }

            return [$total_sub_activities, $activity_names];
        }else{
            return response()->json(['message' => 'Unauthorized'], 403);
        }
    }
}