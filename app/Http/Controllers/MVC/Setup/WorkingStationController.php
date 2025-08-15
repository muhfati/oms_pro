<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\WorkingStation;
use App\Models\WorkingDepartment;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Exception;
use DB;

class WorkingStationController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');

        $this->middleware('permission:View Working Station|Create Working Station|Create Working Station|View Working Station|Update Working Station|Delete Working Station', ['only' => ['index','create','store','show','edit','update','destroy']]);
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
                $workingStations =  DB::table('working_stations')
                                    ->join('users', 'users.id', '=', 'working_stations.created_by')
                                    ->join('organizations', 'organizations.organization_id', '=', 'working_stations.organization_id')
                                    ->select('working_stations.*','users.first_name','users.middle_name','users.last_name','users.id','organizations.organization_name')
                                    ->get();

                return view('management.workingStation.index')->with(['workingStations'=>$workingStations]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Working Station'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $workingStations =  DB::table('working_stations')
                                    ->join('users', 'users.id', '=', 'working_stations.created_by')
                                    ->join('organizations', 'organizations.organization_id', '=', 'working_stations.organization_id')
                                    ->select('working_stations.*','users.first_name','users.middle_name','users.last_name','users.id','organizations.organization_name')
                                    ->where('working_stations.organization_id',$organization_id)
                                    ->get();

                return view('management.workingStation.index')->with(['workingStations'=>$workingStations]);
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

            return view('management.workingStation.create')->with(['organizations'=>$organizations]);
        }
        else if(auth()->user()->can('Create Working Station')){
            $organizations = [];

            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            return view('management.workingStation.create')->with(['organizations'=>$organizations]);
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
        $department_id = $request->input('department_id');

        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $this->validate($request, [
                'working_station_name' => 'required|min:3',
                'admin_hierarchy_id' => 'required',
                'location_id' => 'required'
            ]);

            try
            {
                $organization_id = $request->input('organization_id');

                $organizationDetails = new GeneralController();
                $organizationData =  $organizationDetails->getOrganization($organization_id);

                $abraviation = $organizationData[0]->abraviation;

                $workingStation = workingStation::create([
                    'uuid' => Str::uuid(),
                    'working_station_name' => $request->input('working_station_name'),
                    'working_station_code' => $abraviation.$auto_id,
                    'admin_hierarchy_id' => $request->input('admin_hierarchy_id'),
                    'location_id' => $request->input('location_id'),
                    'organization_id' => $request->input('organization_id'),
                    'created_by' => $user_id
                ]);

                $working_station_id = $workingStation->working_station_id;

                foreach ($department_id as $department_id)
                {
                    $staffTitleJobDescription = StaffTitleJobDescription::create([
                        'uuid' => Str::uuid(),
                        'working_station_id' => $working_station_id,
                        'department_id' => $department_id,
                        'organization_id' => $request->input('organization_id'),
                        'created_by' => $user_id
                    ]);
                }
        
                return redirect('workingStation')->with('message','Working Station created successfully !');
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            } 
        }
        else if(auth()->user()->can('Create Working Station')){
            $organizations = [];

            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $abraviation = $organizationData[0]->abraviation;
            
            try
            {
                $workingStation = workingStation::create([
                    'uuid' => Str::uuid(),
                    'working_station_name' => $request->input('working_station_name'),
                    'working_station_code' => $abraviation.$auto_id,
                    'admin_hierarchy_id' => $request->input('admin_hierarchy_id'),
                    'location_id' => $request->input('location_id'),
                    'organization_id' => $organization_id,
                    'created_by' => $user_id
                ]);

                $working_station_id = $workingStation->working_station_id;

                foreach ($department_id as $department_id)
                {
                    $staffTitleJobDescription = StaffTitleJobDescription::create([
                        'uuid' => Str::uuid(),
                        'working_station_id' => $working_station_id,
                        'department_id' => $department_id,
                        'organization_id' => $organization_id,
                        'created_by' => $user_id
                    ]);
                }
        
                return redirect('workingStation')->with('message','Working Station created successfully !');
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

            $workingStations =  DB::table('working_stations')
                                ->join('users', 'users.id', '=', 'working_stations.created_by')
                                ->join('organizations', 'organizations.organization_id', '=', 'working_stations.organization_id')
                                ->select('working_stations.*','organizations.organization_name')
                                ->where('working_stations.uuid',$uuid)
                                ->get();

            return view('management.workingStation.edit')->with(['workingStations'=>$workingStations,'organizations'=>$organizations]);
        }
        else if(auth()->user()->can('Update Working Station'))
        {
            $workingStations =  DB::table('working_stations')
                                ->join('users', 'users.id', '=', 'working_stations.created_by')
                                ->join('organizations', 'organizations.organization_id', '=', 'working_stations.organization_id')
                                ->select('working_stations.*','organizations.organization_name')
                                ->where('working_stations.uuid',$uuid)
                                ->get();

                return view('management.workingStation.edit')->with(['workingStations'=>$workingStations,'organizations'=>[]]);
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
    public function update(Request $request, $working_station_id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        $department_id = $request->input('department_id');

        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $this->validate($request, [
                'working_station_name' => 'required',
                'admin_hierarchy_id' => 'required',
                'location_id' => 'required'
            ]);

            try
            {
                $organization_id = $request->input('organization_id');

                $organizationDetails = new GeneralController();
                $organizationData =  $organizationDetails->getOrganization($organization_id);

                $abraviation = $organizationData[0]->abraviation;

                $workingStation = WorkingStation::find($working_station_id);
                $workingStation->working_station_name  = $request->input('working_station_name');
                $workingStation->working_station_code = $abraviation.$auto_id;
                $workingStation->admin_hierarchy_id  = $request->input('admin_hierarchy_id');
                $workingStation->location_id  = $request->input('location_id');
                $workingStation->organization_id  = $request->input('organization_id');
                $workingStation->created_by  = $user_id;
                $workingStation->update();

                $currentDate = Carbon::now();

                $delete_current = DB::table('working_department_id')
                                    ->where('working_station_id', $working_station_id)
                                    ->update([
                                        'deleted_at' => $currentDate,
                                    ]);

                foreach ($department_id as $department_id)
                {
                    $WorkingDepartment = WorkingDepartment::create([
                        'uuid' => Str::uuid(),
                        'working_station_id' => $working_station_id,
                        'department_id' => $department_id,
                        'organization_id' => $request->input('organization_id'),
                        'created_by' => $user_id
                    ]);
                }

                return redirect('workingStation')->with('message','Working Station updated successfully !');
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            } 
        }
        else if(auth()->user()->can('Update Working Station'))
        {
            $this->validate($request, [
                'admin_hierarchy_name' => 'required'
            ]);

            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();
            $organization_id = $organizationData[0]->organization_id;

            try{
                $workingStation = WorkingStation::find($working_station_id);
                $workingStation->working_station_name  = $request->input('working_station_name');
                $workingStation->created_by  = $user_id;
                $workingStation->update();

                $currentDate = Carbon::now();

                $delete_current = DB::table('working_department_id')
                                    ->where('working_station_id', $working_station_id)
                                    ->update([
                                        'deleted_at' => $currentDate,
                                    ]);

                foreach ($department_id as $department_id)
                {
                    $WorkingDepartment = WorkingDepartment::create([
                        'uuid' => Str::uuid(),
                        'working_station_id' => $working_station_id,
                        'department_id' => $department_id,
                        'organization_id' => $organization_id,
                        'created_by' => $user_id
                    ]);
                }
        
                return redirect('workingStation')->with('message','Working Station updated successfully !');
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
    public function destroy($working_station_id)
    {
        if(auth()->user()->can('Delete Working Station'))
        { 
            $delete = WorkingStation::find($working_station_id);
            $delete->delete();

            return redirect('workingStation')->with('message', 'Working Station blocked successfully !');
        }
        else{
            return Redirect::back()->withErrors(['message' => 'Unauthorized']);
        }
    }
}
