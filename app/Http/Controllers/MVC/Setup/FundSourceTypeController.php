<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\FundSourceTypes;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\FundSourceTypeImport;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Exception;
use DB;

class FundSourceTypeController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');

        $this->middleware('permission:View Fund Source Type|Create Fund Source Type|Create Fund Source Type|View Fund Source Type|Update Fund Source Type|Delete Fund Source Type', ['only' => ['index','create','store','show','edit','update','destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('View Fund Source Type'))
        {
            try
            {    
                $fundSourceTypes =  DB::table('fund_source_types')
                                    ->join('users', 'users.id', '=', 'fund_source_types.created_by')
                                    ->select('fund_source_types.*','users.first_name','users.last_name')
                                    ->get();

                return view('management.fundSourceType.index')->with(['fundSourceTypes'=>$fundSourceTypes]);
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

        if(auth()->user()->hasRole('ROLE ADMIN') && $request->upload_excel)
        {
            try{
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new FundSourceTypeImport,request()->file('upload_excel'));

                $respose =[
                    'message'=> 'Fund Source Type Inserted Successfully',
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
        else if(auth()->user()->can('Create Fund Source Type'))
        {
             $check_value = DB::select("
                        SELECT type_name 
                        FROM fund_source_types 
                        WHERE LOWER(type_name) = LOWER(?)", 
                        [$request->fundSourceTypeName]
                    );

            if(sizeof($check_value) == 0)
            {
                try
                {
                    $bank = FundSourceTypes::create([
                        'uuid' => Str::uuid(),
                        'type_name' => $request->fundSourceTypeName,
                        'type_name_code' => $request->fundSourceTypeCode,
                        'created_by' => $user_id
                    ]);
            
                    $respose =[
                        'message'=> 'Fund Source Type Inserted Successfully',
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
    public function show($fund_source_type_id)
    {
        if(auth()->user()->can('Delete Fund Source Type'))
        {
            $user_id = auth()->user()->id;
            try{
                $fundSourceTypes = FundSourceTypes::withTrashed()->find($fund_source_type_id);
                $fundSourceTypes->deleted_at  = null;
                $fundSourceTypes->update();

                $successResponse = [
                    'message'=>'Fund Source Type unBlock Successfuly',
                    'statusCode'=> 201
                ];

                return response()->json($successResponse); 
            }
            catch (Exception $e)
            {
                $errorResponse = [
                   'message'=>'Fund Source Type Server Error',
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
    public function edit($fund_source_type_id)
    {
        $user_id = auth()->user()->id;
        $organizations = [];

        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Update Fund Source Type'))
        {
            $fundSourceTypes =  DB::table('fund_source_types')
                                ->select('fund_source_types.*')
                                ->where('fund_source_types.fund_source_type_id',$fund_source_type_id)
                                ->get();

            $successResponse = [
                'message'=>'Fund Source Type Get Successfuly',
                'statusCode'=> 200
            ];

            return response()->json([$fundSourceTypes,$successResponse]);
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
    public function update(Request $request, $fund_source_type_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Update Fund Source Type'))
        {
            try
            {
                $fundSourceTypes = FundSourceTypes::find($fund_source_type_id);
                $fundSourceTypes->type_name = $request->fundSourceTypeName;
                $fundSourceTypes->type_name_code = $request->fundSourceTypeCode;
                $fundSourceTypes->created_by = $user_id;
                $fundSourceTypes->update();

                $successResponse = [
                    'message'=>'Fund Source Type Update Successfuly',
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
    public function destroy($fund_source_type_id)
    {
        if(auth()->user()->can('Delete Fund Source Type'))
        { 
            $delete = FundSourceTypes::find($fund_source_type_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Fund Source Type Blocked Successfuly',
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
