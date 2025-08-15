<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Spatie\Permission\Models\Role;
use App\Models\Organization;
use Illuminate\Support\Str;
use Session;
use Exception;
use DB;


class OrganizationController extends Controller
{

    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');

        $this->middleware('permission:View Organization|Create Organization|Create Organization|View Organization|Update Organization|Delete Organization', ['only' => ['index','create','store','show','edit','update','destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(auth()->user()->hasRole('ROLE ADMIN') )
        {
            try
            {
                $organizations = DB::table('organizations')
                                        ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'organizations.location_id')
                                        ->join('users', 'users.id', '=', 'organizations.created_by')
                                        ->select('organizations.*','users.first_name','users.last_name','geographical_locations.location_name','geographical_locations.parent_id','geographical_locations.lable')
                                        // ->whereNull('organizations.deleted_at')
                                        ->get();

            return view('management.organization.index')->with('organizations',$organizations);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else if(auth()->user()->can('View Organization')){

            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {
                $organizations = DB::table('organizations')
                                        ->join('users', 'users.id', '=', 'organizations.created_by')
                                        ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'organizations.location_id')
                                        ->select('organizations.*','users.first_name','users.last_name','geographical_locations.location_name','geographical_locations.parent_id','geographical_locations.lable')
                                        ->where('organizations.organization_id',$organization_id)
                                        ->whereNull('organizations.deleted_at')
                                        ->get();

                return view('management.organization.index')->with('organizations',$organizations);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }

        }
        else{
            return abort(403);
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
        $auto_id = random_int(10000, 99999).time();
        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Create Organization'))
        {
            $user_id = auth()->user()->id;
    
            $check_value = DB::select("
                        SELECT organization_name 
                        FROM organizations 
                        WHERE LOWER(organization_name) = LOWER(?)", 
                        [$request->organizationName]
                    );
                    
            if(sizeof($check_value) != 0)
            {
                $respose =[
                    'statusCode'=> 400
                ];
    
                return response()->json($respose);       
            }
            
            try{
                $Organization = Organization::create([ 
                    'uuid' => Str::uuid(),
                    'organization_name' => $request->organizationName,
                    'abraviation' => $request->organizationAbraviation,
                    'organization_email' => $request->organizationEmail,
                    'organization_phone_no' => $request->organizationPhoneNo,
                    'location_id' => $request->selectlocationName,
                    'post_office_box' => $request->postOfficeBox,
                    'registration_no' => $request->registrationNo,
                    'website' => $request->organizationWebsite,
                    'parent_id' => $request->selectparentName,
                    'org_bank_account'=> $request->orgBankAccount,
                    'ssf_id' => $request->ssfId,
                    'ssf_percent' => $request->ssfPercent,
                    'hsf_id' => $request->hsfId,
                    'hsf_percent' => $request->hsfPercent,
                    'created_by' => $user_id
                ]);
        
                $respose =[
                    'message' =>'Organization Inserted Successfully',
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
        else{
            return response()
                ->json(['message' => 'unAuthenticated','statusCode'=> 401]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($organization_id)
    {
        if(auth()->user()->can('Delete Organization'))
        {
            $user_id = auth()->user()->id;
            try{
                $organization = Organization::withTrashed()->find($organization_id);
                $organization->deleted_at  = null;
                $organization->update();

                $successResponse = [
                    'message'=>'Organization unBlock Successfuly',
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
            return abort(403);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($organization_id)
    {
        if(auth()->user()->can('Update Organization'))
        {
            try
            {
                $organizations = DB::table('organizations')
                                ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'organizations.location_id')
                                ->join('users', 'users.id', '=', 'organizations.created_by')
                                ->join('social_service_funds', 'social_service_funds.ssf_id', '=', 'organizations.ssf_id')
                                ->join('health_service_funds', 'health_service_funds.hsf_id', '=', 'organizations.hsf_id')
                                ->select('organizations.*','users.first_name','users.last_name','social_service_funds.ssf_name','health_service_funds.hsf_name','geographical_locations.location_name','geographical_locations.parent_id','geographical_locations.lable')
                                ->where('organizations.organization_id','=',$organization_id)
                                ->get();

                $parentOrganizations = DB::table('organizations')
                                ->select('organizations.organization_id','organizations.organization_name')
                                ->whereNull('organizations.parent_id')
                                ->get();

                $socialServiceFunds = DB::table('social_service_funds')
                                ->select('social_service_funds.ssf_id','social_service_funds.ssf_name')
                                ->whereNull('social_service_funds.deleted_at')
                                ->get();

                $healthServiceFunds = DB::table('health_service_funds')
                                ->select('health_service_funds.hsf_id','health_service_funds.hsf_name')
                                ->whereNull('health_service_funds.deleted_at')
                                ->get();

                $districts = DB::select("SELECT d.location_id as district_id, d.lable 
                                FROM geographical_locations z
                                JOIN geographical_locations r ON r.parent_id = z.location_id
                                JOIN geographical_locations d ON d.parent_id = r.location_id
                                WHERE d.parent_id BETWEEN '100003' AND '100007'");

                $geographicalLocations = DB::select("
                                        SELECT s.location_id, s.lable FROM geographical_locations z
                                        JOIN geographical_locations r ON r.parent_id = z.location_id
                                        JOIN geographical_locations d ON d.parent_id = r.location_id
                                        JOIN geographical_locations s ON s.parent_id = d.location_id
                                        WHERE s.parent_id = ?", [$organizations[0]->parent_id]);

                $successResponse = [
                    'message'=>'User Get Successfuly',
                    'statusCode'=> 200
                ];

                return response()->json([$organizations,$parentOrganizations,$successResponse,$socialServiceFunds,$healthServiceFunds,$districts,$geographicalLocations]);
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
            return response()
                ->json(['message' => 'unAuthenticated','statusCode'=> 401]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $organization_id)
    {
        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Update Organization'))
        {
            $user_id = auth()->user()->id;
            try
            { 
                $organization = Organization::find($organization_id);
                $organization->organization_name  = $request->organizationName;
                $organization->abraviation = $request->organizationAbraviation;
                $organization->organization_email  = $request->organizationEmail;
                $organization->organization_phone_no = $request->organizationPhoneNo;
                $organization->registration_no  =$request->registrationNo;
                $organization->website = $request->organizationWebsite;
                $organization->location_id  = $request->selectlocationName;
                $organization->parent_id = $request->selectparentName;
                $organization->org_bank_account = $request->orgBankAccount;
                $organization->ssf_id =  $request->ssfId;
                $organization->ssf_percent  =  $request->ssfPercent;
                $organization->hsf_id = $request->hsfId;
                $organization->hsf_percent =  $request->hsfPercent;
                $organization->created_by  = $user_id;
                $organization->update();

                $successResponse = [
                    'message'=>'Organization Update Successfuly',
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
            dd('no permition');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($organization_id)
    {
        if(auth()->user()->can('Delete Organization'))
        {
            try{
                $delete = Organization::find($organization_id);
                if ($delete != null) {
                    $delete->delete();

                    $successResponse = [
                        'message'=>'Organization Blocked Successfuly',
                        'statusCode'=> 201
                    ];

                    return response()->json($successResponse);
                }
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
            return abort(403);
        }
    }
}
