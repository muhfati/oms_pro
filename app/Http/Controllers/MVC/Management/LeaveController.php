<?php

namespace App\Http\Controllers\MVC\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Enums\Status;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\LeaveTypes;
use App\Models\LeaveConditions;
use App\Models\LeaveRequestPaths;
use App\Models\LeaveRequests;
use App\Models\LeaveComments;
use Illuminate\Support\Str;
use Exception;
use Carbon\Carbon;
use DB;

class LeaveController extends Controller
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

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getLeaveRequest()
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->hasRole('Project And Human Resource Service -Director') || auth()->user()->hasRole('Project And Human Resource Service -Head of Department') || auth()->user()->hasRole('Project And Human Resource Service -Human Resource')|| auth()->user()->hasRole('Project And Human Resource Service -Admin') || auth()->user()->hasRole('Human Resource And Asset Service -Director') || auth()->user()->hasRole('Human Resource And Asset Service -Head of Department') || auth()->user()->hasRole('Human Resource And Asset Service -Human Resource') || auth()->user()->hasRole('Human Resource And Asset Service -Admin') || auth()->user()->hasRole('All Service -Human Resource') || auth()->user()->hasRole('All Service -Director') || auth()->user()->hasRole('All Service -Head of Department') || auth()->user()->hasRole('All Service -Admin') || auth()->user()->hasRole('Human Resource Service -Director') || auth()->user()->hasRole('Human Resource Service -Head of Department') || auth()->user()->hasRole('Human Resource Service -Human Resource') || auth()->user()->hasRole('Human Resource Service -Admin'))
        { 
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {  
                $leaveRequests =  DB::table('leave_requests')
                                ->join('users', 'users.id', '=', 'leave_requests.created_by')
                                ->leftJoin('users as act', 'act.id', '=', 'leave_requests.acting_staff')
                                ->join('leave_conditions', 'leave_conditions.leave_type_id', '=', 'leave_requests.leave_type_id')
                                ->join('leave_types', 'leave_types.leave_type_id', '=', 'leave_requests.leave_type_id')
                                ->join('organizations', 'organizations.organization_id', '=', 'leave_requests.organization_id')
                                ->select('leave_requests.*','users.first_name','users.middle_name','users.last_name','leave_conditions.leave_allowance','leave_conditions.unit','leave_conditions.number_of_day','leave_types.leave_type_name','act.first_name as acting_first','act.middle_name as acting_middle','act.last_name as acting_last')
                                ->where('leave_requests.organization_id',$organization_id)
                                ->whereNull('leave_requests.deleted_at')
                                ->get();

                return view('management.leave.index')->with(['leaveRequests'=>$leaveRequests]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Leave Request'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {  
                $leaveRequests =  DB::table('leave_requests')
                                ->join('users', 'users.id', '=', 'leave_requests.created_by')
                                ->leftJoin('users as act', 'act.id', '=', 'leave_requests.acting_staff')
                                ->join('leave_conditions', 'leave_conditions.leave_type_id', '=', 'leave_requests.leave_type_id')
                                ->join('leave_types', 'leave_types.leave_type_id', '=', 'leave_requests.leave_type_id')
                                ->join('organizations', 'organizations.organization_id', '=', 'leave_requests.organization_id')
                                ->select('leave_requests.*','users.first_name','users.middle_name','users.last_name','leave_conditions.leave_allowance','leave_conditions.unit','leave_conditions.number_of_day','leave_types.leave_type_name','act.first_name as acting_first','act.middle_name as acting_middle','act.last_name as acting_last')
                                ->where('leave_requests.organization_id',$organization_id)
                                ->where('leave_requests.created_by',$user_id)
                                ->whereNull('leave_requests.deleted_at')
                                ->get();

                return view('management.leave.index')->with(['leaveRequests'=>$leaveRequests]);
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeLeaveRequest(Request $request)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Create Leave Request'))
        {
            $currentYear = now()->year;

            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $check_value = DB::select("SELECT user_id FROM leave_requests WHERE user_id = '$user_id' AND leave_year = '$currentYear' AND leave_condition_id = '$request->leave_condition_id'");

            if(sizeof($check_value) == 0)
            {
                $leaveTypes =  DB::table('leave_conditions')
                            ->select('leave_conditions.leave_type_id')
                            ->where('leave_conditions.leave_condition_id', '=',$request->leave_condition_id)
                            ->get();

                $start_date = Carbon::parse($request->proposal_start_date);
                $end_date = Carbon::parse($request->proposal_end_date);
                $yearsDifference = $start_date->diffInYears($end_date);

                $days = $start_date->diffInDays($end_date);

                if (auth()->user()->can('Staff Officer')) {
                    $permissions = 'Staff Officer';
                }
                else if(auth()->user()->can('Project Manager')) {
                    $permissions = 'Staff Officer';
                }
                else if(auth()->user()->can('Head of Department')) {
                    $permissions = 'Head of Department';
                }
                else if(auth()->user()->can('Accountant Officer')) {
                    $permissions = 'Staff Officer';
                }
                else if(auth()->user()->can('Chief Accountant')) {
                    $permissions = 'Staff Officer';
                }
                else if(auth()->user()->can('M&E Officer')) {
                    $permissions = 'Staff Officer';
                }
                else if(auth()->user()->can('Director')) {
                    $permissions = 'Director';
                }
                else if(auth()->user()->can('HR Officer')) {
                    $permissions = 'HR Officer';
                }
                else if(auth()->user()->can('Procurement Officer')) {
                    $permissions = 'Procurement Officer';
                }
                else{
                    $respose =[
                        'statusCode'=> 401
                    ];
                    return response()->json($respose);
                }
                
                $leaveRequestPaths = DB::table('leave_request_paths')
                                    ->select('leave_request_paths.leave_request_path_id', 'leave_request_paths.permision_name', 'leave_request_paths.sequence')
                                    ->where('leave_request_paths.permision_name', $permissions)
                                    ->get();

                if(sizeof($leaveRequestPaths) == 0){
                    
                    $respose =[
                        'statusCode'=> 401
                    ];
                    return response()->json($respose);
                }
                try
                {
                    
                    $leaveRequests = LeaveRequests::create([
                        'uuid' => Str::uuid(),
                        'leave_condition_id' => $request->leave_condition_id,
                        'leave_type_id' => $leaveTypes[0]->leave_type_id,
                        'proposal_start_date' => $request->proposal_start_date,
                        'proposal_end_date' => $request->proposal_end_date,
                        'duration_in_day' => $days,
                        'leave_year' => $currentYear,
                        'contact_on_leave' => $request->contact_on_live,
                        'organization_id' =>$organization_id,
                        'leave_request_path_id' =>$leaveRequestPaths[0]->leave_request_path_id,
                        'sequence' => $leaveRequestPaths[0]->sequence,
                        'permision_name' => $leaveRequestPaths[0]->permision_name,
                        'acting_staff' => $request->selectStaffId,
                        'user_id'=> $user_id,
                        'status' => Status::submitted->value,
                        'created_by' => $user_id
                    ]);

                    $leaveComments = LeaveComments::create([
                        'uuid' => Str::uuid(),
                        'leave_request_id' => $leaveRequests->leave_request_id,
                        'app_comment' => $request->app_comment,
                        'leave_request_path_id' => $leaveRequestPaths[0]->leave_request_path_id,
                        'sequence' => $leaveRequestPaths[0]->sequence,
                        'permision_name' => $leaveRequestPaths[0]->permision_name,
                        'status' => Status::submitted->value,
                        'created_by' => $user_id
                    ]);
            
                    $respose =[
                        'message'=> 'Leave Request Inserted Successfully',
                        'statusCode'=> 201
                    ];
                    return response()->json($respose);
                }
                catch (Exception $e){
                    return response()
                        ->json(['message' => $e->getMessage(),'statusCode'=> 500]);
                } 
            }
            else{
                $respose =[
                    'statusCode'=> 400
                ];
                return response()->json($respose);
            }
        }
        else{
             $respose =[
                    'statusCode'=> 401
                ];
                return response()->json($respose);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroyLeaveRequests($leave_request_id)
    {
        if(auth()->user()->can('Delete Leave Request'))
        { 
            $delete = LeaveRequests::find($leave_request_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Leave Request id Blocked Successfuly',
                'statusCode'=> 201
            ];

            return response()->json($successResponse);
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized !']);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function approvedLeaveRequest(Request $request)
    {
        $user_id = auth()->user()->id;

        if((auth()->user()->can('Approve Leave Request')) && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $leave_request_id = $request->leaveRequestId;
            $app_comment = $request->comment;

            $leaveRequest = LeaveRequests::where('leave_request_id', $leave_request_id)
                            ->whereNull('deleted_at')
                            ->get();
                           
            if(sizeof($leaveRequest) != 0)
            {
                $sequence =  $leaveRequest[0]->sequence;

                $nextPath =  $sequence + 1;

                $leaveRequestPaths =  DB::table('leave_request_paths')
                                        ->select('leave_request_paths.leave_request_path_id','leave_request_paths.sequence','leave_request_paths.permision_name')
                                        ->where('leave_request_paths.sequence',$nextPath)
                                        ->get();
                try
                { 
                    
                    if ($leaveRequestPaths[0]->permision_name === 'Head of Department' && auth()->user()->can('Head of Department')) {
                        $requestStatus = Status::head_department_approved->value;
                    } else if ($leaveRequestPaths[0]->permision_name === 'HR Officer' && auth()->user()->can('HR Officer')) {
                        $requestStatus = Status::hr_approved->value;
                    } else if ($leaveRequestPaths[0]->permision_name === 'Director' && auth()->user()->can('Director')) {
                        $requestStatus = Status::director_approved->value;
                    } else {
                        return response()->json(['statusCode' => 401]);
                    }
                    
                   $permision_name = $leaveRequestPaths[0]->permision_name;
                   $sequence =$leaveRequestPaths[0]->sequence;


                   DB::table('leave_requests')
                    ->where('leave_request_id', $leave_request_id)
                    ->whereNull('deleted_at')
                    ->update([
                        'leave_request_path_id' =>$leaveRequestPaths[0]->leave_request_path_id,
                        'sequence' => $leaveRequestPaths[0]->sequence,
                        'permision_name' => $leaveRequestPaths[0]->permision_name,
                        'status' => $requestStatus,
                    ]);

                    DB::table('leave_comments')
                    ->where('leave_request_id', $leave_request_id)
                    ->whereNull('deleted_at')
                    ->update([
                        'deleted_at' => \Carbon\Carbon::now(),
                    ]);

                    $leaveComments = LeaveComments::create([
                        'uuid' => Str::uuid(),
                        'leave_request_id' => $leave_request_id,
                        'app_comment' => $app_comment,
                        'leave_request_path_id' => $leaveRequestPaths[0]->leave_request_path_id,
                        'sequence' => $leaveRequestPaths[0]->sequence,
                        'permision_name' => $leaveRequestPaths[0]->permision_name,
                        'status' => $requestStatus,
                        'created_by' => $user_id
                    ]);

                    if($requestStatus === 'APPROVED_BY_DIRECTOR')
                    {
                        $leaveRequests = LeaveRequests::find($leave_request_id);

                        DB::table('users')
                        ->where('id', $leaveRequests->user_id)
                        ->whereNull('deleted_at')
                        ->update([
                            'deleted_at' => \Carbon\Carbon::now(),
                        ]);

                        DB::table('user_hierarchies')
                        ->where('user_id', $leaveRequests->user_id)
                        ->whereNull('deleted_at')
                        ->update([
                            'status' => Status::leaves->value,
                        ]);
                    }
                   
                    $respose =[
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose);
                }
                catch (Exception $e)
                {
                    $errorResponse = [
                        'statusCode'=> 500,
                        'error'=>$e->getMessage()
                    ];

                    return response()->json($errorResponse);
                }
            }
            else
            {
                dd('not authorized');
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
    public function denyLeaveRequest(Request $request)
    {
        $user_id = auth()->user()->id;

        if((auth()->user()->can('Denied Leave Request')) && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $leave_request_id = $request->leaveRequestId;
            $app_comment = $request->app_comment;

            $leaveRequest = LeaveRequests::where('leave_request_id', $leave_request_id)
                            ->whereNull('deleted_at')
                            ->get();
                            
            if(sizeof($leaveRequest) != 0)
            {
                $sequence =  $leaveRequest[0]->sequence;

                $nextPath =  $sequence + 1;

                $leaveRequestPaths =  DB::table('leave_request_paths')
                                        ->select('leave_request_paths.leave_request_path_id','leave_request_paths.sequence','leave_request_paths.permision_name')
                                        ->where('leave_request_paths.sequence',$nextPath)
                                        ->get();
                try
                {
                    if ($leaveRequestPaths[0]->permision_name === 'Head of Department' && auth()->user()->can('Head of Department')) {
                        $requestStatus = Status::head_department_denied->value;
                    } else if ($leaveRequestPaths[0]->permision_name === 'HR Officer' && auth()->user()->can('HR Officer')) {
                        $requestStatus = Status::hr_denied->value;
                    } else if ($leaveRequestPaths[0]->permision_name === 'Director' && auth()->user()->can('Director')) {
                        $requestStatus = Status::director_denied->value;
                    } else {
                        return response()->json(['statusCode' => 401]);
                    }
                    
                    $delete = LeaveRequests::find($leave_request_id);
                    $delete->delete();

                   $permision_name = $leaveRequestPaths[0]->permision_name;
                   $sequence =$leaveRequestPaths[0]->sequence;

                   $leaveRequests = LeaveRequests::create([
                        'uuid' => Str::uuid(),
                        'leave_condition_id' => $leaveRequest[0]->leave_condition_id,
                        'leave_type_id' => $leaveRequest[0]->leave_type_id,
                        'proposal_start_date' => $leaveRequest[0]->proposal_start_date,
                        'proposal_end_date' => $leaveRequest[0]->proposal_end_date,
                        'duration_in_day' => $leaveRequest[0]->duration_in_day,
                        'leave_year' => $leaveRequest[0]->leave_year,
                        'contact_on_leave' => $leaveRequest[0]->contact_on_leave,
                        'organization_id' =>$leaveRequest[0]->organization_id,
                        'leave_request_path_id' =>$leaveRequestPaths[0]->leave_request_path_id,
                        'sequence' => $leaveRequestPaths[0]->sequence,
                        'permision_name' => $leaveRequestPaths[0]->permision_name,
                        'user_id'=> $user_id,
                        'status' => $requestStatus,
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
    
}
