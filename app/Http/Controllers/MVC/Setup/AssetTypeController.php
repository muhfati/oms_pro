<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\AssetType;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Exception;
use DB;

class AssetTypeController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');

        $this->middleware('permission:View Asset Type|Create Asset Type|Create Asset Type|View Asset Type|Update Asset Type|Delete Asset Type', ['only' => ['index','create','store','show','edit','update','destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('View Asset Type'))
        {
            try
            {    
                $assetTypes =  DB::table('asset_types')
                                    ->join('users', 'users.id', '=', 'asset_types.created_by')
                                    ->select('asset_types.*','users.first_name','users.last_name')
                                    ->get();

                return view('management.assetType.index')->with(['assetTypes'=>$assetTypes]);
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

        if(auth()->user()->can('Create Asset Type') && auth()->user()->hasRole('ROLE ADMIN'))
        {
            $check_value = DB::select("
                        SELECT type_name 
                        FROM asset_types 
                        WHERE LOWER(type_name) = LOWER(?)", 
                        [$request->assetTypeName]
                    );

            if(sizeof($check_value) == 0)
            {
                try
                {
                    $assetType = AssetType::create([
                        'uuid' => Str::uuid(),
                        'type_name' => $request->assetTypeName,
                        'type_code' => $request->assetTypeCode,
                        'created_by' => $user_id
                    ]);
            
                    $respose =[
                        'message'=> 'Asset Type Inserted Successfully',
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
    public function show($asset_type_id)
    {
        if(auth()->user()->can('Delete Asset Type'))
        {
            $user_id = auth()->user()->id;
            try{
                $AssetType = AssetType::withTrashed()->find($asset_type_id);
                $AssetType->deleted_at  = null;
                $AssetType->update();

                $successResponse = [
                    'message'=>'Asset Type unBlock Successfuly',
                    'statusCode'=> 201
                ];

                return response()->json($successResponse); 
            }
            catch (Exception $e)
            {
                $errorResponse = [
                   'message'=>'Asset Type Server Error',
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
    public function edit($asset_type_id)
    {
        $user_id = auth()->user()->id;
        $organizations = [];

        if(auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('Update Asset Type'))
        {
            $assetType =  DB::table('asset_types')
                                ->select('asset_types.*')
                                ->where('asset_types.asset_type_id',$asset_type_id)
                                ->get();

            $successResponse = [
                'message'=>'Asset Type Get Successfuly',
                'statusCode'=> 200
            ];

            return response()->json([$assetType,$successResponse]);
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
    public function update(Request $request, $asset_type_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Update Asset Type'))
        {
            try
            {
                $assetType = AssetType::find($asset_type_id);
                $assetType->type_name = $request->assetTypeName;
                $assetType->type_code = $request->assetTypeCode;
                $assetType->created_by = $user_id;
                $assetType->update();

                $successResponse = [
                    'message'=>'Asset Type Update Successfuly',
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
    public function destroy($asset_type_id)
    {
        if(auth()->user()->can('Delete Asset Type'))
        { 
            $delete = AssetType::find($asset_type_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Asset Type Blocked Successfuly',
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
