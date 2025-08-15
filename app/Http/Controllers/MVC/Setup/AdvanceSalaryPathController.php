<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Validators\ValidationException;
use App\Models\AdvanceSalaryRequestPath;
use Illuminate\Support\Str;
use Exception;
use DB;

class AdvanceSalaryPathController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:View Salary Slip|Create Salary Slip|Create Salary Slip|View Salary Slip|Update Salary Slip|Delete Salary Slip', ['only' => ['index','create','store','show','edit','update','destroy']]);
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
                $advanceSalaryPath =  DB::table('advance_salary_request_paths')
                                    ->join('users', 'users.id', '=', 'advance_salary_request_paths.created_by')
                                    ->leftJoin('organizations', 'organizations.organization_id', '=', 'advance_salary_request_paths.organization_id')
                                    ->select('advance_salary_request_paths.*','users.first_name','users.last_name','organizations.organization_name')
                                    ->get();

                return view('management.advanceSalaryPath.index')->with(['advanceSalaryPath'=>$advanceSalaryPath]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Salary Slip'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
              $advanceSalaryPath = DB::table('advance_salary_request_paths')
                                    ->join('users', 'users.id', '=', 'advance_salary_request_paths.created_by')
                                    ->leftJoin('organizations', 'organizations.organization_id', '=', 'advance_salary_request_paths.organization_id')
                                    ->select(
                                        'advance_salary_request_paths.*',
                                        'users.first_name',
                                        'users.last_name',
                                        'organizations.organization_name'
                                    )
                                    ->where(function ($query) use ($organization_id) {
                                        $query->where('advance_salary_request_paths.organization_id', $organization_id)
                                            ->orWhereNull('advance_salary_request_paths.organization_id');
                                    })
                                    ->get();

                return view('management.advanceSalaryPath.index')->with(['advanceSalaryPath'=>$advanceSalaryPath]);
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

        if(auth()->user()->can('Create Salary Slip') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $permissions = $request->input('permition');
            
            try
            {
                DB::table('advance_salary_request_paths')
                    ->where('organization_id', $organization_id)
                    ->whereNull('deleted_at')
                    ->update([
                        'deleted_at' => \Carbon\Carbon::now(),
                ]);

                foreach ($permissions as $index => $value) 
                {
                    $AdvanceSalaryRequestPath = AdvanceSalaryRequestPath::create([
                        'uuid' => Str::uuid(),
                        'organization_id' => $organization_id,
                        'permision_name' => $value,
                        'sequence' =>$index,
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
        else
        {
            $errorResponse = [
                'statusCode'=> 401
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
    public function show($adv_sala_req_path_id)
    {
        if(auth()->user()->can('Delete Salary Slip'))
        {
            $user_id = auth()->user()->id;
            try{
                $AdvanceSalaryRequestPath = AdvanceSalaryRequestPath::withTrashed()->find($adv_sala_req_path_id);
                $AdvanceSalaryRequestPath->deleted_at  = null;
                $AdvanceSalaryRequestPath->update();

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
    public function edit($fund_source_id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $fund_source_id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($fund_source_id)
    {
        if(auth()->user()->can('Delete Salary Slip'))
        { 
            $delete = AdvanceSalaryRequestPath::find($fund_source_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Advance Salary Request Path Blocked Successfuly',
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
