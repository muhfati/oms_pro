<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\SalaryScales;
use App\Models\UserHierarchy;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SalaryScalesImport;
use Illuminate\Support\Str;
use Exception;
use DB;

class SalaryScaleController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:View Salary Scale|Create Salary Scale|Create Salary Scale|View Salary Scale|Update Salary Scale|Delete Salary Scale', ['only' => ['index','create','store','show','edit','update','destroy']]);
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
                $salaryScales = DB::table('salary_scales')
                                ->join('users', 'users.id', '=', 'salary_scales.created_by')
                                ->join('education_levels', 'education_levels.education_level_id', '=', 'salary_scales.education_level_id')
                                ->select('salary_scales.*','users.first_name','education_levels.education_level_name','users.last_name')
                                ->get();

                return view('management.salaryScale.index')->with(['salaryScales'=>$salaryScales]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if( auth()->user()->can('View Salary Scale')){
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            try
            {    
                $salaryScales = DB::table('salary_scales')
                                ->join('users', 'users.id', '=', 'salary_scales.created_by')
                                ->join('education_levels', 'education_levels.education_level_id', '=', 'salary_scales.education_level_id')
                                ->select('salary_scales.*','users.first_name','education_levels.education_level_name','users.last_name')
                                ->where('salary_scales.organization_id',$organization_id)
                                ->get();

                return view('management.salaryScale.index')->with(['salaryScales'=>$salaryScales]);
            }
            catch (Exception $e){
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

         $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;

        if(auth()->user()->hasRole('ROLE ADMIN') && $request->upload_excel){

            $data = Validator::make($request->all(),[
                'upload_excel' => 'mimes:xls,xlsx,csv'
            ]);

            if($data->fails()){
                return response()->json($data->errors());
            }

            try{
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new SalaryScalesImport,request()->file('upload_excel'));

                $respose =[
                    'message'=> 'Salary Scale Inserted Successfully',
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
        else if(auth()->user()->can('Create Salary Scale'))
        {
            $check_value = DB::select("
                SELECT scale_code 
                FROM salary_scales 
                WHERE LOWER(scale_code) = LOWER(?) AND organization_id = ?", 
                [$request->salaryScaleName, $organization_id]
            );
            
            if(sizeof($check_value) == 0)
            {
                try
                {
                    $salaryScales = SalaryScales::create([
                        'uuid' => Str::uuid(),
                        'scale_code' => $request->salaryScaleName,
                        'salary_amount' => $request->salaryAmount,
                        'education_level_id' => $request->selectEducationLevelId,
                        'unit' => $request->selectUnit,
                        'stipend_percent' => $request->stipendPercent,
                        'organization_id' => $organization_id,
                        'fund_source_id' => $request->selectFundSource,
                        'tax_percent' => $request->taxPercent,
                        'ssf_id' => $request->ssfId,
                        'ssf_percent' => $request->ssfPercent,
                        'hsf_id' => $request->hsfId,
                        'hsf_percent' => $request->hsfPercent,
                        'created_by' => $user_id
                    ]);
            
                    $respose =[
                        'statusCode'=> 201
                    ];
                    return response()->json($respose);
                }
                catch (Exception $e){
                    return response()
                        ->json(['message' => $e->getMessage(),'statusCode'=> 500]);
                } 
            }else{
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
    public function show($salary_scale_id)
    {
        if(auth()->user()->can('Delete Salary Scale'))
        {
            $user_id = auth()->user()->id;
            try{
                $salaryScales = SalaryScales::withTrashed()->find($salary_scale_id);
                $salaryScales->deleted_at  = null;
                $salaryScales->update();

                $successResponse = [
                    'message'=>'salary scale unBlock Successfuly',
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
    public function edit($salary_scale_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Update Salary Scale'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $salary_scales =  DB::table('salary_scales')
                                ->select('salary_scales.*')
                                ->where('salary_scales.salary_scale_id',$salary_scale_id)
                                ->get();

            $education_levels =  DB::table('education_levels')
                                ->select('education_levels.*')
                                ->whereNull('education_levels.deleted_at')
                                ->get();

            $fund_sources =  DB::table('fund_sources')
                            ->select('fund_sources.*')
                            ->where('fund_sources.organization_id',$organization_id)
                            ->whereNull('fund_sources.deleted_at')
                            ->get();

            $successResponse = [
                'message'=>'Salary Scale Get Successfuly',
                'statusCode'=> 200
            ];

            return response()->json([$salary_scales,$education_levels,$fund_sources]);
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
    public function update(Request $request, $salary_scale_id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Update Salary Scale'))
        {
            try
            {
                $salaryScales = SalaryScales::find($salary_scale_id);
                $salaryScales->scale_code = $request->salaryScaleName;
                $salaryScales->salary_amount = $request->salaryAmount;
                $salaryScales->education_level_id = $request->selectEducationLevelId;
                $salaryScales->unit  = $request->selectUnit;
                $salaryScales->stipend_percent = $request->stipendPercent;
                $salaryScales->fund_source_id = $request->selectFundSource;
                $salaryScales->tax_percent = $request->taxPercent;
                $salaryScales->created_by = $user_id;
                $salaryScales->update();

                $successResponse = [
                    'message'=>'Salary Scale Update Successfuly',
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
    public function destroy($salary_scale_id)
    {
        if(auth()->user()->can('Delete Salary Scale'))
        { 
            $delete = SalaryScales::find($salary_scale_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Salary Scales Blocked Successfuly',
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
