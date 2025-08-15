<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProjectTypeImport;
use App\Models\ProjectType;
use Illuminate\Support\Str;
use Exception;
use Validator;
use DB;

class ProjectTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:View Project Type|Create Project Type|View Project Type|Update Project Type|Delete Project Type', ['only' => ['index','store','show','update','destroy']]);
    }

    public function index()
    {
        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('View Project Type'))
        {
            $projectTypes = DB::table('project_types')
                                ->join('users', 'users.id', '=', 'project_types.created_by')
                                ->select('project_types.*','users.first_name','users.last_name')
                                ->get();

            return view('management.projectType.index')->with(['projectTypes'=>$projectTypes]);
                            
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized']);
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
        if((auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->hasRole('ROLE NATIONAL')) && $request->upload_excel)
        {
            try{
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new ProjectTypeImport,request()->file('upload_excel'));
                $respose =[
                    'statusCode'=> 201
                ];
                return response()->json($respose);
            }
            catch (Exception $e)
            {
                return response()
                    ->json(['message' => 'Internal server error','statusCode'=> 500 ,'error'=> $e->getMessage()]);
            }
            
        }
        else if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Create Project Type'))
        {
             $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $check_value = DB::select("
                        SELECT proj_type_name 
                        FROM project_types 
                        WHERE LOWER(proj_type_name) = LOWER(?) AND organization_id = ?", 
                        [$request->projTypeName, $organization_id]
                    );

            if(sizeof($check_value) == 0)
            {
                try{
                    $projectType = ProjectType::create([ 
                        'uuid' => Str::uuid(),
                        'proj_type_name' => $request->projTypeName,
                        'proj_type_code' => $request->projTypeCode,
                        'created_by' => $user_id
                    ]);
            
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
            else
            {
                $errorResponse = [
                    'statusCode'=> 400,
                ];
    
                return response()->json($errorResponse);
            }
            
        }
        else{
            return response()
                ->json(['message' => 'unAuthenticated','statusCode'=> 401]);
        }
    }

    public function show(string $proj_type_id)
    {
        if(auth()->user()->can('Delete Project Type'))
        {
            $user_id = auth()->user()->id;
            try{
                $projectType = ProjectType::withTrashed()->find($proj_type_id);
                $projectType->deleted_at  = null;
                $projectType->update();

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
    public function edit(string $proj_type_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Update Project Type'))
        {
            $projectType = DB::table('project_types')
                            ->select('project_types.*')
                            ->where('project_types.proj_type_id',$proj_type_id)
                            ->get();

            $successResponse = [
                'statusCode'=> 200
            ];

            return response()->json([$projectType,$successResponse]);
        }
        else{
            return Redirect::back()->with(['error' => 'Unauthorized !']);
        }
    }

    public function update(Request $request, string $proj_type_id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Update Project Type'))
        {
            try{
                $projectType = ProjectType::find($proj_type_id);
                $projectType->proj_type_name  = $request->projTypeName;
                $projectType->created_by  = $user_id;
                $projectType->update();
        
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

    public function destroy(string $proj_type_id)
    {
        if(auth()->user()->can('Delete Project Type'))
        { 
            $delete = ProjectType::find($proj_type_id);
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
