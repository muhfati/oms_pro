<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\MVC\Setup\GeneralController;
use App\Models\EmploymentType;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\EmploymentTypeImport;
use Illuminate\Support\Str;
use Exception;
use DB;

class EmploymentTypeController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');

        $this->middleware('permission:View Employment Type|Create Employment Type|Create Employment Type|View Employment Type|Update Employment Type|Update Employment Type|Delete Employment Type', ['only' => ['index','create','store','show','edit','update','destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('View Employment Type'))
        {
            try
            {    
                $employmentTypes =  DB::table('employment_types')
                                    ->join('users', 'users.id', '=', 'employment_types.created_by')
                                    ->select('employment_types.*','users.first_name','users.last_name')
                                    ->get();

                return view('management.employmentType.index')->with(['employmentTypes'=>$employmentTypes]);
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
        $auto_id = random_int(10000, 99999);

        if(auth()->user()->can('Create Employment Type') && $request->file('upload_excel'))
        {
            try
            {
                $this->validate($request, [
                    'upload_excel' => 'mimes:xls,xlsx'
                ]);

                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new EmploymentTypeImport,request()->file('upload_excel'));

                $respose =[
                    'message'=>'Employment Type Uploaded Successfuly',
                    'statusCode'=> 201
                ];

                return response()->json($respose);
            }
            catch (Exception $e)
            {
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=>$e->failures()
                ];

                return response()->json($errorResponse);
            } 
        }
        else if(auth()->user()->can('Create Employment Type'))
        {
             $check_value = DB::select("
                        SELECT employment_type_name 
                        FROM employment_types 
                        WHERE LOWER(employment_type_name) = LOWER(?)", 
                        [$request->employmentName]
                    );

            if(sizeof($check_value) == 0)
            {
                try{
                    $employmentType = EmploymentType::create([
                        'uuid' => Str::uuid(),
                        'employment_type_name' => $request->employmentName,
                        'employment_type_code' => $request->employmentCode,
                        'created_by' => $user_id
                    ]);

                    $respose =[
                        'message' =>'Employment Type Inserted Successfully',
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose);
                }
                catch (Exception $e){
                    dd($e->getMessage());
                    $errorResponse = [
                        'message'=>'Internal Server Error',
                        'statusCode'=> 500,
                        'error'=>$e->getMessage()
                    ];

                    return response()->json($errorResponse);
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
            return Redirect::back()->with(['error' => 'You are not authorized !']);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($employment_type_id)
    {
        if(auth()->user()->can('Delete Employment Type'))
        {
            $user_id = auth()->user()->id;
            try{
                $employmentType = EmploymentType::withTrashed()->find($employment_type_id);
                $employmentType->deleted_at  = null;
                $employmentType->update();

                $successResponse = [
                    'message'=>'EmploymentType unBlock Successfuly',
                    'statusCode'=> 201
                ];

                return response()->json($successResponse); 
            }
            catch (Exception $e){

                $errorResponse = [
                   'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=>$e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized !']);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($employment_type_id)
    {
        $user_id = auth()->user()->id;
       
        if(auth()->user()->can('Update Employment Type'))
        {
            try
            {
                $employmentTypes =  DB::table('employment_types')
                                    ->select('employment_types.*')
                                    ->where('employment_types.employment_type_id',$employment_type_id)
                                    ->get();

                $successResponse = [
                    'message'=>'Employment Type Get Successfuly',
                    'statusCode'=> 200
                ];

                return response()->json([$employmentTypes,$successResponse]);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else
        {
            return Redirect::back()->with(['error' => 'You are not authorized !']);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $employment_type_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Update Employment Type'))
        {
            
            $user_id = auth()->user()->id;
            try
            { 
                $employmentType = EmploymentType::find($employment_type_id);
                $employmentType->employment_type_name  = $request->editemploymentTypeName;
                $employmentType->employment_type_code = $request->editemploymentTypeCode;
                $employmentType->created_by  = $user_id;
                $employmentType->update();

                $successResponse = [
                    'message'=>'Employment Type Update Successfuly',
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
            return Redirect::back()->with(['error' => 'You are not authorized !']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($employment_type_id)
    {
        if(auth()->user()->can('Delete Employment Type'))
        { 
            $delete = EmploymentType::find($employment_type_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Employment Type Blocked Successfuly',
                'statusCode'=> 201
            ];

            return response()->json($successResponse);
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized !']);
        }
    }
}
