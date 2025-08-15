<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Validators\ValidationException;
use App\Models\SocialServiceFund;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SocialServiceFundImport;
use App\Models\UserHierarchy;
use Illuminate\Support\Str;
use Exception;
use DB;

class SocialServiceFundController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:View Social Service Fund|Create Social Service Fund|Create Social Service Fund|View Social Service Fund|Update Social Service Fund|Delete Social Service Fund', ['only' => ['index','create','store','show','edit','update','destroy']]);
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
                $socialServiceFunds =  DB::table('social_service_funds')
                                    ->join('users', 'users.id', '=', 'social_service_funds.created_by')
                                    ->join('organizations', 'organizations.organization_id', '=', 'social_service_funds.organization_id')
                                    ->select('social_service_funds.*','users.first_name','users.last_name','organizations.organization_name')
                                    ->get();

                return view('management.socialServiceFund.index')->with(['socialServiceFunds'=>$socialServiceFunds]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Social Service Fund'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $socialServiceFunds =  DB::table('social_service_funds')
                                    ->join('users', 'users.id', '=', 'social_service_funds.created_by')
                                    ->join('organizations', 'organizations.organization_id', '=', 'social_service_funds.organization_id')
                                    ->select('social_service_funds.*','users.first_name','users.last_name','organizations.organization_name')
                                    ->where('social_service_funds.organization_id',$organization_id)
                                    ->get();

                return view('management.socialServiceFund.index')->with(['socialServiceFunds'=>$socialServiceFunds]);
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

        if(auth()->user()->can('Create Social Service Fund') && $request->file('upload_excel'))
        {
            try
            {
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new SocialServiceFundImport,request()->file('upload_excel'));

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
        else if(auth()->user()->can('Create Social Service Fund') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $check_value = DB::select("
                        SELECT ssf_name 
                        FROM social_service_funds 
                        WHERE LOWER(ssf_name) = LOWER(?) AND organization_id = ?", 
                        [$request->socialServiceFundName, $organization_id]
                    );

            if(sizeof($check_value) == 0)
            {
                try
                {
                    $socialServiceFund = SocialServiceFund::create([
                        'uuid' => Str::uuid(),
                        'ssf_name' => $request->socialServiceFundName,
                        'ssf_code' => $request->socialServiceFundCode,
                        'organization_id' => $organization_id,
                        'created_by' => $user_id
                    ]);
                    $respose =[
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose);
                }
                catch (Exception $e)
                {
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
    public function show($ssf_id)
    {
        if(auth()->user()->can('Delete Social Service Fund'))
        {
            $user_id = auth()->user()->id;
            try{
                $socialServiceFund = SocialServiceFund::withTrashed()->find($ssf_id);
                $socialServiceFund->deleted_at  = null;
                $socialServiceFund->update();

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
    public function edit($ssf_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Update Social Service Fund'))
        {
            $socialServiceFunds =  DB::table('social_service_funds')
                                ->select('social_service_funds.ssf_id','social_service_funds.ssf_name','social_service_funds.ssf_code')
                                ->where('social_service_funds.ssf_id',$ssf_id)
                                ->get();

            $successResponse = [
                'statusCode'=> 200
            ];

            return response()->json([$socialServiceFunds,$successResponse]);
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
    public function update(Request $request, $ssf_id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Update Social Service Fund'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            try{
                $socialServiceFund = SocialServiceFund::find($ssf_id);
                $socialServiceFund->ssf_name  = $request->socialServiceFundName;
                $socialServiceFund->ssf_code  = $request->socialServiceFundCode;
                $socialServiceFund->created_by  = $user_id;
                $socialServiceFund->update();
        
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
    public function destroy($ssf_id)
    {
        if(auth()->user()->can('Delete Social Service Fund'))
        { 
            $delete = SocialServiceFund::find($ssf_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Social Service Fund Blocked Successfuly',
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
