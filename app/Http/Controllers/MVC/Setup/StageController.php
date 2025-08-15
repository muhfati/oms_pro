<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\Stages;
use App\Models\StageStatuses;
use App\Imports\StageImport;
use App\Imports\StageStatusImport;
use App\Imports\StatusImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;
use Exception;
use Validator;
use DB;

class StageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:View Stage|Create Stage|View Stage|Update Stage|Delete Stage', ['only' => ['index','store','show','update','destroy']]);
    }

    public function index()
    {
        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('View Stage'))
        {
            $stageStatus =  DB::table('stages')
                                ->join('users', 'users.id', '=', 'stages.created_by')
                                ->join('stage_statuses', 'stage_statuses.stage_id', '=', 'stages.stage_id')
                                ->join('statuses', 'statuses.status_id', '=', 'stage_statuses.status_id')
                                ->select('stages.*','statuses.status_code','statuses.status_name','users.first_name','users.last_name')
                                ->where('statuses.status_code','!=','COMPLETED')
                                ->get();

            return view('management.stage.index')->with(['stageStatus'=>$stageStatus]);
        }
        else{
            return Redirect::back()->with(['error' => 'Unauthorized !']);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //    
    }

    public function store(Request $request)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->hasRole('ROLE ADMIN') && $request->upload_excel){

            $this->validate($request, [
                'upload_excel' => 'required|min:3'
            ]);

            try{
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new StageImport,request()->file('upload_excel'));
                $data = Excel::import(new StatusImport,request()->file('upload_excel'));
                $data = Excel::import(new StageStatusImport,request()->file('upload_excel'));
               
                $respose =[
                    'statusCode'=> 201
                ];

                return response()->json($respose);
            }
            catch (ValidationException $e) {
                $failures = $e->failures();
                $errorResponse = [
                    'statusCode' => 422,
                    'errors' => [],
                ];
            
                foreach ($failures as $failure) {
                    $errorResponse['errors'][] = [
                        'row' => $failure->row(),          // Row number with error
                        'attribute' => $failure->attribute(), // Column name
                        'errors' => $failure->errors(),    // Error messages
                    ];
                }
            
                return response()->json($errorResponse);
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
        else if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->hasRole('ROLE NATIONAL') || auth()->user()->can('Create Stage'))
        {
            $this->validate($request, [
                'stages_name' => 'required|min:3'
            ]);
           
            try
            {
                $stages = Stages::create([
                    'uuid' => Str::uuid(),
                    'stage_name' => $request->stageName,
                    'stage_code' => $request->stageCode,
                    'created_by' => $user_id
                ]);

                foreach($request->status_id as $status_id) 
                {
                    $stageStatuses = StageStatuses::create([ 
                        'uuid' => Str::uuid(),
                        'stage_id' => $stages->stage_id,
                        'status_id' =>$request->statusId,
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
        else{
            $errorResponse = [
                'statusCode'=> 401,
            ];

            return response()->json($errorResponse);
        }
    }

    public function show(string $stage_id)
    {
        // if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->hasRole('ROLE NATIONAL') || auth()->user()->can('View Stage'))
        // {
        //     $stages = DB::table('stages')
        //                         ->select('stages.*')
        //                         ->where('stages.stage_id', '=',$stage_id)
        //                         ->get();

        //     if (sizeof($stages) > 0)
        //     {

        //         $stage_statuses = DB::table('stage_statuses')
        //                                 ->join('stages', 'stages.stage_id', '=', 'stage_statuses.stage_id')
        //                                 ->join('statuses', 'statuses.status_id', '=', 'stage_statuses.status_id')
        //                                 ->select('stages.stage_id', 'stages.uuid', 'stages.stages_name', 'stages.created_by', 'stages.created_at', 'stages.updated_at', 'statuses.status_id', 'statuses.status_name')
        //                                 ->where('stage_statuses.stage_id', $stage_id)
        //                                 ->whereNull('stage_statuses.deleted_at')
        //                                 ->get();

        //         $stageStatus = [];

        //         foreach ($stage_statuses as $type) {
        //             $stageStatus[$type->stage_id]['stage_id'] = $type->stage_id;
        //             $stageStatus[$type->stage_id]['uuid'] = $type->uuid;
        //             $stageStatus[$type->stage_id]['stages_name'] = $type->stages_name;
        //             $stageStatus[$type->stage_id]['created_by'] = $type->created_by;
        //             $stageStatus[$type->stage_id]['deleted_at'] = null;
        //             $stageStatus[$type->stage_id]['created_at'] = $type->created_at;
        //             $stageStatus[$type->stage_id]['updated_at'] = $type->updated_at;
                    
        //             $stageStatus[$type->stage_id]['status'][] = [
        //                 'status_id' => $type->status_id,
        //                 'status_name' => $type->status_name,
        //                 'isSelected' => true
        //             ];
        //         }

        //         $responseData = [
        //             'data' => array_values($stageStatus),
        //             'statusCode' => 200
        //         ];

        //         return response()->json($responseData);

        //     }else{
        //         return response()
        //         ->json(['message' => 'No Stage Found','statusCode'=> 400]);
        //     }
        // }
        // else{
        //     return response()
        //         ->json(['message' => 'unAuthenticated','statusCode'=> 401]);
        // }

        if(auth()->user()->can('Delete View Stage'))
        {
            $user_id = auth()->user()->id;
            try{
                $stages = Stages::withTrashed()->find($stage_id);
                $stages->deleted_at  = null;
                $stages->update();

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
     */
    public function edit(string $id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Update View Stage'))
        {
            $statuses =  DB::table('statuses')
                                ->select('statuses.fund_source_type_id','statuses.type_name')
                                ->get();

            $stages =  DB::table('stages')
                                ->join('stage_statuses', 'stage_statuses.stage_id', '=', 'stages.stage_id')
                                ->join('statuses', 'statuses.status_id', '=', 'stage_statuses.status_id')
                                ->select('stages.*','statuses.status_name')
                                ->where('stages.stage_id',$stage_id)
                                ->get();

            $successResponse = [
                'statusCode'=> 200
            ];

            return response()->json([$stages,$statuses,$successResponse]);
        }
        else{
            return Redirect::back()->with(['error' => 'Unauthorized !']);
        }
    }

    public function update(Request $request, string $stage_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Update Stage'))
        {
            $check_value = DB::select("SELECT stage_name FROM stages WHERE LOWER(stage_name) = LOWER('$request->stageName')");
            if(sizeof($check_value) != 0)
            {
                $respose =[
                    'statusCode'=> 400
                ];

                return response()->json($respose);
            }

            try
            {
                $stages = Stages::find($stage_id);
                $stages->stage_name  = $request->stageName;
                $stages->stage_code  = $request->stageCode;
                $stages->created_by = $user_id;
                $stages->update();

                $stage_statuses = DB::table('stage_statuses')
                                        ->where('stage_id', $stage_id)
                                        ->update([
                                            'deleted_at' => \Carbon\Carbon::now(),
                                        ]);

                foreach($request->status_id as $status) 
                {
                    $stageStatuses = StageStatuses::find($stage_id);
                    $stageStatuses->stage_id  = $stage_id;
                    $stageStatuses->status_id = $status->statusId;
                    $stageStatuses->update();    
                }

                $respose =[
                    'statusCode'=> 201
                ];

                return response()->json($respose);
            }
            catch (Exception $e)
            {
                return response()
                    ->json(['message' => 'Internal server error','statusCode'=> 500,'error'=>$e->getMessage()]);
            }
        }
        else{
            return response()
                ->json(['message' => 'unAuthenticated','statusCode'=> 401]);
        }
    }

    public function destroy(string $stage_id)
    {
        if(auth()->user()->can('Delete Stage'))
        { 
            $delete = Stages::find($stage_id);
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
