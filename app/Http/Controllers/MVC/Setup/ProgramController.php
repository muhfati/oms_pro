<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Validators\ValidationException;
use App\Models\Program;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProgramImport;
use Illuminate\Support\Str;
use Exception;
use DB;

class ProgramController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:View Program|Create Program|Create Program|View Program|Update Program|Delete Program', ['only' => ['index','create','store','show','edit','update','destroy']]);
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
                $programs =  DB::table('programs')
                                    ->join('users', 'users.id', '=', 'programs.created_by')
                                    ->join('organizations', 'organizations.organization_id', '=', 'programs.organization_id')
                                    ->select('programs.*','users.first_name','users.last_name','organizations.organization_name')
                                    ->get();

                return view('management.program.index')->with(['programs'=>$programs]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Program'))
        {
            
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $programs =  DB::table('programs')
                                    ->join('users', 'users.id', '=', 'programs.created_by')
                                    ->join('organizations', 'organizations.organization_id', '=', 'programs.organization_id')
                                    ->select('programs.*','users.first_name','users.last_name','organizations.organization_name')
                                    ->where('programs.organization_id',$organization_id)
                                    ->get();

                return view('management.program.index')->with(['programs'=>$programs]);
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

        if(auth()->user()->can('Create Program') && $request->file('upload_excel'))
        {
            try
            {
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new ProgramImport,request()->file('upload_excel'));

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
        else if(auth()->user()->can('Create Program') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $check_value = DB::select("
                        SELECT program_name 
                        FROM programs 
                        WHERE LOWER(program_name) = LOWER(?) AND organization_id = ?", 
                        [$request->programName, $organization_id]
                    );

            if(sizeof($check_value) == 0)
            {
                try
                {
                    $program = Program::create([
                        'uuid' => Str::uuid(),
                        'program_name' => $request->programName,
                        'description' => $request->description,
                        'parent_id' => $request->parentId,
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
             dd(auth()->user()->can('Create Program'));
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
    public function show($programs_id)
    {
        if(auth()->user()->can('Delete Program'))
        {
            $user_id = auth()->user()->id;
            try{
                $program = Program::withTrashed()->find($programs_id);
                $program->deleted_at  = null;
                $program->update();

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
    public function edit($programs_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Update Program'))
        {

            $programs =  DB::table('programs')
                        ->leftJoin('programs as p', 'programs.parent_id', '=', 'p.programs_id')
                        ->select('programs.*','p.programs_id as program_parent_id','p.program_name as parent_name')
                        ->where('programs.programs_id',$programs_id)
                        ->get();

            $parentPrograms = DB::table('programs')
                            ->select('programs.programs_id','programs.program_name')
                            ->where('programs.parent_id','=',null)
                            ->whereNull("programs.deleted_at")
                            ->get();  

            $successResponse = [
                'statusCode'=> 200
            ];

            return response()->json([$programs,$successResponse,$parentPrograms]);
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
    public function update(Request $request, $programs_id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Update Program'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            try{
                $program = Program::find($programs_id);
                $program->program_name  = $request->programName;
                $program->description  = $request->description;
                $program->parent_id  = $request->parentId;
                $program->created_by  = $user_id;
                $program->update();
        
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
    public function destroy($programs_id)
    {
        if(auth()->user()->can('Delete Program'))
        { 
            $delete = Program::find($programs_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Program Blocked Successfuly',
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
