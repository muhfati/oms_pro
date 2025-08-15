<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\EducationLevels;
use App\Models\UserHierarchy;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\EducationLevelsImport;
use Illuminate\Support\Str;
use Exception;
use DB;

class EducationLevelController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:View Education Level|Create Education Level|Create Education Level|View Education Level|Update Education Level|Delete Education Level', ['only' => ['index','create','store','show','edit','update','destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('View Education Level'))
        {
            try
            {    
                $educationLevels =  DB::table('education_levels')
                                    ->join('users', 'users.id', '=', 'education_levels.created_by')
                                    ->select('education_levels.*','users.first_name','users.last_name')
                                    ->get();

                return view('management.educationLevel.index')->with(['educationLevels'=>$educationLevels]);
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
                $data = Excel::import(new EducationLevelsImport,request()->file('upload_excel'));

                $respose =[
                    'message'=> 'Education Level Inserted Successfully',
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
        else if(auth()->user()->can('Create Education Level'))
        {
             $check_value = DB::select("
                        SELECT education_level_name 
                        FROM education_levels 
                        WHERE LOWER(education_level_name) = LOWER(?)", 
                        [$request->educationLevelName]
                    );

            if(sizeof($check_value) == 0)
            {
                try
                {
                    $bank = EducationLevels::create([
                        'uuid' => Str::uuid(),
                        'education_level_name' => $request->educationLevelName,
                        'education_level_code' => $request->educationLevelCode,
                        'created_by' => $user_id
                    ]);
            
                    $respose =[
                        'message'=> 'Education Level Inserted Successfully',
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
    public function show($education_level_id)
    {
        if(auth()->user()->can('Delete Education Level'))
        {
            $user_id = auth()->user()->id;
            try{
                $educationLevels = EducationLevels::withTrashed()->find($education_level_id);
                $educationLevels->deleted_at  = null;
                $educationLevels->update();

                $successResponse = [
                    'message'=>'Education Level unBlock Successfuly',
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
    public function edit($education_level_id)
    {
        $user_id = auth()->user()->id;
        $organizations = [];

        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Update Education Level'))
        {
            $educationLevels =  DB::table('education_levels')
                                ->select('education_levels.*')
                                ->where('education_levels.education_level_id',$education_level_id)
                                ->get();

            $successResponse = [
                'message'=>'Education Level Get Successfuly',
                'statusCode'=> 200
            ];

            return response()->json([$educationLevels,$successResponse]);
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
    public function update(Request $request, $education_level_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Update Education Level'))
        {
            try
            {
                $educationLevels = EducationLevels::find($education_level_id);
                $educationLevels->education_level_name = $request->educationLevelName;
                $educationLevels->education_level_code = $request->educationLevelCode;
                $educationLevels->created_by = $user_id;
                $educationLevels->update();

                $successResponse = [
                    'message'=>'Education Level Update Successfuly',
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
    public function destroy($education_level_id)
    {
        if(auth()->user()->can('Delete Education Level'))
        { 
            $delete = EducationLevels::find($education_level_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Education Level Blocked Successfuly',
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
