<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Models\JobDescription;
use App\Models\UserHierarchy;
use Illuminate\Support\Str;
use Exception;
use DB;

class JobDescriptionController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');

        $this->middleware('permission:View Job Description|Create Job Description|Create Job Description|View Job Description|Update Job Description|Update Job Description|Delete Job Description', ['only' => ['index','create','store','show','edit','update','destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            try
            {    
                $jobDescriptions =  DB::table('job_descriptions')
                                    ->join('users', 'users.id', '=', 'job_descriptions.created_by')
                                    ->select('job_descriptions.*','users.first_name','users.middle_name','users.last_name','users.id')
                                    ->get();

                return view('management.jobDescription.index')->with(['jobDescriptions'=>$jobDescriptions]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Job Description'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $jobDescriptions =  DB::table('job_descriptions')
                                    ->join('users', 'users.id', '=', 'job_descriptions.created_by')
                                    ->select('job_descriptions.*','users.first_name','users.middle_name','users.last_name','users.id')
                                    ->where('job_descriptions.organization_id',$organization_id)
                                    ->get();

                return view('management.jobDescription.index')->with(['jobDescriptions'=>$jobDescriptions]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else{
            return Redirect::back()->with(['error' => 'Unauthorized !']);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizations = DB::table('organizations')
                                    ->select('organizations.organization_id','organizations.organization_name')
                                    ->whereNull('organizations.deleted_at')
                                    ->get();

            return view('management.jobDescription.create')->with(['organizations'=>$organizations]);
        }
        else if(auth()->user()->can('Create Job Description')){
            $organizations = [];

            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            return view('management.jobDescription.create')->with(['organizations'=>$organizations]);
        }
        else{
            return Redirect::back()->with(['error' => 'Unauthorized !']);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();
        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $this->validate($request, [
                'job_description' => 'required|min:8'
            ]);

            try
            {
                $organization_id = $request->input('organization_id');

                $organizationDetails = new GeneralController();
                $organizationData =  $organizationDetails->getOrganization($organization_id);

                $abraviation = $organizationData[0]->abraviation;
                $abraviation = $organizations[0]->abraviation;

                $jobDescription = JobDescription::create([
                    'uuid' => Str::uuid(),
                    'job_description' => $request->input('job_description'),
                    'job_desc_code' => $abraviation.$auto_id,
                    'organization_id' => $organization_id,
                    'created_by' => $user_id
                ]);
        
                return redirect('jobDescription')->with('message','Job Description created successfully !');
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            } 
        }
        else if(auth()->user()->can('Create Job Description')){
            $organizations = [];

            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $abraviation = $organizationData[0]->abraviation;

            try
            {
                $jobDescription = JobDescription::create([
                    'uuid' => Str::uuid(),
                    'job_description' => $request->input('job_description'),
                    'job_desc_code' => $abraviation.$auto_id,
                    'organization_id' => $organization_id,
                    'created_by' => $user_id
                ]);
        
                return redirect('jobDescription')->with('message','Job Description created successfully !');
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else{
            return Redirect::back()->with(['error' => 'Unauthorized !']);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($uuid)
    {
        $user_id = auth()->user()->id;
        $organizations = [];

        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizations = DB::table('organizations')
                                ->select('organizations.organization_id','organizations.organization_name')
                                ->whereNull('organizations.deleted_at')
                                ->get();

            $jobDescriptions =  DB::table('job_descriptions')
                                ->join('users', 'users.id', '=', 'job_descriptions.created_by')
                                ->join('organizations', 'organizations.organization_id', '=', 'job_descriptions.organization_id')
                                ->select('job_descriptions.*','organizations.organization_name')
                                ->where('job_descriptions.uuid',$uuid)
                                ->get();

            return view('management.contractType.edit')->with(['jobDescriptions'=>$jobDescriptions,'organizations'=>$organizations]);
        }
        else if(auth()->user()->can('Update Job Description'))
        {
            $jobDescriptions =  DB::table('job_descriptions')
                                ->join('users', 'users.id', '=', 'job_descriptions.created_by')
                                ->join('organizations', 'organizations.organization_id', '=', 'job_descriptions.organization_id')
                                ->select('job_descriptions.*','organizations.organization_name')
                                ->where('job_descriptions.uuid',$uuid)
                                ->get();

                return view('management.jobDescription.edit')->with(['jobDescriptions'=>$jobDescriptions,'organizations'=>[]]);
        }
        else{
            return Redirect::back()->with(['error' => 'Unauthorized !']);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $job_description_id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $this->validate($request, [
                'job_description' => 'required'
            ]);

            try
            {
                $organization_id = $request->input('organization_id');

                $organizationDetails = new GeneralController();
                $organizationData =  $organizationDetails->getOrganization($organization_id);

                $abraviation = $organizationData[0]->abraviation;

                $jobDescription = JobDescription::find($job_description_id);
                $jobDescription->job_description  = $request->input('job_description');
                $jobDescription->job_desc_code = $abraviation.$auto_id;
                $jobDescription->organization_id  = $organization_id;
                $jobDescription->created_by  = $user_id;
                $jobDescription->update();

                return redirect('jobDescription')->with('message','Job description updated successfully !');
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            } 
        }
        else if(auth()->user()->can('Update Job Description'))
        {
            $this->validate($request, [
                'admin_hierarchy_name' => 'required'
            ]);

            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            try{
                $jobDescription = JobDescription::find($job_description_id);
                $jobDescription->job_description  = $request->input('job_description');
                $jobDescription->created_by  = $user_id;
                $jobDescription->update();
        
                return redirect('jobDescription')->with('message','Job Description updated successfully !');
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            } 
        }else{
            return Redirect::back()->with(['error' => 'UnAuthorization']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($job_description_id)
    {
        if(auth()->user()->can('Delete Contract Type'))
        { 
            $delete = JobDescription::find($job_description_id);
            $delete->delete();

            return redirect('jobDescription')->with('message', 'Contract type blocked successfully !');
        }
        else{
            return Redirect::back()->withErrors(['message' => 'Unauthorized']);
        }
    }
}
