<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Validators\ValidationException;
use App\Models\HealthServiceFund;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\HealthServiceFundImport;
use App\Models\UserHierarchy;
use Illuminate\Support\Str;
use Exception;
use DB;

class HealthServiceFundController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:View Health Service Fund|Create Health Service Fund|Create Health Service Fund|View Health Service Fund|Update Health Service Fund|Delete Health Service Fund', ['only' => ['index','create','store','show','edit','update','destroy']]);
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
                $healthServiceFunds =  DB::table('health_service_funds')
                                    ->join('users', 'users.id', '=', 'health_service_funds.created_by')
                                    ->join('organizations', 'organizations.organization_id', '=', 'health_service_funds.organization_id')
                                    ->select('health_service_funds.*','users.first_name','users.last_name','organizations.organization_name')
                                    ->get();

                return view('management.healthServiceFund.index')->with(['healthServiceFunds'=>$healthServiceFunds]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Health Service Fund'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $healthServiceFunds =  DB::table('health_service_funds')
                                    ->join('users', 'users.id', '=', 'health_service_funds.created_by')
                                    ->leftJoin('organizations', 'organizations.organization_id', '=', 'health_service_funds.organization_id')
                                    ->select('health_service_funds.*','users.first_name','users.last_name','organizations.organization_name')
                                    ->where('health_service_funds.organization_id',$organization_id)
                                    ->get();

                return view('management.healthServiceFund.index')->with(['healthServiceFunds'=>$healthServiceFunds]);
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

        if(auth()->user()->can('Create Health Service Fund') && $request->file('upload_excel'))
        {
            try
            {
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new HealthServiceFundImport,request()->file('upload_excel'));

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
        else if(auth()->user()->can('Create Health Service Fund') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $check_value = DB::select("
                        SELECT hsf_name 
                        FROM health_service_funds 
                        WHERE LOWER(hsf_name) = LOWER(?) AND organization_id = ?", 
                        [$request->healthServiceFundName, $organization_id]
                    );

            if(sizeof($check_value) == 0)
            {
                try
                {
                    $healthServiceFund = HealthServiceFund::create([
                        'uuid' => Str::uuid(),
                        'hsf_name' => $request->healthServiceFundName,
                        'hsf_code' => $request->healthServiceFundCode,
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
                dd($check_value);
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
    public function show($hsf_id)
    {
        if(auth()->user()->can('Delete Health Service Fund'))
        {
            $user_id = auth()->user()->id;
            try{
                $healthServiceFund = HealthServiceFund::withTrashed()->find($hsf_id);
                $healthServiceFund->deleted_at  = null;
                $healthServiceFund->update();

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
    public function edit($hsf_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Update Health Service Fund'))
        {

            $healthServiceFunds =  DB::table('health_service_funds')
                                ->select('health_service_funds.*')
                                ->where('health_service_funds.hsf_id',$hsf_id)
                                ->get();

            $successResponse = [
                'statusCode'=> 200
            ];

            return response()->json([$healthServiceFunds,$successResponse]);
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
    public function update(Request $request, $hsf_id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Update Health Service Fund'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            try{
                $healthServiceFund = HealthServiceFund::find($hsf_id);
                $healthServiceFund->hsf_name  = $request->healthServiceFundName;
                $healthServiceFund->hsf_code  = $request->healthServiceFundCode;
                $healthServiceFund->created_by  = $user_id;
                $healthServiceFund->update();
        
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
    public function destroy($hsf_id)
    {
        if(auth()->user()->can('Delete Health Service Fund'))
        { 
            $delete = HealthServiceFund::find($hsf_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Health Service Fund Blocked Successfuly',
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
