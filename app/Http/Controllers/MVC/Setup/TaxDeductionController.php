<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Validators\ValidationException;
use App\Models\TaxDeduction;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\TaxDeductionImport;
use App\Models\UserHierarchy;
use Illuminate\Support\Str;
use Exception;
use DB;

class TaxDeductionController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:View Tax Deduction|Create Tax Deduction|Create Tax Deduction|View Tax Deduction|Update Tax Deduction|Delete Tax Deduction', ['only' => ['index','create','store','show','edit','update','destroy']]);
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
                $taxDeductions =  DB::table('tax_deductions')
                                    ->join('users', 'users.id', '=', 'tax_deductions.created_by')
                                    ->join('organizations', 'organizations.organization_id', '=', 'tax_deductions.organization_id')
                                    ->select('tax_deductions.*','users.first_name','users.last_name','organizations.organization_name')
                                    ->get();

                return view('management.taxDeduction.index')->with(['taxDeductions'=>$taxDeductions]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Tax Deduction'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $taxDeductions =  DB::table('tax_deductions')
                                    ->join('users', 'users.id', '=', 'tax_deductions.created_by')
                                    ->join('organizations', 'organizations.organization_id', '=', 'tax_deductions.organization_id')
                                    ->select('tax_deductions.*','users.first_name','users.last_name','organizations.organization_name')
                                    ->where('tax_deductions.organization_id',$organization_id)
                                    ->get();

                return view('management.taxDeduction.index')->with(['taxDeductions'=>$taxDeductions]);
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

        if(auth()->user()->can('Create Tax Deduction') && $request->file('upload_excel'))
        {
            try
            {
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new TaxDeductionImport,request()->file('upload_excel'));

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
        else if(auth()->user()->can('Create Tax Deduction') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $check_value = DB::select("
                        SELECT tax_deduction_name 
                        FROM tax_deductions 
                        WHERE LOWER(tax_deduction_name) = LOWER(?) AND organization_id = ?", 
                        [$request->taxDeductionName, $organization_id]
                    );

            if(sizeof($check_value) == 0)
            {
                try
                {
                    $taxDeduction = TaxDeduction::create([
                        'uuid' => Str::uuid(),
                        'tax_deduction_name' => $request->taxDeductionName,
                        'tax_deduction_code' => $request->taxDeductionCode,
                        'deduction_percent' => $request->deductionPercent,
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
    public function show($tax_deduction_id)
    {
        if(auth()->user()->can('Delete Tax Deduction'))
        {
            $user_id = auth()->user()->id;
            try{
                $taxDeduction = TaxDeduction::withTrashed()->find($tax_deduction_id);
                $taxDeduction->deleted_at  = null;
                $taxDeduction->update();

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
    public function edit($tax_deduction_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Update Tax Deduction'))
        {
            $taxDeductions =  DB::table('tax_deductions')
                                ->select('tax_deductions.tax_deduction_id','tax_deductions.tax_deduction_name','tax_deductions.tax_deduction_code','tax_deductions.deduction_percent')
                                ->where('tax_deductions.tax_deduction_id',$tax_deduction_id)
                                ->get();

            $successResponse = [
                'statusCode'=> 200
            ];

            return response()->json([$taxDeductions,$successResponse]);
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
    public function update(Request $request, $tax_deduction_id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Update Tax Deduction'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();
            $organization_id = $organizationData[0]->organization_id;

            $check_value = DB::select("SELECT tax_deduction_name FROM tax_deductions WHERE LOWER(tax_deduction_name) = LOWER('$request->taxDeductionName') AND organization_id = '$organization_id' AND deduction_percent = '$request->deductionPercent'");

            if(sizeof($check_value) == 0)
            {
                try{
                    $taxDeduction = TaxDeduction::find($tax_deduction_id);
                    $taxDeduction->tax_deduction_name  = $request->taxDeductionName;
                    $taxDeduction->tax_deduction_code  = $request->taxDeductionCode;
                    $taxDeduction->deduction_percent  = $request->deductionPercent;
                    $taxDeduction->created_by  = $user_id;
                    $taxDeduction->update();
            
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
                    'statusCode'=> 400,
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
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($tax_deduction_id)
    {
        if(auth()->user()->can('Delete Tax Deduction'))
        { 
            $delete = TaxDeduction::find($tax_deduction_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Tax Deduction Blocked Successfuly',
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
