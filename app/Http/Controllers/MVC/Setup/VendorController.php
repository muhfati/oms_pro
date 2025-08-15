<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\Vendor;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\VendorImport;
use Illuminate\Support\Str;
use Exception;
use DB;

class VendorController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');

        // $this->middleware('permission:Create Vendor|Create Vendor|View Vendor|Update Vendor|Delete Vendor', ['only' => ['create','store','show','edit','update','destroy']]);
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
                $vendors =  DB::table('vendors')
                                    ->join('users', 'users.id', '=', 'vendors.created_by')
                                    ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'vendors.location_id')
                                    ->leftJoin('organizations', 'organizations.organization_id', '=', 'vendors.organization_id')
                                    ->select('vendors.*','users.first_name','users.last_name','organizations.organization_name','geographical_locations.location_name','geographical_locations.location_id')
                                    ->get();

                return view('management.vendor.index')->with(['vendors'=>$vendors]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['error'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Vendor') || auth()->user()->can('Create Asset Type'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $vendors =  DB::table('vendors')
                                    ->join('users', 'users.id', '=', 'vendors.created_by')
                                    ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'vendors.location_id')
                                    ->join('organizations', 'organizations.organization_id', '=', 'vendors.organization_id')
                                    ->select('vendors.*','users.first_name','users.last_name','organizations.organization_name','organizations.organization_name','geographical_locations.location_name','geographical_locations.location_id')
                                    ->where('vendors.organization_id',$organization_id)
                                    ->get();

                return view('management.vendor.index')->with(['vendors'=>$vendors]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['error'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else{
            return Redirect::back()->with(['error' => 'Unauthorized !']);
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

        if((auth()->user()->can('Create Vendor') || auth()->user()->can('Create Asset Type')) && $request->file('upload_excel'))
        {
            try
            {
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new VendorImport,request()->file('upload_excel'));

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
        else if((auth()->user()->can('Create Vendor') || auth()->user()->can('Create Asset Type')) && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $check_value = DB::select("
                        SELECT vendor_name 
                        FROM vendors 
                        WHERE LOWER(vendor_name) = LOWER(?) AND organization_id = ?", 
                        [$request->vendorName, $organization_id]
                    );

            if(sizeof($check_value) == 0)
            {
                try
                {
                    $vendor = Vendor::create([
                        'uuid' => Str::uuid(),
                        'vendor_name' => $request->vendorName,
                        'email' => $request->vendorEmail,
                        'phone_number' => $request->vendorPhoneNumber,
                        'location_id' => $request->vendorAddress,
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
    public function show($vendor_id)
    {
        if(auth()->user()->can('Delete Vendor') || auth()->user()->can('Create Asset Type'))
        {
            $user_id = auth()->user()->id;
            try{
                $vendor = Vendor::withTrashed()->find($vendor_id);
                $vendor->deleted_at  = null;
                $vendor->update();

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
    public function edit($vendor_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Update Vendor') || auth()->user()->can('Create Asset Type'))
        {
            $vendors =  DB::table('vendors')
                                ->join('users', 'users.id', '=', 'vendors.created_by')
                                ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'vendors.location_id')
                                ->join('organizations', 'organizations.organization_id', '=', 'vendors.organization_id')
                                ->select('vendors.*','users.first_name','users.last_name','organizations.organization_name','geographical_locations.location_name','geographical_locations.parent_id','geographical_locations.lable')
                                ->where('vendors.vendor_id',$vendor_id)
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
                                    WHERE s.parent_id = ?", [$vendors[0]->parent_id]);

            $successResponse = [
                'statusCode'=> 200
            ];

            return response()->json([$vendors,$successResponse,$districts,$geographicalLocations]);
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
    public function update(Request $request, $vendor_id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Update Vendor') || auth()->user()->can('Create Asset Type'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            try{
                $vendor = Vendor::find($vendor_id);
                $vendor->vendor_name  = $request->vendorName;
                $vendor->email  = $request->vendorEmail;
                $vendor->phone_number  = $request->vendorPhoneNumber;
                $vendor->location_id  = $request->vendorAddress;
                $vendor->created_by  = $user_id;
                $vendor->update();
        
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
    public function destroy($vendor_id)
    {
        if(auth()->user()->can('Delete Fund Source') || auth()->user()->can('Create Asset Type'))
        { 
            $delete = Vendor::find($vendor_id);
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
