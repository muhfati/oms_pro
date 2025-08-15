<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Validators\ValidationException;
use App\Models\DepreciationType;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\DepreciationTypeImport;
use App\Models\UserHierarchy;
use Illuminate\Support\Str;
use Exception;
use DB;

class DepreciationTypeController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:View Depreciation Type|Create Depreciation Type|Create Depreciation Type|View Depreciation Type|Update Depreciation Type|Delete Depreciation Type', ['only' => ['index','create','store','show','edit','update','destroy']]);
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
                $depreciationTypes =  DB::table('depreciation_types')
                                    ->join('users', 'users.id', '=', 'depreciation_types.created_by')
                                    ->select('depreciation_types.*','users.first_name','users.last_name')
                                    ->get();

                return view('management.depreciationType.index')->with(['depreciationTypes'=>$depreciationTypes]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Depreciation Type'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $depreciationTypes =  DB::table('depreciation_types')
                                    ->join('users', 'users.id', '=', 'depreciation_types.created_by')
                                    ->select('depreciation_types.*','users.first_name','users.last_name')
                                    ->get();

                return view('management.depreciationType.index')->with(['depreciationTypes'=>$depreciationTypes]);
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

        if(auth()->user()->can('Create Depreciation Type') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $check_value = DB::select("
                        SELECT depreciation_name 
                        FROM depreciation_types 
                        WHERE LOWER(depreciation_name) = LOWER(?) AND organization_id = ?", 
                        [$request->depreciationName, $organization_id]
                    );

            if(sizeof($check_value) == 0)
            {
                try
                {
                    $depreciationType = DepreciationType::create([
                        'uuid' => Str::uuid(),
                        'depreciation_name' => $request->depreciationName,
                        'description' => $request->description,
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
            // return response()
            //     ->json(['message' => 'You are not authorized','statusCode'=> 401]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($depreciation_type_id)
    {
        if(auth()->user()->can('Delete Depreciation Type'))
        {
            $user_id = auth()->user()->id;
            try{
                $depreciationType = DepreciationType::withTrashed()->find($depreciation_type_id);
                $depreciationType->deleted_at  = null;
                $depreciationType->update();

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
    public function edit($depreciation_type_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Update Depreciation Type'))
        {
            $depreciationTypes =  DB::table('depreciation_types')
                                ->select('depreciation_types.*')
                                ->where('depreciation_types.depreciation_type_id',$depreciation_type_id)
                                ->get();

            $successResponse = [
                'statusCode'=> 200
            ];

            return response()->json([$depreciationTypes,$successResponse]);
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
    public function update(Request $request, $depreciation_type_id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Update Depreciation Type'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            try{
                $depreciationType = DepreciationType::find($depreciation_type_id);
                $depreciationType->depreciation_name  = $request->depreciationName;
                $depreciationType->description  = $request->description;
                $depreciationType->created_by  = $user_id;
                $depreciationType->update();
        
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
    public function destroy($depreciation_type_id)
    {
        if(auth()->user()->can('Delete Depreciation Type'))
        { 
            $delete = DepreciationType::find($depreciation_type_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Depreciation Type Blocked Successfuly',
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
