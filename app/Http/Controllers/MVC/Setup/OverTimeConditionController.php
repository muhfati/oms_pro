<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\UploadType;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\OverTimeConditionImport;
use App\Models\UserHierarchy;
use Illuminate\Support\Str;
use Exception;
use DB;

class OverTimeConditionController extends Controller
{

    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');

        $this->middleware('permission:View Over Time Condition|Create Over Time Condition|Create Over Time Condition|View Over Time Condition|Update Over Time Condition|Update Over Time Condition|Delete Over Time Condition', ['only' => ['index','create','store','show','edit','update','destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('View Over Time Condition'))
        {
            try
            {    
                $overTimeConditions =  DB::table('over_time_conditions')
                                    ->join('users', 'users.id', '=', 'over_time_conditions.created_by')
                                    ->select('over_time_conditions.*','users.first_name','users.last_name')
                                    ->get();

                return view('management.overTimeCondition.index')->with(['overTimeConditions'=>$overTimeConditions]);
            }
            catch (Exception $e){
                dd($e->getMessage());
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

        if(auth()->user()->can('Create Over Time Condition') && $request->file('upload_excel'))
        {
            try
            {
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new OverTimeConditionImport,request()->file('upload_excel'));

                $respose =[
                    'statusCode'=> 201
                ];

                return response()->json($respose);
            }
            catch (Exception $e)
            {
                $errorResponse = [
                    'statusCode'=> 500,
                    'error'=>$e->failures()
                ];

                return response()->json($errorResponse);
            } 
        }
        else if(auth()->user()->can('Create Over Time Condition') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $abraviation = $organizationData[0]->abraviation;

            $check_value = DB::select("
                        SELECT over_time_code 
                        FROM over_time_conditions 
                        WHERE LOWER(over_time_code) = LOWER(?) AND organization_id = ?", 
                        [$request->overTimeCode, $organization_id]
                    );

            if(sizeof($check_value) == 0)
            {
                try
                {
                    $overTimeCondition = OverTimeCondition::create([
                        'uuid' => Str::uuid(),
                        'over_time_code' => $request->overTimeCode,
                        'over_time_percentage' => $request->overTimePercentage,
                        'over_time_hour' => $request->overTimeHour,
                        'organization_id' => $organization_id,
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
            }else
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
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($over_time_condition_id)
    {
        if(auth()->user()->can('Delete Over Time Condition'))
        {
            $user_id = auth()->user()->id;
            try{
                $overTimeCondition = OverTimeCondition::withTrashed()->find($over_time_condition_id);
                $overTimeCondition->deleted_at  = null;
                $overTimeCondition->update();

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
    public function edit($over_time_condition_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Update Over Time Condition'))
        {
            $overTimeCondition =  DB::table('over_time_conditions')
                                ->select('over_time_conditions.*')
                                ->where('over_time_conditions.over_time_condition_id',$over_time_condition_id)
                                ->get();

            $successResponse = [
                'statusCode'=> 200
            ];

            return response()->json([$overTimeCondition,$successResponse]);
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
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
    public function update(Request $request, $id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Update Upload Type'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            try{
                $overTimeCondition = OverTimeCondition::find($upload_type_id);
                $overTimeCondition->over_time_code  = $request->overTimeCode;
                $overTimeCondition->over_time_percentage  = $request->overTimePercentage;
                $overTimeCondition->over_time_hour  = $request->overTimeHour;
                $overTimeCondition->created_by  = $user_id;
                $overTimeCondition->update();
        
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
    public function destroy($over_time_condition_id)
    {
        if(auth()->user()->can('Delete Over Time Condition'))
        { 
            $delete = OverTimeCondition::find($over_time_condition_id);
            $delete->delete();

            $successResponse = [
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
