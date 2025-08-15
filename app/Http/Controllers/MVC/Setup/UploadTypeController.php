<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\UploadType;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\UploadTypeImport;
use App\Models\UserHierarchy;
use Illuminate\Support\Str;
use Exception;
use DB;

class UploadTypeController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:View Upload Type|Create Upload Type|Create Upload Type|View Upload Type|Update Upload Type|Delete Upload Type', ['only' => ['index','create','store','show','edit','update','destroy']]);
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
                $uploadTypes =  DB::table('upload_types')
                                    ->join('users', 'users.id', '=', 'upload_types.created_by')
                                    ->leftJoin('organizations', 'organizations.organization_id', '=', 'upload_types.organization_id')
                                    ->select('upload_types.*','users.first_name','users.last_name','users.id','organizations.organization_name')
                                    ->where('upload_types.for_all',true)
                                    ->get();
                                    
                return view('management.uploadType.index')->with(['uploadTypes'=>$uploadTypes]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Upload Type'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $uploadTypes =  DB::table('upload_types')
                                    ->join('users', 'users.id', '=', 'upload_types.created_by')
                                    ->leftJoin('organizations', 'organizations.organization_id', '=', 'upload_types.organization_id')
                                    ->select('upload_types.*','users.first_name','users.last_name','users.id','organizations.organization_name')
                                    ->where('upload_types.organization_id',$organization_id)
                                    // ->where('upload_types.for_all',true)
                                    ->get();

                return view('management.uploadType.index')->with(['uploadTypes'=>$uploadTypes]);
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

        if(auth()->user()->can('Create Upload Type') && $request->file('upload_excel'))
        {
            try
            {
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new UploadTypeImport,request()->file('upload_excel'));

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
        else if(auth()->user()->can('Create Upload Type') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $abraviation = $organizationData[0]->abraviation;

            $check_value = DB::select("SELECT upload_name FROM upload_types WHERE LOWER(upload_name) = LOWER('$request->uploadTypeName') AND organization_id = '$organization_id'");

            if(sizeof($check_value) == 0)
            {
                try
                {
                    $uploadType = UploadType::create([
                        'uuid' => Str::uuid(),
                        'upload_name' => $request->uploadTypeName,
                        'upload_code' => $request->uploadTypeCode,
                        'organization_id' => $organization_id,
                        'for_all' => $request->uploadTypeUsed,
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
    public function show($upload_type_id)
    {
        if(auth()->user()->can('Delete Upload Type'))
        {
            $user_id = auth()->user()->id;
            try{
                $uploadType = UploadType::withTrashed()->find($upload_type_id);
                $uploadType->deleted_at  = null;
                $uploadType->update();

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
    public function edit($upload_type_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Update Upload Type'))
        {
            $uploadTypes =  DB::table('upload_types')
                                ->select('upload_types.*')
                                ->where('upload_types.upload_type_id',$upload_type_id)
                                ->get();

            $successResponse = [
                'statusCode'=> 200
            ];

            return response()->json([$uploadTypes,$successResponse]);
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
    public function update(Request $request, $upload_type_id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Update Upload Type'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            try{
                $uploadType = UploadType::find($upload_type_id);
                $uploadType->upload_name  = $request->edituploadTypeName;
                $uploadType->upload_code  = $request->edituploadTypeCode;
                $uploadType->created_by  = $user_id;
                $uploadType->update();
        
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
    public function destroy($upload_type_id)
    {
        if(auth()->user()->can('Delete Upload Type'))
        { 
            $delete = uploadType::find($upload_type_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Upload Type Blocked Successfuly',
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
