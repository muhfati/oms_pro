<?php

namespace App\Http\Controllers\MVC\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Enums\Status;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\Asset;
use App\Models\AssetRegistration;
use App\Models\AssetMaintenance;
use App\Models\AssetBuyer;
use App\Models\AssetSpecification;
use App\Models\AssetCondition;
use App\Models\StaffAsset;
use App\Models\AssetLinkDevice;
use App\Models\RentalPerson;
use App\Models\RentalAsset;
use App\Models\AssetDepartment;
use App\Models\AssetAttachment;
use App\Models\SoftwareAssetAccessRole;
use App\Models\SoftwareAsset;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AssertImport;
use App\Imports\AssetTransferImport;
use App\Imports\AssertBrandImport;
use App\Exports\RentalAssetExport;
use App\Exports\MaintenanceAssetExport;
use App\Exports\RegistedAssetExport;
use App\Exports\WarantExpireAssetExport;
use App\Exports\TransferedAssetExport;
use Illuminate\Support\Str;
use Exception;
use Carbon\Carbon;
use DB;

class AssetController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        // $this->middleware('permission:View Project|Create Project|Create Project|View Bank|Update Bank|Delete Bank', ['only' => ['index','store','create','show','edit','update','destroy']]);

    }

    public function viewAssetBrand()
    {
        $search = 0;
        if(auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $assetTypes = DB::table('asset_types')
                            ->select('asset_types.uuid','asset_types.type_name')
                            ->whereNull('asset_types.deleted_at')
                            ->get();

            $assetBrands =  DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->select('assets.asset_name','assets.asset_id','assets.model_number','users.first_name','users.middle_name','users.last_name','asset_types.type_name','assets.deleted_at')
                            ->where('assets.organization_id',$organization_id)
                            // ->where('asset_types.uuid',$asset_type_id)
                            ->limit(10)
                            ->whereNull('assets.deleted_at')
                            ->get();
        }
        else{
            
        }

        return view('management.asset.assetBrand')->with(['assetBrands'=>$assetBrands,'assetTypes'=> $assetTypes,'search'=>$search]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showAssetBrand(Request $request)
    {
        $asset_type_id = $request->input('asset_type_id');

        if(empty($asset_type_id)){
            $asset_type_id = '00000';
            return redirect()->action(
                [AssetController::class, 'viewFilterAssetBrand'],[$asset_type_id]
            );
        }else{
            return redirect()->action(
                [AssetController::class, 'viewFilterAssetBrand'], [$asset_type_id]
            );
        } 
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewFilterAssetBrand($asset_type_id)
    {
        $user_id = auth()->user()->id;
                                
        // if(auth()->user()->can('Fund Source'))
        // {
        //     $organizationDetails = new GeneralController();
        //     $organizationData =  $organizationDetails->getUserOrganizationDetails();

        //     $organization_id = $organizationData[0]->organization_id;
        //     $fund_source_id =  $organizationData[0]->fund_source_id;

        //     try
        //     {  
        //         $assets =  DB::table('assets')
        //                     ->join('users', 'users.id', '=', 'assets.created_by')
        //                     ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
        //                     ->select('assets.asset_name','assets.asset_id','assets.model_number','users.first_name','users.middle_name','users.last_name','asset_types.type_name','assets.deleted_at')
        //                     ->where('assets.organization_id',$organization_id)
        //                     ->where('asset_types.uuid',$asset_type_id)
        //                     ->whereNull('assets.deleted_at')
        //                     ->get();

        //         $assetTypes = DB::table('asset_types')
        //                         ->select('asset_types.uuid','asset_types.type_name')
        //                         ->whereNull('asset_types.deleted_at')
        //                         ->get();

        //         return view('management.asset.index')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1]);
        //     }
        //     catch (Exception $e){
        //         return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
        //     }
        // }
        // else 
        if(auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            
            try
            {  
                $assetBrands =  DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->select('assets.asset_name','assets.asset_id','assets.model_number','users.first_name','users.middle_name','users.last_name','asset_types.type_name','assets.deleted_at')
                            ->where('assets.organization_id',$organization_id)
                            ->where('asset_types.uuid',$asset_type_id)
                            ->whereNull('assets.deleted_at')
                            ->get();

                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name')
                                ->whereNull('asset_types.deleted_at')
                                ->get();
                                    
                return view('management.asset.assetBrand')->with(['assetBrands'=>$assetBrands,'assetTypes'=> $assetTypes,'search'=>1]);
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeAssetBrand(Request $request)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(100000, 999990);

        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
        $abraviation = $organizationData[0]->abraviation;

        if(auth()->user()->can('Create Asset') && !auth()->user()->hasRole('ROLE ADMIN') && $request->file('upload_excel'))
        {
            try
            {
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new AssertBrandImport,request()->file('upload_excel'));

                $respose =[
                    'statusCode'=> 201
                ];

                return response()->json($respose);
            }
            catch (ValidationException $e) 
            {
                $failures = $e->failures();
                $errorResponse = [
                    'statusCode' => 422,
                    'errors' => [],
                ];
            
                foreach ($failures as $failure) {
                    $errorResponse['errors'][] = [
                        'row' => $failure->row(), 
                        'attribute' => $failure->attribute(),
                        'errors' => $failure->errors(),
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
        else if(auth()->user()->can('Create Asset') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $modelNumber =  $request->input('modelNumber');
            $selectAssetType =  $request->input('selectAssetType');
            $assetName = $request->input('assetName');
            $assetCategory = $request->input('assetCategory');
            
            $assets = DB::select("SELECT asset_id FROM assets WHERE LOWER(model_number) = LOWER('$modelNumber') AND organization_id = '$organization_id'");

            if(sizeof($assets) == 0)
            {
                $asset = Asset::create([
                    'uuid' =>  Str::uuid(),
                    'asset_name' => $assetName,
                    'model_number' => $modelNumber,
                    'asset_type_id' => $selectAssetType,
                    'asset_category' => $assetCategory,
                    'organization_id' => $organization_id,
                    'created_by' => $user_id
                ]);

                $respose =[
                    'statusCode'=> 201
                ];

                return response()->json($respose);
            }
            else{
                $respose =[
                    'statusCode'=> 407
                ];
                return response()->json($respose);
            }
        }
        else{
            $respose =[
                'statusCode'=> 401
            ];
            return response()->json($respose);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroyAssetBrand($asset_id)
    {
        if(auth()->user()->can('Delete Asset'))
        { 
            $delete = Asset::find($asset_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Asset Blocked Successfuly',
                'statusCode'=> 201
            ];

            return response()->json($successResponse);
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
    public function unBlockAssetBrand($asset_id)
    {
        if(auth()->user()->can('Delete Asset'))
        { 
            try{
                $asset = Asset::withTrashed()->find($asset_id);
                $asset->deleted_at  = null;
                $asset->update();

                $successResponse = [
                    'message'=>'Asset unBlock Successfuly',
                    'statusCode'=> 201
                ];

                return response()->json($successResponse); 
            }
            catch (Exception $e)
            {
                $errorResponse = [
                   'message'=>'Asset Type Server Error',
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

    public function viewAsset()
    {
        $search = 0;
        if(auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $assetTypes = DB::table('asset_types')
                            ->select('asset_types.uuid','asset_types.type_name','asset_types.uuid')
                            ->where('asset_types.parent_id','!=',null)
                            ->whereNull('asset_types.deleted_at')
                            ->get();

            $adminHierarchies = DB::table('admin_hierarchies')
                            ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                            ->where("admin_hierarchies.is_working_area",true)
                            ->where("admin_hierarchies.organization_id",$organization_id)
                            ->whereNull("admin_hierarchies.deleted_at")
                            ->get(); 
                            
            $assets =  DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->select('assets.uuid','assets.asset_name','assets.asset_id','assets.model_number','users.first_name','users.middle_name','users.last_name','asset_types.type_name','asset_registrations.serial_number','asset_registrations.registration_number','admin_hierarchies.admin_hierarchy_name','asset_registrations.deleted_at','asset_registrations.asset_registration_id')
                            ->where('asset_registrations.organization_id',$organization_id)
                            ->whereNull('asset_registrations.deleted_at')
                            ->whereNull('asset_departments.deleted_at')
                            ->limit(10)
                            ->get();
        }
        else{
            
        }

        return view('management.asset.index')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>$search]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  organization_id$request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showAsset(Request $request)
    {
        $asset_type_id = $request->input('asset_type_id');
        $admin_hierarchy_id = $request->input('admin_hierarchy_id');

        if(empty($asset_type_id) && empty($admin_hierarchy_id)){
            $asset_type_id = '00000';
            $admin_hierarchy_id = '00000';
            
            return redirect()->action(
                [AssetController::class, 'viewFilterAsset'],[$asset_type_id,$admin_hierarchy_id]
            );
        }else{
            return redirect()->action(
                [AssetController::class, 'viewFilterAsset'], [$asset_type_id,$admin_hierarchy_id]
            );
        } 
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewFilterAsset($asset_type_id,$admin_hierarchy_id)
    {
        $user_id = auth()->user()->id;

        $adminHierarchies = DB::table('admin_hierarchies')
                                ->select('admin_hierarchies.admin_hierarchy_id')
                                ->where('admin_hierarchies.uuid',$admin_hierarchy_id)
                                ->whereNull('admin_hierarchies.deleted_at')
                                ->get();
                                
        if(auth()->user()->can('Fund Source'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            {  
                $assets =  DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->select('assets.uuid','assets.asset_name','assets.asset_id','assets.model_number','users.first_name','users.middle_name','users.last_name','asset_types.type_name','asset_registrations.serial_number','asset_registrations.registration_number','admin_hierarchies.admin_hierarchy_name','asset_registrations.deleted_at','asset_registrations.asset_registration_id')
                            ->where('asset_registrations.organization_id',$organization_id)
                            ->where('asset_departments.admin_hierarchy_id',$adminHierarchies[0]->admin_hierarchy_id)
                            ->where('asset_types.uuid',$asset_type_id)
                            ->where('asset_registrations.fund_source_id',$fund_source_id)
                            // ->whereNull('asset_registrations.deleted_at')
                            ->whereNull('asset_departments.deleted_at')
                            ->get();

                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name','asset_types.uuid')
                                ->where('asset_types.parent_id','!=',null)
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 

                return view('management.asset.index')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            
            try
            {  
                $assets =  DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->select('assets.uuid','assets.asset_name','assets.asset_id','assets.model_number','users.first_name','users.middle_name','users.last_name','asset_types.type_name','asset_registrations.serial_number','asset_registrations.registration_number','admin_hierarchies.admin_hierarchy_name','asset_registrations.deleted_at','asset_registrations.asset_registration_id')
                            ->where('asset_registrations.organization_id',$organization_id)
                            ->where('asset_departments.admin_hierarchy_id',$adminHierarchies[0]->admin_hierarchy_id)
                            ->where('asset_types.uuid',$asset_type_id)
                            // ->whereNull('asset_registrations.deleted_at')
                            ->whereNull('asset_departments.deleted_at')
                            ->get();

                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name')
                                ->where('asset_types.parent_id','!=',null)
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 
                                    
                return view('management.asset.index')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1]);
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
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewAssetMore($asset_registration_id)
    {                     
        if(auth()->user()->can('Fund Source') || auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            {  
                $assets =  DB::table('assets')
                            ->join('users as c', 'c.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('projects', 'projects.project_id', '=', 'asset_registrations.project_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->join('asset_conditions', 'asset_conditions.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('conditions', 'conditions.condition_id', '=', 'asset_conditions.condition_id')
                            ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'asset_registrations.fund_source_id')
                            ->join('vendors', 'vendors.vendor_id', '=', 'asset_registrations.vendor_id')
                            ->leftJoin('asset_specifications', 'asset_specifications.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->leftJoin('staff_assets', 'staff_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->leftJoin('users as ast', 'ast.id', '=', 'staff_assets.user_id')
                            ->join('depreciation_types', 'depreciation_types.depreciation_type_id', '=', 'asset_registrations.depreciation_type_id')
                            ->leftJoin('software_assets', 'software_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->select('assets.uuid','assets.asset_name','assets.asset_id','assets.model_number','asset_types.asset_type_id','asset_types.type_name','asset_registrations.asset_registration_id','asset_registrations.serial_number','asset_registrations.is_rental','asset_registrations.registration_number','asset_registrations.purchase_cost','asset_registrations.unit','asset_registrations.purchase_date','asset_registrations.warrant_end_date','asset_registrations.fund_source_id','fund_sources.source_name','asset_registrations.vendor_id','vendors.vendor_name','asset_registrations.deleted_at','asset_registrations.asset_description','asset_registrations.has_external_device','asset_conditions.condition_id','conditions.condition_name','admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name','asset_departments.start_date','asset_specifications.ram_capacity','asset_specifications.disk_capacity','asset_specifications.cpu_capacity','c.first_name as create_first','c.middle_name as create_middle','c.last_name as create_last','ast.first_name as user_first','ast.middle_name as user_middle','ast.last_name as user_last','projects.project_name','depreciation_types.depreciation_name','asset_registrations.salvage_value','asset_registrations.useful_life','software_assets.folder_name','software_assets.access_type','software_assets.ownership_type')
                            ->where('asset_registrations.asset_registration_id',$asset_registration_id)
                            // ->whereNull('asset_registrations.deleted_at')
                            ->whereNull('asset_departments.deleted_at')
                            ->whereNull('asset_conditions.deleted_at')
                            ->whereNull('asset_specifications.deleted_at')
                            ->get();

                $assetConditions = DB::table('asset_conditions')
                                    ->join('conditions', 'conditions.condition_id', '=', 'asset_conditions.condition_id')
                                    ->select('asset_conditions.asset_condition_id','conditions.condition_name','asset_conditions.start_date','asset_conditions.deleted_at')
                                    ->where('asset_conditions.asset_registration_id',$asset_registration_id)
                                    ->get();

                $assetDepartments = DB::table('asset_departments')
                                    ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                    ->select('asset_departments.start_date','admin_hierarchies.admin_hierarchy_name','asset_departments.deleted_at')
                                    ->where('asset_departments.asset_registration_id',$asset_registration_id)
                                    ->get();

                $assetMaintenances = DB::table('asset_maintenances')
                                    ->join('users', 'users.id', '=', 'asset_maintenances.created_by')
                                    ->join('conditions', 'conditions.condition_id', '=', 'asset_maintenances.condition_id')
                                    ->select('asset_maintenances.file_name','asset_maintenances.maintenance_date','conditions.condition_name','asset_maintenances.description','asset_maintenances.replaceable_device', 'users.first_name','users.middle_name','users.last_name')
                                    ->where('asset_maintenances.asset_registration_id',$asset_registration_id)
                                    ->get();

                if($assets[0]->asset_type_id == 3)
                {
                    $assetSpecifications = DB::table('asset_specifications')
                                    ->select('asset_specifications.asset_specification_id','asset_specifications.ram_capacity','asset_specifications.disk_capacity','asset_specifications.cpu_capacity','asset_specifications.created_at','asset_specifications.deleted_at')
                                    ->where('asset_specifications.asset_registration_id',$asset_registration_id)
                                    ->get(); 
                }
                else{
                    $assetSpecifications = [];
                }

                if($assets[0]->asset_type_id == 7)
                {
                    $softwareAssetAccessRole = DB::table('software_asset_access_roles')
                                                ->select('software_asset_access_roles.access_role','software_asset_access_roles.soft_asset_access_role_id')
                                                ->where('software_asset_access_roles.asset_registration_id',$asset_registration_id)
                                                ->get(); 
                }
                else{
                    $softwareAssetAccessRole = [];
                }

                if($assets[0]->has_external_device == 1)
                {
                    $assetLinkDevices = DB::table('asset_link_devices')
                                    ->join('asset_registrations', 'asset_registrations.asset_registration_id', '=', 'asset_link_devices.link_device')
                                    ->join('assets', 'assets.asset_id', '=', 'asset_registrations.asset_id')
                                    ->select('asset_registrations.registration_number','assets.asset_name','assets.asset_id','assets.model_number')
                                    ->where('asset_link_devices.asset_registration_id',$asset_registration_id)
                                    ->get(); 
                }
                else{
                    $assetLinkDevices = [];
                }

                if($assets[0]->is_rental)
                {
                    $rentalAssets = DB::table('asset_registrations')
                                    ->join('rental_assets', 'rental_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                    ->join('rental_peoples', 'rental_peoples.rental_asset_id', '=', 'rental_assets.rental_asset_id')
                                    ->select('rental_assets.rent_period','rental_assets.rent_cost','rental_assets.rent_si_unit','rental_assets.rent_start_date','rental_assets.rent_end_date','rental_assets.rent_file_name','rental_peoples.first_name','rental_peoples.middle_name','rental_peoples.last_name','rental_peoples.gender','rental_peoples.address','rental_peoples.phone_no','rental_peoples.email')
                                    ->where('rental_assets.asset_registration_id',$asset_registration_id)
                                    ->get(); 
                }
                else{
                    $rentalAssets = [];
                }

                $assetAttachments = DB::table('asset_attachments')
                                    ->join('upload_types', 'upload_types.upload_type_id', '=', 'asset_attachments.upload_type_id')
                                    ->select('asset_attachments.file_name','upload_types.upload_name')
                                    ->where('asset_attachments.asset_registration_id',$asset_registration_id)
                                    ->where('upload_types.for_all',2)
                                    ->get();

                $purchaseYear = Carbon::parse($assets[0]->purchase_date)->year;
                $currentYear = Carbon::now()->year;
                $depreciationYear = $currentYear - $purchaseYear + 1;
            
                if ($depreciationYear < 1 || $depreciationYear > $assets[0]->useful_life) {
                    $response = [
                        'statusCode'=> 200
                    ];

                    return response()->json([
                        'asset' => $assets,
                        'conditions' => $assetConditions,
                        'departments' => $assetDepartments,
                        'maintenances' => $assetMaintenances,
                        'specifications' => $assetSpecifications,
                        'assetAttachments' => $assetAttachments,
                        'assetLinkDevices'=> $assetLinkDevices,
                        'rentalAssets' => $rentalAssets,
                        'softwareAssetAccessRole' =>$softwareAssetAccessRole,
                        'status' => $response
                    ]);

                    // return response()->json(['error' => 'Asset is fully depreciated or not yet active.'], 400);
                }

                $depreciation = 0;
                $method = $assets[0]->depreciation_name;
                $cost = $assets[0]->purchase_cost;
                $salvage = $assets[0]->salvage_value;
                $life = $assets[0]->useful_life;

                switch ($method) {
                    case 'Straight-Line':
                        $depreciation = ($cost - $salvage) / $life;
                        break;
        
                    case 'Declining Balance':
                        $rate = 2 / $life;
                        $bookValue = $cost;
                        for ($i = 1; $i < $depreciationYear; $i++) {
                            $bookValue -= $bookValue * $rate;
                        }
                        $depreciation = $bookValue * $rate;
                        $depreciation = max($depreciation, $salvage);
                        break;
            
                    case 'Sum-of-the-Years-Digits':
                        $totalYears = ($life * ($life + 1)) / 2;
                        $remainingLife = $life - $depreciationYear + 1;
                        $depreciation = (($cost - $salvage) * $remainingLife) / $totalYears;
                        break;
            
                    default:
                        return response()->json(['error' => 'Unsupported depreciation method.'], 400);
                }

                $depreciation = [
                    'asset_name' => $assets[0]->asset_name,
                    'registration_number' => $assets[0]->registration_number,
                    'method' => $method,
                    'depreciation_year' => $depreciationYear,
                    'unit' => $assets[0]->unit,
                    'calendar_year' => $currentYear,
                    'depreciation_amount' => round($depreciation, 2)
                ];

                $response = [
                    'statusCode'=> 200
                ];

                return response()->json([
                    'asset' => $assets,
                    'conditions' => $assetConditions,
                    'departments' => $assetDepartments,
                    'maintenances' => $assetMaintenances,
                    'specifications' => $assetSpecifications,
                    'assetAttachments' => $assetAttachments,
                    'assetLinkDevices'=> $assetLinkDevices,
                    'rentalAssets' => $rentalAssets,
                    'depreciations' => $depreciation,
                    'softwareAssetAccessRole' =>$softwareAssetAccessRole,
                    'status' => $response
                ]);

                // return response()->json([$assets,$assetConditions,$assetDepartments,$assetMaintenances,$assetSpecifications,$response]);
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function storeAsset(Request $request)
    {
        $year = date("Y");
        $user_id = auth()->user()->id;
        $auto_id = random_int(100000, 999990);

        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
        $abraviation = $organizationData[0]->abraviation;
       
        if(auth()->user()->can('Create Asset') && $request->file('upload_excel'))
        {
            try
            {
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new AssertImport,request()->file('upload_excel'));

                $respose =[
                    'statusCode'=> 201
                ];

                return response()->json($respose);
            }
            catch (ValidationException $e) 
            {
                $failures = $e->failures();
                $errorResponse = [
                    'statusCode' => 422,
                    'errors' => [],
                ];
            
                foreach ($failures as $failure) {
                    $errorResponse['errors'][] = [
                        'row' => $failure->row(), 
                        'attribute' => $failure->attribute(),
                        'errors' => $failure->errors(),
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
        else if(auth()->user()->can('Create Asset') && $request->file('upload_transfer_excel'))
        {
            try
            {
                $path = $request->file('upload_transfer_excel')->getRealPath();
                $data = Excel::import(new AssetTransferImport,request()->file('upload_transfer_excel'));

                $respose =[
                    'statusCode'=> 201
                ];

                return response()->json($respose);
            }
            catch (ValidationException $e) 
            {
                $failures = $e->failures();
                $errorResponse = [
                    'statusCode' => 422,
                    'errors' => [],
                ];
            
                foreach ($failures as $failure) {
                    $errorResponse['errors'][] = [
                        'row' => $failure->row(), 
                        'attribute' => $failure->attribute(),
                        'errors' => $failure->errors(),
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
        else if(auth()->user()->can('Create Asset') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $assetTypeId = $request->input('selectAssetType');
            $assetId = $request->input('selectAssetBrand');
            $serialNumber = $request->input('serialNumber');
            $purchaseCost = $request->input('purchaseCost');
            $siUnit = $request->input('siUnit');
            $purchaseDate = $request->input('purchaseDate');
            $selectFundSourceId = $request->input('selectFundSourceId');
            $warrantEndDate = $request->input('warrantEndDate');
            $selectVendorId = $request->input('selectVendorId');
            $receivedDate = $request->input('receivedDate');
            $selectConditionId = $request->input('selectConditionId');
            $selectAdminHierarchyId = $request->input('selectAdminHierarchyId');
            $assetDescription = $request->input('assetDescription');
            $selected_assets = $request->input('selected_external_asset_id', []);
            $isExternalDevice = $request->input('isExternalDevice');
            $externalDevice = $request->input('externalDevice');
            $selectProjectId = $request->input('selectProjectId');
            $rentalDevice = $request->input('rentalDeviceRadio');
            $warrantDocument = $request->input('warrantDocument');
            $returnDate = $request->input('returnDate');
            $carriedOverOffice = $request->input('carriedOverOffice');
            $depreciationTypeId = $request->input('selectDepreciationTypeId');
            $salvageValue = $request->input('salvageValue');
            $usefulLife = $request->input('usefulLife');

            if($isExternalDevice =="Yes"){
                $is_external_device = true;
            }
            else{
                $is_external_device = false;
            }

            if($externalDevice == "Yes"){
                $has_external_device = true;
            }
            else{
                $has_external_device = false;
            }

            if($rentalDevice == "Yes"){
                $is_rental = true;
            }
            else{
                $is_rental = false;
            }

            $existingAsset = DB::table('assets')
                                ->where('asset_id', $assetId)
                                ->where('organization_id', $organization_id)
                                ->first();

            $registrationNumber = $abraviation.'/'.$existingAsset->model_number.'/'.$auto_id.'/'.$year;

            try
            {
                if($request->file('warrantDocument'))
                {
                    $warrantDocument = $request->file('warrantDocument');
                    $file_name = ($warrantDocument)->getClientOriginalName();
                    $temp = explode(".", $file_name);
                    $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $warrantDocument->move(public_path("uploads/assetDocuments/"), $newfilename);

                    $assetRegistration = AssetRegistration::create([
                        'uuid' =>  Str::uuid(),
                        'serial_number' => $serialNumber,
                        'registration_number' => $registrationNumber,
                        'purchase_cost' => $purchaseCost,
                        'unit' => $siUnit,
                        'purchase_date'  => $purchaseDate,
                        'asset_type_id' => $existingAsset->asset_type_id,
                        'asset_id' => $assetId,
                        'fund_source_id' => $selectFundSourceId,
                        'warrant_end_date' => $warrantEndDate,
                        'vendor_id' => $selectVendorId,
                        'asset_description' => $assetDescription,
                        'is_external_device' => $is_external_device,
                        'has_external_device' => $has_external_device,
                        'project_id' => $selectProjectId,
                        'warrant_document' => $newfilename,
                        'is_rental'  => $is_rental,
                        'return_office' => $carriedOverOffice,
                        'return_date' => $returnDate,
                        'salvage_value' => $salvageValue,
                        'useful_life' => $usefulLife,
                        'depreciation_type_id' => $depreciationTypeId,
                        'is_rental'  => $is_rental,
                        'return_office' => $carriedOverOffice,
                        'return_date' => $returnDate,
                        'upload_type_id' => 27,
                        'organization_id' => $organization_id,
                        'created_by' => $user_id
                    ]);
                }
                else{
                    $errorResponse = [
                        'statusCode'=> 408,
                    ];
        
                    return response()->json($errorResponse);
                }

                if($assetTypeId == 3)
                {
                    $assetSpecification = AssetSpecification::create([
                        'uuid' =>  Str::uuid(),
                        'asset_registration_id' => $assetRegistration->asset_registration_id,
                        'ram_capacity' => $request->input('ramCapacity'),
                        'disk_capacity' => $request->input('diskCapacity'),
                        'cpu_capacity' => $request->input('cpuCapacity'),
                        'created_by' => $user_id
                    ]);
                }

                if($isExternalDevice == 'Yes')
                {

                }
                else{
                    
                    if($externalDevice == 'No'){

                    }
                    else
                    {
                        foreach ($selected_assets as $value) 
                        {
                            AssetLinkDevice::create([
                                'uuid' => Str::uuid(),
                                'link_device' => $value,
                                'asset_registration_id' => $assetRegistration->asset_registration_id,
                                'created_by' => $user_id
                            ]);
                        }
                    }
                }

                $assetCondition = AssetCondition::create([
                    'uuid' =>  Str::uuid(),
                    'start_date' => $receivedDate,
                    'condition_id' => $selectConditionId,
                    'asset_registration_id' => $assetRegistration->asset_registration_id,
                    'created_by' => $user_id
                ]);

                $assetDepartment = AssetDepartment::create([
                    'uuid' =>  Str::uuid(),
                    'start_date' => $receivedDate,
                    'admin_hierarchy_id' => $selectAdminHierarchyId,
                    'receive_comment' => Status::received->value,
                    'asset_registration_id' => $assetRegistration->asset_registration_id,
                    'created_by' => $user_id
                ]);

                if(($request->file('assetImage') || $request->file('assetFileDocument')) && $request->file('warrantDocument'))
                {
                    if($request->file('assetImage'))
                    {
                        $assetImage = $request->file('assetImage');
                        $file_name = ($assetImage)->getClientOriginalName();
                        $temp = explode(".", $file_name);
                        $newAssetImage = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                        $assetImage->move(public_path("uploads/assetDocuments/"), $newAssetImage);

                        $saveFile = $newAssetImage;
                    }
                    else if($request->file('assetFileDocument'))
                    {
                        $assetFile = $request->file('assetFileDocument');
                        $file_name = ($assetFile)->getClientOriginalName();
                        $temp = explode(".", $file_name);
                        $newAssetFile = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                        $assetFile->move(public_path("uploads/assetDocuments/"), $newAssetFile);

                        $saveFile = $newAssetFile;

                        if($assetTypeId == 7)
                        {
                            $folderName = $request->input('folderName');
                            $accessType = $request->input('accessType');
                            $ownershipType = $request->input('ownershipType');
                            $accessRoles = $request->input('accessRole');

                            $softwareAsset = SoftwareAsset::create([
                                'uuid' =>  Str::uuid(),
                                'folder_name' => $folderName,
                                'access_type' => $accessType,
                                'ownership_type' => $ownershipType,
                                'soft_file_name' => $saveFile,
                                'asset_registration_id' => $assetRegistration->asset_registration_id,
                                'created_by' => $user_id
                            ]);

                            foreach ($accessRoles as $index => $value) 
                            {
                                $softwareAssetAccessRole = SoftwareAssetAccessRole::create([
                                    'uuid' => Str::uuid(),
                                    'software_asset_id' =>  $softwareAsset->software_asset_id,
                                    'access_role' => $value,
                                    'asset_registration_id' => $assetRegistration->asset_registration_id,
                                    'created_by' => $user_id
                                ]);
                            }
                        }
                    }

                    $assetAttachment = AssetAttachment::create([
                        'uuid' =>  Str::uuid(),
                        'file_name' => $saveFile,
                        'upload_type_id' => 25,
                        'asset_registration_id' => $assetRegistration->asset_registration_id,
                        'created_by' => $user_id
                    ]);

                    $assetAttachment = AssetAttachment::create([
                        'uuid' =>  Str::uuid(),
                        'file_name' => $newfilename,
                        'upload_type_id' => 27,
                        'asset_registration_id' => $assetRegistration->asset_registration_id,
                        'created_by' => $user_id
                    ]);
                }

                if($is_rental && $request->file('rentalIdentity') && $request->file('rentalFile'))
                {
                    $firstName = $request->input('rentalFirstName');
                    $middleName = $request->input('rentalMiddleName');
                    $lastName = $request->input('rentalLastName');
                    $gender = $request->input('rentalGender');
                    $address = $request->input('rentalAddress');
                    $phoneNo = $request->input('rentalPhoneNo');
                    $email = $request->input('rentalEmail');
                    $rentalPeriod = $request->input('rentalPeriod');
                    $rentalAmount = $request->input('rentalAmount');
                    $rentalSiUnit = $request->input('rentalSiUnit');
                    $rentalStartDate = $request->input('rentalStartDate');
                    $rentalEndDate = $request->input('rentalEndDate');

                    $rentalIdentity = $request->file('rentalIdentity');
                    $rent_file_name = ($rentalIdentity)->getClientOriginalName();
                    $temp = explode(".", $rent_file_name);
                    $rentalIdentityFile = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $rentalIdentity->move(public_path("uploads/assetDocuments/"), $rentalIdentityFile);

                    $rentalFile = $request->file('rentalFile');
                    $file_name = ($rentalFile)->getClientOriginalName();
                    $temp = explode(".", $file_name);
                    $newRentalFile = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $rentalFile->move(public_path("uploads/assetDocuments/"), $newRentalFile);

                    $rentalAsset = RentalAsset::create([
                        'uuid' =>  Str::uuid(),
                        'asset_registration_id' => $assetRegistration->asset_registration_id,
                        'rent_period' => $rentalPeriod,
                        'rent_cost' => $rentalAmount,
                        'rent_si_unit' => $rentalSiUnit,
                        'rent_start_date' => $rentalStartDate,
                        'rent_end_date' => $rentalEndDate,
                        'rent_file_name' => $newRentalFile,
                        'upload_type_id' => 27,
                        'created_by' => $user_id
                    ]);

                    $rentalPerson = RentalPerson::create([
                        'uuid' =>  Str::uuid(),
                        'first_name' => $firstName,
                        'middle_name' => $middleName,
                        'last_name' => $lastName,
                        'gender' => $gender,
                        'address' => $address,
                        'phone_no' => $phoneNo,
                        'email' => $email,
                        'upload_type_id' => 5,
                        'identity_file_name' => $rentalIdentityFile,
                        'asset_registration_id' =>$assetRegistration->asset_registration_id,
                        'rental_asset_id' => $rentalAsset->rental_asset_id,
                        'created_by' => $user_id
                    ]);
                }

                $respose =[
                    'statusCode'=> 201
                ];

                return response()->json($respose);  
            } 
            catch (Exception $e)
            {
                DB::rollback();
                $errorResponse = [
                    'statusCode'=> 500,
                    'message'=>$e->getMessage()
                ];

                return response()->json($errorResponse);
            } 
        }
        else{
             $respose =[
                    'statusCode'=> 401
                ];
                return response()->json($respose);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroyAsset($asset_registration_id)
    {
        if(auth()->user()->can('Delete Asset'))
        { 
            $delete = AssetRegistration::find($asset_registration_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Asset Blocked Successfuly',
                'statusCode'=> 201
            ];

            return response()->json($successResponse);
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
    public function unBlockAsset($asset_registration_id)
    {
        if(auth()->user()->can('Delete Asset'))
        { 
            try{
                $asset = AssetRegistration::withTrashed()->find($asset_registration_id);
                $asset->deleted_at  = null;
                $asset->update();

                $successResponse = [
                    'message'=>'Asset Registration unBlock Successfuly',
                    'statusCode'=> 201
                ];

                return response()->json($successResponse); 
            }
            catch (Exception $e)
            {
                $errorResponse = [
                   'message'=>'Asset Type Server Error',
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function transferAsset(Request $request)
    {
        $user_id = auth()->user()->id;
        $currentDate = date('Y-m-d');

        if(auth()->user()->can('Transfer Asset') && !auth()->user()->hasRole('ROLE ADMIN') && $request->file('upload_excel'))
        {
            try
            {
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new AssetTransferImport,request()->file('upload_excel'));

                $respose =[
                    'statusCode'=> 201
                ];

                return response()->json($respose);
            }
            catch (ValidationException $e) 
            {
                $failures = $e->failures();
                $errorResponse = [
                    'statusCode' => 422,
                    'errors' => [],
                ];
            
                foreach ($failures as $failure) {
                    $errorResponse['errors'][] = [
                        'row' => $failure->row(), 
                        'attribute' => $failure->attribute(),
                        'errors' => $failure->errors(),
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
        else if(auth()->user()->can('Transfer Asset') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $app_comment = $request->input('requestComment');
            $transferDate = $request->input('transferDate');
            $adminHierarchyId = $request->input('transferAdminHierarchyId');
            $selected_assets = $request->input('selected_asset_id', []);

            foreach ($selected_assets as $value) 
            {
                $data = DB::table('asset_registrations')
                        ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                        ->select('asset_departments.asset_department_id','asset_departments.asset_registration_id')
                        ->where('asset_registrations.registration_number', '=',$value)
                        ->where('asset_registrations.organization_id', '=',$organization_id)
                        ->whereNull('asset_registrations.deleted_at')
                        ->whereNull('asset_departments.deleted_at')
                        ->first(); 

                if (!$data) {

                }
                else{
                    $assetDepartmentId = $data->asset_department_id; 
                    $assetRegistratinId = $data->asset_registration_id; 
    
                    $delete = AssetDepartment::find($assetDepartmentId);
                    
                    if ($delete != null) {
                        $delete->delete();
                    }

                    AssetDepartment::create([
                        'uuid' => Str::uuid(),
                        'start_date' => $transferDate,
                        'admin_hierarchy_id' => $adminHierarchyId,
                        'receive_comment' => $app_comment,
                        'asset_registration_id' => $assetRegistratinId,
                        'created_by' => $user_id
                    ]);
                }
            }
            
            $respose =[
                'statusCode'=> 201
            ];

            return response()->json($respose);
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function assignStaffAsset(Request $request)
    {
        $user_id = auth()->user()->id;
        $currentDate = date('Y-m-d');

        if(auth()->user()->can('Transfer Asset') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $assetRegistrationId = $request->input('assetRegistrationId');
            $selected_assets = $request->input('selected_staff_id', []);

            foreach ($selected_assets as $value) 
            {
                $staffDetails = DB::table('staffs')
                                ->select('staffs.staff_id','staffs.user_id')
                                ->where('staffs.user_id', $value)
                                ->whereNull('staffs.deleted_at')
                                ->first();

                try
                {
                    DB::table('staff_assets')
                    ->where('asset_registration_id', $assetRegistrationId)
                    ->whereNull('deleted_at')
                    ->update([
                        'deleted_at' => \Carbon\Carbon::now(),
                    ]);   

                    StaffAsset::create([
                        'uuid' => Str::uuid(),
                        'start_date' => $currentDate,
                        'staff_id' => $staffDetails->staff_id,
                        'user_id' => $value,
                        'asset_registration_id' => $assetRegistrationId,
                        'created_by' => $user_id
                    ]);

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
            
            $respose =[
                'statusCode'=> 201
            ];

            return response()->json($respose);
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
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getRegisteredAsset($asset_registration_id)
    {
        if(auth()->user()->can('Update Asset'))
        { 
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            try{

                $assets =  DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->join('asset_conditions', 'asset_conditions.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('conditions', 'conditions.condition_id', '=', 'asset_conditions.condition_id')
                            ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'asset_registrations.fund_source_id')
                            ->join('vendors', 'vendors.vendor_id', '=', 'asset_registrations.vendor_id')
                            ->leftJoin('asset_specifications', 'asset_specifications.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->select('assets.uuid','assets.asset_name','assets.asset_id','assets.model_number','asset_types.asset_type_id','asset_types.type_name','asset_registrations.asset_registration_id','asset_registrations.serial_number','asset_registrations.purchase_cost','asset_registrations.unit','asset_registrations.purchase_date','asset_registrations.warrant_end_date','asset_registrations.fund_source_id','fund_sources.source_name','asset_registrations.vendor_id','vendors.vendor_name','asset_registrations.deleted_at','asset_conditions.condition_id','conditions.condition_name','admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name','asset_departments.start_date','asset_specifications.ram_capacity','asset_specifications.disk_capacity','asset_specifications.cpu_capacity')
                            ->where('asset_registrations.asset_registration_id',$asset_registration_id)
                            ->whereNull('asset_registrations.deleted_at')
                            ->whereNull('asset_departments.deleted_at')
                            ->whereNull('asset_conditions.deleted_at')
                            ->whereNull('asset_specifications.deleted_at')
                            ->first();

                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.asset_type_id','asset_types.type_name','asset_types.uuid')
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $assetsList = DB::table('assets')
                                ->select('assets.asset_id','assets.asset_name','assets.model_number','assets.uuid')
                                ->where('assets.organization_id', $organization_id)
                                ->where('assets.asset_type_id', $assets->asset_type_id)
                                ->whereNull("assets.deleted_at")
                                ->get();   
                                
                $fundSources =  DB::table('fund_sources')
                                ->select('fund_sources.fund_source_id','fund_sources.source_name','fund_sources.uuid')
                                ->where("fund_sources.organization_id",$organization_id)
                                ->get(); 
                                
                $vendors =  DB::table('vendors')
                            ->select('vendors.vendor_id','vendors.vendor_name','vendors.uuid')
                            ->where("vendors.organization_id",$organization_id)
                            ->get();  
                            
                $conditions = DB::table('conditions')
                            ->select('conditions.condition_id','conditions.condition_name','conditions.uuid')
                            ->where('conditions.organization_id',$organization_id)
                            ->whereNull("conditions.deleted_at")
                            ->get();  

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name','admin_hierarchies.admin_hierarchy_id')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 

                $response = [
                        'statusCode'=> 200,
                    ];

                return response()->json([$assets,$assetTypes,$assetsList,$fundSources,$vendors,$conditions,$adminHierarchies,$response]);
            }
            catch (Exception $e)
            {
                $errorResponse = [
                   'message'=>'Asset Type Server Error',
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateAsset(Request $request)
    {
        $year = date("Y");
        $user_id = auth()->user()->id;
        $auto_id = random_int(100000, 999990);

        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
        $abraviation = $organizationData[0]->abraviation;
       
        if(auth()->user()->can('Create Asset') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $assetRegistrationId = $request->input('editAssetRegistrationId');
            $assetTypeId = $request->input('editSelectAssetType');
            $assetId = $request->input('editSelectAssetBrand');
            $serialNumber = $request->input('editSerialNumber');
            $purchaseCost = $request->input('editPurchaseCost');
            $siUnit = $request->input('editSiUnit');
            $purchaseDate = $request->input('editPurchaseDate');
            $selectFundSourceId = $request->input('editSelectFundSourceId');
            $warrantEndDate = $request->input('editWarrantEndDate');
            $selectVendorId = $request->input('editSelectVendorId');
            $receivedDate = $request->input('editReceivedDate');
            $selectConditionId = $request->input('editSelectConditionId');
            $selectAdminHierarchyId = $request->input('editSelectAdminHierarchyId');

            try
            {
                DB::table('asset_registrations')
                ->where('asset_registration_id', $assetRegistrationId)
                ->whereNull('deleted_at')
                ->update([
                    'serial_number' => $serialNumber,
                    'purchase_cost' => $purchaseCost,
                    'unit' => $siUnit,
                    'purchase_date'  => $purchaseDate,
                    'asset_type_id' => $assetTypeId,
                    'asset_id' => $assetId,
                    'fund_source_id' => $selectFundSourceId,
                    'warrant_end_date' => $warrantEndDate,
                    'vendor_id' => $selectVendorId,
                    'organization_id' => $organization_id,
                    'created_by' => $user_id
                ]);

                if($assetTypeId == 1)
                {
                    DB::table('asset_specifications')
                    ->where('asset_registration_id', $assetRegistrationId)
                    ->whereNull('deleted_at')
                    ->update([
                        'asset_registration_id' => $assetRegistrationId,
                        'ram_capacity' => $request->input('editRamCapacity'),
                        'disk_capacity' => $request->input('editDiskCapacity'),
                        'cpu_capacity' => $request->input('editCpuCapacity'),
                        'created_by' => $user_id
                    ]);
                }

                DB::table('asset_conditions')
                ->where('asset_registration_id', $assetRegistrationId)
                ->whereNull('deleted_at')
                ->update([
                   'start_date' => $receivedDate,
                    'condition_id' => $selectConditionId,
                    'asset_registration_id' => $assetRegistrationId,
                    'created_by' => $user_id
                ]);

                DB::table('asset_departments')
                ->where('asset_registration_id', $assetRegistrationId)
                ->whereNull('deleted_at')
                ->update([
                    'start_date' => $receivedDate,
                    'admin_hierarchy_id' => $selectAdminHierarchyId,
                    'receive_comment' => Status::received->value,
                    'asset_registration_id' => $assetRegistrationId,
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
        }
        else{
             $respose =[
                    'statusCode'=> 401
                ];
                return response()->json($respose);
        }
    }

    public function assetMaintenance(Request $request)
    {
        $year = date("Y");
        $user_id = auth()->user()->id;
        $auto_id = random_int(100000, 999990);

        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
        $abraviation = $organizationData[0]->abraviation;
       
        if(auth()->user()->can('Create Asset') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $maintAssetRegistrationId = $request->input('maintAssetRegistrationId');
            $maintenanceDate = $request->input('maintenancesDate');
            $maintConditionId = $request->input('maintConditionId');
            $maintComment = $request->input('maintComment');
            $replaceableDevice = $request->input('replaceableDevice');
            $assetTypeId = $request->input('maintAssetTypeId');
            $MaintClass = $request->input('MaintClass');

            $nextMaintDate = $request->input('nextMaintDate');
            $maintenancesCost = $request->input('maintenancesCost');

            try
            {
                if($request->file('maintenanceFile'))
                {
                    $maintenanceFile = $request->file('maintenanceFile');
                    $file_name = ($maintenanceFile)->getClientOriginalName();
                    $temp = explode(".", $file_name);
                    $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $maintenanceFile->move(public_path("uploads/assetDocuments/"), $newfilename);

                    $assetMaintenance = AssetMaintenance::create([
                        'uuid' =>  Str::uuid(),
                        'maintenance_date' => $maintenanceDate,
                        'next_maint_date' => $nextMaintDate,
                        'maintenances_cost' => $maintenancesCost,
                        'file_name' => $newfilename,
                        'upload_type_id' => 26,
                        'condition_id' => $maintConditionId,
                        'description' => $maintComment,
                        'replaceable_device' => $replaceableDevice,
                        'asset_registration_id' =>$maintAssetRegistrationId,
                        'created_by' => $user_id
                    ]);
                }
                else{

                    $$newfilename = random_int(1000000000, 9999999999).time().".png"; 

                    $assetMaintenance = AssetMaintenance::create([
                        'uuid' =>  Str::uuid(),
                        'maintenance_date' => $maintenanceDate,
                        'next_maint_date' => $nextMaintDate,
                        'maintenances_cost' => $maintenancesCost,
                        'file_name' => $newfilename,
                        'upload_type_id' => 26,
                        'condition_id' => $maintConditionId,
                        'description' => $maintComment,
                        'replaceable_device' => $replaceableDevice,
                        'maint_class' => $MaintClass,
                        'asset_registration_id' =>$maintAssetRegistrationId,
                        'created_by' => $user_id
                    ]);

                }

                if($assetTypeId == 3)
                {
                    DB::table('asset_specifications')
                    ->where('asset_registration_id', $maintAssetRegistrationId)
                    ->whereNull('deleted_at')
                    ->update([
                        'deleted_at' => \Carbon\Carbon::now(),
                    ]);

                    $assetSpecification = AssetSpecification::create([
                        'uuid' =>  Str::uuid(),
                        'asset_registration_id' => $maintAssetRegistrationId,
                        'ram_capacity' => $request->input('maintRamCapacity'),
                        'disk_capacity' => $request->input('maintDiskCapacity'),
                        'cpu_capacity' => $request->input('maintCpuCapacity'),
                        'created_by' => $user_id
                    ]);
                }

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
        }
        else{
             $respose =[
                    'statusCode'=> 401
                ];
                return response()->json($respose);
        }
    }

    public function uploadAssetFile(Request $request)
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->can('Create Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $assetUploadType = $request->input('assetUploadType');
            $asset_registration_id = $request->input('assetFileRegistrationId');

            try
            {
                if($request->file('assetFile'))
                {
                    $assetFile = $request->file('assetFile');
                    $logo_file_name = ($assetFile)->getClientOriginalName();
                    $temp = explode(".", $logo_file_name);
                    $logoFileName = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $assetFile->move(public_path("uploads/assetDocuments/"), $logoFileName);

                    $assetAttachment = AssetAttachment::create([
                        'uuid' =>  Str::uuid(),
                        'file_name' => $logoFileName,
                        'upload_type_id' => $assetUploadType,
                        'asset_registration_id' => $asset_registration_id,
                        'created_by' => $user_id
                    ]);

                    $respose =[
                        'statusCode'=> 201
                    ];
                                    
                    return response()->json($respose);
                }
                else
                {
                    $respose =[
                        'statusCode'=> 407
                    ];
                                    
                    return response()->json($respose);
                }

            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>$e->getMessage()
                ];

                return response()->json($errorResponse);
            }

        }else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    public function saleAsset(Request $request)
    {
        $user_id = auth()->user()->id;
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
        $abraviation = $organizationData[0]->abraviation;
       
        if(auth()->user()->can('Create Asset') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $firstName = $request->input('buyerFirstName');
            $middleName = $request->input('buyerMiddleName');
            $lastName = $request->input('buyerLastName');
            $gender = $request->input('buyerGender');
            $address = $request->input('buyerAddress');
            $phoneNo = $request->input('buyerPhoneNo');

            $assetRegistrationId = $request->input('saleAssetRegistrationId');
            $saleDate = $request->input('saleDate');
            $saleCost = $request->input('saleCost');
            $saleComment = $request->input('saleComment');

            try
            {
                if($request->file('saleFile'))
                {
                    $saleFile = $request->file('saleFile');
                    $file_name = ($saleFile)->getClientOriginalName();
                    $temp = explode(".", $file_name);
                    $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $saleFile->move(public_path("uploads/assetDocuments/"), $newfilename);

                    $assetBuyer = AssetBuyer::create([
                        'uuid' =>  Str::uuid(),
                        'first_name' => $firstName,
                        'middle_name' => $middleName,
                        'last_name' => $lastName,
                        'gender' => $gender,
                        'address' => $address,
                        'phone_no' => $phoneNo,
                        'upload_type_id' => 28,
                        'sale_file_name' => $newfilename,
                        'asset_registration_id' =>$assetRegistrationId,
                        'price_cost' => $saleCost,
                        'sold_date' => $saleDate,
                        'sale_comment' =>$saleComment,
                        'created_by' => $user_id
                    ]);
                }
                else{

                    $$newfilename = random_int(1000000000, 9999999999).time().".pdf"; 

                    $assetBuyer = AssetBuyer::create([
                        'uuid' =>  Str::uuid(),
                        'first_name' => $firstName,
                        'middle_name' => $middleName,
                        'last_name' => $lastName,
                        'gender' => $gender,
                        'address' => $address,
                        'phone_no' => $phoneNo,
                        'upload_type_id' => 28,
                        'sale_file_name' => $newfilename,
                        'asset_registration_id' =>$assetRegistrationId,
                        'price_cost' => $saleCost,
                        'sold_date' => $saleDate,
                        'sale_comment' =>$saleComment,
                        'created_by' => $user_id
                    ]);
                }

                DB::table('asset_registrations')
                    ->where('asset_registration_id', $assetRegistrationId)
                    ->whereNull('deleted_at')
                    ->update([
                        'deleted_at' => \Carbon\Carbon::now(),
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
        }
        else{
             $respose =[
                    'statusCode'=> 401
                ];
                return response()->json($respose);
        }
    }

    public function viewAssetReport()
    {
        $report_type_id = 'Registed-Report';
        $search = 0;
        if(auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            
            $organization_id = $organizationData[0]->organization_id;

            $assetTypes = DB::table('asset_types')
                            ->select('asset_types.uuid','asset_types.type_name','asset_types.uuid')
                            ->where('asset_types.parent_id','!=',null)
                            ->whereNull('asset_types.deleted_at')
                            ->get();

            $adminHierarchies = DB::table('admin_hierarchies')
                            ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                            ->where("admin_hierarchies.is_working_area",true)
                            ->where("admin_hierarchies.organization_id",$organization_id)
                            ->whereNull("admin_hierarchies.deleted_at")
                            ->get();  

            $assets = DB::table('assets')
                        ->join('users', 'users.id', '=', 'assets.created_by')
                        ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                        ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                        ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                        ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                        ->select(
                            'assets.uuid',
                            'assets.asset_name',
                            'assets.asset_id',
                            'assets.model_number',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                            'asset_types.type_name',
                            'asset_registrations.serial_number',
                            'asset_registrations.registration_number',
                            'admin_hierarchies.admin_hierarchy_name',
                            'asset_registrations.deleted_at',
                            'asset_registrations.asset_registration_id',
                            'asset_types.uuid as asset_type_uuid'
                        )
                        ->where('asset_registrations.organization_id', $organization_id)
                        // ->where('asset_departments.admin_hierarchy_id', $adminHierarchies[0]->admin_hierarchy_id)
                        ->where('asset_types.asset_type_id', 3)
                        ->whereNull('asset_departments.deleted_at')
                        ->get();

            if(sizeof($assets) == 0){
                $assetTypes = DB::table('asset_types')
                            ->select('asset_types.uuid as asset_type_uuid','asset_types.type_name','asset_types.uuid')
                            ->where('asset_types.parent_id','!=',null)
                             ->where('asset_types.asset_type_id', 3)
                            ->whereNull('asset_types.deleted_at')
                            ->get();

                $assetTypeId = $assetTypes[0]->asset_type_uuid; 
            }
            else{
                $assetTypeId = $assets[0]->asset_type_uuid; 
            }
                 
        }
        else{
            
        }

        return view('management.assetReport.index')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>$search,'assetTypeId'=>$assetTypeId,'report_type_id'=>$report_type_id]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showAssetReport(Request $request)
    {
        $asset_type_id = $request->input('asset_type_id');
        $report_type_id = $request->input('report_type_id');
        $admin_hierarchy_id = $request->input('admin_hierarchy_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        if(empty($report_type_id) && empty($asset_type_id)){
            $report_type_id = '00000';
            $admin_hierarchy_id = '00000';
            $asset_type_id = '00000';
            
            return redirect()->action([AssetController::class, 'viewFilterAssetReport'],[$asset_type_id,$report_type_id,$startDate,$endDate]);
        }else
        {
            if((empty($asset_type_id) || $asset_type_id == null) && empty($startDate) && empty($endDate)){
                $asset_type_id = 0;
                $startDate = '0000-01-01'; 
                $endDate = '0000-01-01';
            }

            if((empty($asset_type_id) || $asset_type_id == null)){
                $asset_type_id = 'Not Selected';
            }

            if($report_type_id =='Rental-Report')
            {
                return redirect()->action([AssetController::class, 'viewFilterAssetRentalReport'], [$asset_type_id,$report_type_id,$startDate,$endDate]);
            }
            else if($report_type_id =='Transfer-Report')
            {
                return redirect()->action([AssetController::class, 'viewFilterAssetTransferReport'], [$asset_type_id,$report_type_id,$startDate,$endDate]);
            }
            else if($report_type_id =='Warant-Expired-Report')
            {
                 return redirect()->action([AssetController::class, 'viewFilterAssetExpireReport'], [$asset_type_id,$report_type_id,$startDate,$endDate]);
                
            }
            else if($report_type_id =='Maintenance-Report')
            {
                return redirect()->action([AssetController::class, 'viewFilterAssetMaintenanceReport'], [$asset_type_id,$report_type_id,$startDate,$endDate]);
                
            }
            else{
                return redirect()->action([AssetController::class, 'viewFilterAssetReport'], [$asset_type_id,$report_type_id,$startDate,$endDate]);

            }
        } 
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewFilterAssetRentalReport($asset_type_id,$report_type_id,$startDate,$endDate)
    {
        $user_id = auth()->user()->id;

       if(auth()->user()->hasRole('Asset Service -Admin') || auth()->user()->hasRole('All Service -Admin') || auth()->user()->hasRole('Asset And Project Service -Admin') || auth()->user()->hasRole('Human Rsource And Asset Service -Admin')){
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            {  
                if ((empty($asset_type_id) || $asset_type_id === 'Not Selected') && ($startDate = '0000-01-01' || $endDate = '0000-01-01')) 
                {
                     $assets =  DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->join('rental_assets', 'rental_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('rental_peoples', 'rental_peoples.rental_asset_id', '=', 'rental_assets.rental_asset_id')
                            ->select('assets.uuid','assets.asset_name','assets.asset_id','assets.model_number','users.first_name','users.middle_name','users.last_name','asset_types.type_name','asset_registrations.serial_number','asset_registrations.registration_number','admin_hierarchies.admin_hierarchy_name','asset_registrations.deleted_at','asset_registrations.asset_registration_id','rental_assets.rent_period','rental_assets.rent_cost','rental_assets.rent_si_unit','rental_assets.rent_start_date','rental_assets.rent_end_date','rental_assets.rent_file_name','rental_peoples.first_name','rental_peoples.middle_name','rental_peoples.last_name','rental_peoples.gender','rental_peoples.address','rental_peoples.phone_no','rental_peoples.email')
                            ->where('asset_registrations.organization_id',$organization_id)
                            // ->where('asset_types.uuid',$asset_type_id)
                            ->where('asset_registrations.is_rental',true)
                            ->whereNull('asset_departments.deleted_at')
                            ->get();
                }
                else{
                    $assets =  DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->join('rental_assets', 'rental_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('rental_peoples', 'rental_peoples.rental_asset_id', '=', 'rental_assets.rental_asset_id')
                            ->select('assets.uuid','assets.asset_name','assets.asset_id','assets.model_number','users.first_name','users.middle_name','users.last_name','asset_types.type_name','asset_registrations.serial_number','asset_registrations.registration_number','admin_hierarchies.admin_hierarchy_name','asset_registrations.deleted_at','asset_registrations.asset_registration_id','rental_assets.rent_period','rental_assets.rent_cost','rental_assets.rent_si_unit','rental_assets.rent_start_date','rental_assets.rent_end_date','rental_assets.rent_file_name','rental_peoples.first_name','rental_peoples.middle_name','rental_peoples.last_name','rental_peoples.gender','rental_peoples.address','rental_peoples.phone_no','rental_peoples.email')
                            ->where('asset_registrations.organization_id',$organization_id)
                            ->where('asset_types.uuid',$asset_type_id)
                            ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                            ->where('asset_registrations.is_rental',true)
                            ->whereNull('asset_departments.deleted_at')
                            ->get();
                }
                
                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name','asset_types.uuid')
                                ->where('asset_types.parent_id','!=',null)
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 
                return view('management.assetReport.rental')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1,'assetTypeId'=>$asset_type_id,'report_type_id'=>$report_type_id]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }

        }                      
        else if(auth()->user()->can('Fund Source'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            {  
                if ((empty($asset_type_id) || $asset_type_id === 'Not Selected') && ($startDate = '0000-01-01' || $endDate = '0000-01-01')) {
                    $assets =  DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->join('rental_assets', 'rental_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('rental_peoples', 'rental_peoples.rental_asset_id', '=', 'rental_assets.rental_asset_id')
                                ->select('assets.uuid','assets.asset_name','assets.asset_id','assets.model_number','users.first_name','users.middle_name','users.last_name','asset_types.type_name','asset_registrations.serial_number','asset_registrations.registration_number','admin_hierarchies.admin_hierarchy_name','asset_registrations.deleted_at','asset_registrations.asset_registration_id','rental_assets.rent_period','rental_assets.rent_cost','rental_assets.rent_si_unit','rental_assets.rent_start_date','rental_assets.rent_end_date','rental_assets.rent_file_name','rental_peoples.first_name','rental_peoples.middle_name','rental_peoples.last_name','rental_peoples.gender','rental_peoples.address','rental_peoples.phone_no','rental_peoples.email')
                                ->where('asset_registrations.organization_id',$organization_id)
                                ->where('asset_registrations.fund_source_id',$fund_source_id)
                                ->where('asset_registrations.is_rental',true)
                                ->whereNull('asset_departments.deleted_at')
                                ->get();
                }
                else{
                    $assets =  DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->join('rental_assets', 'rental_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('rental_peoples', 'rental_peoples.rental_asset_id', '=', 'rental_assets.rental_asset_id')
                            ->select('assets.uuid','assets.asset_name','assets.asset_id','assets.model_number','users.first_name','users.middle_name','users.last_name','asset_types.type_name','asset_registrations.serial_number','asset_registrations.registration_number','admin_hierarchies.admin_hierarchy_name','asset_registrations.deleted_at','asset_registrations.asset_registration_id','rental_assets.rent_period','rental_assets.rent_cost','rental_assets.rent_si_unit','rental_assets.rent_start_date','rental_assets.rent_end_date','rental_assets.rent_file_name','rental_peoples.first_name','rental_peoples.middle_name','rental_peoples.last_name','rental_peoples.gender','rental_peoples.address','rental_peoples.phone_no','rental_peoples.email')
                            ->where('asset_registrations.organization_id',$organization_id)
                            ->where('asset_types.uuid',$asset_type_id)
                            ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                            ->where('asset_registrations.fund_source_id',$fund_source_id)
                            ->where('asset_registrations.is_rental',true)
                            ->whereNull('asset_departments.deleted_at')
                            ->get();

                }

                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name','asset_types.uuid')
                                ->where('asset_types.parent_id','!=',null)
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 

                return view('management.assetReport.rental')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1,'assetTypeId'=>$asset_type_id,'report_type_id'=>$report_type_id]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            
            try
            {  
                if ((empty($asset_type_id) || $asset_type_id === 'Not Selected') && ($startDate = '0000-01-01' || $endDate = '0000-01-01')) {
                    $assets =  DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->join('rental_assets', 'rental_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('rental_peoples', 'rental_peoples.rental_asset_id', '=', 'rental_assets.rental_asset_id')
                                ->select('assets.uuid','assets.asset_name','assets.asset_id','assets.model_number','users.first_name','users.middle_name','users.last_name','asset_types.type_name','asset_registrations.serial_number','asset_registrations.registration_number','admin_hierarchies.admin_hierarchy_name','asset_registrations.deleted_at','asset_registrations.asset_registration_id','rental_assets.rent_period','rental_assets.rent_cost','rental_assets.rent_si_unit','rental_assets.rent_start_date','rental_assets.rent_end_date','rental_assets.rent_file_name','rental_peoples.first_name','rental_peoples.middle_name','rental_peoples.last_name','rental_peoples.gender','rental_peoples.address','rental_peoples.phone_no','rental_peoples.email')
                                ->where('asset_registrations.organization_id',$organization_id)
                                // ->where('asset_departments.admin_hierarchy_id',$adminHierarchies[0]->admin_hierarchy_id)
                                // ->where('asset_types.uuid',$asset_type_id)
                                ->where('asset_registrations.is_rental',true)
                                ->whereNull('asset_departments.deleted_at')
                                ->get();
                }
                else{
                    $assets =  DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->join('rental_assets', 'rental_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('rental_peoples', 'rental_peoples.rental_asset_id', '=', 'rental_assets.rental_asset_id')
                                ->select('assets.uuid','assets.asset_name','assets.asset_id','assets.model_number','users.first_name','users.middle_name','users.last_name','asset_types.type_name','asset_registrations.serial_number','asset_registrations.registration_number','admin_hierarchies.admin_hierarchy_name','asset_registrations.deleted_at','asset_registrations.asset_registration_id','rental_assets.rent_period','rental_assets.rent_cost','rental_assets.rent_si_unit','rental_assets.rent_start_date','rental_assets.rent_end_date','rental_assets.rent_file_name','rental_peoples.first_name','rental_peoples.middle_name','rental_peoples.last_name','rental_peoples.gender','rental_peoples.address','rental_peoples.phone_no','rental_peoples.email')
                                ->where('asset_registrations.organization_id',$organization_id)
                                ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                                ->where('asset_types.uuid',$asset_type_id)
                                ->where('asset_registrations.is_rental',true)
                                ->whereNull('asset_departments.deleted_at')
                                ->get();
                }

                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name')
                                ->where('asset_types.parent_id','!=',null)
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 
                                    
                return view('management.assetReport.rental')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1,'assetTypeId'=>$asset_type_id,'report_type_id'=>$report_type_id]);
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
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewFilterAssetTransferReport($asset_type_id,$report_type_id,$startDate,$endDate)
    {
        $user_id = auth()->user()->id;

      if(auth()->user()->hasRole('Asset Service -Admin') || auth()->user()->hasRole('All Service -Admin') || auth()->user()->hasRole('Asset And Project Service -Admin') || auth()->user()->hasRole('Human Rsource And Asset Service -Admin')){
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            {  
                if ((empty($asset_type_id) || $asset_type_id === 'Not Selected') && ($startDate = '0000-01-01' || $endDate = '0000-01-01')) 
                {
                    $assets = DB::table('assets as a')
                                ->join('asset_registrations as ar', 'ar.asset_id', '=', 'a.asset_id')
                                ->joinSub(
                                    DB::table('asset_departments')
                                        ->select('asset_registration_id', DB::raw('COUNT(*) as dept_count'))
                                        ->groupBy('asset_registration_id')
                                        ->havingRaw('COUNT(*) >= 2'),
                                    'ad_counts',
                                    'ad_counts.asset_registration_id',
                                    '=',
                                    'ar.asset_registration_id'
                                )
                                ->join('users as u', 'u.id', '=', 'a.created_by')
                                ->join('asset_types as at', 'at.asset_type_id', '=', 'a.asset_type_id')
                                ->leftJoin('asset_departments as ad', 'ad.asset_registration_id', '=', 'ar.asset_registration_id') // optional: to get 1 hierarchy
                                ->leftJoin('admin_hierarchies as ah', 'ah.admin_hierarchy_id', '=', 'ad.admin_hierarchy_id')
                                ->where('ar.organization_id', $organization_id)
                                ->whereNull('ad.deleted_at')
                                ->select(
                                    'a.uuid',
                                    'a.asset_name',
                                    'a.asset_id',
                                    'a.model_number',
                                    'u.first_name',
                                    'u.middle_name',
                                    'u.last_name',
                                    'at.type_name',
                                    'ar.serial_number',
                                    'ar.registration_number',
                                    'ar.deleted_at',
                                    'ad.asset_registration_id',
                                    'ah.admin_hierarchy_name',
                                    'ad_counts.dept_count'
                                )
                                ->groupBy(
                                    'a.uuid',
                                    'a.asset_name',
                                    'a.asset_id',
                                    'a.model_number',
                                    'u.first_name',
                                    'u.middle_name',
                                    'u.last_name',
                                    'at.type_name',
                                    'ar.serial_number',
                                    'ar.registration_number',
                                    'ar.deleted_at',
                                    'ad.asset_registration_id',
                                    'ah.admin_hierarchy_name',
                                    'ad_counts.dept_count'
                                )
                                ->get();
                                
                }
                else{

                    $assets = DB::table('assets as a')
                                ->join('asset_registrations as ar', 'ar.asset_id', '=', 'a.asset_id')
                                ->joinSub(
                                    DB::table('asset_departments')
                                        ->select('asset_registration_id', DB::raw('COUNT(*) as dept_count'))
                                        ->groupBy('asset_registration_id')
                                        ->havingRaw('COUNT(*) >= 2'),
                                    'ad_counts',
                                    'ad_counts.asset_registration_id',
                                    '=',
                                    'ar.asset_registration_id'
                                )
                                ->join('users as u', 'u.id', '=', 'a.created_by')
                                ->join('asset_types as at', 'at.asset_type_id', '=', 'a.asset_type_id')
                                ->leftJoin('asset_departments as ad', 'ad.asset_registration_id', '=', 'ar.asset_registration_id') // optional: to get 1 hierarchy
                                ->leftJoin('admin_hierarchies as ah', 'ah.admin_hierarchy_id', '=', 'ad.admin_hierarchy_id')
                                ->where('ar.organization_id', $organization_id)
                                ->where('at.uuid', $asset_type_id)
                                ->whereBetween('ar.created_at', [$startDate, $endDate])
                                ->whereNull('ad.deleted_at')
                                ->select(
                                    'a.uuid',
                                    'a.asset_name',
                                    'a.asset_id',
                                    'a.model_number',
                                    'u.first_name',
                                    'u.middle_name',
                                    'u.last_name',
                                    'at.type_name',
                                    'ar.serial_number',
                                    'ar.registration_number',
                                    'ar.deleted_at',
                                    'ad.asset_registration_id',
                                    'ah.admin_hierarchy_name',
                                    'ad_counts.dept_count'
                                )
                                ->groupBy(
                                    'a.uuid',
                                    'a.asset_name',
                                    'a.asset_id',
                                    'a.model_number',
                                    'u.first_name',
                                    'u.middle_name',
                                    'u.last_name',
                                    'at.type_name',
                                    'ar.serial_number',
                                    'ar.registration_number',
                                    'ar.deleted_at',
                                    'ad.asset_registration_id',
                                    'ah.admin_hierarchy_name',
                                    'ad_counts.dept_count'
                                )
                                ->get();
                }

                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name','asset_types.uuid')
                                ->where('asset_types.parent_id','!=',null)
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 
                return view('management.assetReport.transfer')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1,'assetTypeId'=>$asset_type_id,'report_type_id'=>$report_type_id]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }

        }                      
        else if(auth()->user()->can('Fund Source'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            {  
                if ((empty($asset_type_id) || $asset_type_id === 'Not Selected') && ($startDate = '0000-01-01' || $endDate = '0000-01-01')) 
                {
                    $assets = DB::table('assets as a')
                                ->join('asset_registrations as ar', 'ar.asset_id', '=', 'a.asset_id')
                                ->joinSub(
                                    DB::table('asset_departments')
                                        ->select('asset_registration_id', DB::raw('COUNT(*) as dept_count'))
                                        ->groupBy('asset_registration_id')
                                        ->havingRaw('COUNT(*) >= 2'),
                                    'ad_counts',
                                    'ad_counts.asset_registration_id',
                                    '=',
                                    'ar.asset_registration_id'
                                )
                                ->join('users as u', 'u.id', '=', 'a.created_by')
                                ->join('asset_types as at', 'at.asset_type_id', '=', 'a.asset_type_id')
                                ->leftJoin('asset_departments as ad', 'ad.asset_registration_id', '=', 'ar.asset_registration_id') // optional: to get 1 hierarchy
                                ->leftJoin('admin_hierarchies as ah', 'ah.admin_hierarchy_id', '=', 'ad.admin_hierarchy_id')
                                ->where('ar.organization_id', $organization_id)
                                ->where('ar.fund_source_id',$fund_source_id)
                                ->whereNull('ad.deleted_at')
                                ->select(
                                    
                                    'a.uuid',
                                    'a.asset_name',
                                    'a.asset_id',
                                    'a.model_number',
                                    'u.first_name',
                                    'u.middle_name',
                                    'u.last_name',
                                    'at.type_name',
                                    'ar.serial_number',
                                    'ar.registration_number',
                                    'ar.deleted_at',
                                    'ad.asset_registration_id',
                                    'ah.admin_hierarchy_name',
                                    'ad_counts.dept_count'
                                )
                                ->groupBy(
                                    'a.uuid',
                                    'a.asset_name',
                                    'a.asset_id',
                                    'a.model_number',
                                    'u.first_name',
                                    'u.middle_name',
                                    'u.last_name',
                                    'at.type_name',
                                    'ar.serial_number',
                                    'ar.registration_number',
                                    'ar.deleted_at',
                                    'ad.asset_registration_id',
                                    'ah.admin_hierarchy_name',
                                    'ad_counts.dept_count'
                                )
                                ->get();         
                }
                else{
                    $assets = DB::table('assets as a')
                                ->join('asset_registrations as ar', 'ar.asset_id', '=', 'a.asset_id')
                                ->joinSub(
                                    DB::table('asset_departments')
                                        ->select('asset_registration_id', DB::raw('COUNT(*) as dept_count'))
                                        ->groupBy('asset_registration_id')
                                        ->havingRaw('COUNT(*) >= 2'),
                                    'ad_counts',
                                    'ad_counts.asset_registration_id',
                                    '=',
                                    'ar.asset_registration_id'
                                )
                                ->join('users as u', 'u.id', '=', 'a.created_by')
                                ->join('asset_types as at', 'at.asset_type_id', '=', 'a.asset_type_id')
                                ->leftJoin('asset_departments as ad', 'ad.asset_registration_id', '=', 'ar.asset_registration_id') // optional: to get 1 hierarchy
                                ->leftJoin('admin_hierarchies as ah', 'ah.admin_hierarchy_id', '=', 'ad.admin_hierarchy_id')
                                ->where('ar.organization_id', $organization_id)
                                ->where('at.uuid', $asset_type_id)
                                ->whereBetween('ar.created_at', [$startDate, $endDate])
                                ->where('ar.fund_source_id',$fund_source_id)
                                ->whereNull('ad.deleted_at')
                                ->select(
                                    'a.uuid',
                                    'a.asset_name',
                                    'a.asset_id',
                                    'a.model_number',
                                    'u.first_name',
                                    'u.middle_name',
                                    'u.last_name',
                                    'at.type_name',
                                    'ar.serial_number',
                                    'ar.registration_number',
                                    'ar.deleted_at',
                                    'ad.asset_registration_id',
                                    'ah.admin_hierarchy_name',
                                    'ad_counts.dept_count'
                                )
                                ->groupBy(
                                    'a.uuid',
                                    'a.asset_name',
                                    'a.asset_id',
                                    'a.model_number',
                                    'u.first_name',
                                    'u.middle_name',
                                    'u.last_name',
                                    'at.type_name',
                                    'ar.serial_number',
                                    'ar.registration_number',
                                    'ar.deleted_at',
                                    'ad.asset_registration_id',
                                    'ah.admin_hierarchy_name',
                                    'ad_counts.dept_count'
                                )
                                ->get();
                }

                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name','asset_types.uuid')
                                ->where('asset_types.parent_id','!=',null)
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 

                return view('management.assetReport.transfer')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1,'assetTypeId'=>$asset_type_id,'report_type_id'=>$report_type_id]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            
            try
            {  
                if ((empty($asset_type_id) || $asset_type_id === 'Not Selected') && ($startDate = '0000-01-01' || $endDate = '0000-01-01')) {
                    $assets =  DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->select(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id',
                                    DB::raw('COUNT(asset_departments.asset_department_id) as dept_count')
                                )
                                ->where('asset_registrations.organization_id', $organization_id)
                                // ->where('asset_types.uuid', $asset_type_id)
                                ->whereNull('asset_departments.deleted_at')
                                ->groupBy(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id'
                                )
                                ->having(DB::raw('COUNT(asset_departments.asset_department_id)'), '>=', 2)
                                ->get();
                }
                else{
                    $assets =  DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->select(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id',
                                    DB::raw('COUNT(asset_departments.asset_department_id) as dept_count')
                                )
                                ->where('asset_registrations.organization_id', $organization_id)
                                ->where('asset_types.uuid', $asset_type_id)
                                ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                                ->whereNull('asset_departments.deleted_at')
                                ->groupBy(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id'
                                )
                                ->having(DB::raw('COUNT(asset_departments.asset_department_id)'), '>=', 2)
                                ->get();
                }


                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name')
                                ->where('asset_types.parent_id','!=',null)
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 
                                    
                return view('management.assetReport.transfer')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1,'assetTypeId'=>$asset_type_id,'report_type_id'=>$report_type_id]);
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
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewFilterAssetExpireReport($asset_type_id,$report_type_id,$startDate,$endDate)
    {
        $user_id = auth()->user()->id;
        $currentDate = Carbon::today()->toDateString();

       if(auth()->user()->hasRole('Asset Service -Admin') || auth()->user()->hasRole('All Service -Admin') || auth()->user()->hasRole('Asset And Project Service -Admin') || auth()->user()->hasRole('Human Rsource And Asset Service -Admin')){
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            {  
                if ((empty($asset_type_id) || $asset_type_id === 'Not Selected') && ($startDate = '0000-01-01' || $endDate = '0000-01-01')) {
                    $assets = DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->select(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id',
                                    'asset_registrations.warrant_end_date'
                                )
                                ->where('asset_registrations.organization_id', $organization_id)
                                ->whereNull('asset_departments.deleted_at')
                                ->get();
                }
                else if(empty($asset_type_id) || $asset_type_id === 'Not Selected'){
                    $assets = DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->select(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id',
                                    'asset_registrations.warrant_end_date'
                                )
                                ->where('asset_registrations.organization_id', $organization_id)
                               ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                                ->whereNull('asset_departments.deleted_at')
                                ->get();
                }
                else{
                    $assets = DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->select(
                                'assets.uuid',
                                'assets.asset_name',
                                'assets.asset_id',
                                'assets.model_number',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'asset_types.type_name',
                                'asset_registrations.serial_number',
                                'asset_registrations.registration_number',
                                'admin_hierarchies.admin_hierarchy_name',
                                'asset_registrations.deleted_at',
                                'asset_registrations.asset_registration_id',
                                'asset_registrations.warrant_end_date'
                            )
                            ->where('asset_registrations.organization_id', $organization_id)
                            ->where('asset_types.uuid', $asset_type_id)
                            ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                            ->whereNull('asset_departments.deleted_at')
                            ->get();
                }

                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name','asset_types.uuid')
                                ->where('asset_types.parent_id','!=',null)
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 
                                    
                return view('management.assetReport.expire')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1,'assetTypeId'=>$asset_type_id,'report_type_id'=>$report_type_id]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }

        }                      
        else if(auth()->user()->can('Fund Source'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            {  
                if ((empty($asset_type_id) || $asset_type_id === 'Not Selected') && ($startDate = '0000-01-01' || $endDate = '0000-01-01')) {
                    $assets = DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->select(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id',
                                    'asset_registrations.warrant_end_date'
                                )
                                ->where('asset_registrations.organization_id', $organization_id)
                                ->where('asset_registrations.fund_source_id',$fund_source_id)
                                ->whereNull('asset_departments.deleted_at')
                                ->get();
                }
                else if(empty($asset_type_id) || $asset_type_id === 'Not Selected'){
                     $assets = DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->select(
                                'assets.uuid',
                                'assets.asset_name',
                                'assets.asset_id',
                                'assets.model_number',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'asset_types.type_name',
                                'asset_registrations.serial_number',
                                'asset_registrations.registration_number',
                                'admin_hierarchies.admin_hierarchy_name',
                                'asset_registrations.deleted_at',
                                'asset_registrations.asset_registration_id',
                                'asset_registrations.warrant_end_date'
                            )
                            ->where('asset_registrations.organization_id', $organization_id)
                            ->where('asset_registrations.fund_source_id',$fund_source_id)
                            ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                            ->whereNull('asset_departments.deleted_at')
                            ->get();
                }
                else{
                    $assets = DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->select(
                                'assets.uuid',
                                'assets.asset_name',
                                'assets.asset_id',
                                'assets.model_number',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'asset_types.type_name',
                                'asset_registrations.serial_number',
                                'asset_registrations.registration_number',
                                'admin_hierarchies.admin_hierarchy_name',
                                'asset_registrations.deleted_at',
                                'asset_registrations.asset_registration_id',
                                'asset_registrations.warrant_end_date'
                            )
                            ->where('asset_registrations.organization_id', $organization_id)
                            ->where('asset_registrations.fund_source_id',$fund_source_id)
                            ->where('asset_types.uuid', $asset_type_id)
                            ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                            ->whereNull('asset_departments.deleted_at')
                            ->get();
                }

                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name','asset_types.uuid')
                                ->where('asset_types.parent_id','!=',null)
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 

                return view('management.assetReport.expire')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1,'assetTypeId'=>$asset_type_id,'report_type_id'=>$report_type_id]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            
            try
            {
                if ((empty($asset_type_id) || $asset_type_id === 'Not Selected') && ($startDate = '0000-01-01' || $endDate = '0000-01-01')) {
                    $assets = DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->select(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id',
                                    'asset_registrations.warrant_end_date'
                                )
                                ->where('asset_registrations.organization_id', $organization_id)
                                ->whereNull('asset_departments.deleted_at')
                                ->get();
                }
                else if(empty($asset_type_id) || $asset_type_id === 'Not Selected'){
                    $assets = DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->select(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id',
                                    'asset_registrations.warrant_end_date'
                                )
                                ->where('asset_registrations.organization_id', $organization_id)
                                ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                                ->whereNull('asset_departments.deleted_at')
                                ->get();

                }
                else{
                    $assets = DB::table('assets')
                        ->join('users', 'users.id', '=', 'assets.created_by')
                        ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                        ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                        ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                        ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                        ->select(
                            'assets.uuid',
                            'assets.asset_name',
                            'assets.asset_id',
                            'assets.model_number',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                            'asset_types.type_name',
                            'asset_registrations.serial_number',
                            'asset_registrations.registration_number',
                            'admin_hierarchies.admin_hierarchy_name',
                            'asset_registrations.deleted_at',
                            'asset_registrations.asset_registration_id',
                            'asset_registrations.warrant_end_date'
                        )
                        ->where('asset_registrations.organization_id', $organization_id)
                        ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                        ->where('asset_types.uuid', $asset_type_id)
                        ->whereNull('asset_departments.deleted_at')
                        ->get();
                }

                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name')
                                ->where('asset_types.parent_id','!=',null)
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 
                                    
                return view('management.assetReport.expire')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1,'assetTypeId'=>$asset_type_id,'report_type_id'=>$report_type_id]);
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
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewFilterAssetMaintenanceReport($asset_type_id,$report_type_id,$startDate,$endDate)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->hasRole('Asset Service -Admin') || auth()->user()->hasRole('All Service -Admin') || auth()->user()->hasRole('Asset And Project Service -Admin') || auth()->user()->hasRole('Human Rsource And Asset Service -Admin')){
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            {  
                if ((empty($asset_type_id) || $asset_type_id === 'Not Selected') && ($startDate = '0000-01-01' || $endDate = '0000-01-01')) {
                    $assets = DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->join('asset_maintenances', 'asset_maintenances.asset_registration_id', '=', 'asset_departments.asset_registration_id')
                                ->select(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id',
                                    DB::raw('COUNT(asset_maintenances.asset_maintenance_id) as maintenance_count')
                                )
                                ->where('asset_registrations.organization_id', $organization_id)
                                ->whereNull('asset_departments.deleted_at')
                                ->groupBy(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id'
                                )
                                ->having(DB::raw('COUNT(asset_maintenances.asset_maintenance_id)'), '>=', 1)
                                ->get();
                }
                else if(empty($asset_type_id) || $asset_type_id === 'Not Selected'){
                    $assets = DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->join('asset_maintenances', 'asset_maintenances.asset_registration_id', '=', 'asset_departments.asset_registration_id')
                                ->select(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id',
                                    DB::raw('COUNT(asset_maintenances.asset_maintenance_id) as maintenance_count')
                                )
                                ->where('asset_registrations.organization_id', $organization_id)
                                ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                                ->whereNull('asset_departments.deleted_at')
                                ->groupBy(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id'
                                )
                                ->having(DB::raw('COUNT(asset_maintenances.asset_maintenance_id)'), '>=', 1)
                                ->get();
                }
                else
                {
                    $assets = DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->join('asset_maintenances', 'asset_maintenances.asset_registration_id', '=', 'asset_departments.asset_registration_id')
                                ->select(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id',
                                    DB::raw('COUNT(asset_maintenances.asset_maintenance_id) as maintenance_count')
                                )
                                ->where('asset_registrations.organization_id', $organization_id)
                                ->where('asset_types.uuid', $asset_type_id)
                                ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                                ->whereNull('asset_departments.deleted_at')
                                ->groupBy(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id'
                                )
                                ->having(DB::raw('COUNT(asset_maintenances.asset_maintenance_id)'), '>=', 1)
                                ->get();
                }


                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name','asset_types.uuid')
                                ->where('asset_types.parent_id','!=',null)
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 

                                    
                return view('management.assetReport.maintenance')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1,'assetTypeId'=>$asset_type_id,'report_type_id'=>$report_type_id]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }

        }                      
        else if(auth()->user()->can('Fund Source'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            {  
                if ((empty($asset_type_id) || $asset_type_id === 'Not Selected') && ($startDate = '0000-01-01' || $endDate = '0000-01-01')) 
                {
                    $assets = DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->join('asset_maintenances', 'asset_maintenances.asset_registration_id', '=', 'asset_departments.asset_registration_id')
                                ->select(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id',
                                    DB::raw('COUNT(asset_maintenances.asset_maintenance_id) as maintenance_count')
                                )
                                ->where('asset_registrations.organization_id', $organization_id)
                                // ->where('asset_types.uuid', $asset_type_id)
                                ->where('asset_registrations.fund_source_id',$fund_source_id)
                                ->whereNull('asset_departments.deleted_at')
                                ->groupBy(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id'
                                )
                                ->having(DB::raw('COUNT(asset_maintenances.asset_maintenance_id)'), '>=', 1)
                                ->get();
                }
                else if(empty($asset_type_id) || $asset_type_id === 'Not Selected'){
                    $assets = DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->join('asset_maintenances', 'asset_maintenances.asset_registration_id', '=', 'asset_departments.asset_registration_id')
                            ->select(
                                'assets.uuid',
                                'assets.asset_name',
                                'assets.asset_id',
                                'assets.model_number',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'asset_types.type_name',
                                'asset_registrations.serial_number',
                                'asset_registrations.registration_number',
                                'admin_hierarchies.admin_hierarchy_name',
                                'asset_registrations.deleted_at',
                                'asset_registrations.asset_registration_id',
                                DB::raw('COUNT(asset_maintenances.asset_maintenance_id) as maintenance_count')
                            )
                            ->where('asset_registrations.organization_id', $organization_id)
                            ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                            ->where('asset_registrations.fund_source_id',$fund_source_id)
                            ->whereNull('asset_departments.deleted_at')
                            ->groupBy(
                                'assets.uuid',
                                'assets.asset_name',
                                'assets.asset_id',
                                'assets.model_number',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'asset_types.type_name',
                                'asset_registrations.serial_number',
                                'asset_registrations.registration_number',
                                'admin_hierarchies.admin_hierarchy_name',
                                'asset_registrations.deleted_at',
                                'asset_registrations.asset_registration_id'
                            )
                            ->having(DB::raw('COUNT(asset_maintenances.asset_maintenance_id)'), '>=', 1)
                            ->get();

                }
                else{
                    $assets = DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->join('asset_maintenances', 'asset_maintenances.asset_registration_id', '=', 'asset_departments.asset_registration_id')
                            ->select(
                                'assets.uuid',
                                'assets.asset_name',
                                'assets.asset_id',
                                'assets.model_number',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'asset_types.type_name',
                                'asset_registrations.serial_number',
                                'asset_registrations.registration_number',
                                'admin_hierarchies.admin_hierarchy_name',
                                'asset_registrations.deleted_at',
                                'asset_registrations.asset_registration_id',
                                DB::raw('COUNT(asset_maintenances.asset_maintenance_id) as maintenance_count')
                            )
                            ->where('asset_registrations.organization_id', $organization_id)
                            ->where('asset_types.uuid', $asset_type_id)
                            ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                            ->where('asset_registrations.fund_source_id',$fund_source_id)
                            ->whereNull('asset_departments.deleted_at')
                            ->groupBy(
                                'assets.uuid',
                                'assets.asset_name',
                                'assets.asset_id',
                                'assets.model_number',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'asset_types.type_name',
                                'asset_registrations.serial_number',
                                'asset_registrations.registration_number',
                                'admin_hierarchies.admin_hierarchy_name',
                                'asset_registrations.deleted_at',
                                'asset_registrations.asset_registration_id'
                            )
                            ->having(DB::raw('COUNT(asset_maintenances.asset_maintenance_id)'), '>=', 1)
                            ->get();
                }

                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name','asset_types.uuid')
                                ->where('asset_types.parent_id','!=',null)
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 

                return view('management.assetReport.maintenance')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1,'assetTypeId'=>$asset_type_id,'report_type_id'=>$report_type_id]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            
            try
            {  
                if ((empty($asset_type_id) || $asset_type_id === 'Not Selected') && ($startDate = '0000-01-01' || $endDate = '0000-01-01')) 
                {
                    $assets = DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->join('asset_maintenances', 'asset_maintenances.asset_registration_id', '=', 'asset_departments.asset_registration_id')
                                ->select(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id',
                                    DB::raw('COUNT(asset_maintenances.asset_maintenance_id) as maintenance_count')
                                )
                                ->where('asset_registrations.organization_id', $organization_id)
                                ->whereNull('asset_departments.deleted_at')
                                ->groupBy(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id'
                                )
                                ->having(DB::raw('COUNT(asset_maintenances.asset_maintenance_id)'), '>=', 2)
                                ->get();
                }
                else if(empty($asset_type_id) || $asset_type_id === 'Not Selected'){
                    $assets = DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->join('asset_maintenances', 'asset_maintenances.asset_registration_id', '=', 'asset_departments.asset_registration_id')
                                ->select(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id',
                                    DB::raw('COUNT(asset_maintenances.asset_maintenance_id) as maintenance_count')
                                )
                                ->where('asset_registrations.organization_id', $organization_id)
                                ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                                ->whereNull('asset_departments.deleted_at')
                                ->groupBy(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id'
                                )
                                ->having(DB::raw('COUNT(asset_maintenances.asset_maintenance_id)'), '>=', 2)
                                ->get();

                }
                else{
                    $assets = DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->join('asset_maintenances', 'asset_maintenances.asset_registration_id', '=', 'asset_departments.asset_registration_id')
                                ->select(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id',
                                    DB::raw('COUNT(asset_maintenances.asset_maintenance_id) as maintenance_count')
                                )
                                ->where('asset_registrations.organization_id', $organization_id)
                                ->where('asset_types.uuid', $asset_type_id)
                                ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                                ->whereNull('asset_departments.deleted_at')
                                ->groupBy(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id'
                                )
                                ->having(DB::raw('COUNT(asset_maintenances.asset_maintenance_id)'), '>=', 2)
                                ->get();
                }

                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name')
                                ->where('asset_types.parent_id','!=',null)
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 
                                    
                return view('management.assetReport.maintenance')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1,'assetTypeId'=>$asset_type_id,'report_type_id'=>$report_type_id]);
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
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewFilterAssetReport($asset_type_id,$report_type_id,$startDate,$endDate)
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->hasRole('Asset Service -Admin') || auth()->user()->hasRole('All Service -Admin') || auth()->user()->hasRole('Asset And Project Service -Admin') || auth()->user()->hasRole('Human Rsource And Asset Service -Admin')){
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            {  
                if ((empty($asset_type_id) || $asset_type_id === 'Not Selected') && ($startDate = '0000-01-01' || $endDate = '0000-01-01')) {
                    $assets = DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->select(
                                'assets.uuid',
                                'assets.asset_name',
                                'assets.asset_id',
                                'assets.model_number',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'asset_types.type_name',
                                'asset_registrations.serial_number',
                                'asset_registrations.registration_number',
                                'admin_hierarchies.admin_hierarchy_name',
                                'asset_registrations.deleted_at',
                                'asset_registrations.asset_registration_id'
                            )
                            ->where('asset_registrations.organization_id', $organization_id)
                            ->whereNull('asset_departments.deleted_at')
                            ->get();
                }
                else if(empty($asset_type_id) || $asset_type_id === 'Not Selected'){
                    $assets = DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->select(
                                'assets.uuid',
                                'assets.asset_name',
                                'assets.asset_id',
                                'assets.model_number',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'asset_types.type_name',
                                'asset_registrations.serial_number',
                                'asset_registrations.registration_number',
                                'admin_hierarchies.admin_hierarchy_name',
                                'asset_registrations.deleted_at',
                                'asset_registrations.asset_registration_id'
                            )
                            ->where('asset_registrations.organization_id', $organization_id)
                            ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                            ->whereNull('asset_departments.deleted_at')
                            ->get();
                }
                else
                {
                    $assets = DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->select(
                                'assets.uuid',
                                'assets.asset_name',
                                'assets.asset_id',
                                'assets.model_number',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'asset_types.type_name',
                                'asset_registrations.serial_number',
                                'asset_registrations.registration_number',
                                'admin_hierarchies.admin_hierarchy_name',
                                'asset_registrations.deleted_at',
                                'asset_registrations.asset_registration_id'
                            )
                            ->where('asset_registrations.organization_id', $organization_id)
                            ->where('asset_types.uuid', $asset_type_id)
                            ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                            ->whereNull('asset_departments.deleted_at')
                            ->get();

                }

                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name','asset_types.uuid')
                                ->where('asset_types.parent_id','!=',null)
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 
                return view('management.assetReport.index')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1,'assetTypeId'=>$asset_type_id,'report_type_id'=>$report_type_id]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }

        }                      
        else if(auth()->user()->can('Fund Source'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            {  
                if ((empty($asset_type_id) || $asset_type_id === 'Not Selected') && ($startDate = '0000-01-01' || $endDate = '0000-01-01')) 
                {
                    $assets = DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->select(
                                'assets.uuid',
                                'assets.asset_name',
                                'assets.asset_id',
                                'assets.model_number',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'asset_types.type_name',
                                'asset_registrations.serial_number',
                                'asset_registrations.registration_number',
                                'admin_hierarchies.admin_hierarchy_name',
                                'asset_registrations.deleted_at',
                                'asset_registrations.asset_registration_id'
                            )
                            ->where('asset_registrations.organization_id', $organization_id)
                            ->where('asset_registrations.fund_source_id', $fund_source_id)
                            ->whereNull('asset_departments.deleted_at')
                            ->get();
                }
                else if(empty($asset_type_id) || $asset_type_id === 'Not Selected'){
                    $assets = DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->select(
                                'assets.uuid',
                                'assets.asset_name',
                                'assets.asset_id',
                                'assets.model_number',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'asset_types.type_name',
                                'asset_registrations.serial_number',
                                'asset_registrations.registration_number',
                                'admin_hierarchies.admin_hierarchy_name',
                                'asset_registrations.deleted_at',
                                'asset_registrations.asset_registration_id'
                            )
                            ->where('asset_registrations.organization_id', $organization_id)
                            ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                            ->where('asset_registrations.fund_source_id', $fund_source_id)
                            ->whereNull('asset_departments.deleted_at')
                            ->get();

                }
                else{
                    $assets = DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->select(
                                'assets.uuid',
                                'assets.asset_name',
                                'assets.asset_id',
                                'assets.model_number',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'asset_types.type_name',
                                'asset_registrations.serial_number',
                                'asset_registrations.registration_number',
                                'admin_hierarchies.admin_hierarchy_name',
                                'asset_registrations.deleted_at',
                                'asset_registrations.asset_registration_id'
                            )
                            ->where('asset_registrations.organization_id', $organization_id)
                            // ->where('asset_departments.admin_hierarchy_id', $adminHierarchies[0]->admin_hierarchy_id)
                            ->where('asset_types.uuid', $asset_type_id)
                            ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                            ->where('asset_registrations.fund_source_id', $fund_source_id)
                            ->whereNull('asset_departments.deleted_at')
                            ->get();

                }

                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name','asset_types.uuid')
                                ->where('asset_types.parent_id','!=',null)
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 
                return view('management.assetReport.index')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1,'assetTypeId'=>$asset_type_id,'report_type_id'=>$report_type_id]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }

        }
        else if(auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            
            try
            {  
                if ((empty($asset_type_id) || $asset_type_id === 'Not Selected') && ($startDate = '0000-01-01' || $endDate = '0000-01-01')) {
                    $assets = DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->select(
                                'assets.uuid',
                                'assets.asset_name',
                                'assets.asset_id',
                                'assets.model_number',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'asset_types.type_name',
                                'asset_registrations.serial_number',
                                'asset_registrations.registration_number',
                                'admin_hierarchies.admin_hierarchy_name',
                                'asset_registrations.deleted_at',
                                'asset_registrations.asset_registration_id'
                            )
                            ->where('asset_registrations.organization_id', $organization_id)
                            // ->where('asset_types.uuid', $asset_type_id)
                            ->whereNull('asset_departments.deleted_at')
                            ->get();
                }
                else if(empty($asset_type_id) || $asset_type_id === 'Not Selected'){
                    $assets = DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->select(
                                'assets.uuid',
                                'assets.asset_name',
                                'assets.asset_id',
                                'assets.model_number',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'asset_types.type_name',
                                'asset_registrations.serial_number',
                                'asset_registrations.registration_number',
                                'admin_hierarchies.admin_hierarchy_name',
                                'asset_registrations.deleted_at',
                                'asset_registrations.asset_registration_id'
                            )
                            ->where('asset_registrations.organization_id', $organization_id)
                            ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                            ->whereNull('asset_departments.deleted_at')
                            ->get();

                }
                else{
                    $assets = DB::table('assets')
                            ->join('users', 'users.id', '=', 'assets.created_by')
                            ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                            ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                            ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                            ->select(
                                'assets.uuid',
                                'assets.asset_name',
                                'assets.asset_id',
                                'assets.model_number',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'asset_types.type_name',
                                'asset_registrations.serial_number',
                                'asset_registrations.registration_number',
                                'admin_hierarchies.admin_hierarchy_name',
                                'asset_registrations.deleted_at',
                                'asset_registrations.asset_registration_id'
                            )
                            ->where('asset_registrations.organization_id', $organization_id)
                            ->where('asset_types.uuid', $asset_type_id)
                            ->whereBetween('asset_registrations.created_at', [$startDate, $endDate])
                            ->whereNull('asset_departments.deleted_at')
                            ->get();
                }

                $assetTypes = DB::table('asset_types')
                                ->select('asset_types.uuid','asset_types.type_name')
                                ->where('asset_types.parent_id','!=',null)
                                ->whereNull('asset_types.deleted_at')
                                ->get();

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 
                                    
                return view('management.assetReport.index')->with(['assets'=>$assets,'assetTypes'=> $assetTypes,'adminHierarchies'=>$adminHierarchies,'search'=>1,'assetTypeId'=>$asset_type_id,'report_type_id'=>$report_type_id]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized']);
        }
    }

    public function rentedAssetExport($asset_type_id) 
    {
        return Excel::download(new RentalAssetExport($asset_type_id), 'RentalAssetExport.xlsx');
    }

    public function maintenanceAssetExport($asset_type_id) 
    {
        return Excel::download(new MaintenanceAssetExport($asset_type_id), 'MaintenanceAssetExport.xlsx');

    }

    public function registedAssetExport($asset_type_id) 
    {
        return Excel::download(new RegistedAssetExport($asset_type_id), 'RegistedAssetExport.xlsx');
    }

    public function warantExpireAssetExport($asset_type_id) 
    {
        return Excel::download(new WarantExpireAssetExport($asset_type_id), 'WarantExpireAssetExport.xlsx');
    }

    public function transferedAssetExport($asset_type_id) 
    {
        return Excel::download(new TransferedAssetExport($asset_type_id), 'TransferedAssetExport.xlsx');
    }

    public function downloadAssertPdf($asset_type_id)
    {
        $user_id = auth()->user()->id;
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();
        $currentDateTime = Carbon::now()->format('d/m/Y H:i');

        $organization_id = $organizationData[0]->organization_id;

        if(auth()->user()->can('View Asset'))
        {
            try
            {
                $organization =  DB::table('organizations')
                                ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'organizations.location_id')
                                ->join('user_hierarchies', 'user_hierarchies.organization_id', '=', 'organizations.organization_id')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->join('projects', 'projects.organization_id', '=', 'organizations.organization_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'projects.admin_hierarchy_id')
                                ->select('organizations.*','admin_hierarchies.admin_hierarchy_name','users.first_name','users.last_name','geographical_locations.location_name')
                                ->whereNull('organizations.deleted_at')
                                ->where('organizations.organization_id',$organization_id)
                                ->whereIn('roles.id',[9,37,49,69])
                                ->get();

                $director = DB::table('user_hierarchies')
                            ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                            ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                            ->select('users.first_name', 'users.middle_name', 'users.last_name','users.signature','user_hierarchies.title')
                            ->where('user_hierarchies.organization_id', $organization_id)
                            ->whereIn('roles.id', [9,19,29,37,49,59,69])
                            ->whereNull('user_hierarchies.deleted_at')
                            ->get();

                            
                $staff = DB::table('user_hierarchies')
                                    ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                    ->join('admin_hierarchies','admin_hierarchies.admin_hierarchy_id','=','user_hierarchies.admin_hierarchy_id')
                                    ->select('users.first_name', 'users.middle_name', 'users.last_name','users.signature','user_hierarchies.title','admin_hierarchies.admin_hierarchy_name',)
                                    ->where('user_hierarchies.organization_id', $organization_id)
                                    ->where('users.id',$user_id)
                                    ->whereNull('user_hierarchies.deleted_at')
                                    ->get();

                                    

                if (sizeof($organization) == 0 && sizeof($director) == 0 && sizeof($staff) == 0) {
                    
                    return redirect()->back()->with('error', 'Organization or responsible staff not found.');
                }
                else if (empty($organization[0]->organization_logo) || $organization[0]->organization_logo === 'null') {
                    return redirect()->back()->with('error', 'Organization logo not found.');
                }
                else{
                    
                }

                if($asset_type_id == 'Registed-Report')
                {
                    $assets = DB::table('assets')
                                ->join('users as c', 'c.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('projects', 'projects.project_id', '=', 'asset_registrations.project_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->join('asset_conditions', 'asset_conditions.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('conditions', 'conditions.condition_id', '=', 'asset_conditions.condition_id')
                                ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'asset_registrations.fund_source_id')
                                ->join('vendors', 'vendors.vendor_id', '=', 'asset_registrations.vendor_id')
                                ->leftJoin('asset_specifications', 'asset_specifications.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->leftJoin('staff_assets', 'staff_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->leftJoin('users as ast', 'ast.id', '=', 'staff_assets.user_id')
                                ->join('depreciation_types', 'depreciation_types.depreciation_type_id', '=', 'asset_registrations.depreciation_type_id')
                                ->leftJoin('asset_link_devices', 'asset_link_devices.link_device', '=', 'asset_registrations.asset_registration_id')
                                ->leftJoin('software_assets', 'software_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->select([
                                    'c.first_name',
                                    'c.middle_name',
                                    'c.last_name',
                                    'asset_types.type_name',
                                    'assets.asset_name',
                                    'assets.model_number',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'asset_registrations.purchase_cost',
                                    'asset_registrations.unit',
                                    'asset_registrations.purchase_date',
                                    'asset_registrations.warrant_end_date',
                                    'asset_registrations.asset_registration_id',
                                    'asset_registrations.created_at',
                                    'fund_sources.source_name',
                                    'vendors.vendor_name',
                                    'asset_registrations.asset_description',
                                    'conditions.condition_name',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_departments.start_date',
                                    'asset_specifications.ram_capacity',
                                    'asset_specifications.disk_capacity',
                                    'asset_specifications.cpu_capacity',
                                    'asset_registrations.asset_registration_id',
                                    DB::raw("CONCAT(c.first_name, ' ', c.middle_name, ' ', c.last_name) as created_by_name"),
                                    DB::raw("CONCAT(ast.first_name, ' ', ast.middle_name, ' ', ast.last_name) as assigned_user_name"),
                                    'projects.project_name',
                                    'asset_registrations.salvage_value',
                                    'asset_registrations.useful_life',
                                ])
                                ->where('asset_registrations.organization_id', $organization_id)
                                ->whereNull('asset_departments.deleted_at')
                                ->whereNull('asset_conditions.deleted_at')
                                ->whereNull('asset_registrations.deleted_at')
                                ->whereNull('assets.deleted_at')
                                ->get();

                    if(sizeof($assets) != 0){
                        $pdf = app('dompdf.wrapper');
                        $pdf->getDomPDF()->set_option("enable_php", true);

                        $pdf->loadView('management.pdfReport.registedAssetReport', compact([
                            'organization', 'assets', 'director', 'staff','currentDateTime'
                        ]))->setPaper('A4', 'landscape');
                
                        return $pdf->download('Registed_Asset_Report.pdf');
                    }else{
                        return abort(404);
                    }
                }
                else if($asset_type_id == 'Rental-Report'){
                    $assets = DB::table('assets')
                                ->join('users as c', 'c.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('projects', 'projects.project_id', '=', 'asset_registrations.project_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->join('asset_conditions', 'asset_conditions.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('conditions', 'conditions.condition_id', '=', 'asset_conditions.condition_id')
                                ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'asset_registrations.fund_source_id')
                                ->join('vendors', 'vendors.vendor_id', '=', 'asset_registrations.vendor_id')
                                ->leftJoin('asset_specifications', 'asset_specifications.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->leftJoin('staff_assets', 'staff_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->leftJoin('users as ast', 'ast.id', '=', 'staff_assets.user_id')
                                ->join('depreciation_types', 'depreciation_types.depreciation_type_id', '=', 'asset_registrations.depreciation_type_id')
                                ->leftJoin('asset_link_devices', 'asset_link_devices.link_device', '=', 'asset_registrations.asset_registration_id')
                                ->leftJoin('software_assets', 'software_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->leftJoin('rental_assets', 'rental_assets.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->leftJoin('rental_peoples', 'rental_peoples.rental_asset_id', '=', 'rental_assets.rental_asset_id')

                                ->select([
                                    'rental_assets.rent_start_date',
                                    'rental_assets.rent_end_date',
                                    'rental_assets.phone_no',
                                    'rental_assets.rent_cost',
                                    'rental_peoples.first_name',
                                    'rental_peoples.middle_name',
                                    'rental_peoples.last_name',
                                    'asset_types.type_name',
                                    'assets.asset_name',
                                    'assets.model_number',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'asset_registrations.purchase_cost',
                                    'asset_registrations.unit',
                                    'asset_registrations.purchase_date',
                                    'asset_registrations.warrant_end_date',
                                    'asset_registrations.asset_registration_id',
                                    'asset_registrations.created_at',
                                    'fund_sources.source_name',
                                    'vendors.vendor_name',
                                    'asset_registrations.asset_description',
                                    'conditions.condition_name',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_departments.start_date',
                                    'asset_specifications.ram_capacity',
                                    'asset_specifications.disk_capacity',
                                    'asset_specifications.cpu_capacity',
                                    'asset_registrations.asset_registration_id',
                                    DB::raw("CONCAT(c.first_name, ' ', c.middle_name, ' ', c.last_name) as created_by_name"),
                                    DB::raw("CONCAT(ast.first_name, ' ', ast.middle_name, ' ', ast.last_name) as assigned_user_name"),
                                    'projects.project_name',
                                    'asset_registrations.salvage_value',
                                    'asset_registrations.useful_life',
                                ])
                                ->where('asset_registrations.organization_id', $organization_id)
                                ->whereNull('asset_departments.deleted_at')
                                ->whereNull('asset_conditions.deleted_at')
                                ->whereNull('asset_registrations.deleted_at')
                                ->whereNull('assets.deleted_at')
                                ->get();

                    if(sizeof($assets) != 0){
                        $pdf = app('dompdf.wrapper');
                        $pdf->getDomPDF()->set_option("enable_php", true);

                        $pdf->loadView('management.pdfReport.rentalAssetReport', compact([
                            'organization', 'assets', 'director', 'staff','currentDateTime'
                        ]))->setPaper('A4', 'landscape');
                
                        return $pdf->download('Rental_Asset_Report.pdf');
                    }else{
                        return abort(404);
                    }
                }
                else if($asset_type_id == 'Transfer-Report')
                {
                    $assets = DB::table('assets as a')
                                ->join('asset_registrations as ar', 'ar.asset_id', '=', 'a.asset_id')
                                ->joinSub(
                                    DB::table('asset_departments')
                                        ->select('asset_registration_id', DB::raw('COUNT(*) as dept_count'))
                                        ->groupBy('asset_registration_id')
                                        ->havingRaw('COUNT(*) >= 2'),
                                    'ad_counts',
                                    'ad_counts.asset_registration_id',
                                    '=',
                                    'ar.asset_registration_id'
                                )
                                ->join('users as u', 'u.id', '=', 'a.created_by')
                                ->join('asset_types as at', 'at.asset_type_id', '=', 'a.asset_type_id')
                                ->leftJoin('asset_departments as ad', 'ad.asset_registration_id', '=', 'ar.asset_registration_id') // optional: to get 1 hierarchy
                                ->leftJoin('admin_hierarchies as ah', 'ah.admin_hierarchy_id', '=', 'ad.admin_hierarchy_id')
                                ->where('ar.organization_id', $organization_id)
                                ->whereNull('ad.deleted_at')
                                ->select(
                                    'a.uuid',
                                    'a.asset_name',
                                    'a.asset_id',
                                    'a.model_number',
                                    'u.first_name',
                                    'u.middle_name',
                                    'u.last_name',
                                    'at.type_name',
                                    'ar.serial_number',
                                    'ar.registration_number',
                                    'ar.deleted_at',
                                    'ad.asset_registration_id',
                                    'ad.receive_comment',
                                    'ad.created_at',
                                    'ah.admin_hierarchy_name',
                                    'ad_counts.dept_count'
                                )
                                ->groupBy(
                                    'a.uuid',
                                    'a.asset_name',
                                    'a.asset_id',
                                    'a.model_number',
                                    'u.first_name',
                                    'u.middle_name',
                                    'u.last_name',
                                    'at.type_name',
                                    'ar.serial_number',
                                    'ar.registration_number',
                                    'ar.deleted_at',
                                    'ad.asset_registration_id',
                                    'ad.receive_comment',
                                    'ad.created_at',
                                    'ah.admin_hierarchy_name',
                                    'ad_counts.dept_count'
                                )
                                ->get();

                    if(sizeof($assets) != 0){
                        $pdf = app('dompdf.wrapper');
                        $pdf->getDomPDF()->set_option("enable_php", true);

                        $pdf->loadView('management.pdfReport.transferAssetReport', compact([
                            'organization', 'assets', 'director', 'staff','currentDateTime'
                        ]))->setPaper('A4', 'landscape');
                
                        return $pdf->download('Transfer_Asset_Report.pdf');
                    }else{
                        return abort(404);
                    }
                }
                else if($asset_type_id == 'Maintenance-Report')
                {
                    $assets = DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->join('asset_maintenances', 'asset_maintenances.asset_registration_id', '=', 'asset_departments.asset_registration_id')
                                ->join('conditions', 'conditions.condition_id', '=', 'asset_maintenances.condition_id')
                                ->select(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id',
                                    'asset_maintenances.maintenance_date',
                                    'asset_maintenances.maint_class',
                                    'asset_maintenances.maintenances_cost',
                                    'asset_maintenances.replaceable_device',
                                    'asset_maintenances.next_maint_date',
                                    'conditions.condition_name',
                                    DB::raw('COUNT(asset_maintenances.asset_maintenance_id) as maintenance_count')
                                )
                                ->where('asset_registrations.organization_id', $organization_id)
                                ->whereNull('asset_departments.deleted_at')
                                ->groupBy(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id',
                                    'asset_maintenances.maintenance_date',
                                    'asset_maintenances.maint_class',
                                    'asset_maintenances.maintenances_cost',
                                    'asset_maintenances.replaceable_device',
                                    'asset_maintenances.next_maint_date',
                                    'conditions.condition_name'
                                )
                                ->having(DB::raw('COUNT(asset_maintenances.asset_maintenance_id)'), '>=', 1)
                                ->get();

                    if(sizeof($assets) != 0){
                        $pdf = app('dompdf.wrapper');
                        $pdf->getDomPDF()->set_option("enable_php", true);

                        $pdf->loadView('management.pdfReport.maintenanceAssetReport', compact([
                            'organization', 'assets', 'director', 'staff','currentDateTime'
                        ]))->setPaper('A4', 'landscape');
                
                        return $pdf->download('Maintenance_Asset_Report.pdf');
                    }else{
                        return abort(404);
                    }
                }
                else if($asset_type_id == 'Warant-Expired-Report')
                {
                    $assets = DB::table('assets')
                                ->join('users', 'users.id', '=', 'assets.created_by')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->join('asset_registrations', 'asset_registrations.asset_id', '=', 'assets.asset_id')
                                ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'asset_departments.admin_hierarchy_id')
                                ->join('asset_conditions', 'asset_conditions.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->join('conditions', 'conditions.condition_id', '=', 'asset_conditions.condition_id')
                                ->select(
                                    'assets.uuid',
                                    'assets.asset_name',
                                    'assets.asset_id',
                                    'assets.model_number',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'asset_types.type_name',
                                    'asset_registrations.serial_number',
                                    'asset_registrations.registration_number',
                                    'asset_registrations.purchase_cost',
                                    'asset_registrations.purchase_date',
                                    'asset_registrations.warrant_end_date',
                                    'conditions.condition_name',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'asset_registrations.deleted_at',
                                    'asset_registrations.asset_registration_id',
                                    'asset_registrations.warrant_end_date'
                                )
                                ->where('asset_registrations.organization_id', $organization_id)
                                ->whereNull('asset_departments.deleted_at')
                                ->get();

                    if(sizeof($assets) != 0){
                        $pdf = app('dompdf.wrapper');
                        $pdf->getDomPDF()->set_option("enable_php", true);

                        $pdf->loadView('management.pdfReport.warrantExpiredReport', compact([
                            'organization', 'assets', 'director', 'staff','currentDateTime'
                        ]))->setPaper('A4', 'landscape');
                
                        return $pdf->download('Warrant_Expired_Report.pdf');
                    }else{
                        return abort(404);
                    }
                }
                else{
                    // sold asset report
                }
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
    
}
