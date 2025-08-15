<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\LeaveTypes;
use App\Models\LeaveConditions;
use App\Models\LeaveRequestPaths;
use App\Models\UserHierarchy;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\LeaveTypesImport;
use Illuminate\Support\Str;
use Exception;
use DB;

class LeaveTypeController extends Controller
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
        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('View Leave Type'))
        {
            try
            {    
                $leaveTypes =  DB::table('leave_types')
                                    ->leftJoin('leave_conditions', 'leave_conditions.leave_type_id', '=', 'leave_types.leave_type_id')
                                    ->join('users', 'users.id', '=', 'leave_types.created_by')
                                    ->select('leave_types.*','users.first_name','users.last_name','leave_conditions.leave_allowance','leave_conditions.number_of_day','leave_conditions.unit','leave_conditions.leave_condition_id')
                                    ->get();

                return view('management.leaveType.index')->with(['leaveTypes'=>$leaveTypes]);
            }
            catch (Exception $e)
            {
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized !']);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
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

        if(auth()->user()->hasRole('ROLE ADMIN') && $request->upload_excel)
        {
            try{
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new LeaveTypesImport,request()->file('upload_excel'));

                $respose =[
                    'message'=> 'Leave Type Inserted Successfully',
                    'statusCode'=> 201
                ];
                return response()->json($respose);
            }
            catch (Exception $e)
            {
                return response()
                    ->json(['message' => $e->getMessage(),'statusCode'=> 500]);
            }
        }
        else if(auth()->user()->can('Create Leave Type'))
        {
            $leave_path = $request->input('leave_path');

            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $check_value = DB::select("SELECT condition_name FROM leave_conditions WHERE leave_type_id = '$request->leave_type_id' AND number_of_day = '$request->number_of_day'");

            if(sizeof($check_value) == 0)
            {
                try
                {
                    // $leaveTypes = LeaveTypes::create([
                    //     'uuid' => Str::uuid(),
                    //     'leave_type_name' => $request->leaveTypeName,
                    //     'leave_type_code' => $request->leaveTypeCode,
                    //     'created_by' => $user_id
                    // ]);

                    $leaveConditions = LeaveConditions::create([
                        'uuid' => Str::uuid(),
                        'condition_name' => $request->condition_name,
                        'leave_allowance' => $request->leave_allowance,
                        'unit' => $request->si_unit,
                        'number_of_day' => $request->number_of_day,
                        'leave_type_id' => $request->leave_type_id,
                        'organization_id' =>$organization_id,
                        'created_by' => $user_id
                    ]);

                    foreach ($leave_path as $index => $value) 
                    {
                        $leaveRequestPaths = LeaveRequestPaths::create([
                            'uuid' => Str::uuid(),
                            'leave_type_id' => $request->leave_type_id,
                            'permision_name' => $value,
                            'sequence' =>$index,
                            'created_by' => $user_id
                        ]);
                    }
            
                    $respose =[
                        'message'=> 'Leave Type Inserted Successfully',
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
            $errorResponse = [
                'statusCode'=> 401,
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
    public function show($leave_type_id)
    {
        if(auth()->user()->can('Delete Leave Type'))
        {
            $user_id = auth()->user()->id;
            try{
                $leaveTypes = LeaveTypes::withTrashed()->find($leave_type_id);
                $leaveTypes->deleted_at  = null;
                $leaveTypes->update();

                $successResponse = [
                    'message'=>'Leave Type unBlock Successfuly',
                    'statusCode'=> 201
                ];

                return response()->json($successResponse); 
            }
            catch (Exception $e)
            {
                $errorResponse = [
                   'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=>$e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else{
            $errorResponse = [
                'statusCode'=> 401,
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
    public function edit($leave_type_id)
    {
        $user_id = auth()->user()->id;
        $organizations = [];

        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Update Leave Type'))
        {
            $leaveTypes =  DB::table('leave_types')
                                ->select('leave_types.*')
                                ->where('leave_types.leave_type_id',$leave_type_id)
                                ->get();

            $successResponse = [
                'message'=>'Leave Type Get Successfuly',
                'statusCode'=> 200
            ];

            return response()->json([$leaveTypes,$successResponse]);
        }
        else{
            $errorResponse = [
                'statusCode'=> 401,
            ];

            return response()->json($errorResponse);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $leave_type_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Update Leave Type'))
        {
            try
            {
                $leaveTypes = LeaveTypes::find($leave_type_id);
                $leaveTypes->leave_type_name = $request->leaveTypeName;
                $leaveTypes->leave_type_code = $request->leaveTypeCode;
                $leaveTypes->created_by = $user_id;
                $leaveTypes->update();

                $leaveConditions = DB::table('leave_conditions')
                                    ->where('leave_type_id', $leave_type_id)
                                    ->whereNull('deleted_at')
                                    ->update([
                                        'condition_name' => $request->leaveTypeName,
                                        'leave_allowance' => $request->leaveTypeCode,
                                        'unit' => $request->unit,
                                        'number_of_day' => $request->numberOfDay,
                                        'leave_type_id'=> 0,
                                        'created_by' => $user_id
                                    ]);

                $successResponse = [
                    'message'=>'Leave Type Update Successfuly',
                    'statusCode'=> 201
                ];

                return response()->json($successResponse);
            }
            catch (Exception $e)
            {
                 $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=>$e->getMessage()
                ];
                return response()->json($errorResponse);
            } 
        }else{
            $errorResponse = [
                'statusCode'=> 401,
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
    public function destroy($leave_type_id)
    {
        if(auth()->user()->can('Delete Leave Type'))
        { 
            $delete = LeaveTypes::find($leave_type_id);
            $delete->delete();

            $leaveConditions = DB::table('leave_conditions')
                                ->where('leave_type_id', $leave_type_id)
                                ->whereNull('deleted_at')
                                ->update([
                                    'deleted_at' => \Carbon\Carbon::now()
                                ]);

            $successResponse = [
                'message'=>'Leave Type Blocked Successfuly',
                'statusCode'=> 201
            ];

            return response()->json($successResponse);
        }
        else{
            $errorResponse = [
                'statusCode'=> 401,
            ];

            return response()->json($errorResponse);
        }
    }
}
