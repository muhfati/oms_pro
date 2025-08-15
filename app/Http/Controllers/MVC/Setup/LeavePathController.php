<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Validators\ValidationException;
use App\Models\LeaveRequestPaths;
use Illuminate\Support\Str;
use Exception;
use DB;

class LeavePathController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:View Leave Type|Create Leave Type|Create Leave Type|View Leave Type|Update Leave Type|Delete Leave Type', ['only' => ['index','create','store','show','edit','update','destroy']]);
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
                $leavePath =  DB::table('leave_request_paths')
                                    ->join('users', 'users.id', '=', 'leave_request_paths.created_by')
                                    ->leftJoin('organizations', 'organizations.organization_id', '=', 'leave_request_paths.organization_id')
                                    ->select('leave_request_paths.*','users.first_name','users.last_name','organizations.organization_name')
                                    ->get();

                return view('management.leavePath.index')->with(['leavePath'=>$leavePath]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Leave Type'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $leavePath = DB::table('leave_request_paths')
                                ->join('users', 'users.id', '=', 'leave_request_paths.created_by')
                                ->leftJoin('organizations', 'organizations.organization_id', '=', 'leave_request_paths.organization_id')
                                ->join('leave_types', 'leave_types.leave_type_id', '=', 'leave_request_paths.leave_type_id')
                                ->select(
                                    'leave_request_paths.*',
                                    'users.first_name',
                                    'users.last_name',
                                    'organizations.organization_name',
                                    'leave_types.leave_type_name'
                                )
                                ->where(function ($query) use ($organization_id) {
                                    $query->where('leave_request_paths.organization_id', $organization_id)
                                        ->orWhereNull('leave_request_paths.organization_id');
                                })
                                ->get();

                return view('management.leavePath.index')->with(['leavePath'=>$leavePath]);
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
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // 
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

        if(auth()->user()->can('Create Leave Type') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $permissions = $request->input('permition');
            
            try
            {
                DB::table('leave_request_paths')
                    ->where('organization_id', $organization_id)
                    ->whereNull('deleted_at')
                    ->update([
                        'deleted_at' => \Carbon\Carbon::now(),
                ]);

                foreach ($permissions as $index => $value) 
                {
                    $LeaveRequestPaths = LeaveRequestPaths::create([
                        'uuid' => Str::uuid(),
                        'organization_id' => $organization_id,
                        'permision_name' => $value,
                        'sequence' =>$index,
                        'leave_type_id' => $request->input('selectLeaveTypeName'),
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
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($adv_sala_req_path_id)
    {
        if(auth()->user()->can('Delete Leave Type'))
        {
            $user_id = auth()->user()->id;
            try{
                $LeaveRequestPaths = LeaveRequestPaths::withTrashed()->find($adv_sala_req_path_id);
                $LeaveRequestPaths->deleted_at  = null;
                $LeaveRequestPaths->update();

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
    public function edit($fund_source_id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $fund_source_id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($fund_source_id)
    {
        if(auth()->user()->can('Delete Leave Type'))
        { 
            $delete = LeaveRequestPaths::find($fund_source_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Advance Salary Request Path Blocked Successfuly',
                'statusCode'=> 201
            ];

            return response()->json($successResponse);
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }
}
