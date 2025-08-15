<?php

namespace App\Http\Controllers\MVC\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Enums\Status;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\StaffSalarySlips;
use App\Models\SalarySlips;
use App\Models\StaffAttachments;
use App\Models\StaffNextOfKin;
use App\Models\StaffDeduction;
use App\Models\StaffEducations;
use App\Models\StaffSalaryScale;
use App\Models\AdvanceSalaryRequest;
use App\Models\UserHierarchy;
use App\Models\AdvanceSalaryRequestComment;
use Illuminate\Support\Str;
use Exception;
use Carbon\Carbon;
use DB;
use PDF;

class SalarySlipController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function viewStaffPayroll()
    {
        $search = 0;
        $currentYear = date('Y');
        $month = [];
        $months = [];
            for ($i = 1; $i <= 12; $i++) {
                $months[] = ['month_name' => date("F", mktime(0, 0, 0, $i, 1))];
            } 

        for ($i = 0; $i <= 2; $i++) {
            $date = Carbon::now()->subMonths($i);
            $month[] = [
                'month' => $date->format('F'), 
                'year' => $date->format('Y'),  
            ];
        }

        if (auth()->user()->can('View Salary Slip')) {
            $organizationDetails = new GeneralController();
            $organizationData = $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $adminHierarchies = DB::table('admin_hierarchies')
                                ->select('admin_hierarchies.admin_hierarchy_id', 'admin_hierarchies.admin_hierarchy_name')
                                ->where('admin_hierarchies.is_working_area', true)
                                ->where('admin_hierarchies.organization_id', $organization_id)
                                ->whereNull('admin_hierarchies.deleted_at')
                                ->get();

            $staffPayrolls = DB::table('staff_salary_slips')
                ->join('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'salary_slips.fund_source_id')
                ->join('users', 'users.id', '=', 'salary_slips.created_by')
                ->select(
                    'users.first_name',
                    'users.middle_name',
                    'users.last_name',
                    'salary_slips.month AS month_name',
                    'salary_slips.year',
                    'staff_salary_slips.status',
                    'salary_slips.salary_slip_id',
                    'fund_sources.source_name',
                    'salary_slips.deleted_at',
                    'salary_slips.created_at'
                )
                ->where('salary_slips.organization_id', $organization_id)
                ->whereNull('salary_slips.deleted_at')
                ->where(function ($query) use ($month) {
                    foreach ($month as $pair) {
                        $query->orWhere(function ($q) use ($pair) {
                            $q->whereRaw("TRIM(salary_slips.month) ILIKE ?", [$pair['month']])
                            ->where('salary_slips.year', $pair['year']);
                        });
                    }
                })
                ->get();
        }
        else
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $adminHierarchies = DB::table('admin_hierarchies')
                            ->select('admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                            ->where("admin_hierarchies.is_working_area",true)
                            ->where("admin_hierarchies.organization_id",$organization_id)
                            ->whereNull("admin_hierarchies.deleted_at")
                            ->get();

            // Step 2: Build the query
            $staffPayrolls = DB::table('staff_salary_slips')
                ->join('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'salary_slips.fund_source_id')
                ->join('users', 'users.id', '=', 'salary_slips.created_by')
                ->select(
                    'users.first_name',
                    'users.middle_name',
                    'users.last_name',
                    'salary_slips.month AS month_name',
                    'salary_slips.year',
                    'staff_salary_slips.status',
                    'salary_slips.salary_slip_id',
                    'fund_sources.source_name',
                    'salary_slips.deleted_at',
                    'salary_slips.created_at'
                )
                ->where('salary_slips.organization_id', $organization_id)
                ->whereNull('salary_slips.deleted_at')
                ->where(function ($query) use ($month) {
                    foreach ($month as $pair) {
                        $query->orWhere(function ($q) use ($pair) {
                            $q->whereRaw("TRIM(salary_slips.month) ILIKE ?", [$pair['month']])
                            ->where('salary_slips.year', $pair['year']);
                        });
                    }
                })
                ->get();

        }
        return view('management.payroll.index')->with(['staffPayrolls'=>$staffPayrolls,'months'=> $months,'adminHierarchies'=>$adminHierarchies,'search'=>$search]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showStaffPayroll(Request $request)
    {
        $month = $request->input('month');
        $admin_hierarchy_id = $request->input('admin_hierarchy_id');
        // $year = $request->input('year');

        if(empty($month) && empty($admin_hierarchy_id)){
            $month = '00000';
            $admin_hierarchy_id = '00000';
            $year = date("Y");
            return redirect()->action(
                [SalarySlipController::class, 'viewFilterPayroll'],[$month]
            );
        }else{
            return redirect()->action(
                [SalarySlipController::class, 'viewFilterPayroll'], [$month]
            );
        } 
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewFilterPayroll($month)
    {
        $user_id = auth()->user()->id;
        $currentYear = date('Y');
        if(auth()->user()->can('View Salary Slip'))
        {
            try
            {    
                $organizationDetails = new GeneralController();
                $organizationData =  $organizationDetails->getUserOrganizationDetails();
    
                $organization_id = $organizationData[0]->organization_id;

                $staffPayrolls =   DB::table('staff_salary_slips')
                                ->join('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                                ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'salary_slips.fund_source_id')
                                ->join('users', 'users.id', '=', 'salary_slips.created_by')
                                ->distinct()
                                ->select('users.first_name','users.middle_name','users.last_name','salary_slips.month','salary_slips.year','staff_salary_slips.status','salary_slips.salary_slip_id','fund_sources.source_name','salary_slips.deleted_at','salary_slips.created_at')
                                ->where('salary_slips.month',$month)
                                ->where('salary_slips.year',$currentYear)
                                // ->where('staff_salary_slips.admin_hierarchy_id',$admin_hierarchy_id)
                                ->where('salary_slips.organization_id',$organization_id)
                                ->whereNull('salary_slips.deleted_at')
                                ->get();

                $months = [];
                for ($i = 1; $i <= 12; $i++) {
                    $months[] = ['month_name' => date("F", mktime(0, 0, 0, $i, 1))];
                } 

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get();  

                return view('management.payroll.index')->with(['staffPayrolls'=>$staffPayrolls,'months'=> $months,'adminHierarchies'=>$adminHierarchies,'search'=>1]);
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
                $staffPayrolls =  DB::table('staff_salary_slips')
                                ->join('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                                ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'salary_slips.fund_source_id')
                                ->join('users', 'users.id', '=', 'salary_slips.created_by')
                                ->distinct()
                                ->select('users.first_name','users.middle_name','users.last_name','salary_slips.month','salary_slips.year','staff_salary_slips.status','salary_slips.salary_slip_id','fund_sources.source_name','salary_slips.deleted_at')
                                ->where('salary_slips.month',$month)
                                ->where('salary_slips.year',$currentYear)
                                // ->where('staff_salary_slips.admin_hierarchy_id',$admin_hierarchy_id)
                                ->where('salary_slips.organization_id',$organization_id)
                                ->where('salary_slips.fund_source_id',$fund_source_id)
                                ->whereNull('salary_slips.deleted_at')
                                ->get();

                $months = [];
                for ($i = 1; $i <= 12; $i++) {
                    $months[] = ['month_name' => date("F", mktime(0, 0, 0, $i, 1))];
                } 

                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get();  

                return view('management.payroll.index')->with(['staffPayrolls'=>$staffPayrolls,'months'=> $months,'adminHierarchies'=>$adminHierarchies,'search'=>1]);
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
    public function storeStaffPayroll(Request $request)
    {
        $user_id = auth()->user()->id;
        $is_all = $request->is_all;
        $month = $request->month;
        $staffPayrolls = $request->staffPayrolls;
        $fundSourceId = $request->selectFundSource;
        $year = date("Y");

        if(auth()->user()->can('Create Salary Slip') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $currentYear = now()->year;

            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            if ($is_all == "true") 
            {
                try
                {
                    $accounts = DB::table('users')
                            ->join('user_hierarchies','user_hierarchies.user_id','=','users.id')
                            ->join('organizations','organizations.organization_id','=','user_hierarchies.organization_id')
                            ->join('admin_hierarchies','admin_hierarchies.admin_hierarchy_id','=','user_hierarchies.admin_hierarchy_id')
                            ->join('staffs','staffs.user_id','=','users.id')
                            ->join('staff_salary_scales','staff_salary_scales.staff_id','=','staffs.staff_id')
                            ->join('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                            ->join('banks','banks.bank_id','=','staffs.bank_id')
                            ->select('users.first_name','users.middle_name','users.last_name','users.phone_no','staffs.payroll_no','staffs.staff_id','staffs.bank_account_no','banks.bank_name','organizations.organization_name','admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name','salary_scales.salary_amount','salary_scales.stipend_percent','salary_scales.tax_percent','salary_scales.ssf_percent','salary_scales.hsf_percent')
                            ->where('user_hierarchies.status',Status::active->value)
                            ->where('organizations.organization_id',$organization_id)
                            ->whereNull('user_hierarchies.deleted_at')
                            ->whereNull('users.deleted_at')
                            ->get();

                    if($accounts->isEmpty()) {
                        $respose =[
                            'statusCode'=> 404
                        ];

                        return response()->json($respose);
                    }
                
                    $salarySlips = SalarySlips::create([
                        'uuid' => Str::uuid(),
                        'fund_source_id' => $fundSourceId,
                        'month' => $month,
                        'year' => $year,
                        'status' => Status::active->value,
                        'organization_id' => $organization_id,
                        'created_by' => $user_id
                    ]);

                    foreach ($accounts as $account) {
                        $payroll_no = $account->payroll_no;
                        $staff_id = $account->staff_id;
                        $admin_hierarchy_id = $account->admin_hierarchy_id;

                        $staffSalarySlips = StaffSalarySlips::create([
                            'uuid' => Str::uuid(),
                            'salary_slip_id' => $salarySlips->salary_slip_id,
                            'staff_id' => $staff_id,
                            'admin_hierarchy_id' => $admin_hierarchy_id,
                            'status' => Status::active->value,
                            'created_by' => $user_id
                        ]);
                    }
                }
                catch (Exception $e){
                    return response()
                        ->json(['message' => $e->getMessage(),'statusCode'=> 500]);
                } 
            } 
            else {
                
                try
                {
                    $salarySlips = SalarySlips::create([
                        'uuid' => Str::uuid(),
                        'fund_source_id' => $fundSourceId,
                        'month' => $month,
                        'year' => $year,
                        'status' => Status::active->value,
                        'organization_id' => $organization_id,
                        'created_by' => $user_id
                    ]);

                    foreach ($staffPayrolls as $staffPayroll) 
                    {
                        $accounts = DB::table('users')
                                    ->join('user_hierarchies','user_hierarchies.user_id','=','users.id')
                                    ->join('organizations','organizations.organization_id','=','user_hierarchies.organization_id')
                                    ->join('admin_hierarchies','admin_hierarchies.admin_hierarchy_id','=','user_hierarchies.admin_hierarchy_id')
                                    ->join('staffs','staffs.user_id','=','users.id')
                                    ->join('staff_salary_scales','staff_salary_scales.staff_id','=','staffs.staff_id')
                                    ->join('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                                    ->join('banks','banks.bank_id','=','staffs.bank_id')
                                    ->select('users.first_name','users.middle_name','users.last_name','users.phone_no','staffs.payroll_no','staffs.staff_id','staffs.bank_account_no','banks.bank_name','organizations.organization_name','admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name','salary_scales.salary_amount','salary_scales.stipend_percent','salary_scales.tax_percent','salary_scales.ssf_percent','salary_scales.hsf_percent')
                                    ->where('user_hierarchies.status',Status::active->value)
                                    ->where('organizations.organization_id',$organization_id)
                                    ->where('staffs.payroll_no',$staffPayroll)
                                    ->whereNull('user_hierarchies.deleted_at')
                                    ->whereNull('users.deleted_at')
                                    ->first();

                        if($accounts== null) {

                        }
                        else{
                            $staffSalarySlips = StaffSalarySlips::create([
                                'uuid' => Str::uuid(),
                                'salary_slip_id' => $salarySlips->salary_slip_id,
                                'staff_id' => $accounts->staff_id,
                                'admin_hierarchy_id' => $accounts->admin_hierarchy_id,
                                'status' => Status::active->value,
                                'created_by' => $user_id
                            ]);
                        }
                    }
                }
                catch (Exception $e){
                    return response()
                        ->json(['message' => $e->getMessage(),'statusCode'=> 500]);
                } 
            }

            $respose =[
                'statusCode'=> 201
            ];
            return response()->json($respose);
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
    public function destroySalarySlip($salary_slip_id)
    {
        if(auth()->user()->can('Delete Salary Slip')  && !auth()->user()->hasRole('ROLE ADMIN'))
        { 
            $delete = SalarySlips::find($salary_slip_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Salary Slips Blocked Successfuly',
                'statusCode'=> 201
            ];

            return response()->json($successResponse);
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
    public function approvedSalarySlip(Request $request)
    {
        $user_id = auth()->user()->id;

        if((auth()->user()->can('Create Salary Slip')) && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $salary_slip_id = $request->salarySlipId;

            try
            { 
                $permision_name = $leaveRequestPaths[0]->permision_name;
                $sequence =$leaveRequestPaths[0]->sequence;


                DB::table('salary_slips')
                ->where('salary_slip_id', $salary_slip_id)
                ->whereNull('deleted_at')
                ->update([
                    'status' => $Status::paid_completed->value,
                ]);

                DB::table('staff_salary_slips')
                ->where('salary_slip_id', $salary_slip_id)
                ->whereNull('deleted_at')
                ->update([
                    'status' => $Status::paid_completed->value,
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
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    public function salarySlipPdfView($salary_slip_id)
    {
        $organizationData = (new GeneralController())->getUserOrganizationDetails();
        $organization_id = $organizationData[0]->organization_id ?? null;
       
        if (!$organization_id) {
            return redirect()->back()->with('error', 'Organization not found.');
        }
        
        $organization = DB::table('organizations')
                            ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'organizations.location_id')
                            ->select('organizations.*','geographical_locations.location_name')
                            ->whereNull('organizations.deleted_at')
                            ->where('organizations.organization_id', $organization_id)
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

        $accountant = DB::table('user_hierarchies')
                            ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                            ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                            ->select('users.first_name', 'users.middle_name', 'users.last_name','users.signature','user_hierarchies.title')
                            ->where('user_hierarchies.organization_id', $organization_id)
                            ->whereIn('roles.id', [6,16,26,34,46,56,66,])
                            ->whereNull('user_hierarchies.deleted_at')
                            ->get();

        if (sizeof($organization) == 0 && sizeof($director) == 0 && sizeof($accountant) == 0) {
            return redirect()->back()->with('error', 'Organization or responsible staff not found.');
        }
        else if (empty($organization[0]->organization_logo) || $organization[0]->organization_logo === 'null') {
            return redirect()->back()->with('error', 'Organization logo not found.');
        }
        else{
            
        }
        
        $payroll = DB::table('staff_salary_slips')
                    ->join('staff_salary_scales','staff_salary_scales.staff_id','=','staff_salary_slips.staff_id')
                    ->join('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                    ->join('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                    ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'salary_slips.fund_source_id')
                    ->join('users', 'users.id', '=', 'salary_slips.created_by')
                    ->select('users.first_name', 'users.middle_name', 'users.last_name', 'salary_slips.month', 'salary_slips.year', 'staff_salary_slips.status', 'salary_slips.salary_slip_id',)
                    ->where('salary_slips.salary_slip_id', $salary_slip_id)
                    ->whereNull('salary_slips.deleted_at')
                    ->whereNull('staff_salary_slips.deleted_at')
                    ->whereNull('staff_salary_scales.deleted_at')
                    ->get();

        if (!$payroll) {
            return redirect()->back()->with('error', 'Salary Slip not found.');
        }

        $staffPayrolls = DB::table('staff_salary_slips')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'staff_salary_slips.admin_hierarchy_id')
                            ->join('staff_salary_scales','staff_salary_scales.staff_id','=','staff_salary_slips.staff_id')
                            ->join('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                            ->join('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                            ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'salary_slips.fund_source_id')
                            ->leftJoin('staffs', 'staffs.staff_id', '=', 'staff_salary_slips.staff_id')
                            ->leftJoin('banks', 'banks.bank_id', '=', 'staffs.bank_id')
                            ->join('users', 'users.id', '=', 'staffs.user_id')
                            ->select(
                                'staffs.staff_id', 'staffs.payroll_no', 'staffs.bank_account_no','staffs.tin_number','staffs.hsf_number','staffs.ssf_number',
                                'users.first_name', 'users.middle_name', 'users.last_name',
                                'admin_hierarchies.admin_hierarchy_name', 'salary_slips.month', 'salary_slips.year',
                                'salary_scales.salary_amount', 'salary_scales.unit',
                                'salary_scales.stipend_percent', 'salary_scales.tax_percent',
                                'salary_scales.ssf_percent', 'salary_scales.hsf_percent',
                                'banks.bank_name', 'staff_salary_slips.status',
                                'salary_slips.salary_slip_id', 'fund_sources.source_name',
                                'salary_scales.salary_scale_id'
                            )
                            ->where('salary_slips.salary_slip_id', $salary_slip_id)
                            ->whereNull('salary_slips.deleted_at')
                            ->whereNull('staff_salary_slips.deleted_at')
                            ->whereNull('staff_salary_scales.deleted_at')
                            ->get();

        $staffTaxDeduction = DB::table('staff_salary_slips')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'staff_salary_slips.admin_hierarchy_id')
                            ->join('staff_salary_scales','staff_salary_scales.staff_id','=','staff_salary_slips.staff_id')
                            ->join('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                            ->join('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                            ->leftJoin('staffs', 'staffs.staff_id', '=', 'staff_salary_slips.staff_id')
                            ->join('users', 'users.id', '=', 'staffs.user_id')
                            ->select(
                                'staffs.staff_id', 'staffs.payroll_no', 'staffs.bank_account_no','staffs.tin_number','staffs.hsf_number','staffs.ssf_number',
                                'users.first_name', 'users.middle_name', 'users.last_name',
                                'admin_hierarchies.admin_hierarchy_name', 'salary_slips.month', 'salary_slips.year',
                                'salary_scales.salary_amount', 'salary_scales.unit',
                                'salary_scales.stipend_percent', 'salary_scales.tax_percent',
                                'staff_salary_slips.status',
                                'salary_slips.salary_slip_id',
                                'salary_scales.salary_scale_id'
                            )
                            ->where('salary_slips.salary_slip_id', $salary_slip_id)
                            ->whereNull('salary_slips.deleted_at')
                            ->whereNull('staff_salary_slips.deleted_at')
                            ->whereNull('staff_salary_scales.deleted_at')
                            ->get();

        $staffSsfDeduction = DB::table('staff_salary_slips')
                            ->join('staff_salary_scales','staff_salary_scales.staff_id','=','staff_salary_slips.staff_id')
                            ->join('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                            ->join('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                            ->leftJoin('staffs', 'staffs.staff_id', '=', 'staff_salary_slips.staff_id')
                            ->leftJoin('social_service_funds', 'social_service_funds.ssf_id', '=', 'salary_scales.ssf_id')
                            ->join('users', 'users.id', '=', 'staffs.user_id')
                            ->select(
                                'staffs.staff_id', 'staffs.payroll_no', 'staffs.bank_account_no','staffs.tin_number','staffs.hsf_number','staffs.ssf_number',
                                'users.first_name', 'users.middle_name', 'users.last_name',
                                'salary_slips.month', 'salary_slips.year',
                                'salary_scales.salary_amount', 'salary_scales.unit',
                                'salary_scales.stipend_percent',
                                'salary_scales.ssf_percent',
                                'staff_salary_slips.status',
                                'salary_slips.salary_slip_id','social_service_funds.ssf_id', 
                                'salary_scales.salary_scale_id','social_service_funds.ssf_name'
                            )
                            ->where('salary_slips.salary_slip_id', $salary_slip_id)
                            ->whereNull('salary_slips.deleted_at')
                            ->whereNull('staff_salary_slips.deleted_at')
                            ->whereNull('staff_salary_scales.deleted_at')
                            ->get()  // Only call get() once to retrieve the collection
                            ->groupBy('ssf_id');  // Group the results by ssf_id

        $staffHsfDeduction = DB::table('staff_salary_slips')
                            ->join('staff_salary_scales', 'staff_salary_scales.staff_id', '=', 'staff_salary_slips.staff_id')
                            ->join('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                            ->join('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                            ->leftJoin('staffs', 'staffs.staff_id', '=', 'staff_salary_slips.staff_id')
                            ->leftJoin('health_service_funds', 'health_service_funds.hsf_id', '=', 'salary_scales.hsf_id')
                            ->join('users', 'users.id', '=', 'staffs.user_id')
                            ->select(
                                'staffs.staff_id', 'staffs.payroll_no', 'staffs.bank_account_no', 'staffs.tin_number', 'staffs.hsf_number', 'staffs.ssf_number',
                                'users.first_name', 'users.middle_name', 'users.last_name',
                                'salary_slips.month', 'salary_slips.year',
                                'salary_scales.salary_amount', 'salary_scales.unit',
                                'salary_scales.stipend_percent', 'salary_scales.hsf_percent',
                                'staff_salary_slips.status',
                                'salary_slips.salary_slip_id', 'health_service_funds.hsf_id',
                                'salary_scales.salary_scale_id', 'health_service_funds.hsf_name'
                            )
                            ->where('salary_slips.salary_slip_id', $salary_slip_id)
                            ->whereNull('salary_slips.deleted_at')
                            ->whereNull('staff_salary_slips.deleted_at')
                            ->whereNull('staff_salary_scales.deleted_at')
                            ->get()  // Retrieve the collection first
                            ->groupBy('hsf_id');  // Group by 'hsf_id' after getting the data
                        

        $staffDeductions = DB::table('staff_salary_slips')
                            ->join('staff_deductions', 'staff_deductions.staff_id', '=', 'staff_salary_slips.staff_id')
                            ->join('tax_deductions', 'tax_deductions.tax_deduction_id', '=', 'staff_deductions.tax_deduction_id')
                            ->join('staff_salary_scales','staff_salary_scales.staff_id','=','staff_salary_slips.staff_id')
                            ->join('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                            ->join('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                            ->leftJoin('staffs', 'staffs.staff_id', '=', 'staff_salary_slips.staff_id')
                            ->join('users', 'users.id', '=', 'staffs.user_id')
                            ->select(
                                'staffs.staff_id', 'staffs.payroll_no', 'staffs.bank_account_no','staffs.tin_number','staffs.hsf_number','staffs.ssf_number',
                                'users.first_name', 'users.middle_name', 'users.last_name',
                                'salary_slips.month', 'salary_slips.year',
                                'salary_scales.salary_amount', 'salary_scales.unit',
                                'salary_scales.stipend_percent', 'salary_scales.tax_percent',
                                'staff_salary_slips.status',
                                'salary_slips.salary_slip_id',
                                'salary_scales.salary_scale_id',
                                'tax_deductions.tax_deduction_id',
                                'tax_deductions.deduction_percent',
                                'tax_deductions.tax_deduction_name'
                            )
                            ->where('salary_slips.salary_slip_id', $salary_slip_id)
                            ->whereNull('salary_slips.deleted_at')
                            ->whereNull('staff_salary_slips.deleted_at')
                            ->whereNull('staff_salary_scales.deleted_at')
                            ->whereNull('staff_deductions.deleted_at')
                            ->get()
                            ->groupBy('tax_deduction_id');

        if ($staffPayrolls->isEmpty()) {
            return redirect()->back()->with('error', 'No staff records found.');
        }
        
        $total_stipend = 0;
        $total_tax = 0;
        $total_ssf = 0;
        $total_hsf = 0;
        $total_salary = 0;

        foreach ($staffPayrolls as $staff) {
            $salary = $staff->salary_amount;
            $total_stipend += ($salary * $staff->stipend_percent / 100);
            $total_tax += ($salary * $staff->tax_percent / 100);
            $total_ssf += ($salary * $staff->ssf_percent / 100);
            $total_hsf += ($salary * $staff->hsf_percent / 100);
            $total_salary += $salary;
        }
        
        $unit = $staffPayrolls[0]->unit;
        $totalPayedAmount = ($total_salary + $total_stipend) - ($total_tax + $total_ssf + $total_hsf);
        $totalTax = $total_tax + $total_ssf + $total_hsf;
        $totalSalary = number_format((float)$totalPayedAmount, 2, '.', '');
        $activityName = $payroll[0]->month . '-' . $payroll[0]->year;

  
    
        $pdf = app('dompdf.wrapper');
        $pdf->getDomPDF()->set_option("enable_php", true);
        $pdf->loadView('management.pdfReport.salary', compact(
            'organization',
            'payroll',
            'staffPayrolls',
            'activityName',
            'totalSalary',
            'totalTax',
            'totalPayedAmount',
            'unit',
            'accountant',
            'director',
            'staffTaxDeduction',
            'staffSsfDeduction',
            'staffHsfDeduction',
            'staffDeductions'


        ));

        return $pdf->download($activityName . '_salary_slip.pdf');
    }

    public function salarySlipMore($salary_slip_id)
    {
        $organizationData = (new GeneralController())->getUserOrganizationDetails();
        $organization_id = $organizationData[0]->organization_id ?? null;
       
        if (!$organization_id) {
            return redirect()->back()->with('error', 'Organization not found.');
        }
        
        $organization = DB::table('organizations')
                            ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'organizations.location_id')
                            ->select('organizations.*','geographical_locations.location_name')
                            ->whereNull('organizations.deleted_at')
                            ->where('organizations.organization_id', $organization_id)
                            ->get();

        $director = DB::table('user_hierarchies')
                            ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                            ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                            ->select('users.first_name', 'users.middle_name', 'users.last_name','users.signature','user_hierarchies.title')
                            ->where('user_hierarchies.organization_id', $organization_id)
                            ->where('roles.id', 10)
                            ->whereNull('user_hierarchies.deleted_at')
                            ->get();

        $accountant = DB::table('user_hierarchies')
                            ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                            ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                            ->select('users.first_name', 'users.middle_name', 'users.last_name','users.signature','user_hierarchies.title')
                            ->where('user_hierarchies.organization_id', $organization_id)
                            ->where('roles.id', 7)
                            ->whereNull('user_hierarchies.deleted_at')
                            ->get();

        if (!$organization) {
            return redirect()->back()->with('error', 'Organization not found.');
        }

        
        $payroll = DB::table('staff_salary_slips')
                    ->join('staff_salary_scales','staff_salary_scales.staff_id','=','staff_salary_slips.staff_id')
                    ->join('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                    ->join('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                    ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'salary_slips.fund_source_id')
                    ->join('users', 'users.id', '=', 'salary_slips.created_by')
                    ->select('users.first_name', 'users.middle_name', 'users.last_name', 'salary_slips.month', 'salary_slips.year', 'staff_salary_slips.status', 'salary_slips.salary_slip_id',)
                    ->where('salary_slips.salary_slip_id', $salary_slip_id)
                    ->whereNull('salary_slips.deleted_at')
                    ->get();
                    
        if (!$payroll) {
            return redirect()->back()->with('error', 'Salary Slip not found.');
        }

        $staffPayrolls = DB::table('staff_salary_slips')
                        ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'staff_salary_slips.admin_hierarchy_id')
                        ->join('staff_salary_scales','staff_salary_scales.staff_id','=','staff_salary_slips.staff_id')
                        ->join('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                        ->join('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                        ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'salary_slips.fund_source_id')
                        ->leftJoin('staffs', 'staffs.staff_id', '=', 'staff_salary_slips.staff_id')
                        ->leftJoin('banks', 'banks.bank_id', '=', 'staffs.bank_id')
                        ->join('users', 'users.id', '=', 'staffs.user_id')
                        ->select(
                            'staffs.staff_id', 'staffs.payroll_no', 'staffs.bank_account_no',
                            'users.first_name', 'users.middle_name', 'users.last_name',
                            'admin_hierarchies.admin_hierarchy_name', 'salary_slips.month', 'salary_slips.year',
                            'salary_scales.salary_amount', 'salary_scales.unit',
                            'salary_scales.stipend_percent', 'salary_scales.tax_percent',
                            'salary_scales.ssf_percent', 'salary_scales.hsf_percent',
                            'banks.bank_name', 'staff_salary_slips.status',
                            'salary_slips.salary_slip_id', 'fund_sources.source_name'
                        )
                        ->where('salary_slips.salary_slip_id', $salary_slip_id)
                        ->whereNull('salary_slips.deleted_at')
                        ->get();

        if ($staffPayrolls->isEmpty()) {
            return redirect()->back()->with('error', 'No staff records found.');
        }
        
        $total_stipend = 0;
        $total_tax = 0;
        $total_ssf = 0;
        $total_hsf = 0;
        $total_salary = 0;

        foreach ($staffPayrolls as $staff) {
            $salary = $staff->salary_amount;
            $total_stipend += ($salary * $staff->stipend_percent / 100);
            $total_tax += ($salary * $staff->tax_percent / 100);
            $total_ssf += ($salary * $staff->ssf_percent / 100);
            $total_hsf += ($salary * $staff->hsf_percent / 100);
            $total_salary += $salary;
        }
        
        $unit = $staffPayrolls[0]->unit;
        $totalPayedAmount = ($total_salary + $total_stipend) - ($total_tax + $total_ssf + $total_hsf);
        $totalTax = $total_tax + $total_ssf + $total_hsf;
        $totalSalary = number_format((float)$totalPayedAmount, 2, '.', '');
        $activityName = $payroll[0]->month . '-' . $payroll[0]->year;

  
        $response = [
            'organization'=> $organization,
            'payroll'=> $payroll,
            'staffPayrolls'=> $staffPayrolls,
            'activityName'=> $activityName,
            'totalSalary'=> $totalSalary,
            'totalTax'=> $totalTax,
            'accountant'=> $accountant,
            'director'=> $director,
            'unit'=> $unit,
            'statusCode'=> 200
        ];

        return response()->json($response);

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function addStaffMoreDetail(Request $request)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(100000, 999999);
        $deductions = $request->input('deduction', []);
    
        if (!auth()->user()->can('Create User')) {
            return response()->json(['error' => 'Unauthorized', 'statusCode' => 401]);
        }
    
        $requiredFiles = ['contractFileName', 'jobDescriptionFileName', 'certificateFileName', 'transcriptFileName'];
        foreach ($requiredFiles as $file) {
            if (!$request->hasFile($file)) {
                return response()->json(['statusCode' => 400, 'error' => "$file is required."]);
            }
        }
    
        $uploadDirectory = public_path("uploads/userProfiles/");
        $fileNames = [];

        foreach ($requiredFiles as $file) {
            $uploadedFile = $request->file($file);
            $originalName = $uploadedFile->getClientOriginalName();
            $extension = pathinfo($originalName, PATHINFO_EXTENSION);
            $newFileName = random_int(1000000000, 9999999999) . time() . '.' . $extension;
            $uploadedFile->move($uploadDirectory, $newFileName);
            $fileNames[] = $newFileName;
        }
    
        try 
        {
            $staffs =  DB::table('staffs')
                        ->select('staffs.*')
                        ->where('staffs.user_id', $request->input('user_id'))
                        ->first(); 

            $userHierarchies =  DB::table('user_hierarchies')
                        ->select('user_hierarchies.*')
                        ->where('user_hierarchies.user_id', $request->input('user_id'))
                        ->first(); 

            if(empty($staffs))
            {
                return response()->json([
                    'statusCode' => 400,
                ]);
            }

            DB::table('user_hierarchies')
                ->where('user_id', $staffs->user_id)
                ->whereNull('deleted_at')
                ->update([
                    'deleted_at' => \Carbon\Carbon::now(),
            ]);

            UserHierarchy::create([
                'uuid' => Str::uuid(),
                'employment_date' => $userHierarchies->employment_date,
                'title' => $userHierarchies->title,
                'admin_hierarchy_id' => $userHierarchies->admin_hierarchy_id,
                'organization_id' => $userHierarchies->organization_id,
                'employment_type_id' => $userHierarchies->employment_type_id,
                'fund_source_id' => $userHierarchies->fund_source_id,
                'contract_end_date' => $request->input('bindcontractEndDate'),
                'user_id' => $userHierarchies->user_id,
                'status' => $userHierarchies->status,
                'created_by' => $user_id,
            ]);

            DB::table('staff_educations')
                ->where('staff_id', $staffs->staff_id)
                ->whereNull('deleted_at')
                ->update([
                    'deleted_at' => \Carbon\Carbon::now(),
            ]);

            StaffEducations::create([
                'uuid' => Str::uuid(),
                'staff_id' => $staffs->staff_id,
                'user_id' => $staffs->user_id,
                'education_level_id' => $request->input('selectEducationLevelId'),
                'created_by' => $user_id,
            ]);
    
            DB::table('staff_attachments')
                ->where('staff_id', $staffs->staff_id)
                ->whereIn('upload_type_id', [7, 6, 3, 4])
                ->whereNull('deleted_at')
                ->update([
                    'deleted_at' => \Carbon\Carbon::now(),
                ]);

            $uploadTypeMap = [7, 6, 3, 4];
            foreach ($fileNames as $index => $fileName) {
                StaffAttachments::create([
                    'uuid' => Str::uuid(),
                    'upload_type_id' => $uploadTypeMap[$index],
                    'upload_file' => $fileName,
                    'user_id' => $staffs->user_id,
                    'staff_id' => $staffs->staff_id,
                    'created_by' => $user_id,
                ]);
            }

            DB::table('staff_deductions')
                ->where('staff_id', $staffs->staff_id)
                ->whereNull('deleted_at')
                ->update([
                    'deleted_at' => \Carbon\Carbon::now(),
            ]);

            foreach ($deductions as $index => $value) 
            {
                
                StaffDeduction::create([
                    'uuid' => Str::uuid(),
                    'staff_id' => $staffs->staff_id,
                    'tax_deduction_id' => $value,
                    'created_by' => $user_id,
                ]);
            }

            DB::table('staff_salary_scales')
                ->where('staff_id', $staffs->staff_id)
                ->whereNull('deleted_at')
                ->update([
                    'deleted_at' => \Carbon\Carbon::now(),
            ]);

            StaffSalaryScale::create([
                'uuid' => Str::uuid(),
                'staff_id' => $staffs->staff_id,
                'salary_scale_id' => $request->input('salary_scale_id'),
                'created_by' => $user_id,
            ]);

            DB::table('staffs')
                ->where('staff_id', $staffs->staff_id)
                ->whereNull('deleted_at')
                ->update([
                    'employment_status' => $request->input('selectWorkingStatus'),
            ]);
    
            return response()->json([
                'message' => 'Staff Account Saved Successfully',
                'statusCode' => 201
            ]);

        } catch (Exception $e) {
            return response()->json([
                'statusCode' => 500,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function addNextOfKin(Request $request)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Change Password'))
        {
            $firstName = $request->input('firstName');
            $lastName = $request->input('lastName');
            $middleName = $request->input('middleName');
            $address = $request->input('address');
            $phoneNo = $request->input('phoneNo');
            $selectGender = $request->input('selectGender');
            $houseNo = $request->input('houseNo');
            $relationship = $request->input('selectRelationship');

            $staffs =  DB::table('staffs')
                        ->select('staffs.*')
                        ->where('staffs.user_id', $user_id)
                        ->first(); 

            if(empty($staffs))
            {
                return response()->json([
                    'statusCode' => 400,
                ]);
            }

            $count = StaffNextOfKin::where('staff_id',$staffs->staff_id)->count();

            if($count >= 3){
                return response()->json([
                    'statusCode' => 405,
                ]);
            }

            try
            {
                StaffNextOfKin::create([
                    'uuid' => Str::uuid(),
                    'first_name' => $firstName,
                    'middle_name' => $middleName,
                    'last_name' => $lastName,
                    'address' => $address,
                    'phone_number' => $phoneNo,
                    'gender' => $selectGender,
                    'staff_id' => $staffs->staff_id,
                    'house_no' =>$houseNo,
                    'relation_id' =>$relationship,
                    'created_by' => $user_id,
                ]);

                $errorResponse = [
                    'statusCode'=> 201
                ];
    
                return response()->json($errorResponse);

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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function getEditNextOfKin($staff_next_of_kin_id)
    {
        if(auth()->user()->can('Change Password'))
        {
            $user_id = auth()->user()->id;
            try
            {
                $staffNextOfKins =  DB::table('staff_next_of_kins')
                                    ->join('relationships', 'relationships.relation_id', '=', 'staff_next_of_kins.relation_id')
                                    ->select('staff_next_of_kins.*','relationships.relation_id','relationships.relation_name')
                                    ->where('staff_next_of_kins.staff_next_of_kin_id', $staff_next_of_kin_id)
                                    ->first(); 

                $relationships = DB::table('relationships')
                                ->select('relationships.relation_id','relationships.relation_name')
                                ->get();

                if(empty($staffNextOfKins))
                {
                    return response()->json([
                        'statusCode' => 400,
                    ]);
                }

                $successResponse = [
                    'statusCode'=> 200
                ];

                return response()->json([$staffNextOfKins,$successResponse,$relationships]);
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
            return response()
            ->json(['error' => 'unAuthenticated','statusCode'=> 401]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function updateNextOfKin(Request $request, $staff_next_of_kin_id)
    {
        $user_id = auth()->user()->id;
        $currentDate = date('Y-m-d');

        if(auth()->user()->can('Change Password'))
        {
            try
            {
                $staffNextOfKin = StaffNextOfKin::find($staff_next_of_kin_id);
                $staffNextOfKin->first_name  = $request->firstName;
                $staffNextOfKin->middle_name = $request->middleName;
                $staffNextOfKin->last_name = $request->lastName;
                $staffNextOfKin->address = $request->adressName;
                $staffNextOfKin->phone_number = $request->phoneNo;
                $staffNextOfKin->gender  = $request->selectGender;
                $staffNextOfKin->house_no  = $request->houseNo;
                $staffNextOfKin->relation_id  = $request->relationship;
                $staffNextOfKin->update();
            }
            catch (Exception $e){

                $errorResponse = [
                    'error'=>$e->getMessage(),
                    'statusCode'=> 500
                ];
                return response()->json($errorResponse);
            }
        }
        else{
            return response()
            ->json(['error' => 'unAuthenticated','statusCode'=> 401]);
        }

        $errorResponse = [
            'message'=>'Next Of Kin Updated successfully',
            'statusCode'=> 201
        ];
        return response()->json($errorResponse);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroyNextOfKin($staff_next_of_kin_id)
    {
        if(auth()->user()->can('Delete User'))
        { 
            $delete = StaffNextOfKin::find($staff_next_of_kin_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Next Of Kin Blocked Successfuly',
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
    public function deleteStaffDeduction(Request $request)
    {
        $staff_deduction_id = $request->staffDeductionId;
        $app_comment = $request->comment;

        if(auth()->user()->can('Create User'))
        { 
            try
            {
                
                DB::table('staff_deductions')
                ->where('staff_deduction_id', $staff_deduction_id)
                ->update([
                    'app_comment' => $app_comment,
                    'deleted_at' => \Carbon\Carbon::now(),
                ]);
    
                $respose =[
                    'statusCode'=> 201
                ];
        
                return response()->json($respose);

            }
            catch (Exception $e) {
                return response()->json([
                    'statusCode' => 500,
                    'error' => $e->getMessage(),
                ]);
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function addStaffAllowance(Request $request)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(100000, 999999);
        $project_id = $request->input('selectProjectId');
        $allowance_percent = $request->input('allowancePercent');
        $staff_user_id = $request->input('allowanceUserId');
    
        if (!auth()->user()->can('Create User')) {
            return response()->json(['error' => 'Unauthorized', 'statusCode' => 401]);
        }
    
        try 
        {
            $staffs =  DB::table('staffs')
                        ->select('staffs.*')
                        ->where('staffs.user_id', $staff_user_id)
                        ->first(); 

            if(empty($staffs))
            {
                return response()->json([
                    'statusCode' => 400,
                ]);
            }

            $check_value = DB::select("SELECT staff_stipend_id, allowance_percent FROM staff_stipends WHERE project_id = '$project_id' AND staff_id = ' $staffs->staff_id' AND allowance_percent = '$allowance_percent'");

            if(sizeof($check_value) == 0)
            {
                // Create education record
                StaffStipend::create([
                    'uuid' => Str::uuid(),
                    'staff_id' =>  $staffs->staff_id,
                    'project_id' => $project_id,
                    'allowance_percent' => $allowance_percent,
                    'created_by' => $user_id,
                ]);

                return response()->json([
                    'message' => 'Staff Account Saved Successfully',
                    'statusCode' => 201
                ]);
            }
            else{

                return response()->json([
                    'message' => 'Staff Account Saved Successfully',
                    'statusCode' => 201
                ]);
            }

        } catch (Exception $e) {
            return response()->json([
                'statusCode' => 500,
                'error' => $e->getMessage(),
            ]);
        }
    }
    
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function deleteStaffAllowance(Request $request)
    {
        $staff_stipend_id = $request->staffStipendId;
        $app_comment = $request->comment;

        if(auth()->user()->can('Create User'))
        { 
            try
            {
                DB::table('staff_stipends')
                ->where('staff_stipend_id', $staff_stipend_id)
                ->update([
                    'app_comment' => $app_comment,
                    'deleted_at' => \Carbon\Carbon::now(),
                ]);
    
                $respose =[
                    'statusCode'=> 201
                ];
        
                return response()->json($respose);
            }
            catch (Exception $e) {
                return response()->json([
                    'statusCode' => 500,
                    'error' => $e->getMessage(),
                ]);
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
    public function getEditStaffEmployment($staff_id)
    {
        if(auth()->user()->can('Create User'))
        {
            $user_id = auth()->user()->id;
            try
            {
                $staffs =  DB::table('staffs')
                            ->join('users', 'users.id', '=', 'staffs.user_id')
                            ->select('staffs.staff_id','staffs.payroll_no','staffs.bank_account_no','users.first_name','users.last_name','users.middle_name')
                            ->where('staffs.staff_id', $staff_id)
                            ->first(); 

                if(empty($staffs))
                {
                    return response()->json([
                        'statusCode' => 400,
                    ]);
                }

                $successResponse = [
                    'statusCode'=> 200
                ];

                return response()->json([$staffs,$successResponse]);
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
            return response()
            ->json(['error' => 'unAuthenticated','statusCode'=> 401]);
        }
    }

    // get all staff project 
    public function getStaffProject($userId)
    {
        if(auth()->user()->can('Create User'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organizationId = $organizationData[0]->organization_id;
    
            $projectActivityStaffs =  DB::table('project_activity_staffs')
                                    ->join('projects', 'projects.project_id', '=', 'project_activity_staffs.project_id')
                                    ->select('projects.project_id','projects.project_name')
                                    ->where('project_activity_staffs.user_id',$userId)
                                    ->where('projects.organization_id',$organizationId)
                                    ->get();                  
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($projectActivityStaffs);
    }

    public function uploadSignature(Request $request)
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->can('Change Password'))
        {
            try
            {
                if($request->file('pictureFile') && $request->file('identificationFile') && $request->file('signatureFile'))
                {
                    $signature_file = $request->file('signatureFile');
                    $file_name_signature = ($signature_file)->getClientOriginalName();
                    $temp = explode(".", $file_name_signature);
                    $newFileNameSignature = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $signature_file->move(public_path("uploads/userProfiles/"), $newFileNameSignature);

                    DB::table('users')
                        ->where('id', $user_id)
                        ->whereNull('deleted_at')
                        ->update([
                            'signature' => $newFileNameSignature,
                    ]);

                    DB::table('staffs')
                        ->where('user_id', $user_id)
                        ->whereNull('deleted_at')
                        ->update([
                            'bank_account_no' => $request->bankAccount,
                            'bank_id' => $request->bankName,
                            'ssf_number' => $request->ssfNumber,
                            'hsf_number' => $request->hsfNumber,
                            'tin_number' => $request->tinNumber,
                    ]);

                    $requiredFiles = ['pictureFile', 'identificationFile'];
                    foreach ($requiredFiles as $file) {
                        if (!$request->hasFile($file)) {
                            return response()->json(['statusCode' => 400, 'error' => "$file is required."]);
                        }
                    }
                
                    $uploadDirectory = public_path("uploads/userProfiles/");
                    $fileNames = [];
                    foreach ($requiredFiles as $file) {
                        $uploadedFile = $request->file($file);
                        $originalName = $uploadedFile->getClientOriginalName();
                        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
                        $newFileName = random_int(1000000000, 9999999999) . time() . '.' . $extension;
                        $uploadedFile->move($uploadDirectory, $newFileName);
                        $fileNames[] = $newFileName;
                    }

                    $staffs =  DB::table('staffs')
                        ->select('staffs.*')
                        ->where('staffs.user_id', $user_id)
                        ->first(); 

                    if(empty($staffs))
                    {
                        return response()->json([
                            'statusCode' => 400,
                        ]);
                    }

                    DB::table('staff_attachments')
                        ->where('staff_id', $staffs->staff_id)
                        ->whereIn('upload_type_id', [2,5])
                        ->whereNull('deleted_at')
                        ->update([
                            'deleted_at' => \Carbon\Carbon::now(),
                            'created_by' => $user_id,

                    ]);

                    $uploadTypeMap = [2, 5];
                    foreach ($fileNames as $index => $fileName) {
                        StaffAttachments::create([
                            'uuid' => Str::uuid(),
                            'upload_type_id' => $uploadTypeMap[$index],
                            'upload_file' => $fileName,
                            'user_id' => $user_id,
                            'staff_id' => $staffs->staff_id,
                            'created_by' => $user_id,
                        ]);
                    }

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

    public function viewAdvanceSalaryRequest()
    {
        $search = 0;
        if(auth()->user()->can('View Advance Salary Request'))
        {
            $months = [];
            for ($i = 1; $i <= 12; $i++) {
                $months[] = ['month_name' => date("F", mktime(0, 0, 0, $i, 1))];
            } 
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized']);
        }
        return view('management.payroll.advanceSalary')->with(['advanceSalaryRequests'=>[],'months'=> $months,'search'=> $search]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showAdvanceSalaryRequest(Request $request)
    {
        $month = $request->input('month');

        if(empty($month) && empty($admin_hierarchy_id)){
            $month = '00000';
            $year = date("Y");
            return redirect()->action(
                [SalarySlipController::class, 'viewFilterAdvanceSalaryRequest'],[$month]
            );
        }else{
            return redirect()->action(
                [SalarySlipController::class, 'viewFilterAdvanceSalaryRequest'], [$month]
            );
        } 
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewFilterAdvanceSalaryRequest($month)
    {
        $user_id = auth()->user()->id;
        $year = date("Y");
        if(auth()->user()->can('View Advance Salary Request'))
        {
            $organizationData = (new GeneralController())->getUserOrganizationDetails();
            $organization_id = $organizationData[0]->organization_id ?? null;

            try
            {    
                $advanceSalaryRequests =  DB::table('advance_salary_requests')
                                        ->join('advance_salary_request_comments', 'advance_salary_request_comments.advance_salary_request_id', '=', 'advance_salary_requests.advance_salary_request_id')
                                        ->join('staffs', 'staffs.staff_id', '=', 'advance_salary_requests.staff_id')
                                        ->join('users', 'users.id', '=', 'staffs.user_id')
                                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'staffs.user_id')
                                        ->join('upload_types', 'upload_types.upload_type_id', '=', 'advance_salary_requests.upload_type_id')
                                        ->distinct()
                                        ->select('users.first_name','users.middle_name','users.last_name','advance_salary_requests.request_month','advance_salary_requests.request_year','advance_salary_requests.staff_salary_scale_id','advance_salary_requests.request_file','upload_types.upload_name','advance_salary_requests.status','advance_salary_requests.advance_salary_request_id','advance_salary_requests.deleted_at','advance_salary_requests.created_by')
                                        ->where('advance_salary_requests.request_month',$month)
                                        ->where('advance_salary_requests.request_year',$year)
                                        ->where('user_hierarchies.organization_id',$organization_id)
                                        ->where('advance_salary_requests.upload_type_id',22)
                                        ->whereNull('advance_salary_requests.deleted_at')
                                        ->get();
                $months = [];
                for ($i = 1; $i <= 12; $i++) {
                    $months[] = ['month_name' => date("F", mktime(0, 0, 0, $i, 1))];
                }

                return view('management.payroll.advanceSalary')->with(['advanceSalaryRequests'=>$advanceSalaryRequests,'months'=> $months,'search'=>1]);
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
    public function addAdvanceSalaryRequest(Request $request)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        $staffs =  DB::table('staffs')
                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'staffs.user_id')
                        ->join('staff_salary_scales', 'staff_salary_scales.staff_id', '=', 'staffs.staff_id')
                        ->select('staffs.staff_id','user_hierarchies.user_hierarche_id','staff_salary_scales.salary_scale_id')
                        ->where('staffs.user_id', $user_id)
                        ->whereNull('staff_salary_scales.deleted_at')
                        ->first(); 

        if(auth()->user()->can('Create Advance Salary Request'))
        {
            $currentYear = now()->year;
            $currentMonth = now()->format('F');

            $check_value = DB::select("SELECT staff_id FROM advance_salary_requests WHERE created_by = '$user_id' AND request_year = '$currentYear' AND request_month = '$currentMonth'");

            if(sizeof($check_value) == 0)
            {
                if (auth()->user()->can('Staff Officer')) {
                    $permissions = 'Staff Officer';
                }
                else if(auth()->user()->can('Project Manager')) {
                    $permissions = 'Staff Officer';
                }
                else if(auth()->user()->can('Head of Department')) {
                    $permissions = 'Head of Department';
                }
                else if(auth()->user()->can('Accountant Officer')) {
                    $permissions = 'Staff Officer';
                }
                else if(auth()->user()->can('Chief Accountant')) {
                    $permissions = 'Staff Officer';
                }
                else if(auth()->user()->can('M&E Officer')) {
                    $permissions = 'Staff Officer';
                }
                else if(auth()->user()->can('Director')) {
                    $permissions = 'Director';
                }
                else if(auth()->user()->can('HR Officer')) {
                    $permissions = 'HR Officer';
                }
                else{
                    $respose =[
                        'statusCode'=> 401
                    ];
                    return response()->json($respose);
                }
                
                $advanceSalaryRequestPaths = DB::table('advance_salary_request_paths')
                                            ->select('advance_salary_request_paths.adv_sala_req_path_id', 'advance_salary_request_paths.permision_name', 'advance_salary_request_paths.sequence')
                                            ->where('advance_salary_request_paths.permision_name', $permissions)
                                            ->get();

                if(sizeof($advanceSalaryRequestPaths) == 0)
                {
                    $respose =[
                        'statusCode'=> 401
                    ];
                    return response()->json($respose);
                }

                if($request->file('request_file_name'))
                {
                    $request_file_name = $request->file('request_file_name');
    
                    $file_name = ($request_file_name)->getClientOriginalName();
                    $temp = explode(".", $file_name);
                    $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $request_file_name->move(public_path("uploads/salaryRequestDocument/"), $newfilename);

                    try
                    {
                        $advanceSalaryRequest = AdvanceSalaryRequest::create([
                            'uuid' => Str::uuid(),
                            'request_month' => $currentMonth,
                            'request_year' => $currentYear,
                            'app_comment' => $request->requestComment,
                            'staff_salary_scale_id' => $staffs->salary_scale_id,
                            'user_hierarche_id' => $staffs->user_hierarche_id,
                            'staff_id' => $staffs->staff_id,
                            'request_file' => $newfilename,
                            'upload_type_id' =>22,
                            'adv_sala_req_path_id' => $advanceSalaryRequestPaths[0]->adv_sala_req_path_id,
                            'sequence' => $advanceSalaryRequestPaths[0]->sequence,
                            'permision_name' => $advanceSalaryRequestPaths[0]->permision_name,
                            'status' => Status::submitted->value,
                            'created_by' => $user_id
                        ]);

                        $advanceSalaryRequestComment = AdvanceSalaryRequestComment::create([
                            'uuid' => Str::uuid(),
                            'advance_salary_request_id' => $advanceSalaryRequest->advance_salary_request_id,
                            'app_comment' => $request->requestComment,
                            'adv_sala_req_path_id' => $advanceSalaryRequestPaths[0]->adv_sala_req_path_id,
                            'sequence' => $advanceSalaryRequestPaths[0]->sequence,
                            'permision_name' => $advanceSalaryRequestPaths[0]->permision_name,
                            'status' => Status::submitted->value,
                            'created_by' => $user_id
                        ]);
                
                        $respose =[
                            'message'=> 'Advance Salary Request Inserted Successfully',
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
                    return response()
                            ->json(['message' => 'Request file not Present','statusCode'=> 404]);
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
    public function deleteAdvanceSalaryRequest(Request $request)
    {
        $advance_salary_request_id = $request->advanceSalaryRequestId;
        $app_comment = $request->comment;

        if(auth()->user()->can('Delete Advance Salary Request'))
        { 
            try
            {
                DB::table('advance_salary_requests')
                ->where('advance_salary_request_id', $advance_salary_request_id)
                ->update([
                    'app_comment' => $app_comment,
                    'deleted_at' => \Carbon\Carbon::now(),
                ]);

                DB::table('advance_salary_request_comments')
                ->where('advance_salary_request_id', $advance_salary_request_id)
                ->update([
                    'app_comment' => $app_comment,
                    'deleted_at' => \Carbon\Carbon::now(),
                ]);
    
                $respose =[
                    'statusCode'=> 201
                ];
        
                return response()->json($respose);
            }
            catch (Exception $e) {
                return response()->json([
                    'statusCode' => 500,
                    'error' => $e->getMessage(),
                ]);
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function approvedAdvanceSalaryRequest(Request $request)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Approve Advance Salary Request') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $advance_salary_request_id = $request->advanceSalaryRequestId;
            $activity_comment = $request->comment;

            $advanceSalaryRequest = AdvanceSalaryRequest::where('advance_salary_request_id', $advance_salary_request_id)
                                ->whereNull('deleted_at')
                                ->get();

            $hasSignature = DB::table('users')
                        ->where('id', $user_id)
                        ->where('signature','!=',null)
                        ->get();

            if (sizeof($hasSignature) == 0) {
                $errorResponse = [
                    'statusCode'=> 408
                ];
    
                return response()->json($errorResponse);
            }

            if(sizeof($advanceSalaryRequest) != 0)
            {
                $sequence =  $advanceSalaryRequest[0]->sequence;

                $nextPath =  $sequence + 1;

                $advanceSalaryRequestPaths =  DB::table('advance_salary_request_paths')
                                            ->select('advance_salary_request_paths.adv_sala_req_path_id','advance_salary_request_paths.sequence','advance_salary_request_paths.permision_name')
                                            ->where('advance_salary_request_paths.sequence',$nextPath)
                                            ->get();
                try
                {
                    if ($advanceSalaryRequestPaths[0]->permision_name === 'HR Officer' && auth()->user()->can('HR Officer')) {
                        $requestStatus = Status::hr_approved->value;
                    } elseif ($advanceSalaryRequestPaths[0]->permision_name === 'Chief Accountant' && auth()->user()->can('Chief Accountant')) {
                        $requestStatus = Status::cheif_accon_approved->value;
                    } elseif (($advanceSalaryRequestPaths[0]->permision_name === 'Director') && auth()->user()->can('Director')) {
                        $requestStatus = Status::director_approved->value;
                    } else {
                        return response()->json(['statusCode' => 401]);
                    }

                    $advanceSalaryRequestComments =  DB::table('advance_salary_request_comments')
                                                        ->select('advance_salary_request_comments.*')
                                                        ->whereNull('deleted_at')
                                                        ->where('advance_salary_request_id',$advance_salary_request_id)
                                                        ->get();

                    DB::table('advance_salary_request_comments')
                    ->where('advance_salary_request_id', $advance_salary_request_id)
                    ->whereNull('deleted_at')
                    ->update([
                        'deleted_at' => \Carbon\Carbon::now(),
                    ]);

                   $permision_name = $advanceSalaryRequestPaths[0]->permision_name;
                   $sequence =$advanceSalaryRequestPaths[0]->sequence;

                    $advanceSalaryRequestComment = AdvanceSalaryRequestComment::create([
                        'uuid' => Str::uuid(),
                        'advance_salary_request_id' => $advanceSalaryRequest[0]->advance_salary_request_id,
                        'app_comment' => $activity_comment,
                        'adv_sala_req_path_id' => $advanceSalaryRequestPaths[0]->adv_sala_req_path_id,
                        'sequence' => $advanceSalaryRequestPaths[0]->sequence,
                        'permision_name' => $advanceSalaryRequestPaths[0]->permision_name,
                        'status' => Status::submitted->value,
                        'created_by' => $user_id
                    ]);

                    DB::table('advance_salary_requests')
                    ->where('advance_salary_request_id', $advance_salary_request_id)
                    ->whereNull('deleted_at')
                    ->update([
                        'status' => $requestStatus,
                        'adv_sala_req_path_id' => $advanceSalaryRequestPaths[0]->adv_sala_req_path_id,
                        'permision_name' => $permision_name,
                        'sequence' => $sequence,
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
            }
            else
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
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function denyAdvanceSalaryRequest(Request $request)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Denied Advance Salary Request')  && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $proj_stage_activity_id = $request->projStageActivityId;
            $activity_comment = $request->comment;

            $advanceSalaryRequest = AdvanceSalaryRequest::where('advance_salary_request_id', $advance_salary_request_id)
                                    ->whereNull('deleted_at')
                                    ->get();

            if(sizeof($advanceSalaryRequest) != 0)
            {
                try
                {
                    $advance_salary_request_id = $advanceSalaryRequest[0]->advance_salary_request_id;

                    $delete = AdvanceSalaryRequest::find($advance_salary_request_id);
                    $delete->delete();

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

    public function advanceSalaryRequestPdfView($advance_salary_request_id)
    {
        $organizationData = (new GeneralController())->getUserOrganizationDetails();
        $organization_id = $organizationData[0]->organization_id ?? null;
       
        if (!$organization_id) {
            return redirect()->back()->with('error', 'Organization not found.');
        }
        
        $organization = DB::table('organizations')
                            ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'organizations.location_id')
                            ->select('organizations.*','geographical_locations.location_name')
                            ->whereNull('organizations.deleted_at')
                            ->where('organizations.organization_id', $organization_id)
                            ->get();

        $director = DB::table('user_hierarchies')
                            ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                            ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                            ->select('users.first_name', 'users.middle_name', 'users.last_name','users.signature','user_hierarchies.title')
                            ->where('user_hierarchies.organization_id', $organization_id)
                            ->where('roles.id', 10)
                            ->whereNull('user_hierarchies.deleted_at')
                            ->get();

        $accountant = DB::table('user_hierarchies')
                            ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                            ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                            ->select('users.first_name', 'users.middle_name', 'users.last_name','users.signature','user_hierarchies.title')
                            ->where('user_hierarchies.organization_id', $organization_id)
                            ->where('roles.id', 7)
                            ->whereNull('user_hierarchies.deleted_at')
                            ->get();

        if (!$organization) {
            return redirect()->back()->with('error', 'Organization not found.');
        }

        
        $payroll = DB::table('advance_salary_requests')
                    ->join('staff_salary_scales','staff_salary_scales.staff_salary_scale_id','=','advance_salary_requests.staff_salary_scale_id')
                    ->join('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                    ->select('advance_salary_requests.request_month', 'advance_salary_requests.request_year', 'advance_salary_requests.status', 'advance_salary_requests.advance_salary_request_id')
                    ->where('advance_salary_requests.advance_salary_request_id', $advance_salary_request_id)
                    ->whereNull('advance_salary_requests.deleted_at')
                    ->whereNull('staff_salary_scales.deleted_at')
                    ->get();

        if (!$payroll) {
            return redirect()->back()->with('error', 'Salary Slip not found.');
        }

        $staffPayrolls = DB::table('advance_salary_requests')
                            ->join('staff_salary_scales','staff_salary_scales.staff_salary_scale_id','=','advance_salary_requests.staff_salary_scale_id')
                            ->join('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                            ->leftJoin('staffs', 'staffs.staff_id', '=', 'staff_salary_scales.staff_id')
                            ->leftJoin('banks', 'banks.bank_id', '=', 'staffs.bank_id')
                            ->join('users', 'users.id', '=', 'staffs.user_id')
                            ->select(
                                'staffs.staff_id', 'staffs.payroll_no', 'staffs.bank_account_no','staffs.tin_number','staffs.hsf_number','staffs.ssf_number',
                                'users.first_name', 'users.middle_name', 'users.last_name','advance_salary_requests.request_month', 'advance_salary_requests.request_year',
                                'salary_scales.salary_amount', 'salary_scales.unit',
                                'salary_scales.stipend_percent', 'salary_scales.tax_percent',
                                'salary_scales.ssf_percent', 'salary_scales.hsf_percent',
                                'banks.bank_name', 'advance_salary_requests.status',
                                'advance_salary_requests.advance_salary_request_id',
                                'salary_scales.salary_scale_id'
                            )
                            ->where('advance_salary_requests.advance_salary_request_id', $advance_salary_request_id)
                            ->whereNull('advance_salary_requests.deleted_at')
                            ->whereNull('staff_salary_scales.deleted_at')
                            ->get();

        $staffTaxDeduction = DB::table('advance_salary_requests')
                            ->join('staff_salary_scales','staff_salary_scales.staff_salary_scale_id','=','advance_salary_requests.staff_salary_scale_id')
                            ->join('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                            ->leftJoin('staffs', 'staffs.staff_id', '=', 'staff_salary_scales.staff_id')
                            ->join('users', 'users.id', '=', 'staffs.user_id')
                            ->select(
                                'staffs.staff_id', 'staffs.payroll_no', 'staffs.bank_account_no','staffs.tin_number','staffs.hsf_number','staffs.ssf_number',
                                'users.first_name', 'users.middle_name', 'users.last_name',
                                'advance_salary_requests.request_month', 'advance_salary_requests.request_year',
                                'salary_scales.salary_amount', 'salary_scales.unit',
                                'salary_scales.stipend_percent', 'salary_scales.tax_percent',
                                'advance_salary_requests.status',
                                'advance_salary_requests.advance_salary_request_id',
                                'salary_scales.salary_scale_id'
                            )
                            ->where('advance_salary_requests.advance_salary_request_id', $advance_salary_request_id)
                            ->whereNull('advance_salary_requests.deleted_at')
                            ->whereNull('staff_salary_scales.deleted_at')
                            ->get();

        $staffSsfDeduction = DB::table('advance_salary_requests')
                            ->join('staff_salary_scales','staff_salary_scales.staff_salary_scale_id','=','advance_salary_requests.staff_salary_scale_id')
                            ->join('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                            ->leftJoin('staffs', 'staffs.staff_id', '=', 'staff_salary_scales.staff_id')
                            ->leftJoin('social_service_funds', 'social_service_funds.ssf_id', '=', 'salary_scales.ssf_id')
                            ->join('users', 'users.id', '=', 'staffs.user_id')
                            ->select(
                                'staffs.staff_id', 'staffs.payroll_no', 'staffs.bank_account_no','staffs.tin_number','staffs.hsf_number','staffs.ssf_number',
                                'users.first_name', 'users.middle_name', 'users.last_name',
                                'advance_salary_requests.request_month', 'advance_salary_requests.request_year',
                                'salary_scales.salary_amount', 'salary_scales.unit',
                                'salary_scales.stipend_percent',
                                'salary_scales.ssf_percent',
                                'advance_salary_requests.status',
                                'advance_salary_requests.advance_salary_request_id',
                                'salary_scales.salary_scale_id','social_service_funds.ssf_name'
                            )
                            ->where('advance_salary_requests.advance_salary_request_id', $advance_salary_request_id)
                            ->whereNull('advance_salary_requests.deleted_at')
                            ->whereNull('staff_salary_scales.deleted_at')
                            ->get();

        $staffHsfDeduction = DB::table('advance_salary_requests')
                            ->join('staff_salary_scales','staff_salary_scales.staff_salary_scale_id','=','advance_salary_requests.staff_salary_scale_id')
                            ->join('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                            ->leftJoin('staffs', 'staffs.staff_id', '=', 'staff_salary_scales.staff_id')
                            ->leftJoin('health_service_funds', 'health_service_funds.hsf_id', '=', 'salary_scales.hsf_id')
                            ->join('users', 'users.id', '=', 'staffs.user_id')
                            ->select(
                                'staffs.staff_id', 'staffs.payroll_no', 'staffs.bank_account_no','staffs.tin_number','staffs.hsf_number','staffs.ssf_number',
                                'users.first_name', 'users.middle_name', 'users.last_name',
                                'advance_salary_requests.request_month', 'advance_salary_requests.request_year',
                                'salary_scales.salary_amount', 'salary_scales.unit',
                                'salary_scales.stipend_percent','salary_scales.hsf_percent',
                                'advance_salary_requests.status',
                                'advance_salary_requests.advance_salary_request_id',
                                'salary_scales.salary_scale_id','health_service_funds.hsf_name'
                            )
                            ->where('advance_salary_requests.advance_salary_request_id', $advance_salary_request_id)
                            ->whereNull('advance_salary_requests.deleted_at')
                            ->whereNull('staff_salary_scales.deleted_at')
                            ->get();

        $staffDeductions = DB::table('advance_salary_requests')
                            ->join('staff_deductions', 'staff_deductions.staff_id', '=', 'advance_salary_requests.staff_id')
                            ->join('tax_deductions', 'tax_deductions.tax_deduction_id', '=', 'staff_deductions.tax_deduction_id')
                            ->join('staff_salary_scales','staff_salary_scales.staff_id','=','staff_deductions.staff_id')
                            ->join('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                            ->leftJoin('staffs', 'staffs.staff_id', '=', 'staff_salary_scales.staff_id')
                            ->join('users', 'users.id', '=', 'staffs.user_id')
                            ->select(
                                'staffs.staff_id', 'staffs.payroll_no', 'staffs.bank_account_no','staffs.tin_number','staffs.hsf_number','staffs.ssf_number',
                                'users.first_name', 'users.middle_name', 'users.last_name',
                                'advance_salary_requests.request_month', 'advance_salary_requests.request_year',
                                'salary_scales.salary_amount', 'salary_scales.unit',
                                'salary_scales.stipend_percent', 'salary_scales.tax_percent',
                                'advance_salary_requests.status',
                                'salary_scales.salary_scale_id',
                                'tax_deductions.tax_deduction_id',
                                'tax_deductions.deduction_percent',
                                'tax_deductions.tax_deduction_name'
                            )
                            ->where('advance_salary_requests.advance_salary_request_id', $advance_salary_request_id)
                            ->whereNull('advance_salary_requests.deleted_at')
                            ->whereNull('staff_salary_scales.deleted_at')
                            ->whereNull('staff_deductions.deleted_at')
                            ->get()
                            ->groupBy('tax_deduction_id');

        if ($staffPayrolls->isEmpty()) {
            return redirect()->back()->with('error', 'No staff records found.');
        }
        
        // dd($staffHsfDeduction);
        $total_stipend = 0;
        $total_tax = 0;
        $total_ssf = 0;
        $total_hsf = 0;
        $total_salary = 0;

        foreach ($staffPayrolls as $staff) {
            $salary = $staff->salary_amount;
            $total_stipend += ($salary * $staff->stipend_percent / 100);
            $total_tax += ($salary * $staff->tax_percent / 100);
            $total_ssf += ($salary * $staff->ssf_percent / 100);
            $total_hsf += ($salary * $staff->hsf_percent / 100);
            $total_salary += $salary;
        }
        
        $unit = $staffPayrolls[0]->unit;
        $totalPayedAmount = ($total_salary + $total_stipend) - ($total_tax + $total_ssf + $total_hsf);
        $totalTax = $total_tax + $total_ssf + $total_hsf;
        $totalSalary = number_format((float)$totalPayedAmount, 2, '.', '');
        $activityName = $payroll[0]->request_month . '-' . $payroll[0]->request_year;

  
    
        $pdf = app('dompdf.wrapper');
        $pdf->getDomPDF()->set_option("enable_php", true);
        $pdf->loadView('management.pdfReport.advanceSalary', compact(
            'organization',
            'payroll',
            'staffPayrolls',
            'activityName',
            'totalSalary',
            'totalTax',
            'totalPayedAmount',
            'unit',
            'accountant',
            'director',
            'staffTaxDeduction',
            'staffSsfDeduction',
            'staffHsfDeduction',
            'staffDeductions'


        ));

        return $pdf->download($activityName . 'advance_salary_slip.pdf');
    }

    public function viewHrReport()
    {
        $search = 0;
     
        if(auth()->user()->can('View Salary Slip'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 

            // Step 2: Build the query
            $staff = DB::table('users')
                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                        ->join('organizations', 'organizations.organization_id', '=', 'user_hierarchies.organization_id')
                        ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                        ->join('staffs', 'staffs.user_id', '=', 'users.id')
                        ->leftJoin('staff_salary_scales', 'staff_salary_scales.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                        ->leftJoin('staff_salary_slips', 'staff_salary_slips.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                        ->leftJoin('staff_deductions', 'staff_deductions.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('tax_deductions', 'tax_deductions.tax_deduction_id', '=', 'staff_deductions.tax_deduction_id')
                        ->leftJoin('staff_stipends', 'staff_stipends.staff_id', '=', 'staffs.staff_id')
                        ->select(
                            'users.id',
                            'staffs.payroll_no',
                            'staffs.staff_id',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                            'organizations.organization_name',
                            'user_hierarchies.title',
                            'user_hierarchies.employment_date',
                            'user_hierarchies.contract_end_date',
                            'admin_hierarchies.admin_hierarchy_name',
                            'salary_scales.salary_amount',
                            'salary_scales.stipend_percent',
                            'salary_scales.hsf_percent',
                            'salary_scales.ssf_percent',
                            'salary_scales.tax_percent',
                            'salary_scales.unit',
                            'staff_stipends.allowance_percent',
                            'tax_deductions.deduction_percent',
                            'staff_salary_slips.salary_slip_id',
                            'salary_slips.month',
                            'salary_slips.year',
                            'salary_slips.created_at',
                            'salary_slips.deleted_at'
                        )
                        ->where('organizations.organization_id', $organization_id)
                        ->groupBy(
                            'staffs.payroll_no',
                            'users.id',
                            'staffs.staff_id',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                            'organizations.organization_name',
                            'user_hierarchies.title',
                            'user_hierarchies.employment_date',
                            'user_hierarchies.contract_end_date',
                            'admin_hierarchies.admin_hierarchy_name',
                            'salary_scales.salary_amount',
                            'salary_scales.stipend_percent',
                            'salary_scales.hsf_percent',
                            'salary_scales.ssf_percent',
                            'salary_scales.tax_percent',
                            'salary_scales.unit',
                            'staff_stipends.allowance_percent',
                            'tax_deductions.deduction_percent',
                            'staff_salary_slips.salary_slip_id',
                            'salary_slips.month',
                            'salary_slips.year',
                            'salary_slips.created_at',
                            'salary_slips.deleted_at'
                        )
                        ->get();

            return view('management.payroll.payrollReport')->with(['staffPayrolls'=>$staff,'adminHierarchies'=>$adminHierarchies,'search'=>0,'startDate'=>null,'endDate'=>null,'admin_hierarchy_id'=>null,'reportType'=>null]);
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized']);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showHrReport(Request $request)
    {
        $startDate = $request->input('startDate');
        $endDate = $request->input('endDate');
        $admin_hierarchy_id = $request->input('admin_hierarchy_id');
        $reportType = $request->input('reportType');

        if(empty($startDate)) {
            $startDate = date('Y-m-01');
        }
        if(empty($endDate)) {
            $endDate = date('Y-m-t');
        }

        if(empty($admin_hierarchy_id)) {
            $admin_hierarchy_id = 0; 
        }

        if(empty($reportType)) {
            $reportType = 'default'; 
        }
        else {
            if($reportType == 'Payroll Report') {
                return redirect()->action(
                    [SalarySlipController::class, 'viewFilterHrReport'],
                    [$startDate, $endDate, $admin_hierarchy_id, $reportType]
                );
            }
            else if($reportType == 'Overhead Report') {
                return redirect()->action(
                    [SalarySlipController::class, 'viewFilterOverhead'],
                    [$startDate, $endDate, $admin_hierarchy_id, $reportType]
                );
            }
            else if($reportType == 'Attendance Report') {
                dd('Attendance Report is not implemented yet');
            }
            else if($reportType == 'Leave Report') {
                return redirect()->action(
                    [SalarySlipController::class, 'viewFilterLeave'],
                    [$startDate, $endDate, $admin_hierarchy_id, $reportType]
                );
            }
            else if($reportType == 'Advance Salary Report') {
                return redirect()->action(
                    [SalarySlipController::class, 'viewFilterAdvanceSalary'],
                    [$startDate, $endDate, $admin_hierarchy_id, $reportType]
                );
            }
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewFilterHrReport($startDate,$endDate,$admin_hierarchy_id,$reportType)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('View Salary Slip'))
        {
            try
            {    
                $organizationDetails = new GeneralController();
                $organizationData =  $organizationDetails->getUserOrganizationDetails();

                $organization_id = $organizationData[0]->organization_id;

                $adminHierarchies = DB::table('admin_hierarchies')
                                        ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                        ->where("admin_hierarchies.is_working_area",true)
                                        ->where("admin_hierarchies.organization_id",$organization_id)
                                        ->whereNull("admin_hierarchies.deleted_at")
                                        ->get(); 

                if($admin_hierarchy_id == null || $admin_hierarchy_id == 'null' || $admin_hierarchy_id == 'undefined' || $admin_hierarchy_id == 0)
                {
                    $staff = DB::table('users')
                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                        ->join('organizations', 'organizations.organization_id', '=', 'user_hierarchies.organization_id')
                        ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                        ->join('staffs', 'staffs.user_id', '=', 'users.id')
                        ->leftJoin('staff_salary_scales', 'staff_salary_scales.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                        ->leftJoin('staff_salary_slips', 'staff_salary_slips.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                        ->leftJoin('staff_deductions', 'staff_deductions.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('tax_deductions', 'tax_deductions.tax_deduction_id', '=', 'staff_deductions.tax_deduction_id')
                        ->leftJoin('staff_stipends', 'staff_stipends.staff_id', '=', 'staffs.staff_id')
                        ->select(
                            'users.id',
                            'staffs.payroll_no',
                            'staffs.staff_id',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                            'organizations.organization_name',
                            'user_hierarchies.title',
                            'user_hierarchies.employment_date',
                            'admin_hierarchies.admin_hierarchy_name',
                            'salary_scales.salary_amount',
                            'salary_scales.stipend_percent',
                            'salary_scales.hsf_percent',
                            'salary_scales.ssf_percent',
                            'salary_scales.tax_percent',
                            'salary_scales.unit',
                            'staff_stipends.allowance_percent',
                            'tax_deductions.deduction_percent',
                            'staff_salary_slips.salary_slip_id',
                            'salary_slips.month',
                            'salary_slips.year',
                            'salary_slips.created_at',
                            'salary_slips.deleted_at'
                        )
                        ->where('organizations.organization_id', $organization_id)
                        ->whereBetween('salary_slips.created_at', [$startDate, $endDate])
                        ->groupBy(
                            'staffs.payroll_no',
                            'users.id',
                            'staffs.staff_id',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                            'organizations.organization_name',
                            'user_hierarchies.title',
                            'user_hierarchies.employment_date',
                            'admin_hierarchies.admin_hierarchy_name',
                            'salary_scales.salary_amount',
                            'salary_scales.stipend_percent',
                            'salary_scales.hsf_percent',
                            'salary_scales.ssf_percent',
                            'salary_scales.tax_percent',
                            'salary_scales.unit',
                            'staff_stipends.allowance_percent',
                            'tax_deductions.deduction_percent',
                            'staff_salary_slips.salary_slip_id',
                            'salary_slips.month',
                            'salary_slips.year',
                            'salary_slips.created_at',
                            'salary_slips.deleted_at'
                        )
                        ->get();
                }
                else
                {
                    $adminHierarchy = DB::table('admin_hierarchies')
                                        ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                        ->where("admin_hierarchies.is_working_area",true)
                                        ->where("admin_hierarchies.uuid",$admin_hierarchy_id)
                                        ->whereNull("admin_hierarchies.deleted_at")
                                        ->get(); 

                    $admin_hierarchy_id = $adminHierarchy[0]->admin_hierarchy_id ?? null;

                    $staff = DB::table('users')
                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                        ->join('organizations', 'organizations.organization_id', '=', 'user_hierarchies.organization_id')
                        ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                        ->join('staffs', 'staffs.user_id', '=', 'users.id')
                        ->leftJoin('staff_salary_scales', 'staff_salary_scales.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                        ->leftJoin('staff_salary_slips', 'staff_salary_slips.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                        ->leftJoin('staff_deductions', 'staff_deductions.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('tax_deductions', 'tax_deductions.tax_deduction_id', '=', 'staff_deductions.tax_deduction_id')
                        ->leftJoin('staff_stipends', 'staff_stipends.staff_id', '=', 'staffs.staff_id')
                        ->select(
                            'users.id',
                            'staffs.payroll_no',
                            'staffs.staff_id',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                            'organizations.organization_name',
                            'user_hierarchies.title',
                            'user_hierarchies.employment_date',
                            'admin_hierarchies.admin_hierarchy_name',
                            'salary_scales.salary_amount',
                            'salary_scales.stipend_percent',
                            'salary_scales.hsf_percent',
                            'salary_scales.ssf_percent',
                            'salary_scales.tax_percent',
                            'salary_scales.unit',
                            'staff_stipends.allowance_percent',
                            'tax_deductions.deduction_percent',
                            'staff_salary_slips.salary_slip_id',
                            'salary_slips.month',
                            'salary_slips.year',
                            'salary_slips.created_at',
                            'salary_slips.deleted_at'
                        )
                        ->where('organizations.organization_id', $organization_id)
                        ->whereBetween('salary_slips.created_at', [$startDate, $endDate])
                        ->where('admin_hierarchies.admin_hierarchy_id', $admin_hierarchy_id)
                        ->groupBy(
                            'staffs.payroll_no',
                            'users.id',
                            'staffs.staff_id',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                            'organizations.organization_name',
                            'user_hierarchies.title',
                            'user_hierarchies.employment_date',
                            'admin_hierarchies.admin_hierarchy_name',
                            'salary_scales.salary_amount',
                            'salary_scales.stipend_percent',
                            'salary_scales.hsf_percent',
                            'salary_scales.ssf_percent',
                            'salary_scales.tax_percent',
                            'salary_scales.unit',
                            'staff_stipends.allowance_percent',
                            'tax_deductions.deduction_percent',
                            'staff_salary_slips.salary_slip_id',
                            'salary_slips.month',
                            'salary_slips.year',
                            'salary_slips.created_at',
                            'salary_slips.deleted_at'
                        )
                        ->get();
                }

                return view('management.payroll.payrollReport')->with(['staffPayrolls'=>$staff,'adminHierarchies'=>$adminHierarchies,'search'=>1,'startDate'=>$startDate,'endDate'=>$endDate,'admin_hierarchy_id'=>$admin_hierarchy_id,'reportType'=>$reportType]);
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
                $staff = DB::table('users')
                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                        ->join('organizations', 'organizations.organization_id', '=', 'user_hierarchies.organization_id')
                        ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                        ->join('staffs', 'staffs.user_id', '=', 'users.id')
                        ->leftJoin('staff_salary_scales', 'staff_salary_scales.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                        ->leftJoin('staff_salary_slips', 'staff_salary_slips.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                        ->leftJoin('staff_deductions', 'staff_deductions.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('tax_deductions', 'tax_deductions.tax_deduction_id', '=', 'staff_deductions.tax_deduction_id')
                        ->leftJoin('staff_stipends', 'staff_stipends.staff_id', '=', 'staffs.staff_id')
                        ->select(
                            'users.id',
                            'staffs.payroll_no',
                            'staffs.staff_id',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                            'organizations.organization_name',
                            'user_hierarchies.title',
                            'user_hierarchies.employment_date',
                            'admin_hierarchies.admin_hierarchy_name',
                            'salary_scales.salary_amount',
                            'salary_scales.stipend_percent',
                            'salary_scales.hsf_percent',
                            'salary_scales.ssf_percent',
                            'salary_scales.tax_percent',
                            'salary_scales.unit',
                            'staff_stipends.allowance_percent',
                            'tax_deductions.deduction_percent',
                            'staff_salary_slips.salary_slip_id',
                            'salary_slips.month',
                            'salary_slips.year',
                            'salary_slips.created_at',
                            'salary_slips.deleted_at'
                        )
                        ->where('organizations.organization_id', $organization_id)
                        ->where('organizations.fund_source_id', $fund_source_id)    
                        ->whereBetween('salary_slips.created_at', [$startDate, $endDate])
                        ->groupBy(
                            'staffs.payroll_no',
                            'users.id',
                            'staffs.staff_id',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                            'organizations.organization_name',
                            'user_hierarchies.title',
                            'user_hierarchies.employment_date',
                            'admin_hierarchies.admin_hierarchy_name',
                            'salary_scales.salary_amount',
                            'salary_scales.stipend_percent',
                            'salary_scales.hsf_percent',
                            'salary_scales.ssf_percent',
                            'salary_scales.tax_percent',
                            'salary_scales.unit',
                            'staff_stipends.allowance_percent',
                            'tax_deductions.deduction_percent',
                            'staff_salary_slips.salary_slip_id',
                            'salary_slips.month',
                            'salary_slips.year',
                            'salary_slips.created_at',
                            'salary_slips.deleted_at'
                        )
                        ->get();
                
                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get();  

                return view('management.payroll.payrollReport')->with(['staffPayrolls'=>$staff,'adminHierarchies'=>$adminHierarchies,'search'=>1,'startDate'=>$startDate,'endDate'=>$endDate,'admin_hierarchy_id'=>$admin_hierarchy_id,'reportType'=>$reportType]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized']);
        }
    }

    public function viewFilterAdvanceSalary($startDate,$endDate,$admin_hierarchy_id,$reportType)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('View Salary Slip'))
        {
            try
            {    
                $organizationDetails = new GeneralController();
                $organizationData =  $organizationDetails->getUserOrganizationDetails();

                $organization_id = $organizationData[0]->organization_id;

                $adminHierarchies = DB::table('admin_hierarchies')
                                        ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                        ->where("admin_hierarchies.is_working_area",true)
                                        ->where("admin_hierarchies.organization_id",$organization_id)
                                        ->whereNull("admin_hierarchies.deleted_at")
                                        ->get(); 

                if($admin_hierarchy_id == null || $admin_hierarchy_id == 'null' || $admin_hierarchy_id == 'undefined' || $admin_hierarchy_id == 0)
                {
                    $staffPayrolls = DB::table('users')
                            ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                            ->join('advance_salary_requests', 'advance_salary_requests.user_hierarche_id', '=', 'user_hierarchies.user_hierarche_id')
                            ->join('staff_salary_scales', 'staff_salary_scales.staff_salary_scale_id', '=', 'advance_salary_requests.staff_salary_scale_id')
                            ->join('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                            ->join('staffs', 'staffs.staff_id', '=', 'advance_salary_requests.staff_id')
                            ->join('advance_salary_request_comments', 'advance_salary_request_comments.advance_salary_request_id', '=', 'advance_salary_requests.advance_salary_request_id')
                            ->select(
                                'staffs.staff_id', 
                                'staffs.payroll_no', 
                                'users.first_name', 
                                'users.middle_name', 
                                'users.last_name',
                                'users.id',
                                'advance_salary_requests.app_comment',
                                'advance_salary_requests.created_at',
                                'advance_salary_requests.request_month',
                                'advance_salary_requests.request_year',
                                'salary_scales.salary_amount', 
                                'salary_scales.unit',
                                'salary_scales.stipend_percent',
                                'salary_scales.tax_percent',
                                'salary_scales.ssf_percent', 
                                'salary_scales.hsf_percent',
                                'advance_salary_requests.status',
                                'advance_salary_requests.advance_salary_request_id',
                                'salary_scales.salary_scale_id',
                                'advance_salary_request_comments.created_at',
                                'user_hierarchies.title',
                                'advance_salary_requests.request_file',
                                'admin_hierarchies.admin_hierarchy_name'
                                
                            )
                            ->where('user_hierarchies.organization_id', $organization_id)
                            ->whereBetween('advance_salary_requests.created_at', [$startDate, $endDate])
                            ->whereIn('advance_salary_requests.permision_name', ['Director', 'Chief Accountant'])
                            ->whereNull('advance_salary_requests.deleted_at')
                            ->whereNull('staff_salary_scales.deleted_at')
                            ->whereNull('advance_salary_request_comments.deleted_at')
                            ->get();
                }
                else
                {
                    $adminHierarchy = DB::table('admin_hierarchies')
                                        ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                        ->where("admin_hierarchies.is_working_area",true)
                                        ->where("admin_hierarchies.uuid",$admin_hierarchy_id)
                                        ->whereNull("admin_hierarchies.deleted_at")
                                        ->get(); 

                    $admin_hierarchy_id = $adminHierarchy[0]->admin_hierarchy_id ?? null;

                    $staffPayrolls = DB::table('users')
                            ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                            ->join('advance_salary_requests', 'advance_salary_requests.user_hierarche_id', '=', 'user_hierarchies.user_hierarche_id')
                            ->join('staff_salary_scales', 'staff_salary_scales.staff_salary_scale_id', '=', 'advance_salary_requests.staff_salary_scale_id')
                            ->join('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                            ->join('staffs', 'staffs.staff_id', '=', 'advance_salary_requests.staff_id')
                            ->join('advance_salary_request_comments', 'advance_salary_request_comments.advance_salary_request_id', '=', 'advance_salary_requests.advance_salary_request_id')
                            ->select(
                                'staffs.staff_id', 
                                'staffs.payroll_no', 
                                'users.first_name', 
                                'users.middle_name', 
                                'users.last_name',
                                'users.id',
                                'advance_salary_requests.app_comment',
                                'advance_salary_requests.created_at',
                                'salary_scales.salary_amount', 
                                'salary_scales.unit',
                                'salary_scales.stipend_percent',
                                'salary_scales.tax_percent',
                                'salary_scales.ssf_percent', 
                                'salary_scales.hsf_percent',
                                'advance_salary_requests.status',
                                'advance_salary_requests.advance_salary_request_id',
                                'salary_scales.salary_scale_id',
                                'advance_salary_request_comments.created_at',
                                'user_hierarchies.title',
                                'advance_salary_requests.request_file',
                                'admin_hierarchies.admin_hierarchy_name'
                            )
                            ->where('user_hierarchies.organization_id', $organization_id)
                            ->whereBetween('advance_salary_requests.created_at', [$startDate, $endDate])
                            ->where('admin_hierarchies.admin_hierarchy_id', $admin_hierarchy_id)
                            ->whereIn('advance_salary_requests.permision_name', ['Director', 'Chief Accountant'])
                            ->whereNull('advance_salary_requests.deleted_at')
                            ->whereNull('staff_salary_scales.deleted_at')
                            ->whereNull('advance_salary_request_comments.deleted_at')
                            ->get();
                }
                return view('management.payroll.payrollReport')->with(['staffPayrolls'=>$staffPayrolls,'adminHierarchies'=>$adminHierarchies,'search'=>1,'startDate'=>$startDate,'endDate'=>$endDate,'admin_hierarchy_id'=>$admin_hierarchy_id,'reportType'=>$reportType]);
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
                $staffPayrolls = DB::table('users')
                            ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                            ->join('organizations', 'organizations.organization_id', '=', 'user_hierarchies.organization_id')
                            ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                            ->join('advance_salary_requests', 'advance_salary_requests.user_hierarche_id', '=', 'user_hierarchies.user_hierarche_id')
                            ->join('staff_salary_scales', 'staff_salary_scales.staff_salary_scale_id', '=', 'advance_salary_requests.staff_salary_scale_id')
                            ->join('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                            ->leftJoin('staffs', 'staffs.staff_id', '=', 'staff_salary_scales.staff_id')
                            ->join('advance_salary_request_comments', 'advance_salary_request_comments.advance_salary_request_id', '=', 'advance_salary_requests.advance_salary_request_id')
                            ->select(
                                'staffs.staff_id', 
                                'staffs.payroll_no', 
                                'users.first_name', 
                                'users.middle_name', 
                                'users.last_name',
                                'advance_salary_requests.app_comment',
                                'advance_salary_requests.created_at',
                                'salary_scales.salary_amount', 
                                'salary_scales.unit',
                                'salary_scales.stipend_percent',
                                'salary_scales.tax_percent',
                                'salary_scales.ssf_percent', 
                                'salary_scales.hsf_percent',
                                'advance_salary_requests.status',
                                'advance_salary_requests.advance_salary_request_id',
                                'salary_scales.salary_scale_id',
                                'advance_salary_request_comments.created_at',
                                'user_hierarchies.title',
                                'admin_hierarchies.admin_hierarchy_name'
                            )
                            ->where('user_hierarchies.organization_id', $organization_id)
                            ->where('organizations.fund_source_id', $fund_source_id)  
                            ->whereBetween('advance_salary_requests.created_at', [$startDate, $endDate])
                            ->whereIn('advance_salary_requests.permision_name', ['Director', 'Chief Accountant'])
                            ->whereNull('advance_salary_requests.deleted_at')
                            ->whereNull('staff_salary_scales.deleted_at')
                            ->whereNull('advance_salary_request_comments.deleted_at')
                            ->get();
                
                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get();  

                return view('management.payroll.payrollReport')->with(['staffPayrolls'=>$staffPayrolls,'adminHierarchies'=>$adminHierarchies,'search'=>1,'startDate'=>$startDate,'endDate'=>$endDate,'admin_hierarchy_id'=>$admin_hierarchy_id,'reportType'=>$reportType]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized']);
        }
    }

    public function viewFilterLeave($startDate,$endDate,$admin_hierarchy_id,$reportType)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('View Salary Slip'))
        {
            try
            {    
                $organizationDetails = new GeneralController();
                $organizationData =  $organizationDetails->getUserOrganizationDetails();

                $organization_id = $organizationData[0]->organization_id;

                $adminHierarchies = DB::table('admin_hierarchies')
                                        ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                        ->where("admin_hierarchies.is_working_area",true)
                                        ->where("admin_hierarchies.organization_id",$organization_id)
                                        ->whereNull("admin_hierarchies.deleted_at")
                                        ->get(); 

                if($admin_hierarchy_id == null || $admin_hierarchy_id == 'null' || $admin_hierarchy_id == 'undefined' || $admin_hierarchy_id == 0)
                {
                    $staffPayrolls =  DB::table('leave_requests')
                                    ->join('users', 'users.id', '=', 'leave_requests.created_by')
                                    ->join('staffs', 'staffs.user_id', '=', 'users.id')
                                    ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                                    ->leftJoin('users as act', 'act.id', '=', 'leave_requests.acting_staff')
                                    ->join('leave_conditions', 'leave_conditions.leave_type_id', '=', 'leave_requests.leave_type_id')
                                    ->join('leave_types', 'leave_types.leave_type_id', '=', 'leave_requests.leave_type_id')
                                    ->join('organizations', 'organizations.organization_id', '=', 'leave_requests.organization_id')
                                    ->select(
                                         'staffs.staff_id',
                                        'leave_requests.*',
                                        'users.first_name',
                                        'users.middle_name',
                                        'users.last_name',
                                        'leave_conditions.leave_allowance',
                                        'leave_conditions.unit',
                                        'leave_conditions.number_of_day',
                                        'leave_types.leave_type_name',
                                        'act.first_name as acting_first',
                                        'act.middle_name as acting_middle',
                                        'act.last_name as acting_last'
                                    )
                                    ->where('leave_requests.organization_id',$organization_id)
                                    ->whereBetween('leave_requests.created_at', [$startDate, $endDate])
                                    ->whereIn('leave_requests.permision_name', ['Director', 'HR Officer'])
                                    ->whereNull('leave_requests.deleted_at')
                                    ->distinct()
                                    ->get();
                }
                else
                {
                    $adminHierarchy = DB::table('admin_hierarchies')
                                        ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                        ->where("admin_hierarchies.is_working_area",true)
                                        ->where("admin_hierarchies.uuid",$admin_hierarchy_id)
                                        ->whereNull("admin_hierarchies.deleted_at")
                                        ->get(); 

                    $admin_hierarchy_id = $adminHierarchy[0]->admin_hierarchy_id ?? null;

                    $staffPayrolls =  DB::table('leave_requests')
                                    ->join('users', 'users.id', '=', 'leave_requests.created_by')
                                    ->join('staffs', 'staffs.user_id', '=', 'users.id')
                                    ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                                    ->leftJoin('users as act', 'act.id', '=', 'leave_requests.acting_staff')
                                    ->join('leave_conditions', 'leave_conditions.leave_type_id', '=', 'leave_requests.leave_type_id')
                                    ->join('leave_types', 'leave_types.leave_type_id', '=', 'leave_requests.leave_type_id')
                                    ->join('organizations', 'organizations.organization_id', '=', 'leave_requests.organization_id')
                                    ->select(
                                         'staffs.staff_id',
                                        'leave_requests.*',
                                        'users.first_name',
                                        'users.middle_name',
                                        'users.last_name',
                                        'leave_conditions.leave_allowance',
                                        'leave_conditions.unit',
                                        'leave_conditions.number_of_day',
                                        'leave_types.leave_type_name',
                                        'act.first_name as acting_first',
                                        'act.middle_name as acting_middle',
                                        'act.last_name as acting_last'
                                    )
                                    ->where('leave_requests.organization_id',$organization_id)
                                    ->whereBetween('leave_requests.created_at', [$startDate, $endDate])
                                    ->where('user_hierarchies.admin_hierarchy_id', $admin_hierarchy_id)
                                    ->whereIn('leave_requests.permision_name', ['Director', 'HR Officer'])
                                    ->whereNull('leave_requests.deleted_at')
                                    ->distinct()
                                    ->get();
                }
                return view('management.payroll.payrollReport')->with(['staffPayrolls'=>$staffPayrolls,'adminHierarchies'=>$adminHierarchies,'search'=>1,'startDate'=>$startDate,'endDate'=>$endDate,'admin_hierarchy_id'=>$admin_hierarchy_id,'reportType'=>$reportType]);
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
                $staffPayrolls =  DB::table('leave_requests')
                                    ->join('users', 'users.id', '=', 'leave_requests.created_by')
                                    ->join('staffs', 'staffs.user_id', '=', 'users.id')
                                    ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                                    ->leftJoin('users as act', 'act.id', '=', 'leave_requests.acting_staff')
                                    ->join('leave_conditions', 'leave_conditions.leave_type_id', '=', 'leave_requests.leave_type_id')
                                    ->join('leave_types', 'leave_types.leave_type_id', '=', 'leave_requests.leave_type_id')
                                    ->join('organizations', 'organizations.organization_id', '=', 'leave_requests.organization_id')
                                    ->select(
                                        'staffs.staff_id',
                                        'leave_requests.*',
                                        'users.first_name',
                                        'users.middle_name',
                                        'users.last_name',
                                        'leave_conditions.leave_allowance',
                                        'leave_conditions.unit',
                                        'leave_conditions.number_of_day',
                                        'leave_types.leave_type_name',
                                        'act.first_name as acting_first',
                                        'act.middle_name as acting_middle',
                                        'act.last_name as acting_last'
                                    )
                                    ->where('leave_requests.organization_id',$organization_id)
                                    ->whereBetween('leave_requests.created_at', [$startDate, $endDate])
                                    ->where('organizations.fund_source_id', $fund_source_id) 
                                    ->whereIn('leave_requests.permision_name', ['Director', 'HR Officer'])
                                    ->whereNull('leave_requests.deleted_at')
                                    ->distinct()
                                    ->get();
                
                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get();  

                return view('management.payroll.payrollReport')->with(['staffPayrolls'=>$staffPayrolls,'adminHierarchies'=>$adminHierarchies,'search'=>1,'startDate'=>$startDate,'endDate'=>$endDate,'admin_hierarchy_id'=>$admin_hierarchy_id,'reportType'=>$reportType]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized']);
        }
    }

    public function viewFilterOverhead($startDate,$endDate,$admin_hierarchy_id,$reportType)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('View Salary Slip'))
        {
            try
            {    
                $organizationDetails = new GeneralController();
                $organizationData =  $organizationDetails->getUserOrganizationDetails();

                $organization_id = $organizationData[0]->organization_id;

                $adminHierarchies = DB::table('admin_hierarchies')
                                        ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                        ->where("admin_hierarchies.is_working_area",true)
                                        ->where("admin_hierarchies.organization_id",$organization_id)
                                        ->whereNull("admin_hierarchies.deleted_at")
                                        ->get(); 

                if($admin_hierarchy_id == null || $admin_hierarchy_id == 'null' || $admin_hierarchy_id == 'undefined' || $admin_hierarchy_id == 0)
                {
                    $staff = DB::table('users')
                                ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                                ->join('organizations', 'organizations.organization_id', '=', 'user_hierarchies.organization_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                                ->join('staffs', 'staffs.user_id', '=', 'users.id')
                                ->leftJoin('staff_salary_scales', 'staff_salary_scales.staff_id', '=', 'staffs.staff_id')
                                ->leftJoin('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                                ->leftJoin('staff_deductions', 'staff_deductions.staff_id', '=', 'staffs.staff_id')
                                ->leftJoin('tax_deductions', 'tax_deductions.tax_deduction_id', '=', 'staff_deductions.tax_deduction_id')
                                ->leftJoin('staff_stipends', 'staff_stipends.staff_id', '=', 'staffs.staff_id')
                                ->select(
                                    'users.id',
                                    'staffs.payroll_no',
                                    'staffs.staff_id',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'organizations.organization_name',
                                    'user_hierarchies.title',
                                    'user_hierarchies.employment_date',
                                    'user_hierarchies.contract_end_date',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'salary_scales.salary_amount',
                                    'salary_scales.stipend_percent',
                                    'salary_scales.hsf_percent',
                                    'salary_scales.ssf_percent',
                                    'salary_scales.tax_percent',
                                    'salary_scales.unit',
                                    'staff_stipends.allowance_percent',
                                    'tax_deductions.deduction_percent',
                                )
                                ->where('organizations.organization_id', $organization_id)
                                ->whereBetween('salary_scales.created_at', [$startDate, $endDate])
                                ->groupBy(
                                    'staffs.payroll_no',
                                    'users.id',
                                    'staffs.staff_id',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'organizations.organization_name',
                                    'user_hierarchies.title',
                                    'user_hierarchies.employment_date',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'salary_scales.salary_amount',
                                    'salary_scales.stipend_percent',
                                    'salary_scales.hsf_percent',
                                    'salary_scales.ssf_percent',
                                    'salary_scales.tax_percent',
                                    'salary_scales.unit',
                                    'staff_stipends.allowance_percent',
                                    'tax_deductions.deduction_percent',
                                    'user_hierarchies.contract_end_date',
                                )
                                ->get();
                }
                else
                {
                    $adminHierarchy = DB::table('admin_hierarchies')
                                        ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                        ->where("admin_hierarchies.is_working_area",true)
                                        ->where("admin_hierarchies.uuid",$admin_hierarchy_id)
                                        ->whereNull("admin_hierarchies.deleted_at")
                                        ->get(); 

                    $admin_hierarchy_id = $adminHierarchy[0]->admin_hierarchy_id ?? null;

                    $staff = DB::table('users')
                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                        ->join('organizations', 'organizations.organization_id', '=', 'user_hierarchies.organization_id')
                        ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                        ->join('staffs', 'staffs.user_id', '=', 'users.id')
                        ->leftJoin('staff_salary_scales', 'staff_salary_scales.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                        ->leftJoin('staff_deductions', 'staff_deductions.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('tax_deductions', 'tax_deductions.tax_deduction_id', '=', 'staff_deductions.tax_deduction_id')
                        ->leftJoin('staff_stipends', 'staff_stipends.staff_id', '=', 'staffs.staff_id')
                        ->select(
                            'users.id',
                            'staffs.payroll_no',
                            'staffs.staff_id',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                            'organizations.organization_name',
                            'user_hierarchies.title',
                            'user_hierarchies.employment_date',
                            'user_hierarchies.contract_end_date',
                            'admin_hierarchies.admin_hierarchy_name',
                            'salary_scales.salary_amount',
                            'salary_scales.stipend_percent',
                            'salary_scales.hsf_percent',
                            'salary_scales.ssf_percent',
                            'salary_scales.tax_percent',
                            'salary_scales.unit',
                            'staff_stipends.allowance_percent',
                            'tax_deductions.deduction_percent',
                        )
                        ->where('organizations.organization_id', $organization_id)
                        ->whereBetween('salary_scales.created_at', [$startDate, $endDate])
                        ->where('admin_hierarchies.admin_hierarchy_id', $admin_hierarchy_id)
                        ->groupBy(
                            'staffs.payroll_no',
                            'users.id',
                            'staffs.staff_id',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                            'organizations.organization_name',
                            'user_hierarchies.title',
                            'user_hierarchies.employment_date',
                            'user_hierarchies.contract_end_date',
                            'admin_hierarchies.admin_hierarchy_name',
                            'salary_scales.salary_amount',
                            'salary_scales.stipend_percent',
                            'salary_scales.hsf_percent',
                            'salary_scales.ssf_percent',
                            'salary_scales.tax_percent',
                            'salary_scales.unit',
                            'staff_stipends.allowance_percent',
                            'tax_deductions.deduction_percent',
                            'user_hierarchies.contract_end_date',
                        )
                        ->get();
                }

                return view('management.payroll.payrollReport')->with(['staffPayrolls'=>$staff,'adminHierarchies'=>$adminHierarchies,'search'=>1,'startDate'=>$startDate,'endDate'=>$endDate,'admin_hierarchy_id'=>$admin_hierarchy_id,'reportType'=>$reportType]);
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
                $staff = DB::table('users')
                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                        ->join('organizations', 'organizations.organization_id', '=', 'user_hierarchies.organization_id')
                        ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                        ->join('staffs', 'staffs.user_id', '=', 'users.id')
                        ->leftJoin('staff_salary_scales', 'staff_salary_scales.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                        ->leftJoin('staff_deductions', 'staff_deductions.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('tax_deductions', 'tax_deductions.tax_deduction_id', '=', 'staff_deductions.tax_deduction_id')
                        ->leftJoin('staff_stipends', 'staff_stipends.staff_id', '=', 'staffs.staff_id')
                        ->select(
                            'users.id',
                            'staffs.payroll_no',
                            'staffs.staff_id',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                            'organizations.organization_name',
                            'user_hierarchies.title',
                            'user_hierarchies.employment_date',
                            'user_hierarchies.contract_end_date',
                            'admin_hierarchies.admin_hierarchy_name',
                            'salary_scales.salary_amount',
                            'salary_scales.stipend_percent',
                            'salary_scales.hsf_percent',
                            'salary_scales.ssf_percent',
                            'salary_scales.tax_percent',
                            'salary_scales.unit',
                            'staff_stipends.allowance_percent',
                            'tax_deductions.deduction_percent',
                        )
                        ->where('organizations.organization_id', $organization_id)
                        ->where('organizations.fund_source_id', $fund_source_id)    
                        ->whereBetween('salary_scales.created_at', [$startDate, $endDate])
                        ->groupBy(
                            'staffs.payroll_no',
                            'users.id',
                            'staffs.staff_id',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                            'organizations.organization_name',
                            'user_hierarchies.title',
                            'user_hierarchies.employment_date',
                            'admin_hierarchies.admin_hierarchy_name',
                            'salary_scales.salary_amount',
                            'salary_scales.stipend_percent',
                            'salary_scales.hsf_percent',
                            'salary_scales.ssf_percent',
                            'salary_scales.tax_percent',
                            'salary_scales.unit',
                            'staff_stipends.allowance_percent',
                            'tax_deductions.deduction_percent',
                            'user_hierarchies.contract_end_date',
                        )
                        ->get();
                
                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get();  

                return view('management.payroll.payrollReport')->with(['staffPayrolls'=>$staff,'adminHierarchies'=>$adminHierarchies,'search'=>1,'startDate'=>$startDate,'endDate'=>$endDate,'admin_hierarchy_id'=>$admin_hierarchy_id,'reportType'=>$reportType]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized']);
        }
    }

    public function allPayrollReportPDF($startDate,$endDate,$admin_hierarchy_id)
    {
        try
        {    
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id; 

            $organization = DB::table('organizations')
                            ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'organizations.location_id')
                            ->select('organizations.*','geographical_locations.location_name')
                            ->whereNull('organizations.deleted_at')
                            ->where('organizations.organization_id', $organization_id)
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

            $accountant = DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('users.first_name', 'users.middle_name', 'users.last_name','users.signature','user_hierarchies.title')
                                ->where('user_hierarchies.organization_id', $organization_id)
                                ->whereIn('roles.id', [6,16,26,34,46,56,66,])
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();

            if($admin_hierarchy_id == null || $admin_hierarchy_id == 'null' || $admin_hierarchy_id == 'undefined' || $admin_hierarchy_id == 0)
            {
                $staffPayrolls = DB::table('users')
                    ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                    ->join('organizations', 'organizations.organization_id', '=', 'user_hierarchies.organization_id')
                    ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                    ->join('staffs', 'staffs.user_id', '=', 'users.id')
                    ->leftJoin('staff_salary_scales', 'staff_salary_scales.staff_id', '=', 'staffs.staff_id')
                    ->leftJoin('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                    ->leftJoin('staff_salary_slips', 'staff_salary_slips.staff_id', '=', 'staffs.staff_id')
                    ->leftJoin('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                    ->leftJoin('staff_deductions', 'staff_deductions.staff_id', '=', 'staffs.staff_id')
                    ->leftJoin('tax_deductions', 'tax_deductions.tax_deduction_id', '=', 'staff_deductions.tax_deduction_id')
                    ->leftJoin('staff_stipends', 'staff_stipends.staff_id', '=', 'staffs.staff_id')
                    ->select(
                        'users.id',
                        'staffs.payroll_no',
                        'staffs.staff_id',
                        'users.first_name',
                        'users.middle_name',
                        'users.last_name',
                        'organizations.organization_name',
                        'user_hierarchies.title',
                        'user_hierarchies.employment_date',
                        'admin_hierarchies.admin_hierarchy_name',
                        'salary_scales.salary_amount',
                        'salary_scales.stipend_percent',
                        'salary_scales.hsf_percent',
                        'salary_scales.ssf_percent',
                        'salary_scales.tax_percent',
                        'salary_scales.unit',
                        'staff_stipends.allowance_percent',
                        'tax_deductions.deduction_percent',
                        'staff_salary_slips.salary_slip_id',
                        'salary_slips.month',
                        'salary_slips.year',
                        'salary_slips.created_at',
                        'salary_slips.deleted_at'
                    )
                    ->where('organizations.organization_id', $organization_id)
                    ->whereBetween('salary_slips.created_at', [$startDate, $endDate])
                    ->groupBy(
                        'staffs.payroll_no',
                        'users.id',
                        'staffs.staff_id',
                        'users.first_name',
                        'users.middle_name',
                        'users.last_name',
                        'organizations.organization_name',
                        'user_hierarchies.title',
                        'user_hierarchies.employment_date',
                        'admin_hierarchies.admin_hierarchy_name',
                        'salary_scales.salary_amount',
                        'salary_scales.stipend_percent',
                        'salary_scales.hsf_percent',
                        'salary_scales.ssf_percent',
                        'salary_scales.tax_percent',
                        'salary_scales.unit',
                        'staff_stipends.allowance_percent',
                        'tax_deductions.deduction_percent',
                        'staff_salary_slips.salary_slip_id',
                        'salary_slips.month',
                        'salary_slips.year',
                        'salary_slips.created_at',
                        'salary_slips.deleted_at'
                    )
                    ->get();
            }
            else
            {
                $adminHierarchy = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.admin_hierarchy_id",$admin_hierarchy_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 

                $admin_hierarchy_id = $adminHierarchy[0]->admin_hierarchy_id ?? null;

                $staffPayrolls = DB::table('users')
                    ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                    ->join('organizations', 'organizations.organization_id', '=', 'user_hierarchies.organization_id')
                    ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                    ->join('staffs', 'staffs.user_id', '=', 'users.id')
                    ->leftJoin('staff_salary_scales', 'staff_salary_scales.staff_id', '=', 'staffs.staff_id')
                    ->leftJoin('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                    ->leftJoin('staff_salary_slips', 'staff_salary_slips.staff_id', '=', 'staffs.staff_id')
                    ->leftJoin('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                    ->leftJoin('staff_deductions', 'staff_deductions.staff_id', '=', 'staffs.staff_id')
                    ->leftJoin('tax_deductions', 'tax_deductions.tax_deduction_id', '=', 'staff_deductions.tax_deduction_id')
                    ->leftJoin('staff_stipends', 'staff_stipends.staff_id', '=', 'staffs.staff_id')
                    ->select(
                        'users.id',
                        'staffs.payroll_no',
                        'staffs.staff_id',
                        'users.first_name',
                        'users.middle_name',
                        'users.last_name',
                        'organizations.organization_name',
                        'user_hierarchies.title',
                        'user_hierarchies.employment_date',
                        'admin_hierarchies.admin_hierarchy_name',
                        'salary_scales.salary_amount',
                        'salary_scales.stipend_percent',
                        'salary_scales.hsf_percent',
                        'salary_scales.ssf_percent',
                        'salary_scales.tax_percent',
                        'salary_scales.unit',
                        'staff_stipends.allowance_percent',
                        'tax_deductions.deduction_percent',
                        'staff_salary_slips.salary_slip_id',
                        'salary_slips.month',
                        'salary_slips.year',
                        'salary_slips.created_at',
                        'salary_slips.deleted_at'
                    )
                    ->where('organizations.organization_id', $organization_id)
                    ->whereBetween('salary_slips.created_at', [$startDate, $endDate])
                    ->where('admin_hierarchies.admin_hierarchy_id', $admin_hierarchy_id)
                    ->groupBy(
                        'staffs.payroll_no',
                        'users.id',
                        'staffs.staff_id',
                        'users.first_name',
                        'users.middle_name',
                        'users.last_name',
                        'organizations.organization_name',
                        'user_hierarchies.title',
                        'user_hierarchies.employment_date',
                        'admin_hierarchies.admin_hierarchy_name',
                        'salary_scales.salary_amount',
                        'salary_scales.stipend_percent',
                        'salary_scales.hsf_percent',
                        'salary_scales.ssf_percent',
                        'salary_scales.tax_percent',
                        'salary_scales.unit',
                        'staff_stipends.allowance_percent',
                        'tax_deductions.deduction_percent',
                        'staff_salary_slips.salary_slip_id',
                        'salary_slips.month',
                        'salary_slips.year',
                        'salary_slips.created_at',
                        'salary_slips.deleted_at'
                    )
                    ->get();
            }
        }
        catch (Exception $e){
            return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
        }

        if($staffPayrolls->isEmpty()) {
            return redirect()->back()->with('error', 'No staff records found.');
        }

        $min_salary = $staffPayrolls->min('salary_amount');
        $max_salary = $staffPayrolls->max('salary_amount');
        $unit = $staffPayrolls->first()->unit ?? 'TZS';

        $currentDateTime = Carbon::now()->format('d/m/Y H:i');

        $pdf = app('dompdf.wrapper');
        $pdf->getDomPDF()->set_option("enable_php", true);
        $pdf->loadView('management.pdfReport.allEmployeePayroll', compact(
            'organization',
            'staffPayrolls',
            'accountant',
            'director',
            'startDate',
            'endDate',
            'min_salary',
            'max_salary',
            'unit',
            'currentDateTime'

        ));

        return $pdf->download('All_Employees_Payroll_Report.pdf');
    }

    public function allAdvanceSalaryReportPDF($startDate,$endDate,$admin_hierarchy_id)
    {
        try
        {    
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id; 

            $organization = DB::table('organizations')
                            ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'organizations.location_id')
                            ->select('organizations.*','geographical_locations.location_name')
                            ->whereNull('organizations.deleted_at')
                            ->where('organizations.organization_id', $organization_id)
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

            $accountant = DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('users.first_name', 'users.middle_name', 'users.last_name','users.signature','user_hierarchies.title')
                                ->where('user_hierarchies.organization_id', $organization_id)
                                ->whereIn('roles.id', [6,16,26,34,46,56,66,])
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();

            if($admin_hierarchy_id == null || $admin_hierarchy_id == 'null' || $admin_hierarchy_id == 'undefined' || $admin_hierarchy_id == 0)
            {
                $staffPayrolls = DB::table('users')
                                ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                                ->join('advance_salary_requests', 'advance_salary_requests.user_hierarche_id', '=', 'user_hierarchies.user_hierarche_id')
                                ->join('staff_salary_scales', 'staff_salary_scales.staff_salary_scale_id', '=', 'advance_salary_requests.staff_salary_scale_id')
                                ->join('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                                ->leftJoin('staffs', 'staffs.staff_id', '=', 'staff_salary_scales.staff_id')
                                ->join('advance_salary_request_comments', 'advance_salary_request_comments.advance_salary_request_id', '=', 'advance_salary_requests.advance_salary_request_id')
                                ->select(
                                    'staffs.staff_id', 
                                    'staffs.payroll_no', 
                                    'users.first_name', 
                                    'users.middle_name', 
                                    'users.last_name',
                                    'advance_salary_requests.app_comment',
                                    'advance_salary_requests.created_at as requested_date',
                                    'advance_salary_requests.request_month',
                                    'advance_salary_requests.request_year',
                                    'salary_scales.salary_amount', 
                                    'salary_scales.unit',
                                    'salary_scales.stipend_percent',
                                    'salary_scales.tax_percent',
                                    'salary_scales.ssf_percent', 
                                    'salary_scales.hsf_percent',
                                    'advance_salary_requests.status',
                                    'advance_salary_requests.advance_salary_request_id',
                                    'salary_scales.salary_scale_id',
                                    'advance_salary_request_comments.created_at',
                                    'user_hierarchies.title',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'users.signature'
                                )
                                ->where('user_hierarchies.organization_id', $organization_id)
                                ->whereBetween('advance_salary_requests.created_at', [$startDate, $endDate])
                                ->whereIn('advance_salary_requests.permision_name', ['Director', 'Chief Accountant'])
                                ->whereNull('advance_salary_requests.deleted_at')
                                ->whereNull('staff_salary_scales.deleted_at')
                                ->whereNull('advance_salary_request_comments.deleted_at')
                                ->get();
            }
            else
            {
                $adminHierarchy = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.admin_hierarchy_id",$admin_hierarchy_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 

                $admin_hierarchy_id = $adminHierarchy[0]->admin_hierarchy_id ?? null;

                $staffPayrolls = DB::table('users')
                                ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                                ->join('advance_salary_requests', 'advance_salary_requests.user_hierarche_id', '=', 'user_hierarchies.user_hierarche_id')
                                ->join('staff_salary_scales', 'staff_salary_scales.staff_salary_scale_id', '=', 'advance_salary_requests.staff_salary_scale_id')
                                ->join('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                                ->leftJoin('staffs', 'staffs.staff_id', '=', 'staff_salary_scales.staff_id')
                                ->join('advance_salary_request_comments', 'advance_salary_request_comments.advance_salary_request_id', '=', 'advance_salary_requests.advance_salary_request_id')
                                ->select(
                                    'staffs.staff_id', 
                                    'staffs.payroll_no', 
                                    'users.first_name', 
                                    'users.middle_name', 
                                    'users.last_name',
                                    'advance_salary_requests.app_comment',
                                    'advance_salary_requests.created_at as requested_date',
                                    'advance_salary_requests.request_month',
                                    'advance_salary_requests.request_year',
                                    'salary_scales.salary_amount', 
                                    'salary_scales.unit',
                                    'salary_scales.stipend_percent',
                                    'salary_scales.tax_percent',
                                    'salary_scales.ssf_percent', 
                                    'salary_scales.hsf_percent',
                                    'advance_salary_requests.status',
                                    'advance_salary_requests.advance_salary_request_id',
                                    'salary_scales.salary_scale_id',
                                    'advance_salary_request_comments.created_at',
                                    'user_hierarchies.title',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'users.signature',
                                    
                                )
                                ->where('user_hierarchies.organization_id', $organization_id)
                                ->whereBetween('advance_salary_requests.created_at', [$startDate, $endDate])
                                ->where('admin_hierarchies.admin_hierarchy_id', $admin_hierarchy_id)
                                ->whereIn('advance_salary_requests.permision_name', ['Director', 'Chief Accountant'])
                                ->whereNull('advance_salary_requests.deleted_at')
                                ->whereNull('staff_salary_scales.deleted_at')
                                ->whereNull('advance_salary_request_comments.deleted_at')
                                ->get();
            }
        }
        catch (Exception $e){
            return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
        }

        if($staffPayrolls->isEmpty()) {
            return redirect()->back()->with('error', 'No staff records found.');
        }

        $min_salary = $staffPayrolls->min('salary_amount');
        $max_salary = $staffPayrolls->max('salary_amount');
        $unit = $staffPayrolls->first()->unit ?? 'TZS';

        $currentDateTime = Carbon::now()->format('d/m/Y H:i');

        $pdf = app('dompdf.wrapper');
        $pdf->getDomPDF()->set_option("enable_php", true);
        $pdf->loadView('management.pdfReport.allEmployeeAdvanceSalary', compact(
            'organization',
            'staffPayrolls',
            'accountant',
            'director',
            'startDate',
            'endDate',
            'min_salary',
            'max_salary',
            'unit',
            'currentDateTime'

        ));

        return $pdf->download('All_Employees_Advance_Salary_Report.pdf');
    }

    public function allLeaveReportPDF($startDate,$endDate,$admin_hierarchy_id)
    {
        try
        {    
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id; 

            $organization = DB::table('organizations')
                            ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'organizations.location_id')
                            ->select('organizations.*','geographical_locations.location_name')
                            ->whereNull('organizations.deleted_at')
                            ->where('organizations.organization_id', $organization_id)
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

            $accountant = DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('users.first_name', 'users.middle_name', 'users.last_name','users.signature','user_hierarchies.title')
                                ->where('user_hierarchies.organization_id', $organization_id)
                                ->whereIn('roles.id', [6,16,26,34,46,56,66,])
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();

            if($admin_hierarchy_id == null || $admin_hierarchy_id == 'null' || $admin_hierarchy_id == 'undefined' || $admin_hierarchy_id == 0)
            {
                $staffPayrolls =  DB::table('leave_requests')
                                    ->join('users', 'users.id', '=', 'leave_requests.created_by')
                                    ->join('staffs', 'staffs.user_id', '=', 'users.id')
                                    ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                                    ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                                    ->leftJoin('users as act', 'act.id', '=', 'leave_requests.acting_staff')
                                    ->join('leave_conditions', 'leave_conditions.leave_type_id', '=', 'leave_requests.leave_type_id')
                                    ->join('leave_types', 'leave_types.leave_type_id', '=', 'leave_requests.leave_type_id')
                                    ->join('organizations', 'organizations.organization_id', '=', 'leave_requests.organization_id')
                                    ->select(
                                        'staffs.payroll_no', 
                                        'leave_requests.*',
                                        'users.first_name',
                                        'users.middle_name',
                                        'users.last_name',
                                        'users.signature',
                                        'leave_conditions.leave_allowance',
                                        'leave_requests.proposal_start_date',
                                        'leave_requests.proposal_end_date',
                                        'leave_requests.duration_in_day',
                                        'leave_conditions.unit',
                                        'leave_conditions.number_of_day',
                                        'leave_types.leave_type_name',
                                        'act.first_name as acting_first',
                                        'act.middle_name as acting_middle',
                                        'act.last_name as acting_last',
                                        'user_hierarchies.title',
                                        'leave_requests.status',
                                        'admin_hierarchies.admin_hierarchy_name'
                                    )
                                    ->where('leave_requests.organization_id',$organization_id)
                                    ->whereBetween('leave_requests.created_at', [$startDate, $endDate])
                                    ->whereIn('leave_requests.permision_name', ['Director', 'HR Officer'])
                                    ->whereNull('leave_requests.deleted_at')
                                    ->distinct()
                                    ->get();
            }
            else
            {
                $adminHierarchy = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.admin_hierarchy_id",$admin_hierarchy_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 

                $admin_hierarchy_id = $adminHierarchy[0]->admin_hierarchy_id ?? null;

                $staffPayrolls =  DB::table('leave_requests')
                                    ->join('users', 'users.id', '=', 'leave_requests.created_by')
                                    ->join('staffs', 'staffs.user_id', '=', 'users.id')
                                    ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                                    ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                                    ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                                    ->leftJoin('users as act', 'act.id', '=', 'leave_requests.acting_staff')
                                    ->join('leave_conditions', 'leave_conditions.leave_type_id', '=', 'leave_requests.leave_type_id')
                                    ->join('leave_types', 'leave_types.leave_type_id', '=', 'leave_requests.leave_type_id')
                                    ->join('organizations', 'organizations.organization_id', '=', 'leave_requests.organization_id')
                                    ->select(
                                        'staffs.payroll_no', 
                                        'leave_requests.*',
                                        'users.first_name',
                                        'users.middle_name',
                                        'users.last_name',
                                        'users.signature',
                                        'leave_conditions.leave_allowance',
                                        'leave_requests.proposal_start_date',
                                        'leave_requests.proposal_end_date',
                                        'leave_requests.duration_in_day',
                                        'leave_conditions.unit',
                                        'leave_conditions.number_of_day',
                                        'leave_types.leave_type_name',
                                        'act.first_name as acting_first',
                                        'act.middle_name as acting_middle',
                                        'act.last_name as acting_last',
                                        'user_hierarchies.title',
                                        'leave_requests.status',
                                        'admin_hierarchies.admin_hierarchy_name'
                                    )
                                    ->where('leave_requests.organization_id',$organization_id)
                                    ->whereBetween('leave_requests.created_at', [$startDate, $endDate])
                                    ->where('user_hierarchies.admin_hierarchy_id', $admin_hierarchy_id)
                                    ->whereIn('leave_requests.permision_name', ['Director', 'HR Officer'])
                                    ->whereNull('leave_requests.deleted_at')
                                    ->distinct()
                                    ->get();

            }
        }
        catch (Exception $e){
            return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
        }

        if($staffPayrolls->isEmpty()) {
            return redirect()->back()->with('error', 'No staff records found.');
        }

        $min_salary = $staffPayrolls->min('salary_amount');
        $max_salary = $staffPayrolls->max('salary_amount');
        $unit = $staffPayrolls->first()->unit ?? 'TZS';

        $currentDateTime = Carbon::now()->format('d/m/Y H:i');

        $pdf = app('dompdf.wrapper');
        $pdf->getDomPDF()->set_option("enable_php", true);
        $pdf->loadView('management.pdfReport.allEmployeeLeave', compact(
            'organization',
            'staffPayrolls',
            'accountant',
            'director',
            'startDate',
            'endDate',
            'min_salary',
            'max_salary',
            'unit',
            'currentDateTime'

        ));

        return $pdf->download('All_Employees_Leave_Report.pdf');
    }

    public function allOverheadReportPDF($startDate,$endDate,$admin_hierarchy_id)
    {
        try
        {    
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id; 

            $organization = DB::table('organizations')
                            ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'organizations.location_id')
                            ->select('organizations.*','geographical_locations.location_name')
                            ->whereNull('organizations.deleted_at')
                            ->where('organizations.organization_id', $organization_id)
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

            $accountant = DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('users.first_name', 'users.middle_name', 'users.last_name','users.signature','user_hierarchies.title')
                                ->where('user_hierarchies.organization_id', $organization_id)
                                ->whereIn('roles.id', [6,16,26,34,46,56,66,])
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();

            if($admin_hierarchy_id == null || $admin_hierarchy_id == 'null' || $admin_hierarchy_id == 'undefined' || $admin_hierarchy_id == 0)
            {
                $staffPayrolls = DB::table('users')
                                ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                                ->join('organizations', 'organizations.organization_id', '=', 'user_hierarchies.organization_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                                ->join('staffs', 'staffs.user_id', '=', 'users.id')
                                ->leftJoin('staff_salary_scales', 'staff_salary_scales.staff_id', '=', 'staffs.staff_id')
                                ->leftJoin('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                                ->leftJoin('staff_deductions', 'staff_deductions.staff_id', '=', 'staffs.staff_id')
                                ->leftJoin('tax_deductions', 'tax_deductions.tax_deduction_id', '=', 'staff_deductions.tax_deduction_id')
                                ->leftJoin('staff_stipends', 'staff_stipends.staff_id', '=', 'staffs.staff_id')
                                ->select(
                                    'users.id',
                                    'staffs.payroll_no',
                                    'staffs.staff_id',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'users.deleted_at',
                                    'organizations.organization_name',
                                    'user_hierarchies.title',
                                    'user_hierarchies.employment_date',
                                    'user_hierarchies.contract_end_date',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'salary_scales.salary_amount',
                                    'salary_scales.stipend_percent',
                                    'salary_scales.hsf_percent',
                                    'salary_scales.ssf_percent',
                                    'salary_scales.tax_percent',
                                    'salary_scales.unit',
                                    'staff_stipends.allowance_percent',
                                    'tax_deductions.deduction_percent',
                                )
                                ->where('organizations.organization_id', $organization_id)
                                ->whereBetween('salary_scales.created_at', [$startDate, $endDate])
                                ->groupBy(
                                    'staffs.payroll_no',
                                    'users.id',
                                    'staffs.staff_id',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'users.deleted_at',
                                    'organizations.organization_name',
                                    'user_hierarchies.title',
                                    'user_hierarchies.employment_date',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'salary_scales.salary_amount',
                                    'salary_scales.stipend_percent',
                                    'salary_scales.hsf_percent',
                                    'salary_scales.ssf_percent',
                                    'salary_scales.tax_percent',
                                    'salary_scales.unit',
                                    'staff_stipends.allowance_percent',
                                    'tax_deductions.deduction_percent',
                                    'user_hierarchies.contract_end_date',
                                )
                                ->get();
            }
            else
            {
                $adminHierarchy = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.uuid','admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.admin_hierarchy_id",$admin_hierarchy_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get(); 
                

                $admin_hierarchy_id = $adminHierarchy[0]->admin_hierarchy_id ?? null;

                $staffPayrolls = DB::table('users')
                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                        ->join('organizations', 'organizations.organization_id', '=', 'user_hierarchies.organization_id')
                        ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                        ->join('staffs', 'staffs.user_id', '=', 'users.id')
                        ->leftJoin('staff_salary_scales', 'staff_salary_scales.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                        ->leftJoin('staff_deductions', 'staff_deductions.staff_id', '=', 'staffs.staff_id')
                        ->leftJoin('tax_deductions', 'tax_deductions.tax_deduction_id', '=', 'staff_deductions.tax_deduction_id')
                        ->leftJoin('staff_stipends', 'staff_stipends.staff_id', '=', 'staffs.staff_id')
                        ->select(
                            'users.id',
                            'staffs.payroll_no',
                            'staffs.staff_id',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                            'users.deleted_at',
                            'organizations.organization_name',
                            'user_hierarchies.title',
                            'user_hierarchies.employment_date',
                            'user_hierarchies.contract_end_date',
                            'admin_hierarchies.admin_hierarchy_name',
                            'salary_scales.salary_amount',
                            'salary_scales.stipend_percent',
                            'salary_scales.hsf_percent',
                            'salary_scales.ssf_percent',
                            'salary_scales.tax_percent',
                            'salary_scales.unit',
                            'staff_stipends.allowance_percent',
                            'tax_deductions.deduction_percent',
                        )
                        ->where('organizations.organization_id', $organization_id)
                        ->whereBetween('salary_scales.created_at', [$startDate, $endDate])
                        ->where('admin_hierarchies.admin_hierarchy_id', $admin_hierarchy_id)
                        ->groupBy(
                            'staffs.payroll_no',
                            'users.id',
                            'staffs.staff_id',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                            'users.deleted_at',
                            'organizations.organization_name',
                            'user_hierarchies.title',
                            'user_hierarchies.employment_date',
                            'user_hierarchies.contract_end_date',
                            'admin_hierarchies.admin_hierarchy_name',
                            'salary_scales.salary_amount',
                            'salary_scales.stipend_percent',
                            'salary_scales.hsf_percent',
                            'salary_scales.ssf_percent',
                            'salary_scales.tax_percent',
                            'salary_scales.unit',
                            'staff_stipends.allowance_percent',
                            'tax_deductions.deduction_percent',
                            
                        )
                        ->get();
            }
        }
        catch (Exception $e){
            return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
        }

        if($staffPayrolls->isEmpty()) {
            return redirect()->back()->with('error', 'No staff records found.');
        }

        $min_salary = $staffPayrolls->min('salary_amount');
        $max_salary = $staffPayrolls->max('salary_amount');
        $unit = $staffPayrolls->first()->unit ?? 'TZS';

        $currentDateTime = Carbon::now()->format('d/m/Y H:i');

        $pdf = app('dompdf.wrapper');
        $pdf->getDomPDF()->set_option("enable_php", true);
        $pdf->loadView('management.pdfReport.allEmployeeOverhead', compact(
            'organization',
            'staffPayrolls',
            'accountant',
            'director',
            'startDate',
            'endDate',
            'min_salary',
            'max_salary',
            'unit',
            'currentDateTime'

        ));

        return $pdf->download('All_Employees_Overhead_Report.pdf');
    }

    public function downloadIndividualReportPDF(Request $request)
    {
        try
        {    
            $startDate =  $request->individualStartDate;
            $endDate = $request->individualEndDate;
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id; 

            $organization = DB::table('organizations')
                            ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'organizations.location_id')
                            ->select('organizations.*','geographical_locations.location_name')
                            ->whereNull('organizations.deleted_at')
                            ->where('organizations.organization_id', $organization_id)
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

            $accountant = DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('users.first_name', 'users.middle_name', 'users.last_name','users.signature','user_hierarchies.title')
                                ->where('user_hierarchies.organization_id', $organization_id)
                                ->whereIn('roles.id', [6,16,26,34,46,56,66,])
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();

            $staff = DB::table('users')
                    ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                    ->join('organizations', 'organizations.organization_id', '=', 'user_hierarchies.organization_id')
                    ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                    ->leftJoin('staffs', 'staffs.user_id', '=', 'user_hierarchies.user_id')
                    ->leftJoin('banks', 'banks.bank_id', '=', 'staffs.bank_id')
                    ->leftJoin('staff_salary_scales', 'staff_salary_scales.staff_id', '=', 'staffs.staff_id')
                    ->leftJoin('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                    ->leftJoin('staff_salary_slips', 'staff_salary_slips.staff_id', '=', 'staffs.staff_id')
                    ->leftJoin('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                    ->leftJoin('staff_deductions', 'staff_deductions.staff_id', '=', 'staffs.staff_id')
                    ->leftJoin('tax_deductions', 'tax_deductions.tax_deduction_id', '=', 'staff_deductions.tax_deduction_id')
                    ->leftJoin('staff_stipends', 'staff_stipends.staff_id', '=', 'staffs.staff_id')
                    ->select(
                        'users.id',
                        'staffs.payroll_no',
                        'staffs.staff_id',
                        'users.first_name',
                        'users.middle_name',
                        'users.last_name',
                        'organizations.organization_name',
                        'user_hierarchies.title',
                        'admin_hierarchies.admin_hierarchy_name',
                        'salary_scales.salary_amount',
                        'salary_scales.stipend_percent',
                        'salary_scales.hsf_percent',
                        'salary_scales.ssf_percent',
                        'salary_scales.tax_percent',
                        'salary_scales.unit',
                        'staff_stipends.allowance_percent',
                        'tax_deductions.deduction_percent',
                        'banks.bank_name',
                        'staffs.bank_account_no',
                    )
                    ->where('staffs.staff_id', $request->staff_id)
                    ->whereNull('user_hierarchies.deleted_at')
                    ->groupBy(
                        'users.id', 'staffs.payroll_no', 'staffs.staff_id',
                        'users.first_name', 'users.middle_name', 'users.last_name',
                        'organizations.organization_name', 'user_hierarchies.title',
                        'admin_hierarchies.admin_hierarchy_name', 'salary_scales.salary_amount',
                        'salary_scales.stipend_percent', 'salary_scales.hsf_percent', 'salary_scales.ssf_percent',
                        'salary_scales.tax_percent', 'salary_scales.unit', 'staff_stipends.allowance_percent',
                        'tax_deductions.deduction_percent', 'banks.bank_name',
                        'staffs.bank_account_no'
                    )
                    ->first();

            if($request->reportType == 'Payroll Report')
            {
                $staffPayrolls = DB::table('users')
                                ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                                ->join('organizations', 'organizations.organization_id', '=', 'user_hierarchies.organization_id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                                ->join('staffs', 'staffs.user_id', '=', 'users.id')
                                ->leftJoin('staff_salary_scales', 'staff_salary_scales.staff_id', '=', 'staffs.staff_id')
                                ->leftJoin('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                                ->leftJoin('staff_salary_slips', 'staff_salary_slips.staff_id', '=', 'staffs.staff_id')
                                ->leftJoin('salary_slips', 'salary_slips.salary_slip_id', '=', 'staff_salary_slips.salary_slip_id')
                                ->leftJoin('staff_deductions', 'staff_deductions.staff_id', '=', 'staffs.staff_id')
                                ->leftJoin('tax_deductions', 'tax_deductions.tax_deduction_id', '=', 'staff_deductions.tax_deduction_id')
                                ->leftJoin('staff_stipends', 'staff_stipends.staff_id', '=', 'staffs.staff_id')
                                ->select(
                                    'users.id',
                                    'staffs.payroll_no',
                                    'staffs.staff_id',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'organizations.organization_name',
                                    'user_hierarchies.title',
                                    'user_hierarchies.employment_date',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'salary_scales.salary_amount',
                                    'salary_scales.stipend_percent',
                                    'salary_scales.hsf_percent',
                                    'salary_scales.ssf_percent',
                                    'salary_scales.tax_percent',
                                    'salary_scales.unit',
                                    'staff_stipends.allowance_percent',
                                    'tax_deductions.deduction_percent',
                                    'staff_salary_slips.salary_slip_id',
                                    'salary_slips.month',
                                    'salary_slips.year',
                                    'salary_slips.created_at',
                                    'salary_slips.deleted_at'
                                )
                                ->where('organizations.organization_id', $organization_id)
                                ->whereBetween('salary_slips.created_at', [$startDate, $endDate])
                                ->where('staffs.staff_id',$request->staff_id)
                                ->groupBy(
                                    'staffs.payroll_no',
                                    'users.id',
                                    'staffs.staff_id',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'organizations.organization_name',
                                    'user_hierarchies.title',
                                    'user_hierarchies.employment_date',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'salary_scales.salary_amount',
                                    'salary_scales.stipend_percent',
                                    'salary_scales.hsf_percent',
                                    'salary_scales.ssf_percent',
                                    'salary_scales.tax_percent',
                                    'salary_scales.unit',
                                    'staff_stipends.allowance_percent',
                                    'tax_deductions.deduction_percent',
                                    'staff_salary_slips.salary_slip_id',
                                    'salary_slips.month',
                                    'salary_slips.year',
                                    'salary_slips.created_at',
                                    'salary_slips.deleted_at'
                                )
                                ->get();
                                
            }
            else if($request->reportType == 'Advance Salary Report')
            {
                $staffPayrolls = DB::table('users')
                                ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                                ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                                ->join('advance_salary_requests', 'advance_salary_requests.user_hierarche_id', '=', 'user_hierarchies.user_hierarche_id')
                                ->join('staff_salary_scales', 'staff_salary_scales.staff_salary_scale_id', '=', 'advance_salary_requests.staff_salary_scale_id')
                                ->join('salary_scales', 'salary_scales.salary_scale_id', '=', 'staff_salary_scales.salary_scale_id')
                                ->leftJoin('staffs', 'staffs.staff_id', '=', 'staff_salary_scales.staff_id')
                                ->join('advance_salary_request_comments', 'advance_salary_request_comments.advance_salary_request_id', '=', 'advance_salary_requests.advance_salary_request_id')
                                ->select(
                                    'staffs.staff_id', 
                                    'staffs.payroll_no', 
                                    'users.first_name', 
                                    'users.middle_name', 
                                    'users.last_name',
                                    'advance_salary_requests.app_comment',
                                    'advance_salary_requests.created_at as requested_date',
                                    'advance_salary_requests.request_month',
                                    'advance_salary_requests.request_year',
                                    'salary_scales.salary_amount', 
                                    'salary_scales.unit',
                                    'salary_scales.stipend_percent',
                                    'salary_scales.tax_percent',
                                    'salary_scales.ssf_percent', 
                                    'salary_scales.hsf_percent',
                                    'advance_salary_requests.status',
                                    'advance_salary_requests.advance_salary_request_id',
                                    'salary_scales.salary_scale_id',
                                    'advance_salary_request_comments.created_at',
                                    'user_hierarchies.title',
                                    'admin_hierarchies.admin_hierarchy_name',
                                    'users.signature',
                                )
                                ->where('user_hierarchies.organization_id', $organization_id)
                                ->whereBetween('advance_salary_requests.created_at', [$startDate, $endDate])
                                ->where('advance_salary_requests.staff_id', $request->staff_id)
                                ->whereIn('advance_salary_requests.permision_name', ['Director', 'Chief Accountant'])
                                ->whereNull('advance_salary_requests.deleted_at')
                                ->whereNull('staff_salary_scales.deleted_at')
                                ->whereNull('advance_salary_request_comments.deleted_at')
                                ->orderBy('advance_salary_requests.created_at', 'desc')
                                ->get();

            }
            else if($request->reportType == 'Attendance Repor'){
                
            }
            else if($request->reportType == 'Leave Report')
            {
                $staffPayrolls =  DB::table('leave_requests')
                                    ->join('users', 'users.id', '=', 'leave_requests.created_by')
                                    ->join('staffs', 'staffs.user_id', '=', 'users.id')
                                    ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                                    ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'user_hierarchies.admin_hierarchy_id')
                                    ->leftJoin('users as act', 'act.id', '=', 'leave_requests.acting_staff')
                                    ->join('leave_conditions', 'leave_conditions.leave_type_id', '=', 'leave_requests.leave_type_id')
                                    ->join('leave_types', 'leave_types.leave_type_id', '=', 'leave_requests.leave_type_id')
                                    ->join('leave_comments', 'leave_comments.leave_request_id', '=', 'leave_requests.leave_request_id')
                                    ->join('organizations', 'organizations.organization_id', '=', 'leave_requests.organization_id')
                                    ->select(
                                        'staffs.payroll_no', 
                                        'staffs.staff_id', 
                                        'leave_requests.*',
                                        'users.first_name',
                                        'users.middle_name',
                                        'users.last_name',
                                        'users.signature',
                                        'leave_conditions.leave_allowance',
                                        'leave_requests.proposal_start_date',
                                        'leave_requests.proposal_end_date',
                                        'leave_requests.duration_in_day',
                                        'leave_conditions.unit',
                                        'leave_conditions.number_of_day',
                                        'leave_types.leave_type_name',
                                        'act.first_name as acting_first',
                                        'act.middle_name as acting_middle',
                                        'act.last_name as acting_last',
                                        'user_hierarchies.title',
                                        'leave_requests.status',
                                        'admin_hierarchies.admin_hierarchy_name',
                                        'leave_comments.app_comment'
                                    )
                                    ->where('leave_requests.organization_id',$organization_id)
                                    ->whereBetween('leave_requests.created_at', [$startDate, $endDate])
                                    ->where('staffs.staff_id', $request->staff_id)
                                    ->whereIn('leave_requests.permision_name', ['Director', 'HR Officer'])
                                    ->whereNull('leave_requests.deleted_at')
                                    ->whereNull('leave_comments.deleted_at')
                                    ->distinct()
                                    ->get();
            }
            else{

            }
        }
        catch (Exception $e){
            
            return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
        }

        if($staffPayrolls->isEmpty()) {
            return redirect()->back()->with('error', 'No staff records found.');
        }

        $min_salary = $staffPayrolls->min('salary_amount');
        $max_salary = $staffPayrolls->max('salary_amount');
        $unit = $staffPayrolls->first()->unit ?? 'TZS';

        $currentDateTime = Carbon::now()->format('d/m/Y H:i');
        
        $pdf = app('dompdf.wrapper');
        $pdf->getDomPDF()->set_option("enable_php", true);

        if($request->reportType == 'Payroll Report'){
            $pdf->loadView('management.pdfReport.individualEmployeePayroll', compact(
                'organization',
                'staffPayrolls',
                'accountant',
                'director',
                'startDate',
                'endDate',
                'min_salary',
                'max_salary',
                'unit',
                'currentDateTime',
                'staff'

            ));

        }
        else if($request->reportType == 'Advance Salary Report')
        {
            $pdf->loadView('management.pdfReport.individualEmployeeAdvance', compact(
                'organization',
                'staffPayrolls',
                'accountant',
                'director',
                'startDate',
                'endDate',
                'min_salary',
                'max_salary',
                'unit',
                'currentDateTime',
                'staff'

            ));

        }
        else if($request->reportType == 'Attendance Repor'){

        }
        else if($request->reportType == 'Leave Report')
        {
                $pdf->loadView('management.pdfReport.individualEmployeeLeave', compact(
                'organization',
                'staffPayrolls',
                'accountant',
                'director',
                'startDate',
                'endDate',
                'min_salary',
                'max_salary',
                'unit',
                'currentDateTime',
                'staff'

            ));
        }
        

        return $pdf->download('Individual_Employees_Report.pdf');
    }

}
