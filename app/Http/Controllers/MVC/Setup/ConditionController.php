<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\Condition;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Exception;
use DB;

class ConditionController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');

        $this->middleware('permission:View Condition|Create Condition|Create Condition|View Condition|Update Condition|Delete Condition', ['only' => ['index','create','store','show','edit','update','destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user_id = auth()->user()->id;
        if(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('View Condition'))
        {
            try
            {    
                $organizationDetails = new GeneralController();
                $organizationData =  $organizationDetails->getUserOrganizationDetails();

                $organization_id = $organizationData[0]->organization_id;

                $conditions =  DB::table('conditions')
                                    ->join('users', 'users.id', '=', 'conditions.created_by')
                                    ->select('conditions.*','users.first_name','users.last_name')
                                    ->where('conditions.organization_id',$organization_id)
                                    ->get();

                return view('management.condition.index')->with(['conditions'=>$conditions]);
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
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;

        if(auth()->user()->can('Create Condition') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $check_value = DB::select("
                        SELECT condition_name 
                        FROM conditions 
                        WHERE LOWER(condition_name) = LOWER(?) AND organization_id = ?", 
                        [$request->conditionsName, $organization_id]
                    );

            if(sizeof($check_value) == 0)
            {
                if($request->conditionUsed =="Yes"){
                    $for_software = true;
                }
                else{
                    $for_software = false;
                }

                try
                {
                    $condition = Condition::create([
                        'uuid' => Str::uuid(),
                        'condition_name' => $request->conditionName,
                        'condition_code' => $request->conditionCode,
                        'organization_id' => $organization_id,
                        'for_software'=> $for_software,
                        'created_by' => $user_id
                    ]);
            
                    $respose =[
                        'message'=> 'Condition Inserted Successfully',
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
    public function show($condition_id)
    {
        if(auth()->user()->can('Delete Condition'))
        {
            $user_id = auth()->user()->id;
            try{
                $condition = Condition::withTrashed()->find($condition_id);
                $condition->deleted_at  = null;
                $condition->update();

                $successResponse = [
                    'message'=>'Condition unBlock Successfuly',
                    'statusCode'=> 201
                ];

                return response()->json($successResponse); 
            }
            catch (Exception $e)
            {
                $errorResponse = [
                   'message'=>'Condition Server Error',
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
    public function edit($condition_id)
    {
        $user_id = auth()->user()->id;
        $organizations = [];

        if(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('Update Condition'))
        {
            $condition =  DB::table('conditions')
                                ->select('conditions.*')
                                ->where('conditions.condition_id',$condition_id)
                                ->get();

            $successResponse = [
                'message'=>'Condition Get Successfuly',
                'statusCode'=> 200
            ];

            return response()->json([$condition,$successResponse]);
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
    public function update(Request $request, $condition_id)
    {
        $user_id = auth()->user()->id;

        if(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('Update Condition'))
        {
            try
            {
                $condition = Condition::find($condition_id);
                $condition->condition_name = $request->conditionName;
                $condition->condition_code = $request->conditionCode;
                $condition->created_by = $user_id;
                $condition->update();

                $successResponse = [
                    'message'=>'Condition Update Successfuly',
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
    public function destroy($condition_id)
    {
        if(auth()->user()->can('Delete Condition'))
        { 
            $delete = Condition::find($condition_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Condition Blocked Successfuly',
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
