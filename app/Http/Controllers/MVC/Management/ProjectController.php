<?php

namespace App\Http\Controllers\MVC\Management;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MVC\Management\ProjectController;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Enums\Status;
use App\Models\Project;
use App\Models\ProjectFundSource;
use App\Models\ProjectAttachment;
use App\Models\ProjectVendor;
use App\Models\ProjectStageActivity;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ProjectStage;
use App\Models\ProjectRequestPaths;
use App\Models\ProjectActivityStaffs;
use App\Models\MainActivityItems;
use App\Models\UsedActivityItems;
use App\Models\SubActivityComments;
use App\Models\ProjectFundComments;
use Illuminate\Support\Str;
use Exception;
use DB;
use PDF;

class ProjectController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        // $this->middleware('permission:View Project|Create Project|Create Project|View Bank|Update Bank|Delete Bank', ['only' => ['index','store','create','show','edit','update','destroy']]);
    }

    public function viewProjectReport()
    {
        $search = 0;
        if(auth()->user()->can('View Project'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $projectTypes = DB::table('project_types')
                            ->select('project_types.uuid','project_types.proj_type_name')
                            ->whereNull('project_types.deleted_at')
                            ->get();

            $adminHierarchies = DB::table('admin_hierarchies')
                            ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                            ->where("admin_hierarchies.is_working_area",true)
                            ->where("admin_hierarchies.organization_id",$organization_id)
                            ->whereNull("admin_hierarchies.deleted_at")
                            ->get(); 

            $projects =  DB::table('projects')
                            ->join('users', 'users.id', '=', 'projects.created_by')
                            ->join('project_types', 'project_types.proj_type_id', '=', 'projects.proj_type_id')
                            ->leftJoin('project_stages', 'project_stages.project_id', '=', 'projects.project_id')
                            ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                            ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'project_fund_sources.fund_source_id')
                            ->distinct()
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'projects.admin_hierarchy_id')
                            ->select('projects.*','users.first_name','users.last_name','admin_hierarchies.admin_hierarchy_name','project_types.proj_type_name','fund_sources.source_name','project_stages.project_stage_id','project_fund_sources.fund_source_budget','project_fund_sources.unit')
                            ->where('projects.organization_id',$organization_id)
                            ->limit(10)
                            ->get();
        }
        else{
            return Redirect::back()->with(['message'=>'You are not authorized']);
        }

        return view('management.project.indexReport')->with(['projects'=>$projects,'projectTypes'=> $projectTypes,'adminHierarchies'=>$adminHierarchies,'search'=>$search]);
    }

    public function showProjectReport(Request $request)
    {
        $proj_type_id = $request->input('proj_type_id');
        $admin_hierarchy_id = $request->input('admin_hierarchy_id');

        if(empty($proj_type_id) && empty($admin_hierarchy_id)){
            $proj_type_id = '00000';
            $admin_hierarchy_id = '00000';
            return redirect()->action(
                [ProjectController::class, 'viewFilterProjectReport'],[$proj_type_id,$admin_hierarchy_id]
            );
        }else{
            return redirect()->action(
                [ProjectController::class, 'viewFilterProjectReport'], [$proj_type_id,$admin_hierarchy_id]
            );
        } 
    }

    public function viewFilterProjectReport($proj_type_id,$admin_hierarchy_id)
    {
        $user_id = auth()->user()->id;

        $adminHierarchies = DB::table('admin_hierarchies')
                                ->select('admin_hierarchies.admin_hierarchy_id')
                                ->where('admin_hierarchies.uuid',$admin_hierarchy_id)
                                ->whereNull('admin_hierarchies.deleted_at')
                                ->get();
                                
        if(auth()->user()->hasRole('Project Service -Admin') || auth()->user()->hasRole('Project And Human Resource Service -Admin') || auth()->user()->hasRole('Asset And Project Service -Admin'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            
            try
            {  
                $projects =  DB::table('projects')
                                ->join('users', 'users.id', '=', 'projects.created_by')
                                ->join('project_types', 'project_types.proj_type_id', '=', 'projects.proj_type_id')
                                ->leftJoin('project_stages', 'project_stages.project_id', '=', 'projects.project_id')
                                ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'project_fund_sources.fund_source_id')
                                ->distinct()
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'projects.admin_hierarchy_id')
                                ->select('projects.*','users.first_name','users.last_name','admin_hierarchies.admin_hierarchy_name','project_types.proj_type_name','fund_sources.source_name','project_stages.project_stage_id','project_fund_sources.fund_source_budget','project_fund_sources.unit')
                                ->where('projects.organization_id',$organization_id)
                                ->where('project_types.uuid',$proj_type_id)
                                ->where('projects.admin_hierarchy_id',$adminHierarchies[0]->admin_hierarchy_id)
                                ->get();

                $projectTypes = DB::table('project_types')
                                ->select('project_types.uuid','project_types.proj_type_name')
                                ->whereNull('project_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 
                                    
                return view('management.project.indexReport')->with(['projects'=>$projects,'projectTypes'=> $projectTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('Fund Source'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            {  
                $projects =  DB::table('projects')
                                ->join('users', 'users.id', '=', 'projects.created_by')
                                ->join('project_types', 'project_types.proj_type_id', '=', 'projects.proj_type_id')
                                ->leftJoin('project_stages', 'project_stages.project_id', '=', 'projects.project_id')
                                ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'project_fund_sources.fund_source_id')
                                ->distinct()
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'projects.admin_hierarchy_id')
                                ->select('projects.*','users.first_name','users.last_name','admin_hierarchies.admin_hierarchy_name','project_types.proj_type_name','fund_sources.source_name','project_stages.project_stage_id','project_fund_sources.fund_source_budget','project_fund_sources.unit')
                                ->where('projects.organization_id',$organization_id)
                                ->where('project_types.uuid',$proj_type_id)
                                ->where('projects.admin_hierarchy_id',$adminHierarchies[0]->admin_hierarchy_id)
                                ->where('project_fund_sources.fund_source_id',$fund_source_id)
                                ->get();

                $projectTypes = DB::table('project_types')
                                ->select('project_types.uuid','project_types.proj_type_name')
                                ->whereNull('project_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 

                return view('management.project.indexReport')->with(['projects'=>$projects,'projectTypes'=> $projectTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Project'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            
            try
            {  
                $projects =  DB::table('projects')
                                ->join('users', 'users.id', '=', 'projects.created_by')
                                ->join('project_types', 'project_types.proj_type_id', '=', 'projects.proj_type_id')
                                ->leftJoin('project_stages', 'project_stages.project_id', '=', 'projects.project_id')
                                ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'project_fund_sources.fund_source_id')
                                ->distinct()
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'projects.admin_hierarchy_id')
                                ->select('projects.*','users.first_name','users.last_name','admin_hierarchies.admin_hierarchy_name','project_types.proj_type_name','fund_sources.source_name','project_stages.project_stage_id','project_fund_sources.fund_source_budget','project_fund_sources.unit')
                                ->where('projects.organization_id',$organization_id)
                                ->where('project_types.uuid',$proj_type_id)
                                ->where('projects.admin_hierarchy_id',$adminHierarchies[0]->admin_hierarchy_id)
                                ->get();

                $projectTypes = DB::table('project_types')
                                ->select('project_types.uuid','project_types.proj_type_name')
                                ->whereNull('project_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 
                                    
                return view('management.project.indexReport')->with(['projects'=>$projects,'projectTypes'=> $projectTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized']);
        }
    }

    public function viewProjects()
    {
        $search = 0;
        if(auth()->user()->can('View Project'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $projectTypes = DB::table('project_types')
                            ->select('project_types.uuid','project_types.proj_type_name')
                            ->whereNull('project_types.deleted_at')
                            ->get();

            $adminHierarchies = DB::table('admin_hierarchies')
                            ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                            ->where("admin_hierarchies.is_working_area",true)
                            ->where("admin_hierarchies.organization_id",$organization_id)
                            ->whereNull("admin_hierarchies.deleted_at")
                            ->get();  

            $projects =  DB::table('projects')
                            ->join('users', 'users.id', '=', 'projects.created_by')
                            ->join('project_types', 'project_types.proj_type_id', '=', 'projects.proj_type_id')
                            ->leftJoin('project_stages', 'project_stages.project_id', '=', 'projects.project_id')
                            ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                            ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'project_fund_sources.fund_source_id')
                            ->distinct()
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'projects.admin_hierarchy_id')
                            ->select('projects.*','users.first_name','users.last_name','admin_hierarchies.admin_hierarchy_name','project_types.proj_type_name','fund_sources.source_name','project_stages.project_stage_id','project_fund_sources.fund_source_budget','project_fund_sources.unit')
                            ->where('projects.organization_id',$organization_id)
                            ->limit(10)
                            ->get();
        }
        else{
            return Redirect::back()->with(['message'=>'You are not authorized']);
        }

        return view('management.project.index')->with(['projects'=>$projects,'projectTypes'=> $projectTypes,'adminHierarchies'=>$adminHierarchies,'search'=>$search]);
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showProject(Request $request)
    {
        $proj_type_id = $request->input('proj_type_id');
        $admin_hierarchy_id = $request->input('admin_hierarchy_id');

        if(empty($proj_type_id) && empty($admin_hierarchy_id)){
            $proj_type_id = '00000';
            $admin_hierarchy_id = '00000';
            return redirect()->action(
                [ProjectController::class, 'viewFilterProject'],[$proj_type_id,$admin_hierarchy_id]
            );
        }else{
            return redirect()->action(
                [ProjectController::class, 'viewFilterProject'], [$proj_type_id,$admin_hierarchy_id]
            );
        } 
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewFilterProject($proj_type_id,$admin_hierarchy_id)
    {
        $user_id = auth()->user()->id;

        $adminHierarchies = DB::table('admin_hierarchies')
                                ->select('admin_hierarchies.admin_hierarchy_id')
                                ->where('admin_hierarchies.uuid',$admin_hierarchy_id)
                                ->whereNull('admin_hierarchies.deleted_at')
                                ->get();
                                
        if(auth()->user()->hasRole('Project Service -Admin') || auth()->user()->hasRole('Project And Human Resource Service -Admin') || auth()->user()->hasRole('Asset And Project Service -Admin'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            
            try
            {  
                $projects =  DB::table('projects')
                                ->join('users', 'users.id', '=', 'projects.created_by')
                                ->join('project_types', 'project_types.proj_type_id', '=', 'projects.proj_type_id')
                                ->leftJoin('project_stages', 'project_stages.project_id', '=', 'projects.project_id')
                                ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'project_fund_sources.fund_source_id')
                                ->distinct()
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'projects.admin_hierarchy_id')
                                ->select('projects.*','users.first_name','users.last_name','admin_hierarchies.admin_hierarchy_name','project_types.proj_type_name','fund_sources.source_name','project_stages.project_stage_id','project_fund_sources.fund_source_budget','project_fund_sources.unit')
                                ->where('projects.organization_id',$organization_id)
                                ->where('project_types.uuid',$proj_type_id)
                                ->where('projects.admin_hierarchy_id',$adminHierarchies[0]->admin_hierarchy_id)
                                ->get();

                $projectTypes = DB::table('project_types')
                                ->select('project_types.uuid','project_types.proj_type_name')
                                ->whereNull('project_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 
                                    
                return view('management.project.index')->with(['projects'=>$projects,'projectTypes'=> $projectTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('Fund Source'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            {  
                $projects =  DB::table('projects')
                                ->join('users', 'users.id', '=', 'projects.created_by')
                                ->join('project_types', 'project_types.proj_type_id', '=', 'projects.proj_type_id')
                                ->leftJoin('project_stages', 'project_stages.project_id', '=', 'projects.project_id')
                                ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'project_fund_sources.fund_source_id')
                                ->distinct()
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'projects.admin_hierarchy_id')
                                ->select('projects.*','users.first_name','users.last_name','admin_hierarchies.admin_hierarchy_name','project_types.proj_type_name','fund_sources.source_name','project_stages.project_stage_id','project_fund_sources.fund_source_budget','project_fund_sources.unit')
                                ->where('projects.organization_id',$organization_id)
                                ->where('project_types.uuid',$proj_type_id)
                                ->where('projects.admin_hierarchy_id',$adminHierarchies[0]->admin_hierarchy_id)
                                ->where('project_fund_sources.fund_source_id',$fund_source_id)
                                ->get();

                $projectTypes = DB::table('project_types')
                                ->select('project_types.uuid','project_types.proj_type_name')
                                ->whereNull('project_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 

                return view('management.project.index')->with(['projects'=>$projects,'projectTypes'=> $projectTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Project'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            
            try
            {  
                $projects =  DB::table('projects')
                                ->join('users', 'users.id', '=', 'projects.created_by')
                                ->join('project_types', 'project_types.proj_type_id', '=', 'projects.proj_type_id')
                                ->leftJoin('project_stages', 'project_stages.project_id', '=', 'projects.project_id')
                                ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'project_fund_sources.fund_source_id')
                                ->distinct()
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'projects.admin_hierarchy_id')
                                ->select('projects.*','users.first_name','users.last_name','admin_hierarchies.admin_hierarchy_name','project_types.proj_type_name','fund_sources.source_name','project_stages.project_stage_id','project_fund_sources.fund_source_budget','project_fund_sources.unit')
                                ->where('projects.organization_id',$organization_id)
                                ->where('project_types.uuid',$proj_type_id)
                                ->where('projects.admin_hierarchy_id',$adminHierarchies[0]->admin_hierarchy_id)
                                ->get();

                $projectTypes = DB::table('project_types')
                                ->select('project_types.uuid','project_types.proj_type_name')
                                ->whereNull('project_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 
                                    
                return view('management.project.index')->with(['projects'=>$projects,'projectTypes'=> $projectTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized']);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getMainActivityReport(Request $request)
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->hasRole('Project Service -Admin') || auth()->user()->hasRole('Project And Human Resource Service -Admin') || auth()->user()->hasRole('Asset And Project Service -Admin'))
        {
            $proj_stage_activity_id = $request->proj_stage_activity_id;

            $project_attachments =  DB::table('project_attachments')
                                    ->join('project_stage_activities', 'project_stage_activities.proj_stage_activity_id', '=', 'project_attachments.proj_stage_activity_id')
                                    ->join('upload_types', 'upload_types.upload_type_id', '=', 'project_attachments.upload_type_id')
                                    ->select('project_attachments.file_name','project_attachments.proj_stage_activity_id','project_attachments.project_id','upload_types.upload_name','project_stage_activities.activity_name')
                                    ->where('project_attachments.proj_stage_activity_id',$proj_stage_activity_id)
                                    ->where('project_attachments.upload_type_id','!=',18)
                                    ->whereNull('project_attachments.deleted_at')
                                    ->get();

            if(sizeof($project_attachments) == 0){
                $activity_name = null;

                $errorResponse = [
                    'statusCode'=> 404
                ];
                return response()->json([$errorResponse,$activity_name,$project_attachments]);
            }
            else{
                $activity_name = $project_attachments[0]->activity_name;

                $response = [
                    'statusCode'=> 200
                ];
        
                return response()->json([$response,$activity_name,$project_attachments]);
            }
        }
        else if(auth()->user()->can('View Project') && auth()->user()->can('Staff Officer'))
        {
            $proj_stage_activity_id = $request->proj_stage_activity_id;

            $project_attachments =  DB::table('project_attachments')
                                    ->join('project_stage_activities', 'project_stage_activities.proj_stage_activity_id', '=', 'project_attachments.proj_stage_activity_id')
                                    ->join('upload_types', 'upload_types.upload_type_id', '=', 'project_attachments.upload_type_id')
                                    ->select('project_attachments.file_name','project_attachments.proj_stage_activity_id','project_attachments.project_id','upload_types.upload_name','project_stage_activities.activity_name')
                                    ->where('project_stage_activities.parent_id',$proj_stage_activity_id)
                                    ->where('project_stage_activities.created_by',$user_id)
                                    ->where('project_attachments.upload_type_id','!=',18)
                                    ->whereNull('project_attachments.deleted_at')
                                    ->get();

                                    // dd( $project_attachments);
            if(sizeof($project_attachments) == 0){
                $activity_name = null;

                $errorResponse = [
                    'statusCode'=> 404
                ];
                return response()->json([$errorResponse,$activity_name,$project_attachments]);
            }
            else{
                $activity_name = $project_attachments[0]->activity_name;

                $response = [
                    'statusCode'=> 200
                ];
        
                return response()->json([$response,$activity_name,$project_attachments]);
            }
        }
        else if(auth()->user()->can('View Project'))
        {
            $proj_stage_activity_id = $request->proj_stage_activity_id;

            $project_attachments =  DB::table('project_attachments')
                                    ->join('project_stage_activities', 'project_stage_activities.proj_stage_activity_id', '=', 'project_attachments.proj_stage_activity_id')
                                    ->join('upload_types', 'upload_types.upload_type_id', '=', 'project_attachments.upload_type_id')
                                    ->select('project_attachments.file_name','project_attachments.proj_stage_activity_id','project_attachments.project_id','upload_types.upload_name','project_stage_activities.activity_name')
                                    ->where('project_attachments.proj_stage_activity_id',$proj_stage_activity_id)
                                    ->where('project_attachments.upload_type_id','!=',18)
                                    ->whereNull('project_attachments.deleted_at')
                                    ->get();

            if(sizeof($project_attachments) == 0){
                $activity_name = null;

                $errorResponse = [
                    'statusCode'=> 404
                ];
                return response()->json([$errorResponse,$activity_name,$project_attachments]);
            }
            else{
                $activity_name = $project_attachments[0]->activity_name;

                $response = [
                    'statusCode'=> 200
                ];
        
                return response()->json([$response,$activity_name,$project_attachments]);
            }
        }

        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function allProjectDetails($project_id)
    {
        $user_id = auth()->user()->id;
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
       
        if(auth()->user()->can('View Project'))
        {
            try
            {
                $projects = DB::table('projects')
                            ->join('users', 'users.id', '=', 'projects.created_by')
                            ->join('project_types', 'project_types.proj_type_id', '=', 'projects.proj_type_id')
                            ->leftJoin('project_stages', 'project_stages.project_id', '=', 'projects.project_id')
                            ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                            ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'project_fund_sources.fund_source_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'projects.admin_hierarchy_id')
                            ->join('upload_types as fu', 'fu.upload_type_id', '=', 'project_fund_sources.upload_type_id')
                            ->leftJoin('project_vendors', 'project_vendors.project_id', '=', 'projects.project_id')
                            ->leftJoin('vendors', 'vendors.vendor_id', '=', 'project_vendors.vendor_id')
                            ->leftJoin('upload_types as vu', 'vu.upload_type_id', '=', 'project_vendors.upload_type_id')
                            ->select('projects.*','users.first_name','users.last_name','admin_hierarchies.admin_hierarchy_name','admin_hierarchies.admin_hierarchy_id','project_types.proj_type_name','project_types.proj_type_id','fund_sources.fund_source_id','fund_sources.source_name','project_stages.project_stage_id','project_fund_sources.fund_contract','project_fund_sources.fund_start_date','project_fund_sources.fund_end_date','project_fund_sources.fund_source_budget','project_fund_sources.proj_fund_source_id','project_fund_sources.unit','project_vendors.vendor_contract','project_vendors.vendor_start_date','project_vendors.vendor_end_date','vendors.vendor_name','fu.upload_name as fund_upload_type','vu.upload_name as vendor_upload_type')
                            ->where('projects.uuid',$project_id)
                            ->get();

                if(sizeof($projects) != 0){

                    $project_fund_sources =  DB::table('project_fund_sources')
                                            ->join('projects', 'projects.project_id', '=', 'project_fund_sources.project_id')
                                            ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'project_fund_sources.fund_source_id')
                                            ->select('project_fund_sources.fund_start_date','project_fund_sources.fund_end_date','project_fund_sources.fund_source_budget','fund_sources.source_name')
                                            ->where('project_fund_sources.project_id',$projects[0]->project_id)
                                            ->get();

                    $project_stage_activities =  DB::table('project_stage_activities')
                                                ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                                                // ->join('project_stages', 'project_stages.project_stage_id', '=', 'project_stage_activities.project_stage_id')
                                                ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                                ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                                ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')
                                                ->select('project_stage_activities.*','stages.stage_name','statuses.status_name','users.first_name','users.last_name','projects.project_id','project_stage_activities.status')
                                                ->where('project_stage_activities.project_id',$projects[0]->project_id)
                                                ->where('project_stage_activities.is_activity',true)
                                                ->whereNull('project_stage_activities.deleted_at')
                                                ->get();
                
                    return view('management.project.projectMoreDetails')->with(
                        [
                            'projects'=> $projects,
                            'projectFundSources'=> $project_fund_sources,
                            // 'projectStages'=>$project_stages,
                            'projectStageActivities'=>$project_stage_activities,
                            // 'projectAttachments'=>$project_attachments
                        ]);
                
                }else{
                    return abort(404);
                }
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else
        {
            return Redirect::back()->with(['error' => 'You are not authorized !']);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeProject(Request $request)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Create Project') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $project_name = $request->input('project_name');

            $permissions = $request->input('permition');

            $check_value = DB::select("SELECT project_name FROM projects WHERE LOWER(project_name) = LOWER('$project_name') AND organization_id = '$organization_id'");

            if(sizeof($check_value) == 0)
            {
                if($request->file('contract_file_name'))
                {
                    $pasport_size = $request->file('contract_file_name');
    
                    $file_name = ($pasport_size)->getClientOriginalName();
                    $temp = explode(".", $file_name);
                    $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $pasport_size->move(public_path("uploads/projectDocument/"), $newfilename);

                    try
                    {
                        $project = Project::create([
                            'uuid' => Str::uuid(),
                            'project_name' => $request->input('project_name'),
                            'project_code' => $request->input('project_code'),
                            'start_date' => $request->input('start_date'),
                            'end_date' => $request->input('end_date'),
                            'admin_hierarchy_id' => $request->input('admin_hierarchy_id'),
                            'proj_type_id' => $request->input('proj_type_id'),
                            'organization_id' => $organization_id,
                            'status' => Status::submitted->value,
                            'created_by' => $user_id
                        ]);

                        $project_id = $project->project_id;

                        $projectFundSource = ProjectFundSource::create([
                            'uuid' => Str::uuid(),
                            'fund_source_id' => $request->input('fund_source_id'),
                            'fund_start_date' => $request->input('fund_start_date'),
                            'fund_end_date' => $request->input('fund_end_date'),
                            'project_id' => $project_id,
                            'fund_source_budget' => $request->input('fund_source_budget'),
                            'unit' => $request->input('si_unit'),
                            'upload_type_id' => 9,
                            'fund_contract' => $newfilename,
                            'status' => Status::submitted->value,
                            'created_by' => $user_id
                        ]);

                        $projectStage = ProjectStage::create([
                            'uuid' => Str::uuid(),
                            'project_id' => $project_id,
                            'stage_id' => 1,
                            'status_id' =>1,
                            'created_by' => $user_id
                        ]);

                        foreach ($permissions as $index => $value) 
                        {
                            $projectRequestPaths = ProjectRequestPaths::create([
                                'uuid' => Str::uuid(),
                                'project_id' => $project_id,
                                'permision_name' => $value,
                                'sequence' =>$index,
                                'created_by' => $user_id
                            ]);
                        }

                        $respose =[
                            'statusCode'=> 201
                        ];
                
                        return response()->json($respose);
                    }
                    catch (Exception $e){
                        $errorResponse = [
                            'statusCode'=> 500,
                            'error'=>$e->getMessage()
                        ];

                        return response()->json($errorResponse);
                    }
                }
                else{
                    return response()
                            ->json(['message' => 'contract file not Present','statusCode'=> 404]);
                }
            }
            else
            {
                $errorResponse = [
                    'statusCode'=> 400,
                ];
    
                return response()->json($errorResponse);
            }
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
            // return response()
            //     ->json(['message' => 'You are not authorized','statusCode'=> 401]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function editProject($project_id)
    {
        $user_id = auth()->user()->id;
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
       
        if(auth()->user()->can('Update Project'))
        {
            try
            {
                $fundSources =  DB::table('fund_sources')
                                ->select('fund_sources.source_name','fund_sources.fund_source_id')
                                ->where('fund_sources.organization_id',$organization_id)
                                ->get();

                $projectType = DB::table('project_types')
                                ->select('project_types.proj_type_id','project_types.proj_type_name')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                ->select('admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                ->where("admin_hierarchies.is_working_area",true)
                                ->where("admin_hierarchies.organization_id",$organization_id)
                                ->whereNull("admin_hierarchies.deleted_at")
                                ->get(); 

                $projects = DB::table('projects')
                            ->join('users', 'users.id', '=', 'projects.created_by')
                            ->join('project_types', 'project_types.proj_type_id', '=', 'projects.proj_type_id')
                            ->leftJoin('project_stages', 'project_stages.project_id', '=', 'projects.project_id')
                            ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                            ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'project_fund_sources.fund_source_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'projects.admin_hierarchy_id')
                            ->select('projects.*','users.first_name','users.last_name','admin_hierarchies.admin_hierarchy_name','admin_hierarchies.admin_hierarchy_id','project_types.proj_type_name','project_types.proj_type_id','fund_sources.fund_source_id','fund_sources.source_name','project_stages.project_stage_id','project_fund_sources.fund_start_date','project_fund_sources.fund_end_date','project_fund_sources.fund_source_budget','project_fund_sources.proj_fund_source_id')
                            ->where('projects.project_id',$project_id)
                            ->get();

                $successResponse = [
                    // 'message'=>'Employment Type Get Successfuly',
                    'statusCode'=> 200
                ];

                return response()->json([$projects,$projectType,$adminHierarchies,$fundSources,$successResponse]);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else
        {
            return Redirect::back()->with(['error' => 'You are not authorized !']);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateProject(Request $request)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Update Project') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $proj_fund_source_id = $request->input('proj_fund_source_id');
            $project_id = $request->input('project_id');
            
            if($request->file('contract_file_name'))
            {
                $pasport_size = $request->file('contract_file_name');

                $file_name = ($pasport_size)->getClientOriginalName();
                $temp = explode(".", $file_name);
                $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                $pasport_size->move(public_path("uploads/projectDocument/"), $newfilename);

                try{
                    $project = Project::find($project_id);
                    $project->project_name  = $request->input('project_name');
                    $project->project_code  = $request->input('project_code');
                    $project->start_date  = $request->input('start_date');
                    $project->end_date  = $request->input('end_date');
                    $project->admin_hierarchy_id  = $request->input('admin_hierarchy_id');
                    $project->proj_type_id  = $request->input('proj_type_id');
                    $project->organization_id  = $organization_id;
                    $project->created_by  = $user_id;
                    $project->update();

                    $projectFundSource = ProjectFundSource::find($proj_fund_source_id);
                    $projectFundSource->project_id  = $project_id;
                    $projectFundSource->fund_source_id  = $request->input('fund_source_id');
                    $projectFundSource->fund_start_date  = $request->input('fund_start_date');
                    $projectFundSource->fund_end_date  = $request->input('fund_end_date');
                    $projectFundSource->fund_source_budget  = $request->input('fund_source_budget');
                    $projectFundSource->created_by  = $user_id;
                    $projectFundSource->update();
            
                    $successResponse = [
                        'statusCode'=> 201
                    ];

                    return response()->json($successResponse); 
                }
                catch (Exception $e){
                    $errorResponse = [
                        'statusCode'=> 500,
                        'error'=>$e->getMessage()
                    ];

                    return response()->json($errorResponse);
                } 
            }
            else{
                return response()
                        ->json(['message' => 'contract file name not Present','statusCode'=> 404]);
            }
        }else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroyProject($project_id)
    {
        if(auth()->user()->can('Delete Project'))
        { 
            $delete = Project::find($project_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Project Blocked Successfuly',
                'statusCode'=> 201
            ];

            return response()->json($successResponse);
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized !']);
        }
    }

     /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function unBlockProject($project_id)
    {
        if(auth()->user()->can('Delete Project'))
        {
            $user_id = auth()->user()->id;
            try{
                $project = Project::withTrashed()->find($project_id);
                $project->deleted_at  = null;
                $project->update();

                $successResponse = [
                    'message'=>'Project unBlock Successfuly',
                    'statusCode'=> 201
                ];

                return response()->json($successResponse); 
            }
            catch (Exception $e){

                $errorResponse = [
                    'statusCode'=> 500,
                    'error'=>$e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized !']);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function assignVendorToProject(Request $request)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Assign Vendor') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $proj_fund_source_id = $request->input('proj_fund_source_id');
            $project_id = $request->input('project_id');
            
            if($request->file('contract_file_name'))
            {
                $pasport_size = $request->file('contract_file_name');

                $file_name = ($pasport_size)->getClientOriginalName();
                $temp = explode(".", $file_name);
                $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                $pasport_size->move(public_path("uploads/projectDocument/"), $newfilename);

                try
                {
                    $projectVendor = ProjectVendor::create([
                        'uuid' => Str::uuid(),
                        'vendor_id' => $request->input('vendor_id'),
                        'vendor_start_date' => $request->input('vendor_start_date'),
                        'vendor_end_date' => $request->input('vendor_end_date'),
                        'project_id' => $project_id,
                        'proj_fund_source_id' => $proj_fund_source_id,
                        'unit' => $request->input('si_unit'),
                        'upload_type_id' => 10,
                        'vendor_contract' => $newfilename,
                        'status' => Status::assigned->value,
                        'created_by' => $user_id
                    ]);
            
                    $successResponse = [
                        'statusCode'=> 201
                    ];

                    return response()->json($successResponse); 
                }
                catch (Exception $e){
                    $errorResponse = [
                        'statusCode'=> 500,
                        'error'=>$e->getMessage()
                    ];

                    return response()->json($errorResponse);
                } 
            }
            else{
                return response()
                        ->json(['message' => 'contract file not Present','statusCode'=> 404]);
            }
        }else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function addProjectActivity(Request $request)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Create Project Activity') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $activity_name = $request->input('activity_name');

            $stage_id = $request->input('stage_id');
            $status_id = $request->input('status_id');
            $project_id = $request->input('project_id');
            $permissions = $request->input('permition');
            $items = $request->input('items');

            $total_budget = (float) $request->input('total_budget', 0);
            $refreshment_cost = (float) $request->input('refreshment_cost', 0);

            $per_day_cost = (float) $request->input('per_day_cost', 0);
            $unit_cost = $refreshment_cost + $per_day_cost;
            $participant = (integer) $request->input('participant');
            $number_day = (integer) $request->input('number_day');

            $checkValue = ProjectStageActivity::whereRaw('LOWER(activity_name) = LOWER(?)', [$activity_name])
                            ->where('project_id', $project_id)
                            ->where('stage_id', $stage_id)
                            ->whereNull('deleted_at')
                            ->pluck('activity_name');

            $checkProjectVendors =  DB::table('project_vendors')
                                    ->select('project_vendors.vendor_id')
                                    ->where('project_vendors.project_id',$project_id)
                                    ->where('project_vendors.status',Status::assigned->value)
                                    ->get();

            if(sizeof($checkValue) == 0 && sizeof($checkProjectVendors) != 0)
            {
                if($request->file('budjet_file_name'))
                {
                    $pasport_size = $request->file('budjet_file_name');
                    $file_name = ($pasport_size)->getClientOriginalName();
                    $temp = explode(".", $file_name);
                    $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $pasport_size->move(public_path("uploads/projectDocument/"), $newfilename);

                    try
                    {
                        $projectStageActivity = ProjectStageActivity::create([
                            'uuid' => Str::uuid(),
                            'stage_id' => $stage_id,
                            'activity_name' => $request->input('activity_name'),
                            'unit_cost' => $unit_cost,
                            'participant' => $request->input('participant'),
                            'number_day' => $request->input('number_day'),
                            'total_budget' => $total_budget,
                            'status' => Status::submitted->value,
                            'project_id'=> $project_id,
                            'is_activity'=> true,
                            'activty_report'=> $newfilename,
                            'upload_type_id' => 12,
                            'activity_comment' =>Status::submitted->value,
                            'created_by' => $user_id
                        ]);

                        $proj_stage_activity_id =  $projectStageActivity->proj_stage_activity_id;

                        foreach ($permissions as $index => $value) 
                        {
                            $ProjectActivityStaffs = ProjectActivityStaffs::create([
                                'uuid' => Str::uuid(),
                                'user_id' => $value,
                                'proj_stage_activity_id' =>$proj_stage_activity_id,
                                'project_id' =>$project_id,
                                'created_by' => $user_id
                            ]);
                        }

                        foreach ($items as $index => $value) 
                        {
                            $MainActivityItems = MainActivityItems::create([
                                'uuid' => Str::uuid(),
                                'item_id' => $value,
                                'proj_stage_activity_id' =>$proj_stage_activity_id,
                                'project_id' =>$project_id,
                                'created_by' => $user_id
                            ]);
                        }

                        DB::table('projects')
                            ->where('project_id', $project_id)
                            ->whereNull('deleted_at')
                            ->update([
                                'status' => Status::in_progress->value,
                        ]);

                        $respose =[
                            'statusCode'=> 201
                        ];
                
                        return response()->json($respose);
                    }
                    catch (Exception $e){
                        $errorResponse = [
                            'statusCode'=> 500,
                            'error'=>$e->getMessage()
                        ];

                        return response()->json($errorResponse);
                    }
                }
                else
                {
                    $newfilename = "no_activity_budject.pdf";
                    try
                    {
                        $projectStageActivity = ProjectStageActivity::create([
                            'uuid' => Str::uuid(),
                            'stage_id' => $stage_id,
                            'activity_name' => $request->input('activity_name'),
                            'unit_cost' => $unit_cost,
                            'participant' => $request->input('participant'),
                            'number_day' => $request->input('number_day'),
                            'total_budget' => $total_budget,
                            'status' => Status::submitted->value,
                            'project_id'=> $project_id,
                            'is_activity'=> true,
                            'activty_report'=> $newfilename,
                            'upload_type_id' => 12,
                            'activity_comment' =>Status::submitted->value,
                            'created_by' => $user_id
                        ]);

                        $proj_stage_activity_id =  $projectStageActivity->proj_stage_activity_id;

                        foreach ($permissions as $index => $value) 
                        {
                            $ProjectActivityStaffs = ProjectActivityStaffs::create([
                                'uuid' => Str::uuid(),
                                'user_id' => $value,
                                'proj_stage_activity_id' =>$proj_stage_activity_id,
                                'project_id' =>$project_id,
                                'created_by' => $user_id
                            ]);
                        }

                        foreach ($items as $index => $value) 
                        {
                            $MainActivityItems = MainActivityItems::create([
                                'uuid' => Str::uuid(),
                                'item_id' => $value,
                                'proj_stage_activity_id' =>$proj_stage_activity_id,
                                'project_id' =>$project_id,
                                'created_by' => $user_id
                            ]);
                        }

                        DB::table('projects')
                            ->where('project_id', $project_id)
                            ->whereNull('deleted_at')
                            ->update([
                                'status' => Status::in_progress->value,
                        ]);

                        $respose =[
                            'statusCode'=> 201
                        ];
                
                        return response()->json($respose);
                    }
                    catch (Exception $e){
                        $errorResponse = [
                            'statusCode'=> 500,
                            'error'=>$e->getMessage()
                        ];

                        return response()->json($errorResponse);
                    }
                }
            }
            else
            {
                $errorResponse = [
                    'statusCode'=> 400,
                ];
    
                return response()->json($errorResponse);
            }
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function addProjectSubActivity(Request $request)
    {
        try 
        {
            $user = auth()->user();
            $user_id = $user->id;
            $auto_id = random_int(10000, 99999) . time();
    
            if ((auth()->user()->can('Create Project Activity') || auth()->user()->can('Create Project Sub Activity')) && !auth()->user()->hasRole('ROLE ADMIN')) 
            {
                $organizationDetails = new GeneralController();
                $organizationData = $organizationDetails->getUserOrganizationDetails();
                $organization_id = $organizationData[0]->organization_id ?? null;
        
                $activity_name = $request->input('activity_name');
                $stage_id = $request->input('stage_id');
                $status_id = $request->input('status_id');
                $proj_stage_activity_id = $request->input('proj_stage_activity_id');
                $selected_items = $request->input('selected_items', []);
                $participant = (int) $request->input('participant', 0);
                $number_day = (int) $request->input('number_day', 0);
        
                $projectStageActivity = ProjectStageActivity::find($proj_stage_activity_id);
                if (!$projectStageActivity) {
                    $errorResponse = [
                        'statusCode'=> 404
                    ];
        
                    return response()->json($errorResponse);
                }

                $hasSignature = DB::table('users')
                                ->where('id', $user_id)
                                ->where('signature','!=',null)
                                ->get();

                if (sizeof($hasSignature) == 0) {
                    $errorResponse = [
                        'statusCode'=> 408
                    ];
        
                    return response()->json($errorResponse);
                }

                $project_id = $projectStageActivity->project_id;
        
                $hasAccess = DB::table('project_activity_staffs')
                    ->where('project_id', $project_id)
                    ->where('user_id', $user_id)
                    ->exists();
        
                if (!$hasAccess) {
                    $errorResponse = [
                        'statusCode'=> 401
                    ];
        
                    return response()->json($errorResponse);
                }
        
                $exists = ProjectStageActivity::whereRaw('LOWER(activity_name) = LOWER(?)', [$activity_name])
                    ->where('proj_stage_activity_id', $proj_stage_activity_id)
                    ->where('stage_id', $stage_id)
                    ->where('status_id', $status_id)
                    ->whereNull('deleted_at')
                    ->exists();
        
                if ($exists) {
                    $errorResponse = [
                        'statusCode'=> 400
                    ];
        
                    return response()->json($errorResponse);
                }

                $checkReportSubmition = ProjectStageActivity::whereNotIn('status', ['ACTIVITY_REPORT_UPLOADED', 'PROJECT_REPORT_UPLOADED'])
                                        ->where('created_by', $user_id)
                                        ->whereNull('deleted_at')
                                        ->count();

                if ($checkReportSubmition >= 2) {
                    $errorResponse = [
                        'statusCode'=> 410
                    ];
        
                    return response()->json($errorResponse);
                }
        
                $hasVendors = DB::table('project_vendors')
                    ->where('project_id', $project_id)
                    ->where('status', Status::assigned->value)
                    ->exists();
        
                if (!$hasVendors) {
                    $errorResponse = [
                        'statusCode'=> 405
                    ];
        
                    return response()->json($errorResponse);
                }
        
                $projectRequestPath = DB::table('project_request_paths')
                    ->where('sequence', 0)
                    ->first();
        
                if (!$projectRequestPath) {
                    $errorResponse = [
                        'statusCode'=> 406
                    ];
        
                    return response()->json($errorResponse);
                }
        
                $usedAmount = DB::table('project_stage_activities')
                    ->where('parent_id', $proj_stage_activity_id)
                    ->whereNull('deleted_at')
                    ->sum('total_budget');
        

                $remainAmount = $projectStageActivity->total_budget - $usedAmount;
        
                $itemCosts = [];
                foreach ($selected_items as $item_id) {
                    $itemCosts[$item_id] = (float) $request->input('final_' . $item_id, 0); 
                }
        
                $total_budget = 0;
                foreach ($itemCosts as $item_id => $item_cost) {
                    $total_budget += $item_cost * $participant * $number_day;
                }
        
                if ($total_budget > $remainAmount) {
                    $errorResponse = [
                        'statusCode'=> 400,
                        'total_budget' =>$total_budget,
                        'remainAmount' =>$remainAmount,
                        'usedAmount' =>$usedAmount,
                    ];
        
                    return response()->json($errorResponse);
                }

                if($request->file('file'))
                {
                    $pasport_size = $request->file('file');
                    $file_name = ($pasport_size)->getClientOriginalName();
                    $temp = explode(".", $file_name);
                    $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $pasport_size->move(public_path("uploads/projectDocument/"), $newfilename);

                    $ProjectStageActivity = ProjectStageActivity::create([
                        'uuid' => Str::uuid(),
                        'stage_id' => $stage_id,
                        'status_id' => $status_id,
                        'project_id' => $project_id,
                        'parent_id' => $proj_stage_activity_id,
                        'activity_name' => $activity_name,
                        'unit_cost' => $total_budget / ($participant * $number_day),
                        'participant' => $participant,
                        'number_day' => $number_day,
                        'total_budget' => $total_budget,
                        'project_request_path_id' => $projectRequestPath->project_request_path_id,
                        'sequence' => $projectRequestPath->sequence,
                        'permision_name' => $projectRequestPath->permision_name,
                        'is_activity' => false,
                        'is_published' => false,
                        'status' => Status::submitted->value,
                        'created_by' => $user_id
                    ]);
            
                    if (!empty($selected_items)) {
                        foreach ($selected_items as $item_id) {
                        UsedActivityItems::create([
                                'uuid' => Str::uuid(),
                                'item_id' => $item_id,
                                'proj_stage_activity_id' => $ProjectStageActivity->proj_stage_activity_id,
                                'item_cost' => $itemCosts[$item_id], // Assign correct item cost from dynamic input
                                'created_by' => $user_id
                            ]);
                        }
                    }

                    SubActivityComments::create([
                        'uuid' => Str::uuid(),
                        'project_id' => $project_id,
                        'activity_comment' => Status::submitted->value,
                        'proj_stage_activity_id' => $ProjectStageActivity->proj_stage_activity_id,
                        'project_request_path_id' => $projectRequestPath->project_request_path_id,
                        'sequence' => $projectRequestPath->sequence,
                        'permision_name' => $projectRequestPath->permision_name,
                        'approved_by' => null,
                        'status' => Status::submitted->value,
                        'request_file' => $newfilename,
                        'upload_type_id' => 16,
                    ]);

                    DB::table('project_stage_activities')
                        ->where('proj_stage_activity_id', $ProjectStageActivity->proj_stage_activity_id)
                        ->whereNull('deleted_at')
                        ->update([
                            'unit_cost' => $total_budget / ($participant * $number_day),
                            'total_budget' => $total_budget
                        ]);

                    DB::table('project_stage_activities')
                    ->where('proj_stage_activity_id', $proj_stage_activity_id)
                    ->whereNull('deleted_at')
                    ->update([
                        'status' => Status::in_progress->value,
                    ]);

                    $respose =[
                        'statusCode'=> 201
                    ];
                                    
                    return response()->json($respose);
                }
                else
                {
                    $respose =[
                        'statusCode'=> 407
                    ];
                                    
                    return response()->json($respose);
                }
            }
            else {
                $errorResponse = [
                    'statusCode'=> 401
                ];
    
                return response()->json($errorResponse);
            }
        } catch (\Exception $e) {
            return response()->json(['statusCode' => 500, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateProjectSubActivity(Request $request)
    {
        try 
        {
            $user = auth()->user();
            $user_id = $user->id;
            $auto_id = random_int(10000, 99999) . time();
    
            if ((auth()->user()->can('Create Project Activity') || auth()->user()->can('Create Project Sub Activity')) && !auth()->user()->hasRole('ROLE ADMIN')) 
            {
                $organizationDetails = new GeneralController();
                $organizationData = $organizationDetails->getUserOrganizationDetails();
                $organization_id = $organizationData[0]->organization_id ?? null;
        
                $activity_name = $request->input('activity_name');
                $stage_id = $request->input('stage_id');
                $status_id = $request->input('status_id');
                $proj_stage_activity_id = $request->input('proj_stage_activity_id');
                $selected_items = $request->input('selected_items', []);
                $participant = (int) $request->input('participant', 0);
                $number_day = (int) $request->input('number_day', 0);
        
                
                $projectStageActivity = ProjectStageActivity::find($proj_stage_activity_id);
                if (!$projectStageActivity) {
                    $errorResponse = [
                        'statusCode'=> 404
                    ];
        
                    return response()->json($errorResponse);
                }
                
                $project_id = $projectStageActivity->project_id;
        
                $hasAccess = DB::table('project_activity_staffs')
                    ->where('project_id', $project_id)
                    ->where('user_id', $user_id)
                    ->exists();
        
                if (!$hasAccess) {
                    $errorResponse = [
                        'statusCode'=> 401
                    ];
        
                    return response()->json($errorResponse);
                }
        
                $hasVendors = DB::table('project_vendors')
                    ->where('project_id', $project_id)
                    ->where('status', Status::assigned->value)
                    ->exists();
        
                if (!$hasVendors) {
                    $errorResponse = [
                        'statusCode'=> 405
                    ];
        
                    return response()->json($errorResponse);
                }
        
                $projectRequestPath = DB::table('project_request_paths')
                    ->where('sequence', 0)
                    ->first();
        
                if (!$projectRequestPath) {
                    $errorResponse = [
                        'statusCode'=> 406
                    ];
        
                    return response()->json($errorResponse);
                }
        
                $usedAmount = DB::table('project_stage_activities')
                    ->where('parent_id', $projectStageActivity->parent_id)
                    ->whereNull('deleted_at')
                    ->sum('total_budget');

                $total_budgets = DB::table('project_stage_activities')
                    ->where('parent_id', $projectStageActivity->parent_id)
                    // ->where('status','APPROVED_BY_DIRECTOR')
                    ->sum('total_budget');
        
                $remainAmount = $total_budgets - $usedAmount;

                $itemCosts = [];
                foreach ($selected_items as $item_id) {
                    $itemCosts[$item_id] = (float) $request->input('final_' . $item_id, 0);
                }
        
                $total_budget = 0;
                foreach ($itemCosts as $item_id => $item_cost) {
                    $total_budget += $item_cost * $participant * $number_day;
                }
        
                if ($total_budget > $remainAmount) {
                    $errorResponse = [
                        'statusCode'=> 400,
                        'total_budget' =>$total_budget,
                        'remainAmount' =>$remainAmount,
                        'usedAmount'=>$usedAmount,
                    ];
        
                    return response()->json($errorResponse);
                }

                if($request->file('file'))
                {
                    $pasport_size = $request->file('file');
                    $file_name = ($pasport_size)->getClientOriginalName();
                    $temp = explode(".", $file_name);
                    $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $pasport_size->move(public_path("uploads/projectDocument/"), $newfilename);

                    DB::table('project_stage_activities')
                        ->where('proj_stage_activity_id', $projectStageActivity->proj_stage_activity_id)
                        ->whereNull('deleted_at')
                        ->update([
                            'stage_id' => $stage_id,
                            'status_id' => $status_id,
                            'activity_name' => $activity_name,
                            'unit_cost' => $total_budget / ($participant * $number_day), 
                            'participant' => $participant,
                            'number_day' => $number_day,
                            'total_budget' => $total_budget,
                            'project_request_path_id' => $projectRequestPath->project_request_path_id,
                            'sequence' => $projectRequestPath->sequence,
                            'permision_name' => $projectRequestPath->permision_name,
                            'is_activity' => false,
                            'is_published' => false,
                            'status' => Status::submitted->value,
                            'created_by' => $user_id
                        ]);

                        $used_activity_items =  DB::table('used_activity_items')
                                                    ->select('used_activity_items.used_activity_item_id')
                                                    ->where('used_activity_items.proj_stage_activity_id',$proj_stage_activity_id)
                                                    ->get();
                    $i = 0;                       
                    if (!empty($selected_items)) {
                        foreach ($selected_items as $item_id) {

                            

                            DB::table('used_activity_items')
                            ->where('used_activity_item_id', $used_activity_items[$i]->used_activity_item_id)
                            ->whereNull('deleted_at')
                            ->update([
                                'uuid' => Str::uuid(),
                                'item_id' => $item_id,
                                'proj_stage_activity_id' => $projectStageActivity->proj_stage_activity_id,
                                'item_cost' => $itemCosts[$item_id], 
                                'created_by' => $user_id
                            ]);
                            $i++;
                        }
                    }

                    DB::table('sub_activity_comments')
                        ->where('proj_stage_activity_id', $projectStageActivity->proj_stage_activity_id)
                        ->whereNull('deleted_at')
                        ->update([
                            'project_id' => $project_id,
                            'activity_comment' => Status::submitted->value,
                            'proj_stage_activity_id' => $projectStageActivity->proj_stage_activity_id,
                            'project_request_path_id' => $projectRequestPath->project_request_path_id,
                            'sequence' => $projectRequestPath->sequence,
                            'permision_name' => $projectRequestPath->permision_name,
                            'approved_by' => null,
                            'status' => Status::submitted->value,
                            'request_file' => $newfilename,
                            'upload_type_id' => 16,
                        ]);

                    DB::table('project_stage_activities')
                        ->where('proj_stage_activity_id', $projectStageActivity->proj_stage_activity_id)
                        ->whereNull('deleted_at')
                        ->update([
                            'unit_cost' => $total_budget / ($participant * $number_day),
                            'total_budget' => $total_budget
                        ]);

                    $respose =[
                        'statusCode'=> 201
                    ];
                                    
                    return response()->json($respose);
                }
                else
                {
                    $respose =[
                        'statusCode'=> 407
                    ];
                                    
                    return response()->json($respose);
                }
            }
            else {
                $errorResponse = [
                    'statusCode'=> 401
                ];
    
                return response()->json($errorResponse);
            }
        } catch (\Exception $e) {
            return response()->json(['statusCode' => 500, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getAllSubActivity($proj_stage_activity_id)
    {
        $user_id = auth()->user()->id;
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
        $activityComment = [];
        $itemNameCost = [];
        if(auth()->user()->hasRole('Project Service -Admin') || auth()->user()->hasRole('Project And Human Resource Service -Admin') || auth()->user()->hasRole('Asset And Project Service -Admin'))
        {
            try
            {
                $projectStageActivities =  DB::table('project_stage_activities')
                                            ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                                            ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                            ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                            ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                            ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')
                                            ->join('sub_activity_comments', 'sub_activity_comments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                            ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                            ->leftJoin('project_attachments', 'project_attachments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                            ->select('project_stage_activities.*','stages.stage_name','statuses.status_name','users.first_name','users.last_name','projects.project_id','project_stage_activities.status','project_fund_sources.unit','sub_activity_comments.request_file','used_activity_items.payment_receipt','sub_activity_comments.upload_type_id as sub_activity_comment_upload_type_id','used_activity_items.upload_type_id as used_activity_item_upload_type_id',   'project_attachments.file_name',
                                            'project_attachments.upload_type_id as project_attachment_upload_type_id')
                                            ->where('project_stage_activities.parent_id',$proj_stage_activity_id)
                                            ->whereNull('project_stage_activities.deleted_at')
                                            ->whereNull('project_stage_activities.deleted_at')
                                            ->orderBy('project_stage_activities.proj_stage_activity_id','ASC')
                                            ->get();

                if(sizeof($projectStageActivities) == 0){
                    $successResponse = [
                        'statusCode'=> 400
                    ];

                    return response()->json([$projectStageActivities,$successResponse]);
                }
                
                foreach($projectStageActivities as $key=> $item)
                {
                    $item_name_cost =  DB::table('project_stage_activities')
                                    ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                    ->join('items', 'items.item_id', '=', 'used_activity_items.item_id')
                                    ->select('items.item_name','used_activity_items.item_cost','used_activity_items.proj_stage_activity_id')
                                    ->where('used_activity_items.proj_stage_activity_id',$item->proj_stage_activity_id)
                                    ->orderBy('used_activity_items.item_id','ASC')
                                    ->get();

                    if(sizeof($item_name_cost) == 0){
                        
                    }
                    else{
                        $itemNameCost[$key] = ['itemNameCost'=>$item_name_cost];
                    }

                    $activity_comment =  DB::table('sub_activity_comments')
                                        // ->join('users', 'users.id', '=', 'sub_activity_comments.approved_by')
                                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'sub_activity_comments.approved_by')
                                        ->select('sub_activity_comments.proj_stage_activity_id','sub_activity_comments.activity_comment','user_hierarchies.title')
                                        ->whereNotIn('sub_activity_comments.status',['SUBMITTED','PUBLISHED'])
                                        ->where('sub_activity_comments.proj_stage_activity_id',$item->proj_stage_activity_id)
                                        // ->whereNull('sub_activity_comments.deleted_at')
                                        ->get();

                    if(sizeof($activity_comment) == 0){
                        
                        
                    }
                    else{
                        
                        $activityComment[$key] = ['activityComment' =>$activity_comment];
                        
                    }
                }  

                $usedAmount = DB::table('project_stage_activities')
                                ->where('parent_id', $proj_stage_activity_id)
                                ->whereIn('status',['APPROVED_BY_DIRECTOR', 'ACTIVITY_REPORT_UPLOADED', 'PAID_COMPLETED'])
                                ->sum('total_budget');

                $projectMainActivityDetails =  DB::table('project_stage_activities')
                                    ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                    ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                    ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                    ->select('project_stage_activities.total_budget','project_stage_activities.activity_name','stages.stage_name','projects.project_name','project_fund_sources.unit')
                                    ->where('project_stage_activities.proj_stage_activity_id',$proj_stage_activity_id)
                                    ->where('project_stage_activities.is_activity',true)
                                    ->whereNull('project_stage_activities.deleted_at')
                                    ->get();

                $successResponse = [
                    'statusCode'=> 200
                ];

                return response()->json([$projectStageActivities,$successResponse,$itemNameCost,$projectMainActivityDetails,$activityComment,$usedAmount]);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else if(auth()->user()->can('View Project') && auth()->user()->can('Staff Officer'))
        {
            try
            {
                $projectStageActivities = DB::table('project_stage_activities')
                                        ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                                        ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                        ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                        ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                        ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')
                                        ->join('sub_activity_comments', 'sub_activity_comments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                        ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                        ->leftJoin('project_attachments', 'project_attachments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                        ->join('upload_types', 'upload_types.upload_type_id', '=', 'sub_activity_comments.upload_type_id')
                                        ->select(
                                            'project_stage_activities.*',
                                            'stages.stage_name',
                                            'statuses.status_name',
                                            'users.first_name',
                                            'users.last_name',
                                            'projects.project_id',
                                            'project_stage_activities.status',
                                            'project_fund_sources.unit',
                                            'sub_activity_comments.request_file',
                                            'sub_activity_comments.upload_type_id as sub_activity_comment_upload_type_id',
                                            'upload_types.upload_name',
                                            'used_activity_items.payment_receipt',
                                            'used_activity_items.upload_type_id as used_activity_item_upload_type_id',
                                            'project_attachments.file_name',
                                            'project_attachments.upload_type_id as project_attachment_upload_type_id'
                                            
                                        )
                                        ->where('project_stage_activities.parent_id', $proj_stage_activity_id)
                                        ->where('project_stage_activities.created_by', '=', $user_id) 
                                        ->whereNull('project_stage_activities.deleted_at')
                                        ->get();

                if(sizeof($projectStageActivities) == 0){
                    $successResponse = [
                        'statusCode'=> 400
                    ];

                    return response()->json([$projectStageActivities,$successResponse]);
        
                }
                
                foreach($projectStageActivities as $key=> $item)
                {
                    $item_name_cost =  DB::table('project_stage_activities')
                                    ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                    ->join('items', 'items.item_id', '=', 'used_activity_items.item_id')
                                    ->select('items.item_name','used_activity_items.item_cost','used_activity_items.proj_stage_activity_id')
                                    ->where('used_activity_items.proj_stage_activity_id',$item->proj_stage_activity_id)
                                    ->orderBy('used_activity_items.item_id','ASC')
                                    ->get();

                    if(sizeof($item_name_cost) == 0){
                        
                    }
                    else{
                        $itemNameCost[$key] = ['itemNameCost'=>$item_name_cost];
                    }

                    $activity_comment =  DB::table('sub_activity_comments')
                                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'sub_activity_comments.approved_by')
                                        ->select('sub_activity_comments.proj_stage_activity_id','sub_activity_comments.activity_comment','user_hierarchies.title')
                                        ->whereNotIn('sub_activity_comments.status',['SUBMITTED','PUBLISHED'])
                                        ->where('sub_activity_comments.proj_stage_activity_id',$item->proj_stage_activity_id)
                                        ->get();

                    if(sizeof($activity_comment) == 0){
                        
                        
                    }
                    else{
                        
                        $activityComment[$key] = ['activityComment' =>$activity_comment];
                        
                    }
                }  
                $usedAmount = DB::table('project_stage_activities')
                                ->where('parent_id', $proj_stage_activity_id)
                                ->whereIn('status',['APPROVED_BY_DIRECTOR', 'ACTIVITY_REPORT_UPLOADED', 'PAID_COMPLETED'])
                                ->sum('total_budget');

                $projectMainActivityDetails =  DB::table('project_stage_activities')
                                    ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                    ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                    ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                    ->select('project_stage_activities.total_budget','project_stage_activities.activity_name','stages.stage_name','projects.project_name','project_fund_sources.unit')
                                    ->where('project_stage_activities.proj_stage_activity_id',$proj_stage_activity_id)
                                    ->where('project_stage_activities.is_activity',true)
                                    ->whereNull('project_stage_activities.deleted_at')
                                    ->get();

                $successResponse = [
                    'statusCode'=> 200
                ];

                return response()->json([$projectStageActivities,$successResponse,$itemNameCost,$projectMainActivityDetails,$activityComment,$usedAmount]);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else if(auth()->user()->can('View Project'))
        {
            try
            {
                $projectStageActivities =  DB::table('project_stage_activities')
                                            ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                                            ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                            ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                            ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                            ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')
                                            ->join('sub_activity_comments', 'sub_activity_comments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                            ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                            ->leftJoin('project_attachments', 'project_attachments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                            ->select('project_stage_activities.*','stages.stage_name','statuses.status_name','users.first_name','users.last_name','projects.project_id','project_stage_activities.status','project_fund_sources.unit','sub_activity_comments.request_file','used_activity_items.payment_receipt','sub_activity_comments.upload_type_id as sub_activity_comment_upload_type_id','used_activity_items.upload_type_id as used_activity_item_upload_type_id',   'project_attachments.file_name',
                                            'project_attachments.upload_type_id as project_attachment_upload_type_id')
                                            ->where('project_stage_activities.parent_id',$proj_stage_activity_id)
                                            ->whereNull('project_stage_activities.deleted_at')
                                            ->whereNull('project_stage_activities.deleted_at')
                                            ->orderBy('project_stage_activities.proj_stage_activity_id','ASC')
                                            ->get();

                if(sizeof($projectStageActivities) == 0){
                    $successResponse = [
                        'statusCode'=> 400
                    ];

                    return response()->json([$projectStageActivities,$successResponse]);
                }
                
                foreach($projectStageActivities as $key=> $item)
                {
                    $item_name_cost =  DB::table('project_stage_activities')
                                    ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                    ->join('items', 'items.item_id', '=', 'used_activity_items.item_id')
                                    ->select('items.item_name','used_activity_items.item_cost','used_activity_items.proj_stage_activity_id')
                                    ->where('used_activity_items.proj_stage_activity_id',$item->proj_stage_activity_id)
                                    ->orderBy('used_activity_items.item_id','ASC')
                                    ->get();

                    if(sizeof($item_name_cost) == 0){
                        
                    }
                    else{
                        $itemNameCost[$key] = ['itemNameCost'=>$item_name_cost];
                    }

                    $activity_comment =  DB::table('sub_activity_comments')
                                        // ->join('users', 'users.id', '=', 'sub_activity_comments.approved_by')
                                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'sub_activity_comments.approved_by')
                                        ->select('sub_activity_comments.proj_stage_activity_id','sub_activity_comments.activity_comment','user_hierarchies.title')
                                        ->whereNotIn('sub_activity_comments.status',['SUBMITTED','PUBLISHED'])
                                        ->where('sub_activity_comments.proj_stage_activity_id',$item->proj_stage_activity_id)
                                        // ->whereNull('sub_activity_comments.deleted_at')
                                        ->get();

                    if(sizeof($activity_comment) == 0){
                        
                        
                    }
                    else{
                        
                        $activityComment[$key] = ['activityComment' =>$activity_comment];
                        
                    }
                }  

                $usedAmount = DB::table('project_stage_activities')
                                ->where('parent_id', $proj_stage_activity_id)
                                ->whereIn('status',['APPROVED_BY_DIRECTOR', 'ACTIVITY_REPORT_UPLOADED', 'PAID_COMPLETED'])
                                ->sum('total_budget');

                $projectMainActivityDetails =  DB::table('project_stage_activities')
                                    ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                    ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                    ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                    ->select('project_stage_activities.total_budget','project_stage_activities.activity_name','stages.stage_name','projects.project_name','project_fund_sources.unit')
                                    ->where('project_stage_activities.proj_stage_activity_id',$proj_stage_activity_id)
                                    ->where('project_stage_activities.is_activity',true)
                                    ->whereNull('project_stage_activities.deleted_at')
                                    ->get();

                $successResponse = [
                    'statusCode'=> 200
                ];

                return response()->json([$projectStageActivities,$successResponse,$itemNameCost,$projectMainActivityDetails,$activityComment,$usedAmount]);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getApprovedSubActivity($proj_stage_activity_id)
    {
        $user_id = auth()->user()->id;
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
        $activityComment = [];
        $itemNameCost = [];
        if(auth()->user()->hasRole('Project Service -Admin') || auth()->user()->hasRole('Project And Human Resource Service -Admin') || auth()->user()->hasRole('Asset And Project Service -Admin'))
        {
            try
            {
                $projectStageActivities = DB::table('project_stage_activities')
                                        ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                                        ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                        ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                        ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                        ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')
                                        ->join('sub_activity_comments', 'sub_activity_comments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                        ->leftJoin('project_attachments', 'project_attachments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                        ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                        ->join('upload_types', 'upload_types.upload_type_id', '=', 'sub_activity_comments.upload_type_id')
                                        ->select(
                                            'project_stage_activities.*',
                                            'stages.stage_name',
                                            'statuses.status_name',
                                            'users.first_name',
                                            'users.last_name',
                                            'projects.project_id',
                                            'project_stage_activities.status',
                                            'project_fund_sources.unit',
                                            'sub_activity_comments.request_file',
                                            'sub_activity_comments.upload_type_id as sub_activity_comment_upload_type_id',
                                            'upload_types.upload_name',
                                            'used_activity_items.payment_receipt',
                                            'used_activity_items.upload_type_id as used_activity_item_upload_type_id',
                                            'project_attachments.file_name',
                                            'project_attachments.upload_type_id as project_attachment_upload_type_id'
                                        )
                                        ->where('project_stage_activities.parent_id', $proj_stage_activity_id)
                                        ->whereIn('sub_activity_comments.status', ['APPROVED_BY_DIRECTOR', 'PAID_COMPLETED','ACTIVITY_REPORT_UPLOADED','PROJECT_REPORT_UPLOADED'])
                                        ->whereNull('project_stage_activities.deleted_at')
                                        // ->whereNull('sub_activity_comments.deleted_at')
                                        ->orderBy('project_stage_activities.proj_stage_activity_id','ASC')
                                        ->whereNull('project_stage_activities.deleted_at')
                                        ->get();

                if(sizeof($projectStageActivities) == 0){
                    $successResponse = [
                        'statusCode'=> 400
                    ];

                    return response()->json([$projectStageActivities,$successResponse]);
        
                }
                
                foreach($projectStageActivities as $key=> $item)
                {
                    $item_name_cost =  DB::table('project_stage_activities')
                                    ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                    ->join('items', 'items.item_id', '=', 'used_activity_items.item_id')
                                    ->select('items.item_name','used_activity_items.item_cost','used_activity_items.proj_stage_activity_id')
                                    ->where('used_activity_items.proj_stage_activity_id',$item->proj_stage_activity_id)
                                    ->orderBy('used_activity_items.item_id','ASC')
                                    ->get();

                    if(sizeof($item_name_cost) == 0){
                        
                    }
                    else{
                        $itemNameCost[$key] = ['itemNameCost'=>$item_name_cost];
                    }

                    $activity_comment =  DB::table('sub_activity_comments')
                                        // ->join('users', 'users.id', '=', 'sub_activity_comments.approved_by')
                                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'sub_activity_comments.approved_by')
                                        ->select('sub_activity_comments.proj_stage_activity_id','sub_activity_comments.activity_comment','user_hierarchies.title')
                                        ->whereNotIn('sub_activity_comments.status',['SUBMITTED','PUBLISHED'])
                                        ->where('sub_activity_comments.proj_stage_activity_id',$item->proj_stage_activity_id)
                                        // ->whereNull('sub_activity_comments.deleted_at')
                                        ->get();

                    if(sizeof($activity_comment) == 0){
                        
                        
                    }
                    else{
                        
                        $activityComment[$key] = ['activityComment' =>$activity_comment];
                        
                    }
                }  
                $usedAmount = DB::table('project_stage_activities')
                                ->where('parent_id', $proj_stage_activity_id)
                                ->whereIn('status',['APPROVED_BY_DIRECTOR', 'ACTIVITY_REPORT_UPLOADED', 'PAID_COMPLETED'])
                                ->sum('total_budget');

                $projectMainActivityDetails =  DB::table('project_stage_activities')
                                    ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                    ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                    ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                    ->select('project_stage_activities.total_budget','project_stage_activities.activity_name','stages.stage_name','projects.project_name','project_fund_sources.unit')
                                    ->where('project_stage_activities.proj_stage_activity_id',$proj_stage_activity_id)
                                    ->where('project_stage_activities.is_activity',true)
                                    ->whereNull('project_stage_activities.deleted_at')
                                    ->get();

                $successResponse = [
                    'statusCode'=> 200
                ];

                return response()->json([$projectStageActivities,$successResponse,$itemNameCost,$projectMainActivityDetails,$activityComment,$usedAmount]);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else if(auth()->user()->can('View Project') && auth()->user()->can('Staff Officer'))
        {
            try
            {
                $projectStageActivities = DB::table('project_stage_activities')
                                        ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                                        ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                        ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                        ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                        ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')
                                        ->join('sub_activity_comments', 'sub_activity_comments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                        ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                        ->leftJoin('project_attachments', 'project_attachments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                        ->join('upload_types', 'upload_types.upload_type_id', '=', 'sub_activity_comments.upload_type_id')
                                        ->select(
                                            'project_stage_activities.*',
                                            'stages.stage_name',
                                            'statuses.status_name',
                                            'users.first_name',
                                            'users.last_name',
                                            'projects.project_id',
                                            'project_stage_activities.status',
                                            'project_fund_sources.unit',
                                            'sub_activity_comments.request_file',
                                            'sub_activity_comments.upload_type_id as sub_activity_comment_upload_type_id',
                                            'upload_types.upload_name',
                                            'used_activity_items.payment_receipt',
                                            'used_activity_items.upload_type_id as used_activity_item_upload_type_id',
                                            'project_attachments.file_name',
                                            'project_attachments.upload_type_id as project_attachment_upload_type_id'
                                        )
                                        ->where('project_stage_activities.parent_id', $proj_stage_activity_id)
                                        ->whereIn('sub_activity_comments.status', ['APPROVED_BY_DIRECTOR', 'PAID_COMPLETED','ACTIVITY_REPORT_UPLOADED','PROJECT_REPORT_UPLOADED']) // Ensure these are strings
                                        ->where('project_stage_activities.created_by', '=', $user_id)
                                        ->whereNull('project_stage_activities.deleted_at')
                                        ->get();

                if(sizeof($projectStageActivities) == 0){
                    $successResponse = [
                        'statusCode'=> 400
                    ];

                    return response()->json([$projectStageActivities,$successResponse]);
        
                }
                
                foreach($projectStageActivities as $key=> $item)
                {
                    $item_name_cost =  DB::table('project_stage_activities')
                                    ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                    ->join('items', 'items.item_id', '=', 'used_activity_items.item_id')
                                    ->select('items.item_name','used_activity_items.item_cost','used_activity_items.proj_stage_activity_id')
                                    ->where('used_activity_items.proj_stage_activity_id',$item->proj_stage_activity_id)
                                    ->orderBy('used_activity_items.item_id','ASC')
                                    ->get();

                    if(sizeof($item_name_cost) == 0){
                        
                    }
                    else{
                        $itemNameCost[$key] = ['itemNameCost'=>$item_name_cost];
                    }

                    $activity_comment =  DB::table('sub_activity_comments')
                                        // ->join('users', 'users.id', '=', 'sub_activity_comments.approved_by')
                                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'sub_activity_comments.approved_by')
                                        ->select('sub_activity_comments.proj_stage_activity_id','sub_activity_comments.activity_comment','user_hierarchies.title')
                                        ->whereNotIn('sub_activity_comments.status',['SUBMITTED','PUBLISHED'])
                                        ->where('sub_activity_comments.proj_stage_activity_id',$item->proj_stage_activity_id)
                                        // ->whereNull('sub_activity_comments.deleted_at')
                                        ->get();

                    if(sizeof($activity_comment) == 0){
                        
                        
                    }
                    else{
                        
                        $activityComment[$key] = ['activityComment' =>$activity_comment];
                        
                    }
                }  
                $usedAmount = DB::table('project_stage_activities')
                                ->where('parent_id', $proj_stage_activity_id)
                                ->whereIn('status',['APPROVED_BY_DIRECTOR', 'ACTIVITY_REPORT_UPLOADED', 'PAID_COMPLETED'])
                                ->sum('total_budget');

                $projectMainActivityDetails =  DB::table('project_stage_activities')
                                    ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                    ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                    ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                    ->select('project_stage_activities.total_budget','project_stage_activities.activity_name','stages.stage_name','projects.project_name','project_fund_sources.unit')
                                    ->where('project_stage_activities.proj_stage_activity_id',$proj_stage_activity_id)
                                    ->where('project_stage_activities.is_activity',true)
                                    ->whereNull('project_stage_activities.deleted_at')
                                    ->get();

                $successResponse = [
                    'statusCode'=> 200
                ];

                return response()->json([$projectStageActivities,$successResponse,$itemNameCost,$projectMainActivityDetails,$activityComment,$usedAmount]);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else if(auth()->user()->can('View Project'))
        {
            try
            {
                $projectStageActivities = DB::table('project_stage_activities')
                                        ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                                        ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                        ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                        ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                        ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')
                                        ->join('sub_activity_comments', 'sub_activity_comments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                        ->leftJoin('project_attachments', 'project_attachments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                        ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                        ->join('upload_types', 'upload_types.upload_type_id', '=', 'sub_activity_comments.upload_type_id')
                                        ->select(
                                            'project_stage_activities.*',
                                            'stages.stage_name',
                                            'statuses.status_name',
                                            'users.first_name',
                                            'users.last_name',
                                            'projects.project_id',
                                            'project_stage_activities.status',
                                            'project_fund_sources.unit',
                                            'sub_activity_comments.request_file',
                                            'sub_activity_comments.upload_type_id as sub_activity_comment_upload_type_id',
                                            'upload_types.upload_name',
                                            'used_activity_items.payment_receipt',
                                            'used_activity_items.upload_type_id as used_activity_item_upload_type_id',
                                            'project_attachments.file_name',
                                            'project_attachments.upload_type_id as project_attachment_upload_type_id'
                                        )
                                        ->where('project_stage_activities.parent_id', $proj_stage_activity_id)
                                        ->whereIn('sub_activity_comments.status', ['APPROVED_BY_DIRECTOR', 'PAID_COMPLETED','ACTIVITY_REPORT_UPLOADED','PROJECT_REPORT_UPLOADED'])
                                        ->whereNull('project_stage_activities.deleted_at')
                                        // ->whereNull('sub_activity_comments.deleted_at')
                                        ->orderBy('project_stage_activities.proj_stage_activity_id','ASC')
                                        ->whereNull('project_stage_activities.deleted_at')
                                        ->get();

                if(sizeof($projectStageActivities) == 0){
                    $successResponse = [
                        'statusCode'=> 400
                    ];

                    return response()->json([$projectStageActivities,$successResponse]);
        
                }
                
                foreach($projectStageActivities as $key=> $item)
                {
                    $item_name_cost =  DB::table('project_stage_activities')
                                    ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                    ->join('items', 'items.item_id', '=', 'used_activity_items.item_id')
                                    ->select('items.item_name','used_activity_items.item_cost','used_activity_items.proj_stage_activity_id')
                                    ->where('used_activity_items.proj_stage_activity_id',$item->proj_stage_activity_id)
                                    ->orderBy('used_activity_items.item_id','ASC')
                                    ->get();

                    if(sizeof($item_name_cost) == 0){
                        
                    }
                    else{
                        $itemNameCost[$key] = ['itemNameCost'=>$item_name_cost];
                    }

                    $activity_comment =  DB::table('sub_activity_comments')
                                        // ->join('users', 'users.id', '=', 'sub_activity_comments.approved_by')
                                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'sub_activity_comments.approved_by')
                                        ->select('sub_activity_comments.proj_stage_activity_id','sub_activity_comments.activity_comment','user_hierarchies.title')
                                        ->whereNotIn('sub_activity_comments.status',['SUBMITTED','PUBLISHED'])
                                        ->where('sub_activity_comments.proj_stage_activity_id',$item->proj_stage_activity_id)
                                        // ->whereNull('sub_activity_comments.deleted_at')
                                        ->get();

                    if(sizeof($activity_comment) == 0){
                        
                        
                    }
                    else{
                        
                        $activityComment[$key] = ['activityComment' =>$activity_comment];
                        
                    }
                }  
                // dd($projectStageActivities);
                $usedAmount = DB::table('project_stage_activities')
                                ->where('parent_id', $proj_stage_activity_id)
                                ->whereIn('status',['APPROVED_BY_DIRECTOR', 'ACTIVITY_REPORT_UPLOADED', 'PAID_COMPLETED'])
                                ->sum('total_budget');

                $projectMainActivityDetails =  DB::table('project_stage_activities')
                                    ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                    ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                    ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                    ->select('project_stage_activities.total_budget','project_stage_activities.activity_name','stages.stage_name','projects.project_name','project_fund_sources.unit')
                                    ->where('project_stage_activities.proj_stage_activity_id',$proj_stage_activity_id)
                                    ->where('project_stage_activities.is_activity',true)
                                    ->whereNull('project_stage_activities.deleted_at')
                                    ->get();

                $successResponse = [
                    'statusCode'=> 200
                ];

                return response()->json([$projectStageActivities,$successResponse,$itemNameCost,$projectMainActivityDetails,$activityComment,$usedAmount]);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getDeniedSubActivity($proj_stage_activity_id)
    {
        $user_id = auth()->user()->id;
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
        $activityComment = [];
        $itemNameCost = [];
        if(auth()->user()->hasRole('Project Service -Admin') || auth()->user()->hasRole('Project And Human Resource Service -Admin') || auth()->user()->hasRole('Asset And Project Service -Admin'))
        {
            try
            {
                $projectStageActivities = DB::table('project_stage_activities')
                                            ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                                            ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                            ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                            ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                            ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')
                                            ->join('sub_activity_comments', 'sub_activity_comments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                            ->join('upload_types', 'upload_types.upload_type_id', '=', 'sub_activity_comments.upload_type_id')
                                            ->select(
                                                'project_stage_activities.*',
                                                'stages.stage_name',
                                                'statuses.status_name',
                                                'users.first_name',
                                                'users.last_name',
                                                'projects.project_id',
                                                'project_stage_activities.status',
                                                'project_fund_sources.unit',
                                                'sub_activity_comments.request_file',
                                                'upload_types.upload_name'
                                            )
                                            ->where('project_stage_activities.parent_id', $proj_stage_activity_id)
                                            ->where('sub_activity_comments.status', 'DENIED_BY_DIRECTOR') 
                                            ->whereNull('project_stage_activities.deleted_at')
                                            ->whereNull('sub_activity_comments.deleted_at')
                                            ->whereNull('project_stage_activities.deleted_at')
                                            ->get();

                if(sizeof($projectStageActivities) == 0){
                    $successResponse = [
                        'statusCode'=> 400
                    ];

                    return response()->json([$projectStageActivities,$successResponse]);
        
                }
                
                foreach($projectStageActivities as $key=> $item)
                {
                    $item_name_cost =  DB::table('project_stage_activities')
                                    ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                    ->join('items', 'items.item_id', '=', 'used_activity_items.item_id')
                                    ->select('items.item_name','used_activity_items.item_cost','used_activity_items.proj_stage_activity_id')
                                    ->where('used_activity_items.proj_stage_activity_id',$item->proj_stage_activity_id)
                                    ->orderBy('used_activity_items.item_id','ASC')
                                    ->get();

                    if(sizeof($item_name_cost) == 0){
                        
                    }
                    else{
                        $itemNameCost[$key] = ['itemNameCost'=>$item_name_cost];
                    }

                    $activity_comment =  DB::table('sub_activity_comments')
                                        // ->join('users', 'users.id', '=', 'sub_activity_comments.approved_by')
                                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'sub_activity_comments.approved_by')
                                        ->select('sub_activity_comments.proj_stage_activity_id','sub_activity_comments.activity_comment','user_hierarchies.title')
                                        ->whereNotIn('sub_activity_comments.status',['SUBMITTED','PUBLISHED'])
                                        ->where('sub_activity_comments.proj_stage_activity_id',$item->proj_stage_activity_id)
                                        // ->whereNull('sub_activity_comments.deleted_at')
                                        ->get();

                    if(sizeof($activity_comment) == 0){
                        
                        
                    }
                    else{
                        
                        $activityComment[$key] = ['activityComment' =>$activity_comment];
                        
                    }
                }  
                // dd($projectStageActivities);
                $usedAmount = DB::table('project_stage_activities')
                                ->where('parent_id', $proj_stage_activity_id)
                                ->whereIn('status',['APPROVED_BY_DIRECTOR', 'ACTIVITY_REPORT_UPLOADED', 'PAID_COMPLETED'])
                                ->sum('total_budget');

                $projectMainActivityDetails =  DB::table('project_stage_activities')
                                    ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                    ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                    ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                    ->select('project_stage_activities.total_budget','project_stage_activities.activity_name','stages.stage_name','projects.project_name','project_fund_sources.unit')
                                    ->where('project_stage_activities.proj_stage_activity_id',$proj_stage_activity_id)
                                    ->where('project_stage_activities.is_activity',true)
                                    ->whereNull('project_stage_activities.deleted_at')
                                    ->get();

                $successResponse = [
                    'statusCode'=> 200
                ];

                return response()->json([$projectStageActivities,$successResponse,$itemNameCost,$projectMainActivityDetails,$activityComment,$usedAmount]);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else if(auth()->user()->can('View Project') && auth()->user()->can('Staff Officer'))
        {
            try
            {
                $projectStageActivities = DB::table('project_stage_activities')
                                            ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                                            ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                            ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                            ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                            ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')
                                            ->join('sub_activity_comments', 'sub_activity_comments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                            ->join('upload_types', 'upload_types.upload_type_id', '=', 'sub_activity_comments.upload_type_id')
                                            ->select(
                                                'project_stage_activities.*',
                                                'stages.stage_name',
                                                'statuses.status_name',
                                                'users.first_name',
                                                'users.last_name',
                                                'projects.project_id',
                                                'project_stage_activities.status',
                                                'project_fund_sources.unit',
                                                'sub_activity_comments.request_file',
                                                'upload_types.upload_name',
                                            )
                                            ->where('project_stage_activities.parent_id', $proj_stage_activity_id)
                                            ->where('sub_activity_comments.status', 'DENIED_BY_DIRECTOR') 
                                            ->where('project_stage_activities.created_by', '=', $user_id) 
                                            ->whereNull('project_stage_activities.deleted_at')
                                            ->whereNull('sub_activity_comments.deleted_at')
                                            ->whereNull('project_stage_activities.deleted_at')
                                            ->get();

                if(sizeof($projectStageActivities) == 0){
                    $successResponse = [
                        'statusCode'=> 400
                    ];

                    return response()->json([$projectStageActivities,$successResponse]);
        
                }
                
                foreach($projectStageActivities as $key=> $item)
                {
                    $item_name_cost =  DB::table('project_stage_activities')
                                    ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                    ->join('items', 'items.item_id', '=', 'used_activity_items.item_id')
                                    ->select('items.item_name','used_activity_items.item_cost','used_activity_items.proj_stage_activity_id')
                                    ->where('used_activity_items.proj_stage_activity_id',$item->proj_stage_activity_id)
                                    ->orderBy('used_activity_items.item_id','ASC')
                                    ->get();

                    if(sizeof($item_name_cost) == 0){
                        
                    }
                    else{
                        $itemNameCost[$key] = ['itemNameCost'=>$item_name_cost];
                    }

                    $activity_comment =  DB::table('sub_activity_comments')
                                        // ->join('users', 'users.id', '=', 'sub_activity_comments.approved_by')
                                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'sub_activity_comments.approved_by')
                                        ->select('sub_activity_comments.proj_stage_activity_id','sub_activity_comments.activity_comment','user_hierarchies.title')
                                        ->whereNotIn('sub_activity_comments.status',['SUBMITTED','PUBLISHED'])
                                        ->where('sub_activity_comments.proj_stage_activity_id',$item->proj_stage_activity_id)
                                        // ->whereNull('sub_activity_comments.deleted_at')
                                        ->get();

                    if(sizeof($activity_comment) == 0){
                        
                        
                    }
                    else{
                        
                        $activityComment[$key] = ['activityComment' =>$activity_comment];
                        
                    }
                }  ;
                $usedAmount = DB::table('project_stage_activities')
                                ->where('parent_id', $proj_stage_activity_id)
                                ->whereIn('status',['APPROVED_BY_DIRECTOR', 'ACTIVITY_REPORT_UPLOADED', 'PAID_COMPLETED'])
                                ->sum('total_budget');

                $projectMainActivityDetails =  DB::table('project_stage_activities')
                                    ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                    ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                    ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                    ->select('project_stage_activities.total_budget','project_stage_activities.activity_name','stages.stage_name','projects.project_name','project_fund_sources.unit')
                                    ->where('project_stage_activities.proj_stage_activity_id',$proj_stage_activity_id)
                                    ->where('project_stage_activities.is_activity',true)
                                    ->whereNull('project_stage_activities.deleted_at')
                                    ->get();

                $successResponse = [
                    'statusCode'=> 200
                ];

                return response()->json([$projectStageActivities,$successResponse,$itemNameCost,$projectMainActivityDetails,$activityComment,$usedAmount]);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else if(auth()->user()->can('View Project'))
        {
            try
            {
                $projectStageActivities = DB::table('project_stage_activities')
                                            ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                                            ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                            ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                            ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                            ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')
                                            ->join('sub_activity_comments', 'sub_activity_comments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                            ->join('upload_types', 'upload_types.upload_type_id', '=', 'sub_activity_comments.upload_type_id')
                                            ->select(
                                                'project_stage_activities.*',
                                                'stages.stage_name',
                                                'statuses.status_name',
                                                'users.first_name',
                                                'users.last_name',
                                                'projects.project_id',
                                                'project_stage_activities.status',
                                                'project_fund_sources.unit',
                                                'sub_activity_comments.request_file',
                                                'upload_types.upload_name'
                                            )
                                            ->where('project_stage_activities.parent_id', $proj_stage_activity_id)
                                            ->where('sub_activity_comments.status', 'DENIED_BY_DIRECTOR') 
                                            ->whereNull('project_stage_activities.deleted_at')
                                            ->whereNull('sub_activity_comments.deleted_at')
                                            ->whereNull('project_stage_activities.deleted_at')
                                            ->get();

                if(sizeof($projectStageActivities) == 0){
                    $successResponse = [
                        'statusCode'=> 400
                    ];

                    return response()->json([$projectStageActivities,$successResponse]);
        
                }
                
                foreach($projectStageActivities as $key=> $item)
                {
                    $item_name_cost =  DB::table('project_stage_activities')
                                    ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                    ->join('items', 'items.item_id', '=', 'used_activity_items.item_id')
                                    ->select('items.item_name','used_activity_items.item_cost','used_activity_items.proj_stage_activity_id')
                                    ->where('used_activity_items.proj_stage_activity_id',$item->proj_stage_activity_id)
                                    ->orderBy('used_activity_items.item_id','ASC')
                                    ->get();

                    if(sizeof($item_name_cost) == 0){
                        
                    }
                    else{
                        $itemNameCost[$key] = ['itemNameCost'=>$item_name_cost];
                    }

                    $activity_comment =  DB::table('sub_activity_comments')
                                        // ->join('users', 'users.id', '=', 'sub_activity_comments.approved_by')
                                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'sub_activity_comments.approved_by')
                                        ->select('sub_activity_comments.proj_stage_activity_id','sub_activity_comments.activity_comment','user_hierarchies.title')
                                        ->whereNotIn('sub_activity_comments.status',['SUBMITTED','PUBLISHED'])
                                        ->where('sub_activity_comments.proj_stage_activity_id',$item->proj_stage_activity_id)
                                        // ->whereNull('sub_activity_comments.deleted_at')
                                        ->get();

                    if(sizeof($activity_comment) == 0){
                        
                        
                    }
                    else{
                        
                        $activityComment[$key] = ['activityComment' =>$activity_comment];
                        
                    }
                }  
                // dd($projectStageActivities);
                $usedAmount = DB::table('project_stage_activities')
                                ->where('parent_id', $proj_stage_activity_id)
                                ->whereIn('status',['APPROVED_BY_DIRECTOR', 'ACTIVITY_REPORT_UPLOADED', 'PAID_COMPLETED'])
                                ->sum('total_budget');

                $projectMainActivityDetails =  DB::table('project_stage_activities')
                                    ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                    ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                    ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                    ->select('project_stage_activities.total_budget','project_stage_activities.activity_name','stages.stage_name','projects.project_name','project_fund_sources.unit')
                                    ->where('project_stage_activities.proj_stage_activity_id',$proj_stage_activity_id)
                                    ->where('project_stage_activities.is_activity',true)
                                    ->whereNull('project_stage_activities.deleted_at')
                                    ->get();

                $successResponse = [
                    'statusCode'=> 200
                ];

                return response()->json([$projectStageActivities,$successResponse,$itemNameCost,$projectMainActivityDetails,$activityComment,$usedAmount]);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getInProcessSubActivity($proj_stage_activity_id)
    {
        $user_id = auth()->user()->id;
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
        $activityComment = [];
        $itemNameCost = [];
        if(auth()->user()->hasRole('Project Service -Admin') || auth()->user()->hasRole('Project And Human Resource Service -Admin') || auth()->user()->hasRole('Asset And Project Service -Admin'))
        {
            try
            {
                $projectStageActivities = DB::table('project_stage_activities')
                                            ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                                            ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                            ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                            ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                            ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')
                                            ->join('sub_activity_comments', 'sub_activity_comments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                            ->join('upload_types', 'upload_types.upload_type_id', '=', 'sub_activity_comments.upload_type_id')
                                            ->select(
                                                'project_stage_activities.*',
                                                'stages.stage_name',
                                                'statuses.status_name',
                                                'users.first_name',
                                                'users.last_name',
                                                'projects.project_id',
                                                'project_stage_activities.status',
                                                'project_fund_sources.unit',
                                                'sub_activity_comments.request_file',
                                                'upload_types.upload_name'
                                            )
                                            ->where('project_stage_activities.parent_id', $proj_stage_activity_id)
                                            ->whereIn('sub_activity_comments.status', [
                                                'APPROVED_BY_PROJECT_MANAGER', 'DENIED_BY_PROJECT_MANAGER',
                                                'APPROVED_BY_HEAD_OF_DEPARTMENT', 'DENIED_BY_HEAD_OF_DEPARTMENT',
                                                'APPROVED_BY_ACCOUNTANT', 'DENIED_BY_ACCOUNTANT',
                                                'APPROVED_BY_CHIEF_ACCOUNTANT', 'DENIED_BY_CHIEF_ACCOUNTANT',
                                                'APPROVED_BY_M&E', 'DENIED_BY_M&E'
                                            ])
                                            ->whereNull('sub_activity_comments.deleted_at')
                                            ->whereNull('project_stage_activities.deleted_at')
                                            ->get();

                if(sizeof($projectStageActivities) == 0){
                    $successResponse = [
                        'statusCode'=> 400
                    ];

                    return response()->json([$projectStageActivities,$successResponse]);
        
                }
                
                foreach($projectStageActivities as $key=> $item)
                {
                    $item_name_cost =  DB::table('project_stage_activities')
                                    ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                    ->join('items', 'items.item_id', '=', 'used_activity_items.item_id')
                                    ->select('items.item_name','used_activity_items.item_cost','used_activity_items.proj_stage_activity_id')
                                    ->where('used_activity_items.proj_stage_activity_id',$item->proj_stage_activity_id)
                                    ->orderBy('used_activity_items.item_id','ASC')
                                    ->get();

                    if(sizeof($item_name_cost) == 0){
                        
                    }
                    else{
                        $itemNameCost[$key] = ['itemNameCost'=>$item_name_cost];
                    }

                    $activity_comment =  DB::table('sub_activity_comments')
                                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'sub_activity_comments.approved_by')
                                        ->select('sub_activity_comments.proj_stage_activity_id','sub_activity_comments.activity_comment','user_hierarchies.title')
                                        ->whereNotIn('sub_activity_comments.status',['SUBMITTED','PUBLISHED'])
                                        ->where('sub_activity_comments.proj_stage_activity_id',$item->proj_stage_activity_id)
                                        ->get();

                    if(sizeof($activity_comment) == 0){
                        
                        
                    }
                    else{
                        
                        $activityComment[$key] = ['activityComment' =>$activity_comment];
                        
                    }
                }  

                $usedAmount = DB::table('project_stage_activities')
                                ->where('parent_id', $proj_stage_activity_id)
                                ->whereIn('status',['APPROVED_BY_DIRECTOR', 'ACTIVITY_REPORT_UPLOADED', 'PAID_COMPLETED'])
                                ->sum('total_budget');

                $projectMainActivityDetails =  DB::table('project_stage_activities')
                                    ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                    ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                    ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                    ->select('project_stage_activities.total_budget','project_stage_activities.activity_name','stages.stage_name','projects.project_name','project_fund_sources.unit')
                                    ->where('project_stage_activities.proj_stage_activity_id',$proj_stage_activity_id)
                                    ->where('project_stage_activities.is_activity',true)
                                    ->whereNull('project_stage_activities.deleted_at')
                                    ->get();

                $successResponse = [
                    'statusCode'=> 200
                ];

                return response()->json([$projectStageActivities,$successResponse,$itemNameCost,$projectMainActivityDetails,$activityComment,$usedAmount]);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else if(auth()->user()->can('View Project') && auth()->user()->can('Staff Officer'))
        {
            try
            {
                $projectStageActivities = DB::table('project_stage_activities')
                                            ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                                            ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                            ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                            ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                            ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')
                                            ->join('sub_activity_comments', 'sub_activity_comments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                            ->join('upload_types', 'upload_types.upload_type_id', '=', 'sub_activity_comments.upload_type_id')
                                            ->select(
                                                'project_stage_activities.*',
                                                'stages.stage_name',
                                                'statuses.status_name',
                                                'users.first_name',
                                                'users.last_name',
                                                'projects.project_id',
                                                'project_stage_activities.status',
                                                'project_fund_sources.unit',
                                                'sub_activity_comments.request_file',
                                                 'upload_types.upload_name',
                                            )
                                            ->where('project_stage_activities.parent_id', $proj_stage_activity_id)
                                            ->whereIn('sub_activity_comments.status', [
                                                'APPROVED_BY_PROJECT_MANAGER', 'DENIED_BY_PROJECT_MANAGER',
                                                'APPROVED_BY_HEAD_OF_DEPARTMENT', 'DENIED_BY_HEAD_OF_DEPARTMENT',
                                                'APPROVED_BY_ACCOUNTANT', 'DENIED_BY_ACCOUNTANT',
                                                'APPROVED_BY_CHIEF_ACCOUNTANT', 'DENIED_BY_CHIEF_ACCOUNTANT',
                                                'APPROVED_BY_M&E', 'DENIED_BY_M&E'
                                            ])
                                            ->where('project_stage_activities.created_by', '=', $user_id)
                                            ->whereNull('sub_activity_comments.deleted_at')
                                            ->whereNull('project_stage_activities.deleted_at')
                                            ->get();

                if(sizeof($projectStageActivities) == 0){
                    $successResponse = [
                        'statusCode'=> 400
                    ];

                    return response()->json([$projectStageActivities,$successResponse]);
        
                }
                
                foreach($projectStageActivities as $key=> $item)
                {
                    $item_name_cost =  DB::table('project_stage_activities')
                                    ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                    ->join('items', 'items.item_id', '=', 'used_activity_items.item_id')
                                    ->select('items.item_name','used_activity_items.item_cost','used_activity_items.proj_stage_activity_id')
                                    ->where('used_activity_items.proj_stage_activity_id',$item->proj_stage_activity_id)
                                    ->orderBy('used_activity_items.item_id','ASC')
                                    ->get();

                    if(sizeof($item_name_cost) == 0){
                        
                    }
                    else{
                        $itemNameCost[$key] = ['itemNameCost'=>$item_name_cost];
                    }

                    $activity_comment =  DB::table('sub_activity_comments')
                                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'sub_activity_comments.approved_by')
                                        ->select('sub_activity_comments.proj_stage_activity_id','sub_activity_comments.activity_comment','user_hierarchies.title')
                                        ->whereNotIn('sub_activity_comments.status',['SUBMITTED','PUBLISHED'])
                                        ->where('sub_activity_comments.proj_stage_activity_id',$item->proj_stage_activity_id)
                                        ->get();

                    if(sizeof($activity_comment) == 0){
                        
                        
                    }
                    else{
                        
                        $activityComment[$key] = ['activityComment' =>$activity_comment];
                        
                    }
                }  
                // dd($projectStageActivities);
                $usedAmount = DB::table('project_stage_activities')
                                ->where('parent_id', $proj_stage_activity_id)
                                ->whereIn('status',['APPROVED_BY_DIRECTOR', 'ACTIVITY_REPORT_UPLOADED', 'PAID_COMPLETED'])
                                ->sum('total_budget');

                $projectMainActivityDetails =  DB::table('project_stage_activities')
                                    ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                    ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                    ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                    ->select('project_stage_activities.total_budget','project_stage_activities.activity_name','stages.stage_name','projects.project_name','project_fund_sources.unit')
                                    ->where('project_stage_activities.proj_stage_activity_id',$proj_stage_activity_id)
                                    ->where('project_stage_activities.is_activity',true)
                                    ->whereNull('project_stage_activities.deleted_at')
                                    ->get();

                $successResponse = [
                    'statusCode'=> 200
                ];

                return response()->json([$projectStageActivities,$successResponse,$itemNameCost,$projectMainActivityDetails,$activityComment,$usedAmount]);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            } 
        }
        if(auth()->user()->can('View Project'))
        {
            try
            {
                $projectStageActivities = DB::table('project_stage_activities')
                                            ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                                            ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                            ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                            ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                            ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')
                                            ->join('sub_activity_comments', 'sub_activity_comments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                            ->join('upload_types', 'upload_types.upload_type_id', '=', 'sub_activity_comments.upload_type_id')
                                            ->select(
                                                'project_stage_activities.*',
                                                'stages.stage_name',
                                                'statuses.status_name',
                                                'users.first_name',
                                                'users.last_name',
                                                'projects.project_id',
                                                'project_stage_activities.status',
                                                'project_fund_sources.unit',
                                                'sub_activity_comments.request_file',
                                                'upload_types.upload_name'
                                            )
                                            ->where('project_stage_activities.parent_id', $proj_stage_activity_id)
                                            ->whereIn('sub_activity_comments.status', [
                                                'APPROVED_BY_PROJECT_MANAGER', 'DENIED_BY_PROJECT_MANAGER',
                                                'APPROVED_BY_HEAD_OF_DEPARTMENT', 'DENIED_BY_HEAD_OF_DEPARTMENT',
                                                'APPROVED_BY_ACCOUNTANT', 'DENIED_BY_ACCOUNTANT',
                                                'APPROVED_BY_CHIEF_ACCOUNTANT', 'DENIED_BY_CHIEF_ACCOUNTANT',
                                                'APPROVED_BY_M&E', 'DENIED_BY_M&E'
                                            ])
                                            ->whereNull('sub_activity_comments.deleted_at')
                                            ->whereNull('project_stage_activities.deleted_at')
                                            ->get();

                if(sizeof($projectStageActivities) == 0){
                    $successResponse = [
                        'statusCode'=> 400
                    ];

                    return response()->json([$projectStageActivities,$successResponse]);
        
                }
                
                foreach($projectStageActivities as $key=> $item)
                {
                    $item_name_cost =  DB::table('project_stage_activities')
                                    ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                    ->join('items', 'items.item_id', '=', 'used_activity_items.item_id')
                                    ->select('items.item_name','used_activity_items.item_cost','used_activity_items.proj_stage_activity_id')
                                    ->where('used_activity_items.proj_stage_activity_id',$item->proj_stage_activity_id)
                                    ->orderBy('used_activity_items.item_id','ASC')
                                    ->get();

                    if(sizeof($item_name_cost) == 0){
                        
                    }
                    else{
                        $itemNameCost[$key] = ['itemNameCost'=>$item_name_cost];
                    }

                    $activity_comment =  DB::table('sub_activity_comments')
                                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'sub_activity_comments.approved_by')
                                        ->select('sub_activity_comments.proj_stage_activity_id','sub_activity_comments.activity_comment','user_hierarchies.title')
                                        ->whereNotIn('sub_activity_comments.status',['SUBMITTED','PUBLISHED'])
                                        ->where('sub_activity_comments.proj_stage_activity_id',$item->proj_stage_activity_id)
                                        ->get();

                    if(sizeof($activity_comment) == 0){
                        
                        
                    }
                    else{
                        
                        $activityComment[$key] = ['activityComment' =>$activity_comment];
                        
                    }
                }  
                // dd($projectStageActivities);
                $usedAmount = DB::table('project_stage_activities')
                                ->where('parent_id', $proj_stage_activity_id)
                                ->whereIn('status',['APPROVED_BY_DIRECTOR', 'ACTIVITY_REPORT_UPLOADED', 'PAID_COMPLETED'])
                                ->sum('total_budget');

                $projectMainActivityDetails =  DB::table('project_stage_activities')
                                    ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                    ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                    ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                    ->select('project_stage_activities.total_budget','project_stage_activities.activity_name','stages.stage_name','projects.project_name','project_fund_sources.unit')
                                    ->where('project_stage_activities.proj_stage_activity_id',$proj_stage_activity_id)
                                    ->where('project_stage_activities.is_activity',true)
                                    ->whereNull('project_stage_activities.deleted_at')
                                    ->get();

                $successResponse = [
                    'statusCode'=> 200
                ];

                return response()->json([$projectStageActivities,$successResponse,$itemNameCost,$projectMainActivityDetails,$activityComment,$usedAmount]);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getEditProjectSubActivity($proj_stage_activity_id)
    {
        $user_id = auth()->user()->id;
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();
        $organization_id = $organizationData[0]->organization_id;
    
        if (!auth()->user()->can('View Project')) {
            return response()->json([
                'statusCode' => 401,
                'message' => 'Unauthorized access'
            ]);
        }
    
        try 
        {
            $projectStageActivities = DB::table('project_stage_activities')
                ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')
                ->leftJoin('sub_activity_comments', 'sub_activity_comments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                ->select(
                    'project_stage_activities.*',
                    'stages.stage_name',
                    'statuses.status_name',
                    'users.first_name',
                    'users.last_name',
                    'projects.project_id',
                    'project_stage_activities.status',
                    'project_fund_sources.unit',
                    'sub_activity_comments.request_file'
                )
                ->where('project_stage_activities.proj_stage_activity_id', $proj_stage_activity_id)
                ->whereNull('project_stage_activities.deleted_at')
                ->whereNull('sub_activity_comments.deleted_at')
                ->first();
    
            if (!$projectStageActivities) {
                return response()->json([
                    'statusCode' => 404,
                    'message' => 'Project Stage Activity not found'
                ]);
            }

            $stages = DB::table('stages')
                ->select('stages.stage_id', 'stages.stage_name')
                ->get();
    
            $statuses = DB::table('statuses')
                ->select('statuses.status_id', 'statuses.status_name')
                ->get();

            $itemNameCost = DB::table('main_activity_items')
                        ->join('items', 'items.item_id', '=', 'main_activity_items.item_id')
                        ->join('used_activity_items', 'used_activity_items.item_id', '=', 'items.item_id')
                        ->select(
                            'items.item_id',
                            'items.item_name',
                            'used_activity_items.item_cost'
                        )
                        ->where('used_activity_items.proj_stage_activity_id', $proj_stage_activity_id)
                        ->get();

                $successResponse = [
                    'statusCode'=> 200
                ];
    
            return response()->json([$successResponse,$projectStageActivities,$stages,$statuses,$itemNameCost]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Internal Server Error',
                'statusCode' => 500,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getStaffSubActivity($proj_stage_activity_id)
    {
        $user_id = auth()->user()->id;
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();
        $organization_id = $organizationData[0]->organization_id;
    
        if (!auth()->user()->can('Project Manager')) {
            return response()->json([
                'statusCode' => 401,
                'message' => 'Unauthorized access'
            ]);
        }
    
        try 
        {
            $projectStageActivities = DB::table('project_stage_activities')
                ->join('project_activity_staffs', 'project_activity_staffs.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                ->join('users', 'users.id', '=', 'project_activity_staffs.user_id')
                ->select(
                    'project_stage_activities.*',
                    'users.first_name',
                    'users.middle_name',
                    'users.last_name',
                )
                ->where('project_activity_staffs.proj_stage_activity_id', $proj_stage_activity_id)
                ->whereNull('project_stage_activities.deleted_at')
                ->whereNull('project_activity_staffs.deleted_at')
                ->first();
    
            if (!$projectStageActivities) {
                return response()->json([
                    'statusCode' => 404,
                    'message' => 'Project Stage Activity not found'
                ]);
            }

            $stages = DB::table('stages')
                ->select('stages.stage_id', 'stages.stage_name')
                ->get();
    
            $statuses = DB::table('statuses')
                ->select('statuses.status_id', 'statuses.status_name')
                ->get();

            $activityStaffs = DB::table('project_activity_staffs')
                                    ->join('users', 'users.id', '=', 'project_activity_staffs.user_id')
                                    ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                    ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                    ->join('user_hierarchies','user_hierarchies.user_id','=','users.id')
                                    ->select(
                                        'project_activity_staffs.proj_stage_activity_id',
                                        'project_activity_staffs.user_id',
                                        'users.first_name',
                                        'users.middle_name',
                                        'users.last_name',
                                    )
                                    ->whereIn('roles.id',[4,32,43,63])
                                    ->where('project_activity_staffs.proj_stage_activity_id', $proj_stage_activity_id)
                                    ->where('user_hierarchies.organization_id','=',$organization_id)
                                    ->get();

            $staffs = DB::table('users') 
                        ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                        ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                        ->join('user_hierarchies','user_hierarchies.user_id','=','users.id')
                        ->select(
                            'user_hierarchies.user_id',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                        )
                        ->whereIn('roles.id',[4,32,43,63])
                        ->where('user_hierarchies.organization_id','=',$organization_id)
                        ->get();
    
            $projectActivityStaffs = ['projectActivityStaffs' => $activityStaffs->concat($staffs)->unique('user_id')->values()];

            $successResponse = [
                'statusCode'=> 200
            ];
    
            return response()->json([$successResponse,$projectStageActivities,$projectActivityStaffs]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Internal Server Error',
                'statusCode' => 500,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getPaymentMethod($proj_stage_activity_id)
    {
        $user_id = auth()->user()->id;
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();
        $organization_id = $organizationData[0]->organization_id;
    
        if (!auth()->user()->can('View Project')) {
            return response()->json([
                'statusCode' => 401,
                'message' => 'Unauthorized access'
            ]);
        }
    
        try 
        {
            $projectStageActivities = DB::table('project_stage_activities')
                ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')
                ->leftJoin('sub_activity_comments', 'sub_activity_comments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                ->select(
                    'project_stage_activities.*',
                    'stages.stage_name',
                    'statuses.status_name',
                    'users.first_name',
                    'users.last_name',
                    'projects.project_id',
                    'project_stage_activities.status',
                    'project_fund_sources.unit',
                    'sub_activity_comments.request_file'
                )
                ->where('project_stage_activities.proj_stage_activity_id', $proj_stage_activity_id)
                ->whereNull('project_stage_activities.deleted_at')
                ->whereNull('sub_activity_comments.deleted_at')
                ->first();
    
            if (!$projectStageActivities) {
                return response()->json([
                    'statusCode' => 404,
                    'message' => 'Project Stage Activity not found'
                ]);
            }

            $paymentTypes = DB::table('payment_types')
                            ->select('payment_types.payment_type_id', 'payment_types.payment_type_name','payment_types.payment_type_code')
                            ->get();

                $successResponse = [
                    'statusCode'=> 200
                ];
    
            return response()->json([$successResponse,$projectStageActivities,$paymentTypes]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Internal Server Error',
                'statusCode' => 500,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function approvedProjectActivity(Request $request)
    {
        $user_id = auth()->user()->id;

        if((auth()->user()->can('Approve Project Activity') || auth()->user()->can('Approve Project Sub Activity')) && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $proj_stage_activity_id = $request->projStageActivityId;
            $activity_comment = $request->comment;

            $proStageActivity = ProjectStageActivity::where('proj_stage_activity_id', $proj_stage_activity_id)
                                ->whereNull('deleted_at')
                                ->get();

            $hasSignature = DB::table('users')
                        ->where('id', $user_id)
                        ->where('signature','!=',null)
                        ->get();

            if (sizeof($hasSignature) == 0) {
                $errorResponse = [
                    'statusCode'=> 408
                ];
    
                return response()->json($errorResponse);
            }

            if(sizeof($proStageActivity) != 0)
            {
                $sequence =  $proStageActivity[0]->sequence;

                $nextPath =  $sequence + 1;

                $projectRequestPaths =  DB::table('project_request_paths')
                                        ->select('project_request_paths.project_request_path_id','project_request_paths.sequence','project_request_paths.permision_name')
                                        ->where('project_request_paths.sequence',$nextPath)
                                        ->where('project_request_paths.project_id',$proStageActivity[0]->project_id)
                                        ->get();

                try
                {
                    if ($projectRequestPaths[0]->permision_name === 'Project Manager' && auth()->user()->can('Project Manager')) {
                        $requestStatus = Status::project_manager_approved->value;
                    } elseif ($projectRequestPaths[0]->permision_name === 'Head of Department' && auth()->user()->can('Head of Department')) {
                        $requestStatus = Status::head_department_approved->value;
                    } elseif ($projectRequestPaths[0]->permision_name === 'Accountant Officer' && auth()->user()->can('Accountant Officer')) {
                        $requestStatus = Status::accontant_approved->value;
                    } elseif ($projectRequestPaths[0]->permision_name === 'Chief Accountant' && auth()->user()->can('Chief Accountant')) {
                        $requestStatus = Status::cheif_accon_approved->value;
                    } elseif ($projectRequestPaths[0]->permision_name === 'M&E Officer' && auth()->user()->can('M&E Officer')) {
                        $requestStatus = Status::me_approved->value;
                    } elseif (($projectRequestPaths[0]->permision_name === 'Director') && auth()->user()->can('Director')) {
                        $requestStatus = Status::director_approved->value;
                    } else {
                        return response()->json(['statusCode' => 401]);
                    }

                    $sub_activity_comments =  DB::table('sub_activity_comments')
                                                ->select('sub_activity_comments.*')
                                                ->whereNull('deleted_at')
                                                ->where('proj_stage_activity_id',$proj_stage_activity_id)
                                                ->get();

                    DB::table('sub_activity_comments')
                    ->where('proj_stage_activity_id', $proj_stage_activity_id)
                    ->whereNull('deleted_at')
                    ->update([
                        'deleted_at' => \Carbon\Carbon::now(),
                    ]);

                   $permision_name = $projectRequestPaths[0]->permision_name;
                   $sequence =$projectRequestPaths[0]->sequence;

                    $subActivityComments = SubActivityComments::create([
                        'uuid' => Str::uuid(),
                        'proj_stage_activity_id'=> $proStageActivity[0]->proj_stage_activity_id,
                        'project_id'=> $proStageActivity[0]->project_id,
                        'project_request_path_id' => $projectRequestPaths[0]->project_request_path_id,
                        'permision_name' => $permision_name,
                        'sequence' => $sequence,
                        'status' => $requestStatus,
                        'activity_comment' => $activity_comment,
                        'request_file' => $sub_activity_comments[0]->request_file,
                        'approved_by' => $user_id,
                        'upload_type_id' => 16,
                    ]);

                    DB::table('project_stage_activities')
                    ->where('proj_stage_activity_id', $proj_stage_activity_id)
                    ->whereNull('deleted_at')
                    ->update([
                        'status' => $requestStatus,
                        'project_request_path_id' => $projectRequestPaths[0]->project_request_path_id,
                        'permision_name' => $permision_name,
                        'sequence' => $sequence,
                    ]);

                    $respose =[
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose);
                }
                catch (Exception $e){
                    $errorResponse = [
                        'statusCode'=> 500,
                        'error'=>$e->getMessage()
                    ];

                    return response()->json($errorResponse);
                }
            }
            else
            {
                $errorResponse = [
                    'statusCode'=> 400,
                ];
    
                return response()->json($errorResponse);
            }
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function deniedMainProjectActivity(Request $request)
    {
        $user_id = auth()->user()->id;

        if((auth()->user()->can('Denied Project Activity') || auth()->user()->can('Denied Project Sub Activity'))  && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $proj_stage_activity_id = $request->projStageActivityId;
            $activity_comment = $request->comment;

            $proStageActivity = ProjectStageActivity::where('proj_stage_activity_id', $proj_stage_activity_id)
                                ->whereNull('deleted_at')
                                ->get();

            if(sizeof($proStageActivity) != 0)
            {
                try
                {
                    $project_stage_id = $proStageActivity[0]->project_stage_id;

                    $delete = ProjectStageActivity::find($proj_stage_activity_id);
                    $delete->delete();

                    $respose =[
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose);
                }
                catch (Exception $e){
                    $errorResponse = [
                        'statusCode'=> 500,
                        'error'=>$e->getMessage()
                    ];

                    return response()->json($errorResponse);
                }
            }
            else
            {
                $errorResponse = [
                    'statusCode'=> 400,
                ];
    
                return response()->json($errorResponse);
            }
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function deniedProjectActivity(Request $request)
    {
        $user_id = auth()->user()->id;

        if((auth()->user()->can('Denied Project Activity') || auth()->user()->can('Denied Project Sub Activity'))  && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $proj_stage_activity_id = $request->projStageActivityId;
            $activity_comment = $request->comment;

            $proStageActivity = ProjectStageActivity::where('proj_stage_activity_id', $proj_stage_activity_id)
                                ->whereNull('deleted_at')
                                ->get();

            if(sizeof($proStageActivity) != 0)
            {
                $sequence =  $proStageActivity[0]->sequence;

                $nextPath =  $sequence + 1;

                $projectRequestPaths =  DB::table('project_request_paths')
                                        ->select('project_request_paths.project_request_path_id','project_request_paths.sequence','project_request_paths.permision_name')
                                        ->where('project_request_paths.sequence',$nextPath)
                                        ->get();
                try
                {
                    if ($projectRequestPaths[0]->permision_name === 'Project Manager' && auth()->user()->can('Project Manager')) {
                        $requestStatus = Status::project_manager_denied->value;
                    } elseif ($projectRequestPaths[0]->permision_name === 'Head of Department' && auth()->user()->can('Head of Department')) {
                        $requestStatus = Status::head_department_denied->value;
                    } elseif ($projectRequestPaths[0]->permision_name === 'Accountant Officer' && auth()->user()->can('Accountant Officer')) {
                        $requestStatus = Status::accontant_denied->value;
                    } elseif ($projectRequestPaths[0]->permision_name === 'Chief Accountant' && auth()->user()->can('Chief Accountant')) {
                        $requestStatus = Status::chief_accon_denied->value;
                    } elseif ($projectRequestPaths[0]->permision_name === 'M&E Officer' && auth()->user()->can('M&E Officer')) {
                        $requestStatus = Status::me_denied->value;
                    } elseif ($projectRequestPaths[0]->permision_name === 'Director' && auth()->user()->can('Director')) {
                        $requestStatus = Status::director_denied->value;
                    } else {
                        return response()->json(['statusCode' => 401]);
                    }
                    $permision_name = $projectRequestPaths[0]->permision_name;
                    $sequence =$projectRequestPaths[0]->sequence;

                    $ProjectStageActivity = ProjectStageActivity::create([
                        'uuid' => Str::uuid(),
                        'stage_id' => $proStageActivity[0]->stage_id,
                        'status_id' => $proStageActivity[0]->status_id,
                        'project_id'=> $proStageActivity[0]->project_id,
                        'parent_id' => $proStageActivity[0]->parent_id,
                        'activity_name' => $proStageActivity[0]->activity_name,
                        'refreshment_cost' => $proStageActivity[0]->refreshment_cost,
                        'per_day_cost' => $proStageActivity[0]->per_day_cost,
                        'unit_cost' => $proStageActivity[0]->unit_cost,
                        'participant' => $proStageActivity[0]->participant,
                        'number_day' => $proStageActivity[0]->number_day,
                        'total_budget' => $proStageActivity[0]->total_budget,
                        'project_request_path_id' => $projectRequestPaths[0]->project_request_path_id,
                        'permision_name' => $permision_name,
                        'sequence' => $sequence,
                        'is_activity' =>false,
                        'status' => $requestStatus,
                        'activity_comment' => $activity_comment,
                        'created_by' => $user_id
                    ]);

                    $respose =[
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose);
                }
                catch (Exception $e){
                    $errorResponse = [
                        'statusCode'=> 500,
                        'error'=>$e->getMessage()
                    ];

                    return response()->json($errorResponse);
                }
            }
            else
            {
                $errorResponse = [
                    'statusCode'=> 400,
                ];
    
                return response()->json($errorResponse);
            }
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

     /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function deleteProjectSubActivity(Request $request)
    {
        $user_id = auth()->user()->id;

        if((auth()->user()->can('Create Project Activity') || auth()->user()->can('Create Project Sub Activity')) && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $proj_stage_activity_id = $request->projStageActivityId;
            $activity_comment = $request->comment;

            $projectStageActivity = ProjectStageActivity::find($proj_stage_activity_id);

            $project_id = $projectStageActivity->project_id;

            $checkProjectActivityStaffs =  DB::table('project_activity_staffs')
                                        ->select('project_activity_staffs.user_id')
                                        ->where('project_activity_staffs.project_id',$project_id)
                                        ->where('project_activity_staffs.user_id',$user_id)
                                        ->whereNull('project_activity_staffs.deleted_at')
                                        ->get();

            if(sizeof($checkProjectActivityStaffs) == 0)
            {
                $errorResponse = [
                    'statusCode'=> 401
                ];
    
                return response()->json($errorResponse);
            }
            else
            {
                try
                {
                    $project_stage_activities = DB::table('project_stage_activities')
                                    ->where('proj_stage_activity_id', $proj_stage_activity_id)
                                    ->whereNull('deleted_at')
                                    ->update([
                                        'deleted_at' => \Carbon\Carbon::now()
                                    ]);

                    $sub_activity_comments = DB::table('sub_activity_comments')
                                    ->where('proj_stage_activity_id', $proj_stage_activity_id)
                                    ->whereNull('deleted_at')
                                    ->update([
                                        'deleted_at' => \Carbon\Carbon::now()
                                    ]);

                    $respose =[
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose);
                }
                catch (Exception $e){
                    $errorResponse = [
                        'statusCode'=> 500,
                        'error'=>$e->getMessage()
                    ];

                    return response()->json($errorResponse);
                }
            }   
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function publishProjectSubActivity(Request $request)
    {
        $user_id = auth()->user()->id;

        if((auth()->user()->can('Create Project Activity') || auth()->user()->can('Create Project Sub Activity')) && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $proj_stage_activity_id = $request->projStageActivityId;
            $activity_comment = $request->comment;

            $projectStageActivity = ProjectStageActivity::find($proj_stage_activity_id);

            $project_id = $projectStageActivity->project_id;

            $checkProjectActivityStaffs =  DB::table('project_activity_staffs')
                                        ->select('project_activity_staffs.user_id')
                                        ->where('project_activity_staffs.project_id',$project_id)
                                        ->where('project_activity_staffs.user_id',$user_id)
                                        ->whereNull('project_activity_staffs.deleted_at')
                                        ->get();

            if(sizeof($checkProjectActivityStaffs) == 0)
            {
                $errorResponse = [
                    'statusCode'=> 401
                ];
    
                return response()->json($errorResponse);
            }
            else
            {
                try
                {
                    $project_stage_activities = DB::table('project_stage_activities')
                                                ->where('proj_stage_activity_id', $proj_stage_activity_id)
                                                ->whereNull('deleted_at')
                                                ->update([
                                                    'is_published' => true,
                                                    'status' => Status::published->value
                                                ]);

                    $sub_activity_comments = DB::table('sub_activity_comments')
                                                ->where('proj_stage_activity_id', $proj_stage_activity_id)
                                                ->whereNull('deleted_at')
                                                ->update([
                                                    'status' => Status::published->value
                                                ]);

                    $respose =[
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose);
                }
                catch (Exception $e){
                    $errorResponse = [
                        'statusCode'=> 500,
                        'error'=>$e->getMessage()
                    ];

                    return response()->json($errorResponse);
                }
            }   
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storePaymentApproval(Request $request)
    {
        try 
        {
            $user = auth()->user();
            $user_id = $user->id;
            $auto_id = random_int(10000, 99999) . time();
    
            if ((auth()->user()->can('Approve Project Sub Activity') && auth()->user()->can('Chief Accountant')) && !auth()->user()->hasRole('ROLE ADMIN')) 
            {
                $organizationDetails = new GeneralController();
                $organizationData = $organizationDetails->getUserOrganizationDetails();
                $organization_id = $organizationData[0]->organization_id ?? null;

                $proj_stage_activity_id = $request->input('proj_stage_activity_id');
                $payment_type_id = $request->input('payment_type_id');

                if($request->file('file'))
                {
                    $pasport_size = $request->file('file');
                    $file_name = ($pasport_size)->getClientOriginalName();
                    $temp = explode(".", $file_name);
                    $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $pasport_size->move(public_path("uploads/projectDocument/"), $newfilename);
                    try
                    {
                        $proStageActivity = SubActivityComments::where('proj_stage_activity_id', $proj_stage_activity_id)
                                    ->whereNull('deleted_at')
                                    ->get();

                        DB::table('sub_activity_comments')
                                    ->where('proj_stage_activity_id', $proj_stage_activity_id)
                                    ->whereNull('deleted_at')
                                    ->update([
                                        'deleted_at' => \Carbon\Carbon::now(),
                                    ]);

                        $subActivityComments = SubActivityComments::create([
                                                'uuid' => Str::uuid(),
                                                'proj_stage_activity_id'=> $proStageActivity[0]->proj_stage_activity_id,
                                                'project_id'=> $proStageActivity[0]->project_id,
                                                'project_request_path_id' => $proStageActivity[0]->project_request_path_id,
                                                'permision_name' => $proStageActivity[0]->permision_name,
                                                'sequence' => $proStageActivity[0]->sequence,
                                                'status' => Status::paid_completed->value,
                                                'activity_comment' => $proStageActivity[0]->activity_comment,
                                                'request_file' => $proStageActivity[0]->request_file,
                                                'approved_by' => $proStageActivity[0]->approved_by
                                            ]);

                        $updateUsedActivityItems = DB::table('used_activity_items')
                                                    ->where('proj_stage_activity_id', $proj_stage_activity_id)
                                                    ->whereNull('deleted_at')
                                                    ->update([
                                                        'is_approved' => true,
                                                        'payment_receipt' => $newfilename,
                                                        'upload_type_id' => 17,
                                                        'payment_type_id' => $payment_type_id, 
                                                        'created_by' => $user_id
                                                    ]);

                        $projectStageActivities = DB::table('project_stage_activities')
                                                    ->where('proj_stage_activity_id', $proj_stage_activity_id)
                                                    ->whereNull('deleted_at')
                                                    ->update([
                                                        'status' => Status::paid_completed->value
                                                    ]);
                        $respose =[
                            'statusCode'=> 201
                        ];
                                        
                        return response()->json($respose);

                    }
                    catch (Exception $e){
                        $errorResponse = [
                            'statusCode'=> 500,
                            'error'=>$e->getMessage()
                        ];

                        return response()->json($errorResponse);
                    }
                }
                else{
                    $errorResponse = [
                        'statusCode'=> 404,
                        'meassage'=>'Activity report file not present'
                    ];

                    return response()->json($errorResponse);
                }
            }
            else {
                $errorResponse = [
                    'statusCode'=> 401
                ];
    
                return response()->json($errorResponse);
            }
        } catch (\Exception $e) {
            return response()->json(['statusCode' => 500, 'error' => $e->getMessage()], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function completeProjectActivity(Request $request)
    {
        $user_id = auth()->user()->id;

        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
        $proj_stage_activity_id = $request->projStageActivityId;
        $activity_comment = $request->comment;
        
        $proStageActivity = DB::select("SELECT * FROM project_stage_activities WHERE  proj_stage_activity_id = '$proj_stage_activity_id'");
        // if(auth()->user()->hasRole('Project Service -Admin') || auth()->user()->hasRole('Project And Human Resource Service -Admin') || auth()->user()->hasRole('Asset And Project Service -Admin'))
        // {
        //     try
        //     { 
        //         if($request->file('file'))
        //         {
        //             $projectAttachment =  DB::table('project_attachments')
        //                                         ->select('project_attachments.*')
        //                                         ->whereNull('deleted_at')
        //                                         ->where('proj_stage_activity_id',$proj_stage_activity_id)
        //                                         ->where('created_by',$user_id)
        //                                         ->get();

        //             if (sizeof($projectAttachment) > 0) {
        //                 $file_name = $projectAttachment[0]->file_name;
        
        //                 $projectAttachment->forceDelete();
        //                 unlink('uploads/projectDocument/'.$file_name);

        //             } else {

        //             }

        //             $pasport_size = $request->file('file');
        //             $file_name = ($pasport_size)->getClientOriginalName();
        //             $temp = explode(".", $file_name);
        //             $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
        //             $pasport_size->move(public_path("uploads/projectDocument/"), $newfilename);

        //             if(auth()->user()->can('Chief Accountant') ){
        //                 $upload_type_id = 15;
        //             }
        //             else if(auth()->user()->can('Project Manager') ){
        //                 $upload_type_id = 14;
        //             }
        //             else if(auth()->user()->can('M&E Officer') ){
        //                 $upload_type_id = 13;
        //             }
        //             else{
        //                 $upload_type_id = 8;
        //             }

        //             $projectAttachment = ProjectAttachment::create([
        //                 'uuid' => Str::uuid(),
        //                 'project_id' => $proStageActivity[0]->project_id,
        //                 'proj_stage_activity_id' => $proj_stage_activity_id,
        //                 'upload_type_id' => $upload_type_id,
        //                 'file_name' => $newfilename,
        //                 'created_by' => $user_id
        //             ]);

        //             DB::table('project_stage_activities')
        //                 ->where('proj_stage_activity_id', $proj_stage_activity_id)
        //                 ->whereNull('deleted_at')
        //                 ->update([
        //                     'status' => Status::main_activity_report->value,
        //             ]);

        //             $respose =[
        //                 'statusCode'=> 201
        //             ];
            
        //             return response()->json($respose);
        //         }
        //         else{
        //             return response()
        //                     ->json(['message' => 'Activity report file not present','statusCode'=> 404]);
        //         }
        //     }
        //     catch (Exception $e){
        //         $errorResponse = [
        //             'statusCode'=> 500,
        //             'error'=>$e->getMessage()
        //         ];

        //         return response()->json($errorResponse);
        //     } 
        // }
        // else 
        if(auth()->user()->can('Complete Project Sub Activity') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            if(sizeof($proStageActivity) != 0)
            {
                if($request->file('file'))
                {
                    $pasport_size = $request->file('file');
                    $file_name = ($pasport_size)->getClientOriginalName();
                    $temp = explode(".", $file_name);
                    $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $pasport_size->move(public_path("uploads/projectDocument/"), $newfilename);
                   
                    try
                    {
                        $sub_activity_comments =  DB::table('sub_activity_comments')
                                                ->select('sub_activity_comments.*')
                                                ->whereNull('deleted_at')
                                                ->where('proj_stage_activity_id',$proj_stage_activity_id)
                                                ->get();
              
                        if($sub_activity_comments[0]->status === 'PAID_COMPLETED')
                        {
                            DB::table('sub_activity_comments')
                            ->where('proj_stage_activity_id', $proj_stage_activity_id)
                            ->whereNull('deleted_at')
                            ->update([
                                'deleted_at' => \Carbon\Carbon::now(),
                            ]);

                            $subActivityComments = SubActivityComments::create([
                                'uuid' => Str::uuid(),
                                'proj_stage_activity_id'=> $sub_activity_comments[0]->proj_stage_activity_id,
                                'project_id'=> $sub_activity_comments[0]->project_id,
                                'project_request_path_id' => $sub_activity_comments[0]->project_request_path_id,
                                'permision_name' => $sub_activity_comments[0]->permision_name,
                                'sequence' => $sub_activity_comments[0]->sequence,
                                'status' => Status::sub_activity_report->value,
                                'activity_comment' => $sub_activity_comments[0]->activity_comment,
                                'upload_type_id' => $sub_activity_comments[0]->upload_type_id,
                                'request_file' => $sub_activity_comments[0]->request_file,
                                'approved_by' => $sub_activity_comments[0]->approved_by
                            ]);
        
                            DB::table('project_stage_activities')
                            ->where('proj_stage_activity_id', $proj_stage_activity_id)
                            ->whereNull('deleted_at')
                            ->update([
                                'activty_report' => $newfilename,
                                'upload_type_id' => 11,
                                'status' => Status::sub_activity_report->value,
                            ]);
                        }
                        else if($sub_activity_comments[0]->status === 'ACTIVITY_REPORT_UPLOADED')
                        {
                            $projectAttachment =  DB::table('project_attachments')
                                                ->select('project_attachments.*')
                                                ->whereNull('deleted_at')
                                                ->where('proj_stage_activity_id',$proj_stage_activity_id)
                                                ->where('created_by',$user_id)
                                                ->get();

                            if (sizeof($projectAttachment) != 0) {
                                $file_name = $projectAttachment[0]->file_name;
                
                                $projectAttachment->forceDelete();
                                unlink('uploads/projectDocument/'.$file_name);

                            } else {

                            }

                            $projectAttachment = ProjectAttachment::create([
                                'uuid' => Str::uuid(),
                                'project_id' => $proStageActivity[0]->project_id,
                                'proj_stage_activity_id' => $proj_stage_activity_id,
                                'upload_type_id' => 18,
                                'file_name' => $newfilename,
                                'created_by' => $user_id
                            ]);
                        }
                        else{

                        }

                        $respose =[
                            'statusCode'=> 201
                        ];
                
                        return response()->json($respose);
                    }
                    catch (Exception $e){
                        $errorResponse = [
                            'statusCode'=> 500,
                            'error'=>$e->getMessage()
                        ];

                        return response()->json($errorResponse);
                    }
                }
                else{
                    return response()
                            ->json(['message' => 'Activity report file not present','statusCode'=> 404]);
                }
            }
            else
            {
                $errorResponse = [
                    'statusCode'=> 400,
                ];
    
                return response()->json($errorResponse);
            }
        }
        else if(auth()->user()->can('Complete Project Main Activity') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            try
            { 
                if($request->file('file'))
                {
                    $projectAttachment =  DB::table('project_attachments')
                                                ->select('project_attachments.*')
                                                ->whereNull('deleted_at')
                                                ->where('proj_stage_activity_id',$proj_stage_activity_id)
                                                ->where('created_by',$user_id)
                                                ->get();

                    if (sizeof($projectAttachment) > 0) {
                        $file_name = $projectAttachment[0]->file_name;
        
                        $projectAttachment->forceDelete();
                        unlink('uploads/projectDocument/'.$file_name);

                    } else {

                    }

                    $pasport_size = $request->file('file');
                    $file_name = ($pasport_size)->getClientOriginalName();
                    $temp = explode(".", $file_name);
                    $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $pasport_size->move(public_path("uploads/projectDocument/"), $newfilename);

                    if(auth()->user()->can('Chief Accountant') ){
                        $upload_type_id = 15;
                    }
                    else if(auth()->user()->can('Project Manager') ){
                        $upload_type_id = 14;
                    }
                    else if(auth()->user()->can('M&E Officer') ){
                        $upload_type_id = 13;
                    }
                    else{
                        $upload_type_id = 8;
                    }

                    $projectAttachment = ProjectAttachment::create([
                        'uuid' => Str::uuid(),
                        'project_id' => $proStageActivity[0]->project_id,
                        'proj_stage_activity_id' => $proj_stage_activity_id,
                        'upload_type_id' => $upload_type_id,
                        'file_name' => $newfilename,
                        'created_by' => $user_id
                    ]);

                    DB::table('project_stage_activities')
                        ->where('proj_stage_activity_id', $proj_stage_activity_id)
                        ->whereNull('deleted_at')
                        ->update([
                            'status' => Status::main_activity_report->value,
                    ]);

                    $respose =[
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose);
                }
                else{
                    return response()
                            ->json(['message' => 'Activity report file not present','statusCode'=> 404]);
                }
            }
            catch (Exception $e){
                $errorResponse = [
                    'statusCode'=> 500,
                    'error'=>$e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    public function subActivityRequestPdfView($proj_stage_activity_id)
    {
        $activityComment = [];
        $itemNameCost = [];

        if (auth()->user()->can('View Project') ) 
        { 
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $organizations =  DB::table('organizations')
                                ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'organizations.location_id')
                                ->join('user_hierarchies', 'user_hierarchies.organization_id', '=', 'organizations.organization_id')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->join('projects', 'projects.organization_id', '=', 'organizations.organization_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'projects.admin_hierarchy_id')
                                ->select('organizations.*','admin_hierarchies.admin_hierarchy_name','users.first_name','users.last_name','geographical_locations.location_name')
                                ->whereNull('organizations.deleted_at')
                                ->where('organizations.organization_id',$organization_id)
                                ->whereIn('roles.id',[9,37,49,69])
                                ->get();

            $projectStageActivities =  DB::table('project_stage_activities')
                                            ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                                            ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                                            ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                            ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                            ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                            ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')
                                            ->join('sub_activity_comments', 'sub_activity_comments.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                            ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                                            ->select('project_stage_activities.*','stages.stage_name','statuses.status_name','users.first_name','users.last_name','users.middle_name', 'user_hierarchies.title','projects.project_id','project_stage_activities.status','project_fund_sources.unit','sub_activity_comments.request_file','used_activity_items.payment_receipt','users.signature')
                                            ->where('project_stage_activities.proj_stage_activity_id',$proj_stage_activity_id)
                                            ->whereNull('project_stage_activities.deleted_at')
                                            ->whereNull('sub_activity_comments.deleted_at')
                                            ->orderBy('project_stage_activities.proj_stage_activity_id','ASC')
                                            ->get();

            $itemNameCost =  DB::table('project_stage_activities')
                            ->join('used_activity_items', 'used_activity_items.proj_stage_activity_id', '=', 'project_stage_activities.proj_stage_activity_id')
                            ->join('items', 'items.item_id', '=', 'used_activity_items.item_id')
                            ->select('items.item_name','used_activity_items.item_cost','used_activity_items.proj_stage_activity_id','project_stage_activities.participant','project_stage_activities.number_day')
                            ->where('used_activity_items.proj_stage_activity_id',$proj_stage_activity_id)
                            ->orderBy('used_activity_items.item_id','ASC')
                            ->get();

            $activityComment =  DB::table('sub_activity_comments')
                                ->join('users', 'users.id', '=', 'sub_activity_comments.approved_by')
                                ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                                ->select('sub_activity_comments.created_at','sub_activity_comments.proj_stage_activity_id','sub_activity_comments.activity_comment','user_hierarchies.title','sub_activity_comments.status','users.first_name','users.signature','users.last_name','sub_activity_comments.sub_activity_comment_id')
                                ->whereNotIn('sub_activity_comments.status',['SUBMITTED','PUBLISHED'])
                                ->where('sub_activity_comments.proj_stage_activity_id',$proj_stage_activity_id)
                                ->orderBy('sub_activity_comments.sub_activity_comment_id','ASC')
                                ->get();

            $requestedAmount = DB::table('project_stage_activities')
                            ->where('proj_stage_activity_id', $proj_stage_activity_id)
                            ->sum('total_budget');

            $projectMainActivityDetails =  DB::table('project_stage_activities')
                                ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                                ->select('project_stage_activities.total_budget','project_stage_activities.activity_name','stages.stage_name','projects.project_name','project_fund_sources.unit')
                                ->where('project_stage_activities.proj_stage_activity_id',$proj_stage_activity_id)
                                ->where('project_stage_activities.is_activity',true)
                                ->whereNull('project_stage_activities.deleted_at')
                                ->get();

            if ($projectStageActivities->isEmpty()) {
                return redirect()->back()->with('error', 'No activities found for this request.');
            }

            $activityName = $projectStageActivities[0]->activity_name ?? 'Activity_Request';
            // dd($projectMainActivityDetails.' '.$activityComment);
            
            $pdf = app('dompdf.wrapper');
            $pdf->getDomPDF()->set_option("enable_php", true);
            
            $pdf->loadView('management.pdfReport.index', compact([
                'organizations', 'projectStageActivities', 'itemNameCost',
                'activityComment', 'requestedAmount', 'projectMainActivityDetails'
            ]));
            
            return $pdf->download($activityName . '_request.pdf');

        }else
        {
            dd(abort(401));
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function addStaffToActivitty(Request $request)
    {
        try 
        {
            $user = auth()->user();
            $user_id = $user->id;
            $auto_id = random_int(10000, 99999) . time();
    
            if(auth()->user()->can('Create Project Activity') && !auth()->user()->hasRole('ROLE ADMIN')) 
            {
                $organizationDetails = new GeneralController();
                $organizationData = $organizationDetails->getUserOrganizationDetails();
                $organization_id = $organizationData[0]->organization_id ?? null;
    
                $proj_stage_activity_id = $request->input('proj_stage_activity_id');
                $selected_staffs = $request->input('selected_staff_id', []);
    
                $projectStageActivity = ProjectStageActivity::find($proj_stage_activity_id);
    
                if (!$projectStageActivity) {
                    return response()->json([
                        'statusCode' => 404,
                        'message' => 'Project Stage Activity not found.'
                    ], 404);
                }
    
                foreach ($selected_staffs as $value) 
                {
                    $checkProjectActivityStaffs = DB::table('project_activity_staffs')
                                                    ->where('user_id', $value)
                                                    ->where('proj_stage_activity_id', $proj_stage_activity_id)
                                                    ->exists();
    
                    if (!$checkProjectActivityStaffs)
                    {
                        ProjectActivityStaffs::create([
                            'uuid' => Str::uuid(),
                            'user_id' => $value,
                            'proj_stage_activity_id' => $proj_stage_activity_id,
                            'project_id' => $projectStageActivity->project_id,
                            'created_by' => $user_id
                        ]);
                    }
                }
    
                return response()->json(['statusCode' => 201]);
            }
            else {
                return response()->json(['statusCode' => 401]);
            }
        } 
        catch (\Exception $e) {
            return response()->json([
                'statusCode' => 500,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function removeStaffToActivitty(Request $request)
    {
        try 
        {
            $user = auth()->user();
            $user_id = $user->id;
            $auto_id = random_int(10000, 99999) . time();
    
            if(auth()->user()->can('Create Project Activity') && !auth()->user()->hasRole('ROLE ADMIN')) 
            {
                $organizationDetails = new GeneralController();
                $organizationData = $organizationDetails->getUserOrganizationDetails();
                $organization_id = $organizationData[0]->organization_id ?? null;

                $proj_stage_activity_id = $request->input('proj_stage_activity_id');
                $selected_staffs = $request->input('selected_staff_id', []);

                $projectStageActivity = ProjectStageActivity::find($proj_stage_activity_id);

                if (!$projectStageActivity) {
                    return response()->json([
                        'statusCode' => 404,
                        'message' => 'Activity id not found.'
                    ], 404);
                }

                foreach ($selected_staffs as $index => $value) 
                {
                    $checkProjectActivityStaffs =  DB::table('project_activity_staffs')
                                                    ->select('project_activity_staffs.*')
                                                    ->where('project_activity_staffs.user_id',$value)
                                                    ->where('project_activity_staffs.proj_stage_activity_id',$proj_stage_activity_id)
                                                    ->get();

                    if(sizeof($checkProjectActivityStaffs) == 0){

                    }
                    else
                    {
                        ProjectActivityStaffs::withTrashed()
                                                    ->where('user_id', $value)
                                                    ->where('proj_stage_activity_id', $proj_stage_activity_id)
                                                    ->forceDelete();
                        
                    }
                }

                $response = [
                    'statusCode'=> 201
                ];
    
                return response()->json($response);
            }
            else {
                $errorResponse = [
                    'statusCode'=> 401
                ];
    
                return response()->json($errorResponse);
            }
        } catch (\Exception $e) {
            return response()->json([
                'statusCode' => 500,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getReallocationBudget($proj_stage_activity_id)
    {
        $user_id = auth()->user()->id;
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();
        $organization_id = $organizationData[0]->organization_id;
    
        if (!auth()->user()->can('Chief Accountant') || !auth()->user()->can('Accountant Officer')) {
            return response()->json([
                'statusCode' => 401,
                'message' => 'Unauthorized access'
            ]);
        }
    
        try 
        {
            $mainActivities = DB::table('project_stage_activities')
                                ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                ->select(
                                    'project_stage_activities.*',
                                    'projects.project_name',
                                )
                                ->where('project_stage_activities.proj_stage_activity_id', $proj_stage_activity_id)
                                ->whereNull('project_stage_activities.deleted_at')
                                ->first();
    
            if (!$mainActivities) {
                return response()->json([
                    'statusCode' => 404,
                    'message' => 'Project Stage Activity not found'
                ]);
            }

            $usedAmount = DB::table('project_stage_activities')
                            ->where('parent_id', $proj_stage_activity_id)
                            ->whereIn('status',['APPROVED_BY_DIRECTOR', 'ACTIVITY_REPORT_UPLOADED', 'PAID_COMPLETED'])
                            ->sum('total_budget');
        

            $remainAmount = $mainActivities->total_budget - $usedAmount;

            $projects = DB::table('projects')
                        ->select(
                            'projects.project_id',
                            'projects.project_name',
                        )
                        ->where('projects.organization_id', $organization_id)
                        ->whereNull('projects.deleted_at')
                        ->get();


                $successResponse = [
                    'statusCode'=> 200
                ];
    
            return response()->json([$successResponse,$mainActivities,$projects,$remainAmount]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Internal Server Error',
                'statusCode' => 500,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function reallocationBudget(Request $request)
    {
        try 
        {
            $user = auth()->user();
            $user_id = $user->id;
            $auto_id = random_int(10000, 99999) . time();
    
            if(auth()->user()->can('Chief Accountant') || auth()->user()->can('Accountant Officer')) 
            {
                $organizationDetails = new GeneralController();
                $organizationData = $organizationDetails->getUserOrganizationDetails();
                $organization_id = $organizationData[0]->organization_id ?? null;

                $proj_stage_activity_id = $request->input('proj_stage_activity_id');
                $realocate_proj_stage_activity_id = $request->input('realocate_proj_stage_activity_id');
                $new_budget = $request->input('new_budget');
                $reallocation_comment = $request->input('reallocation_comment');
                $remain_main_activity_budget = (int) str_replace(',', '', $request->input('remain_main_activity_budget'));

                $reallocateProjStageActivity = ProjectStageActivity::find($realocate_proj_stage_activity_id);

                if (!$reallocateProjStageActivity) {
                    return response()->json([
                        'statusCode' => 404,
                    ], 404);
                }

                if($new_budget > $remain_main_activity_budget){
                    return response()->json([
                        'statusCode' => 403,
                    ], 404);
                }

                $total_budget = $reallocateProjStageActivity->total_budget + $new_budget;

                DB::table('project_stage_activities')
                ->where('proj_stage_activity_id', $realocate_proj_stage_activity_id)
                ->whereNull('deleted_at')
                ->update([
                    'total_budget' =>  $total_budget,
                    'reallocation_comment' => $reallocation_comment
                ]);

                $reduceProjStageActivity = ProjectStageActivity::find($proj_stage_activity_id);

                $reduce_total_budget = $reduceProjStageActivity->total_budget - $new_budget;

                DB::table('project_stage_activities')
                ->where('proj_stage_activity_id', $proj_stage_activity_id)
                ->whereNull('deleted_at')
                ->update([
                    'total_budget' =>  $reduce_total_budget,
                    'reallocation_comment' => 'The activity budget Reallocated to  the '.$reallocateProjStageActivity->activity_name.' activity',
                ]);

                $response = [
                    'statusCode'=> 201
                ];
    
                return response()->json($response);
            }
            else {
                $errorResponse = [
                    'statusCode'=> 401
                ];
                return response()->json($errorResponse);
            }
        } catch (\Exception $e) {
            return response()->json([
                'statusCode' => 500,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function uploadQuarterProjectReport(Request $request)
    {
        $user_id = auth()->user()->id;

        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
        $project_id = $request->projStageActivityId;
        $activity_comment = $request->comment;
        
        $proStageActivity = DB::select("SELECT * FROM project_stage_activities WHERE  project_id = '$project_id'");

        if(auth()->user()->can('Complete Project Main Activity') && !auth()->user()->hasRole('ROLE ADMIN') && sizeof($proStageActivity) != 0)
        {
            try
            { 
                if($request->file('file'))
                {
                    $projectAttachment =  DB::table('project_attachments')
                                                ->select('project_attachments.*')
                                                ->whereNull('deleted_at')
                                                ->where('project_id',$project_id)
                                                ->where('upload_type_id',19)
                                                ->where('created_by',$user_id)
                                                ->get();

                    if (sizeof($projectAttachment) != 0) {
                        $file_name = $projectAttachment[0]->file_name;
        
                        $projectAttachment->forceDelete();
                        unlink('uploads/projectDocument/'.$file_name);

                    } else {

                    }

                    $pasport_size = $request->file('file');
                    $file_name = ($pasport_size)->getClientOriginalName();
                    $temp = explode(".", $file_name);
                    $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $pasport_size->move(public_path("uploads/projectDocument/"), $newfilename);

                    $projectAttachment = ProjectAttachment::create([
                        'uuid' => Str::uuid(),
                        'project_id' => $project_id,
                        'proj_stage_activity_id' => $proStageActivity[0]->proj_stage_activity_id,
                        'upload_type_id' => 19,
                        'file_name' => $newfilename,
                        'created_by' => $user_id
                    ]);

                    $respose =[
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose);
                }
                else{
                    return response()
                            ->json(['message' => 'Activity report file not present','statusCode'=> 404]);
                }
            }
            catch (Exception $e){
                $errorResponse = [
                    'statusCode'=> 500,
                    'error'=>$e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function uploadAnnualProjectReport(Request $request)
    {
        $user_id = auth()->user()->id;

        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
        $project_id = $request->projStageActivityId;
        $activity_comment = $request->comment;
        
        $proStageActivity = DB::select("SELECT * FROM project_stage_activities WHERE  project_id = '$project_id'");

        if(auth()->user()->can('Complete Project Main Activity') && !auth()->user()->hasRole('ROLE ADMIN') && sizeof($proStageActivity) != 0)
        {
            try
            { 
                if($request->file('file'))
                {
                    $projectAttachment =  DB::table('project_attachments')
                                                ->select('project_attachments.*')
                                                ->whereNull('deleted_at')
                                                ->where('project_id',$project_id)
                                                ->where('upload_type_id',20)
                                                ->where('created_by',$user_id)
                                                ->get();

                    if (sizeof($projectAttachment) != 0) {
                        $file_name = $projectAttachment[0]->file_name;
        
                        $projectAttachment->forceDelete();
                        unlink('uploads/projectDocument/'.$file_name);

                    } else {

                    }

                    $pasport_size = $request->file('file');
                    $file_name = ($pasport_size)->getClientOriginalName();
                    $temp = explode(".", $file_name);
                    $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $pasport_size->move(public_path("uploads/projectDocument/"), $newfilename);

                    $projectAttachment = ProjectAttachment::create([
                        'uuid' => Str::uuid(),
                        'project_id' => $project_id,
                        'proj_stage_activity_id' => $proStageActivity[0]->proj_stage_activity_id,
                        'upload_type_id' => 20,
                        'file_name' => $newfilename,
                        'created_by' => $user_id
                    ]);

                    $respose =[
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose);
                }
                else{
                    return response()
                            ->json(['message' => 'Activity report file not present','statusCode'=> 404]);
                }
            }
            catch (Exception $e){
                $errorResponse = [
                    'statusCode'=> 500,
                    'error'=>$e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function addFundProjectComment(Request $request)
    {
        $user_id = auth()->user()->id;

        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
        $fund_source_id = $organizationData[0]->fund_source_id;
        $project_id = $request->project_id;
        $fund_source_comment = $request->fund_source_comment;

        if(auth()->user()->can('Fund Source') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            try
            { 
                $projectFundComments = ProjectFundComments::create([
                    'uuid' => Str::uuid(),
                    'project_id' => $project_id,
                    'fund_source_comment' => $fund_source_comment,
                    'fund_source_id' => $fund_source_id,
                    'comment_type' =>'Quarterly',
                    'created_by' => $user_id
                ]);

                $respose =[
                    'statusCode'=> 201
                ];
        
                return response()->json($respose);
                
            }
            catch (Exception $e){
                $errorResponse = [
                    'statusCode'=> 500,
                    'error'=>$e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function addFundProjectCommentFinal(Request $request)
    {
        $user_id = auth()->user()->id;

        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
        $fund_source_id = $organizationData[0]->fund_source_id;
        $project_id = $request->project_id;
        $fund_source_comment = $request->fund_source_comment;

        if(auth()->user()->can('Fund Source') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            try
            { 
                $projectFundComments = ProjectFundComments::create([
                    'uuid' => Str::uuid(),
                    'project_id' => $project_id,
                    'fund_source_comment' => $fund_source_comment,
                    'fund_source_id' => $fund_source_id,
                    'comment_type' =>'Final',
                    'created_by' => $user_id
                ]);

                $respose =[
                    'statusCode'=> 201
                ];
        
                return response()->json($respose);
                
            }
            catch (Exception $e){
                $errorResponse = [
                    'statusCode'=> 500,
                    'error'=>$e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    public function projectFinalReportPdf($project_id)
    {
        $user_id = auth()->user()->id;
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
       
        if(auth()->user()->can('View Project'))
        {
            try
            {
                $projects = DB::table('projects')
                            ->join('users', 'users.id', '=', 'projects.created_by')
                            ->join('project_types', 'project_types.proj_type_id', '=', 'projects.proj_type_id')
                            ->leftJoin('project_stages', 'project_stages.project_id', '=', 'projects.project_id')
                            ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                            ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'project_fund_sources.fund_source_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'projects.admin_hierarchy_id')
                            ->join('upload_types as fu', 'fu.upload_type_id', '=', 'project_fund_sources.upload_type_id')
                            ->leftJoin('project_vendors', 'project_vendors.project_id', '=', 'projects.project_id')
                            ->leftJoin('vendors', 'vendors.vendor_id', '=', 'project_vendors.vendor_id')
                            ->leftJoin('upload_types as vu', 'vu.upload_type_id', '=', 'project_vendors.upload_type_id')
                            ->select('projects.*','users.first_name','users.last_name','admin_hierarchies.admin_hierarchy_name','admin_hierarchies.admin_hierarchy_id','project_types.proj_type_name','project_types.proj_type_id','fund_sources.fund_source_id','fund_sources.source_name','project_stages.project_stage_id','project_fund_sources.fund_contract','project_fund_sources.fund_start_date','project_fund_sources.fund_end_date','project_fund_sources.fund_source_budget','project_fund_sources.proj_fund_source_id','project_fund_sources.unit','project_vendors.vendor_contract','project_vendors.vendor_start_date','project_vendors.vendor_end_date','vendors.vendor_name','fu.upload_name as fund_upload_type','vu.upload_name as vendor_upload_type')
                            ->where('projects.uuid',$project_id)
                            ->get();

                if(sizeof($projects) != 0){

                    $project_fund_sources =  DB::table('project_fund_sources')
                                            ->join('projects', 'projects.project_id', '=', 'project_fund_sources.project_id')
                                            ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'project_fund_sources.fund_source_id')
                                            ->select('project_fund_sources.fund_start_date','project_fund_sources.fund_end_date','project_fund_sources.fund_source_budget','fund_sources.source_name')
                                            ->where('project_fund_sources.project_id',$projects[0]->project_id)
                                            ->get();

                    $project_stage_activities =  DB::table('project_stage_activities')
                                                ->join('users', 'users.id', '=', 'project_stage_activities.created_by')
                                                // ->join('project_stages', 'project_stages.project_stage_id', '=', 'project_stage_activities.project_stage_id')
                                                ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                                ->join('stages', 'stages.stage_id', '=', 'project_stage_activities.stage_id')
                                                ->leftJoin('statuses', 'statuses.status_id', '=', 'project_stage_activities.status_id')
                                                ->select('project_stage_activities.*','stages.stage_name','statuses.status_name','users.first_name','users.last_name','projects.project_id','project_stage_activities.status')
                                                ->where('project_stage_activities.project_id',$projects[0]->project_id)
                                                ->where('project_stage_activities.is_activity',true)
                                                ->whereNull('project_stage_activities.deleted_at')
                                                ->get();
                
                    return view('management.pdfReport.projectReport')->with(
                        [
                            'projects'=> $projects,
                            'projectFundSources'=> $project_fund_sources,
                            // 'projectStages'=>$project_stages,
                            'projectStageActivities'=>$project_stage_activities,
                            // 'projectAttachments'=>$project_attachments
                        ]);
                
                }else{
                    return abort(404);
                }
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else
        {
            return Redirect::back()->with(['error' => 'You are not authorized !']);
        }
    }

}
