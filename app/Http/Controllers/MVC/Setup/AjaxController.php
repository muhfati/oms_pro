<?php

namespace App\Http\Controllers\MVC\Setup;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\MVC\Setup\AjaxController;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use App\Models\AdminHierarchy;
use App\Models\StaffEducations;
use App\Models\StaffDeduction;
use App\Models\StaffAttachments;
use App\Models\StaffSalaryScale;
use App\Models\OrganizationDocument;
use Illuminate\Support\Str;
use App\Models\User;
use Exception;
use DB;
use Session;
use Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductStore;
use App\Exports\RequisitionsExportTepmlate;

class AjaxController extends Controller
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

    public function logsDetails(Request $request)
    {
        if(auth()->user()->can('View Logs'))
        {
            $logs = DB::select("SELECT users.gender,users.phone,users.email,users.first_name,users.middle_name,users.last_name,properties, activity_log.created_at, description,activity_log.subject_type as subject,activity_log.id FROM activity_log INNER JOIN users ON users.id=activity_log.causer_id WHERE activity_log.id = '$request->log_id'");
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];
            return response()->json($errorResponse);
        }
        return response()->json($logs);
    }

    public function getShehias($location_id)
    {
        try
        {
            $geographicalLocations = DB::select("
                                    SELECT s.location_id, s.lable FROM geographical_locations z
                                    JOIN geographical_locations r ON r.parent_id = z.location_id
                                    JOIN geographical_locations d ON d.parent_id = r.location_id
                                    JOIN geographical_locations s ON s.parent_id = d.location_id
                                    WHERE s.parent_id = ?", [$location_id]);

                                   
            return response()->json($geographicalLocations);
            
        }
        catch (Exception $e)
        {
            return response()
                ->json(['message' => $e->getMessage(),'statusCode'=> 401]);
        }
    }

    public function getDistrict()
    {
        try
        {
            $geographicalLocations = DB::select("SELECT d.location_id as district_id, d.lable 
                                        FROM geographical_locations z
                                        JOIN geographical_locations r ON r.parent_id = z.location_id
                                        JOIN geographical_locations d ON d.parent_id = r.location_id
                                        WHERE d.parent_id BETWEEN '100003' AND '100007'");

            return response()->json($geographicalLocations);
        }
        catch (Exception $e)
        {
            return response()
                ->json(['message' => 'Internal Server Error','statusCode'=> 401,'error'=>$e->getMessage()]);
        }
    }

    public function getStaffDetails($user_id)
    {
        if(auth()->user()->can('User Profile'))
        {
            $staff = DB::table('users')
                        ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                        ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                        ->join('user_hierarchies','user_hierarchies.user_id','=','users.id')
                        ->leftJoin('staff_attachments', 'staff_attachments.user_id', '=', 'users.id')
                        ->join('organizations','organizations.organization_id','=','user_hierarchies.organization_id')
                        ->join('admin_hierarchies','admin_hierarchies.admin_hierarchy_id','=','user_hierarchies.admin_hierarchy_id')
                        ->leftJoin('employment_types','employment_types.employment_type_id','=','user_hierarchies.employment_type_id')
                        ->leftJoin('staffs','staffs.user_id','=','user_hierarchies.user_id')
                        ->leftJoin('banks','banks.bank_id','=','staffs.bank_id')
                        ->leftJoin('staff_salary_scales','staff_salary_scales.staff_id','=','staffs.staff_id')
                        ->leftJoin('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                        ->leftJoin('fund_sources','fund_sources.fund_source_id','=','salary_scales.fund_source_id')
                        ->leftJoin('staff_educations','staff_educations.staff_id','=','staffs.staff_id')
                        ->leftJoin('education_levels','education_levels.education_level_id','=','staff_educations.education_level_id')
                        ->select('users.*','roles.name','organizations.organization_name','user_hierarchies.title','user_hierarchies.employment_date','admin_hierarchies.admin_hierarchy_name','employment_types.employment_type_name','education_levels.education_level_name','salary_scales.scale_code','salary_scales.salary_amount','salary_scales.stipend_percent','salary_scales.hsf_percent','salary_scales.ssf_percent','salary_scales.tax_percent','salary_scales.unit','fund_sources.source_name','staff_attachments.upload_file','banks.abraviation','staffs.payroll_no','staffs.bank_account_no','banks.bank_name','staffs.staff_id','user_hierarchies.contract_end_date','staffs.tin_number','staffs.ssf_number','staffs.hsf_number')   
                        ->distinct()
                        ->where('roles.id','!=',1)
                        ->where('users.id', '=',$user_id)
                        ->where('staff_attachments.upload_type_id','=',2)
                        ->get();

            $staffAttachments = DB::table('staff_attachments')
                                ->join('upload_types', 'upload_types.upload_type_id', '=', 'staff_attachments.upload_type_id')
                                ->select('staff_attachments.*','upload_types.upload_name')
                                ->where('staff_attachments.user_id', '=',$user_id)
                                ->whereNull('staff_attachments.deleted_at')
                                ->get();

            $staffDeductions = DB::table('staff_deductions')
                                ->join('tax_deductions', 'tax_deductions.tax_deduction_id', '=', 'staff_deductions.tax_deduction_id')
                                ->select('tax_deductions.tax_deduction_name','tax_deductions.deduction_percent','staff_deductions.staff_deduction_id')
                                ->where('staff_deductions.staff_id', '=',$staff[0]->staff_id)
                                ->whereNull('staff_deductions.deleted_at')
                                ->get();

            $staffStipends = DB::table('staff_stipends')
                                ->join('projects', 'projects.project_id', '=', 'staff_stipends.project_id')
                                ->select('staff_stipends.allowance_percent','projects.project_name','staff_stipends.staff_stipend_id')
                                ->where('staff_stipends.staff_id', '=',$staff[0]->staff_id)
                                ->whereNull('staff_stipends.deleted_at')
                                ->get();
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];
            return response()->json($errorResponse);
        }

        $response = [
            'staff'=> $staff,
            'staffAttachments'=> $staffAttachments,
            'staffDeductions'=> $staffDeductions,
            'staffStipends'=> $staffStipends,
            'statusCode'=> 200
        ];

        return response()->json($response);
    }

    public function getLeaveTypeDetails($leave_condition_id)
    {
        if(auth()->user()->can('User Profile'))
        {
            $leaveTypes =  DB::table('leave_types')
                            ->join('leave_conditions', 'leave_conditions.leave_type_id', '=', 'leave_types.leave_type_id')
                            ->join('users', 'users.id', '=', 'leave_conditions.created_by')
                            ->select('leave_types.*','users.first_name','users.last_name','leave_conditions.leave_allowance','leave_conditions.number_of_day','leave_conditions.unit')
                            ->where('leave_conditions.leave_condition_id', '=',$leave_condition_id)
                            ->get();

            $leaveRequestPaths = DB::table('leave_request_paths')
                                ->select('leave_request_paths.permision_name','leave_request_paths.sequence')
                                ->where('leave_request_paths.leave_type_id', '=',$leaveTypes[0]->leave_type_id)
                                ->get();
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];
            return response()->json($errorResponse);
        }

        $response = [
            'leaveTypes'=> $leaveTypes,
            'leaveRequestPaths'=> $leaveRequestPaths,
            'statusCode'=> 200
        ];

        return response()->json($response);
    }

    public function permission()
    {
        if(auth()->user()->can('View Permission') && auth()->user()->can('Project Module') && auth()->user()->can('HR Module') && auth()->user()->can('Asset Module') )
        {
            try
            {
                $permission = DB::table('permissions')
                                ->orderBy('id','asc')->get();
            }
            catch (Exception $e){
        
                $errorResponse = [
                    'statusCode'=> 500
                ];
                return response()->json($errorResponse);
            }
        }
        else if(auth()->user()->can('View Permission') && auth()->user()->can('Project Module') && auth()->user()->can('HR Module'))
        {
            try
            {
                $permission = DB::table('permissions')
                                ->whereIn('permissions.id',['1', '2', '3', '4', '5', '6', '7', '8', '9', '10',
                                    '11', '12', '13', '14', '15', '16', '17', '18', '19', '20',
                                    '21', '22', '23', '24', '25', '26', '27', '28', '29', '30',
                                    '31', '32', '33', '34', '35', '36', '37', '38', '39', '40',
                                    '41', '42', '43', '44', '45', '46', '47', '48', '49', '50',
                                    '51', '52', '53', '54', '55', '56', '57', '58', '59', '60',
                                    '61', '62', '63', '64', '65', '66', '67', '68', '69', '70',
                                    '71', '72', '73', '74', '75', '76', '77', '78', '79', '80',
                                    '81', '82', '83', '84', '85', '86', '87', '88', '89', '90',
                                    '91', '92', '93', '94', '95', '96', '97', '98', '99', '100',
                                    '101', '102', '103', '104', '105', '106', '107', '108', '109', '110',
                                    '111', '112', '113', '114', '115', '116', '117', '118', '119', '120',
                                    '121', '122', '123', '124', '125', '126', '127', '128', '129', '130',
                                    '131', '132', '133', '134', '135', '136', '137', '138', '139', '140',
                                    '141', '142', '143', '144', '145', '146', '147', '148', '149', '150',
                                    '151', '152', '153', '154', '155', '156', '157', '158', '159', '160',
                                    '161', '162', '163', '164', '165', '166', '167', '168', '169', '170',
                                    '171', '172', '173', '174', '175', '176', '177', '178', '179', '180'])
                                ->orderBy('id','asc')->get();
            }
            catch (Exception $e){
        
                $errorResponse = [
                    'statusCode'=> 500
                ];
                return response()->json($errorResponse);
            }
        }
        else if(auth()->user()->can('View Permission') && auth()->user()->can('Project Module') && auth()->user()->can('Asset Module'))
        {
            try
            {
                $permission = DB::table('permissions')
                                ->whereIn('permissions.id',['1', '2', '3', '4', '5', '6', '7', '8', '9', '10',
                                    '11', '12', '13', '14', '15', '16', '17', '18', '19', '20',
                                    '21', '22', '23', '24', '25', '26', '27', '28', '29', '30',
                                    '31', '32', '33', '34', '35', '36', '37', '38', '39', '40',
                                    '41', '42', '43', '44', '45', '46', '47', '48', '49', '50',
                                    '51', '52', '53', '54', '55', '56', '57', '58', '59', '60',
                                    '61', '62', '63', '64', '65', '66', '67', '68', '69', '70',
                                    '71', '72', '73', '74', '75', '76', '77', '78', '79', '140', 
                                    '141', '142', '143', '144', '145', '146', '147', '148', '149', '150',
                                    '151', '152', '153', '154', '155', '156', '157', '158', '159', '160',
                                    '161', '162', '163', '164', '165', '166', '167', '168', '169', '170',
                                    '171', '172', '173', '174', '175', '176', '177', '178', '179', '180',
                                    '181', '182', '183', '184', '185', '186', '187', '188', '189', '190',
                                    '191', '192', '193', '194', '195', '196', '197', '198', '199', '200',
                                    '201', '202', '203', '204', '205'])
                                ->orderBy('id','asc')->get();
            }
            catch (Exception $e){
        
                $errorResponse = [
                    'statusCode'=> 500
                ];
                return response()->json($errorResponse);
            }
        }
        else if(auth()->user()->can('View Permission') && auth()->user()->can('HR Module') && auth()->user()->can('Asset Module'))
        {
            try
            {
                $permission = DB::table('permissions')
                                ->whereIn('permissions.id',['1', '2', '3', '4', '5', '6', '7', '8', '9', '10',
                                    '11', '12', '13', '14', '15', '16', '17', '18', '19', '20',
                                    '21', '22', '23', '24', '25', '26', '27', '28', '29', '30',
                                    '31', '32', '33', '34', '35', '36', '37', '38', '39', '40',
                                    '41', '42', '43', '44', '45', '46', '47', '48', '49', '50',
                                    '51', '52', '53', '54', '55', '56', '57', '58', '59', '60',
                                    '61', '62', '63', '64', '65', '66', '67', '68', '69', '70',
                                    '71', '72', '73', '74', '75', '76', '77', '78', '79', '80',
                                    '81', '82', '83', '84', '85', '86', '87', '88', '89', '90',
                                    '91', '92', '93', '94', '95', '96', '97', '98', '99', '100',
                                    '101', '102', '103', '104', '105', '106', '107', '108', '109', 
                                    '110', '111', '112', '113', '114', '115', '116', '117', '118',
                                    '119', '120','121', '122', '123', '124', '125', '126', '127', 
                                    '128', '129', '130', '131', '132', '133', '134', '135', '136', 
                                    '137', '138', '139','181', '182', '183', '184', '185', '186', 
                                    '187', '188', '189', '190','191', '192', '193', '194', '195',
                                    '196', '197', '198', '199', '200',
                                    '201', '202', '203', '204', '205'])
                                ->orderBy('id','asc')->get();
                
            }
            catch (Exception $e){
        
                $errorResponse = [
                    'statusCode'=> 500
                ];
                return response()->json($errorResponse);
            }
        }
        else if(auth()->user()->can('View Permission') && auth()->user()->can('HR Module'))
        {
            try
            {
                $permission = DB::table('permissions')
                                ->whereIn('permissions.id',['1', '2', '3', '4', '5', '6', '7', '8', '9', '10',
                                    '11', '12', '13', '14', '15', '16', '17', '18', '19', '20',
                                    '21', '22', '23', '24', '25', '26', '27', '28', '29', '30',
                                    '31', '32', '33', '34', '35', '36', '37', '38', '39', '40',
                                    '41', '42', '43', '44', '45', '46', '47', '48', '49', '50',
                                    '51', '52', '53', '54', '55', '56', '57', '58', '59', '60',
                                    '61', '62', '63', '64', '65', '66', '67', '68', '69', '70',
                                    '71', '72', '73', '74', '75', '76', '77', '78', '79', '80',
                                    '81', '82', '83', '84', '85', '86', '87', '88', '89', '90',
                                    '91', '92', '93', '94', '95', '96', '97', '98', '99', '100',
                                    '101', '102', '103', '104', '105', '106', '107', '108', '109', 
                                    '110', '111', '112', '113', '114', '115', '116', '117', '118',
                                    '119', '120','121', '122', '123', '124', '125', '126', '127', 
                                    '128', '129', '130', '131', '132', '133', '134', '135', '136', 
                                    '137', '138', '139'])
                                ->orderBy('id','asc')->get();
                
            }
            catch (Exception $e){
        
                $errorResponse = [
                    'statusCode'=> 500
                ];
                return response()->json($errorResponse);
            }
        }
        else if(auth()->user()->can('View Permission') && auth()->user()->can('Asset Module'))
        {
            try
            {
                $permission = DB::table('permissions')
                                ->whereIn('permissions.id',['1', '2', '3', '4', '5', '6', '7', '8', '9', '10',
                                    '11', '12', '13', '14', '15', '16', '17', '18', '19', '20',
                                    '21', '22', '23', '24', '25', '26', '27', '28', '29', '30',
                                    '31', '32', '33', '34', '35', '36', '37', '38', '39', '40',
                                    '41', '42', '43', '44', '45', '46', '47', '48', '49', '50',
                                    '51', '52', '53', '54', '55', '56', '57', '58', '59', '60',
                                    '61', '62', '63', '64', '65', '66', '67', '68', '69', '70',
                                    '71', '72', '73', '74', '75', '76', '77', '78', '79', '80',
                                    '81', '82', '83', '84', '85', '86', '87', '88', '89','181', '182', '183', '184', '185', '186', 
                                    '187', '188', '189', '190','191', '192', '193', '194', '195',
                                    '196', '197', '198', '199', '200',
                                    '201', '202', '203', '204', '205'])
                                ->orderBy('id','asc')->get();
            }
            catch (Exception $e){
        
                $errorResponse = [
                    'statusCode'=> 500
                ];
                return response()->json($errorResponse);
            }
            
        }
        else if(auth()->user()->can('View Permission') && auth()->user()->can('Project Module'))
        {
            try
            {
                $permission = DB::table('permissions')
                                ->whereIn('permissions.id',['1', '2', '3', '4', '5', '6', '7', '9', '10',
                                    '11', '12', '13', '14', '15', '16', '17', '18', '19', '20',
                                    '21', '22', '23', '24', '25', '26', '27', '28', '29', '30',
                                    '31', '32', '33', '34', '35', '36', '37', '38', '39', '40',
                                    '41', '42', '43', '44', '45', '46', '47', '48', '49', '50',
                                    '51', '52', '53', '54', '55', '56', '57', '58', '59', '60',
                                    '61', '62', '63', '64', '65', '66', '67', '68', '69', '70',
                                    '71', '72', '73', '74', '75', '76', '77', '78', '79', '80',
                                    '81', '82', '83', '84', '85', '86', '87', '88', '89','140', 
                                    '141', '142', '143', '144', '145', '146', '147', '148', '149', '150',
                                    '151', '152', '153', '154', '155', '156', '157', '158', '159', '160',
                                    '161', '162', '163', '164', '165', '166', '167', '168', '169', '170',
                                    '171', '172', '173', '174', '175', '176', '177', '178', '179'])
                                ->orderBy('id','asc')->get();

                                
            }
            catch (Exception $e){
        
                $errorResponse = [
                    'statusCode'=> 500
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

        return response()->json($permission);
    } 

    public function roles()
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $roles =  DB::table('roles')
                        ->select('id','name')
                        ->whereNotIn('roles.id',[1])
                        ->get();

                        
        }
        else if(auth()->user()->can('HR Module') && auth()->user()->can('Project Module') && auth()->user()->can('Asset Module'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $roles = DB::table('roles')
                    ->select('id', 'name')
                    ->where(function ($query) use ($organization_id) {
                        $query->where('roles.organization_id', $organization_id)
                            ->orWhereIn('roles.id', [31,32,33,34,35,36,37,38,39,40,41]);
                    })
                    ->get();
        }
        else if(auth()->user()->can('HR Module') && auth()->user()->can('Project Module'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $roles = DB::table('roles')
                    ->select('id', 'name')
                    ->where(function ($query) use ($organization_id) {
                        $query->where('roles.organization_id', $organization_id)
                        ->orWhereIn('roles.id', [61,62,63,64,65,66,67,68,69,70,71]);
                    })
                    ->get();   
        }
        else if(auth()->user()->can('Project Module') && auth()->user()->can('Asset Module'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $roles = DB::table('roles')
                    ->select('id', 'name')
                    ->where(function ($query) use ($organization_id) {
                        $query->where('roles.organization_id', $organization_id)
                            ->orWhereIn('roles.id', [42,43,44,45,46,47,48,49,50,72]);
                    })
                    ->get();
                    
        }
        else if(auth()->user()->can('HR Module') && auth()->user()->can('Asset Module'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $roles = DB::table('roles')
                    ->select('id', 'name')
                    ->where(function ($query) use ($organization_id) {
                        $query->where('roles.organization_id', $organization_id)
                            ->orWhereIn('roles.id', [51,52,53,54,55,56,57,58,59,60]);
                    })
                    ->get();
                    
        }
        else if(auth()->user()->can('HR Module'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $roles = DB::table('roles')
                    ->select('id', 'name')
                    ->where(function ($query) use ($organization_id) {
                        $query->where('roles.organization_id', $organization_id)
                            ->orWhereIn('roles.id', [12,13,14,15,16,17,18,19,20,21]);
                    })
                    ->get();
                    
        }
        else if(auth()->user()->can('Project Module'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $roles = DB::table('roles')
                    ->select('id', 'name')
                    ->where(function ($query) use ($organization_id) {
                        $query->where('roles.organization_id', $organization_id)
                            ->orWhereIn('roles.id', [2,3,4,5,6,7,8,9,10,11]);
                    })
                    ->get();
        }
        else if(auth()->user()->can('Asset Module'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $roles = DB::table('roles')
                    ->select('id', 'name')
                    ->where(function ($query) use ($organization_id) {
                        $query->where('roles.organization_id', $organization_id)
                            ->orWhereIn('roles.id', [22,23,24,25,26,27,28,29,30]);
                    })
                    ->get();
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];
            return response()->json($errorResponse);
        }     
        return response()->json($roles);
    } 

    public function getEducationLevel()
    {
        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $educationLevels =  DB::table('education_levels')
                            ->select('education_level_id','education_level_name')
                            ->get(); 
        }
        else if(auth()->user()->can('View Education Level') || auth()->user()->can('User Profile'))
        {
            $educationLevels =  DB::table('education_levels')
                        ->select('education_level_id','education_level_name')
                        ->where('education_levels.education_level_id','!=', 9)
                        ->get();
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];
            return response()->json($errorResponse);
        }          
        return response()->json($educationLevels);
    } 

    public function getBank()
    {
        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $banks =  DB::table('banks')
                            ->select('bank_id','bank_name','abraviation')
                            ->get(); 
        }
        else if(auth()->user()->can('Change Password'))
        {
            $banks =  DB::table('banks')
                        ->select('bank_id','bank_name','abraviation')
                        ->get(); 
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];
            return response()->json($errorResponse);
        }          
        return response()->json($banks);
    } 

    public function getOrganizationParent()
    {
        if(auth()->user()->can('View Organization'))
        {
            $organizations =  DB::table('organizations')
                        ->select('organization_name','organization_id')
                        ->whereNull('organizations.parent_id')
                        ->get();
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];
            return response()->json($errorResponse);
        }  
        return response()->json($organizations);
    } 

    public function getLocation()
    {
        if(auth()->user()->can('View Location'))
        {
            $geographical_locations = DB::select("SELECT * FROM geographical_locations z
                                            JOIN geographical_locations r ON r.parent_id=z.location_id
                                            JOIN geographical_locations d ON d.parent_id=r.location_id
                                            JOIN geographical_locations s ON s.parent_id=d.location_id
                                            WHERE s.deleted_at IS NULL");
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];
            return response()->json($errorResponse);
        }  
        return response()->json($geographical_locations);
    }

    public function getOrganization()
    {
        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizations =  DB::table('organizations')
                        ->select('organization_name','organization_id')
                        ->whereNull('organizations.parent_id')
                        ->get();

        }
        else if(auth()->user()->can('View Admin Hierarchy'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $organizations =  DB::table('organizations')
                        ->select('organization_name','organization_id')
                        ->where('organizations.organization_id' ,$organization_id)
                        ->whereNull('organizations.deleted_at')
                        ->get();
        }else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($organizations);
    }

    public function getFundSourceType()
    {
        if(auth()->user()->can('View Fund Source Type'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $fundSourceTypes =  DB::table('fund_source_types')
                        ->select('type_name','fund_source_type_id')
                        ->whereNull('fund_source_types.deleted_at')
                        ->get();
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($fundSourceTypes);
    }

    public function getRequestPathPermission()
    {
        if(auth()->user()->can('Create Salary Scale') || auth()->user()->can('Create Project Activity'))
        {
            $permission =  DB::table('permissions')
                    ->select('id','name')
                    ->whereIn('id',[2,3,4,5,6,7,8,9,10,11])
                    ->get();
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($permission);
    }

    public function getProjectStaff()
    {
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organizationId = $organizationData[0]->organization_id;
        
        if(auth()->user()->can('Create Project Activity'))
        {
            $userHierarchies = DB::table('user_hierarchies')
                                ->join('users', 'user_hierarchies.user_id', '=', 'users.id')
                                ->join('model_has_roles', function($join) {
                                    $join->on('model_has_roles.model_id', '=', 'users.id')
                                        ->whereNull('model_has_roles.deleted_at');
                                })
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->where('user_hierarchies.organization_id', $organizationId)
                                ->whereIn('roles.id', [4, 10, 32, 43, 63])
                                ->whereNull('user_hierarchies.deleted_at')
                                ->select('user_hierarchies.user_id', 'users.first_name', 'users.last_name')
                                ->get();

        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($userHierarchies);
    }

    public function getItems()
    {
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organizationId = $organizationData[0]->organization_id;
        
        if(auth()->user()->can('Create Project Activity'))
        {
            $items =  DB::table('items')
                        ->join('organizations', 'organizations.organization_id', '=', 'items.organization_id')
                        ->select('items.item_name','items.item_id','items.item_code')
                        ->where('items.organization_id',$organizationId)
                        ->get();
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($items);
    }

    public function getWorkingArea($organizationId)
    {
        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('View Admin Hierarchy'))
        {
            $adminHierarchies = DB::table('admin_hierarchies')
                                ->select('admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                ->where("admin_hierarchies.is_working_area",true)
                                ->where("admin_hierarchies.organization_id",$organizationId)
                                ->whereNull("admin_hierarchies.deleted_at")
                                ->get();                  
        }
        else{
            $errorResponse = [
                'message'=>'Unauthorized',
                'statusCode'=> 401,
            ];

            return response()->json($errorResponse);
        }
        return response()->json($adminHierarchies);
    }

    public function getDepartment()
    {
        if(auth()->user()->can('View Admin Hierarchy'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organizationId = $organizationData[0]->organization_id;
    
            $adminHierarchies = DB::table('admin_hierarchies')
                                ->select('admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                ->where("admin_hierarchies.is_working_area",true)
                                ->where("admin_hierarchies.organization_id",$organizationId)
                                ->whereNull("admin_hierarchies.deleted_at")
                                ->get();                  
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($adminHierarchies);
    }

    public function getFundSource()
    {
        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $fundSources =  DB::table('fund_sources')
                            ->select('fund_sources.fund_source_id','fund_sources.source_name')
                            // ->where("fund_sources.organization_id",$organizationId)
                            ->get(); 
        }
        elseif(auth()->user()->can('View Fund Source'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organizationId = $organizationData[0]->organization_id;
    
            $fundSources =  DB::table('fund_sources')
                                    ->select('fund_sources.fund_source_id','fund_sources.source_name')
                                    ->where("fund_sources.organization_id",$organizationId)
                                    ->get();                  
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($fundSources);
    }

    public function getSalaryScale()
    {
        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $salaryScales =  DB::table('salary_scales')
                            ->join('education_levels', 'education_levels.education_level_id', '=', 'salary_scales.education_level_id')
                            ->select('salary_scales.salary_scale_id','salary_scales.scale_code','salary_scales.salary_amount','education_levels.education_level_name')
                            ->get(); 
        }
        elseif(auth()->user()->can('View Salary Scale'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organizationId = $organizationData[0]->organization_id;

            $salaryScales =  DB::table('salary_scales')
                                ->join('education_levels', 'education_levels.education_level_id', '=', 'salary_scales.education_level_id')
                                ->select('salary_scales.salary_scale_id','salary_scales.scale_code','salary_scales.salary_amount','education_levels.education_level_name')
                                ->where("salary_scales.organization_id",$organizationId)
                                ->get();                  
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($salaryScales);
    }

    public function getLeaveType()
    {
        if(auth()->user()->can('View Leave Type'))
        {
            $leaveTypes =  DB::table('leave_types')
                            ->select('leave_types.leave_type_id','leave_types.leave_type_name')
                            ->get();                  
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($leaveTypes);
    }

    public function getLeaveTypeCondition()
    {
        if(auth()->user()->can('View Organization'))
        {
            $leaveTypes =  DB::table('leave_types')
                            ->join('leave_conditions', 'leave_conditions.leave_type_id', '=', 'leave_types.leave_type_id')
                            ->select('leave_types.leave_type_name','leave_conditions.leave_condition_id')
                            ->get();             
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($leaveTypes);
    }

    public function getProjFundSource($parentId)
    {
        if(auth()->user()->can('View Fund Source'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organizationId = $organizationData[0]->organization_id;
    
            $project_fund_sources =  DB::table('project_fund_sources')
                                            ->join('projects', 'projects.project_id', '=', 'project_fund_sources.project_id')
                                            ->join('fund_sources', 'fund_sources.fund_source_id', '=', 'project_fund_sources.fund_source_id')
                                            ->select('project_fund_sources.proj_fund_source_id','fund_sources.source_name')
                                            ->where('project_fund_sources.project_id',$parentId)
                                            ->get();                  
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($project_fund_sources);
    }

    public function getStatusByStageId($stage_id)
    {

        if(auth()->user()->can('View Status'))
        {
            $stage_statuses = DB::table('stage_statuses')
                        ->join('statuses', 'statuses.status_id', '=', 'stage_statuses.status_id')
                        ->select('statuses.status_id','statuses.status_name')
                        ->where('stage_statuses.stage_id', $stage_id)
                        ->get();
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($stage_statuses);
    }

    public function getActivityItems($proj_stage_activity_id)
    {

        if(auth()->user()->can('Change Password'))
        {
            $items = DB::table('main_activity_items')
                        ->join('items', 'items.item_id', '=', 'main_activity_items.item_id')
                        ->select('items.item_id','items.item_name')
                        ->where('main_activity_items.proj_stage_activity_id', $proj_stage_activity_id)
                        ->get();
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($items);
    }

    public function getProjectMainActivity($project_id)
    {
        if(auth()->user()->can('Change Password'))
        {
            $mainActivities = DB::table('project_stage_activities')
                                ->join('projects', 'projects.project_id', '=', 'project_stage_activities.project_id')
                                ->select(
                                    'project_stage_activities.proj_stage_activity_id',
                                    'project_stage_activities.activity_name',
                                )
                                ->where('project_stage_activities.project_id', $project_id)
                                ->where('project_stage_activities.is_activity', true)
                                ->whereNull('project_stage_activities.deleted_at')
                                ->get();
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($mainActivities);
    }

    public function getEditActivityItems($proj_stage_activity_id)
    {
        if(auth()->user()->can('Change Password'))
        {
            $items = DB::table('main_activity_items')
                        ->join('items', 'items.item_id', '=', 'main_activity_items.item_id')
                        ->join('used_activity_items', 'used_activity_items.item_id', '=', 'items.item_id')
                        ->select('items.item_id','items.item_name','used_activity_items.item_cost')
                        ->where('used_activity_items.proj_stage_activity_id', $proj_stage_activity_id)
                        ->get();
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($items);
    }

    public function getVendor()
    {
        if(auth()->user()->can('View Vendor') || auth()->user()->can('Create Asset Type') )
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organizationId = $organizationData[0]->organization_id;
    
            $vendors =  DB::table('vendors')
                                    ->select('vendors.vendor_id','vendors.vendor_name')
                                    ->where("vendors.organization_id",$organizationId)
                                    ->get();                  
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($vendors);
    }

    public function getStage()
    {
        if(auth()->user()->can('View Stage'))
        {
            $stages =  DB::table('stages')
                        ->select('stages.stage_id','stages.stage_name')
                        ->get();               
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($stages);
    }

    public function getEmploymentType()
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Change Password'))
        {
            $employmentTypes =  DB::table('employment_types')
                                ->select('employment_types.employment_type_name','employment_types.employment_type_id')
                                ->get(); 
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($employmentTypes);
    }

    public function getProjectType()
    {
        if(auth()->user()->can('View Project Type'))
        {    
            $projectTypes =  DB::table('project_types')
                                ->select('project_types.proj_type_id','project_types.proj_type_name')
                                ->where('project_types.proj_type_id','!=',5)
                                ->get();
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($projectTypes);
    }

    public function getDepreciationType()
    {
        if(auth()->user()->can('View Depreciation Type'))
        {
            $depreciation_types =  DB::table('depreciation_types')
                            ->select('depreciation_types.depreciation_type_id','depreciation_types.depreciation_name')
                            ->get();                  
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($depreciation_types);
    }

    private function getChildren($parentId)
    {
        if(auth()->user()->can('View Admin Hierarchy'))
        { 
            $children = DB::table('admin_hierarchies')
                        ->select('admin_hierarchies.*')
                        ->where('parent_id', $parentId)
                        ->whereNull('deleted_at')
                        ->get();

            $grandChildrenHierarchy = [];
            foreach ($children as $parent) {
                $parent->grandChildren = $this->getGrandChildren($parent->admin_hierarchy_id);
                $grandChildrenHierarchy[] = $parent;
            }
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }

        return $grandChildrenHierarchy;
    }

    public function uploadOrgLogo(Request $request)
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->can('View Organization'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $organizationUploadType = $request->input('organizationUploadType');

            try
            {
                if($request->file('organization_logo'))
                {
                    $organization_logo = $request->file('organization_logo');
                    $logo_file_name = ($organization_logo)->getClientOriginalName();
                    $temp = explode(".", $logo_file_name);
                    $logoFileName = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                    $organization_logo->move(public_path("uploads/organizationDocuments/"), $logoFileName);

                    if($organizationUploadType == 21)
                    {
                        DB::table('organizations')
                            ->where('organization_id', $organization_id)
                            ->whereNull('deleted_at')
                            ->update([
                                'organization_logo' => $logoFileName,
                        ]);
                    }
                    else{

                        $organizationDocument = OrganizationDocument::create([
                            'uuid' => Str::uuid(),
                            'organization_id' => $organization_id,
                            'upload_file' => $logoFileName,
                            'upload_type_id' => $organizationUploadType,
                            'created_by' => $user_id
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

    public function getOrganizationFundSource()
    {
        if(auth()->user()->can('View Admin Hierarchy'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organizationId = $organizationData[0]->organization_id;
    
            $fundSources = DB::table('fund_sources')
                                ->select('fund_sources.fund_source_id','fund_sources.source_name')
                                ->where("fund_sources.organization_id",$organizationId)
                                ->whereNull("fund_sources.deleted_at")
                                ->get();                  
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($fundSources);
    }

    public function assignUserFundSource(Request $request)
    {
        $user_id = $request->user_id;
        $fund_source_id = $request->fund_source_id;
        
        if(auth()->user()->can('Create User'))
        {
            try
            {
                DB::table('user_hierarchies')
                    ->where('user_id', $user_id)
                    ->whereNull('deleted_at')
                    ->update([
                        'fund_source_id' => $fund_source_id,
                ]);

                $respose =[
                    'statusCode'=> 201
                ];
                                
                return response()->json($respose);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>$e->getMessage(),
                    'statusCode'=> 500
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

    public function updateRoles(Request $request)
    {
        $permissions = $request->input('editPermission', []); // this is an array
        $role_name = $request->input('editRoleName');
        $id = $request->input('role_id'); // get role name

        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            try
            {
                $role = Role::find($id);
                $role->name  = $role_name;
                $role->created_by = auth()->user()->id;
                $role->update();
                
                $role->syncPermissions($permissions);

                $successResponse = [
                    'message'=>'Role With Permission Updated Successfuly'
                ];

                Session::put('message', 'New Role With Permission Updated Successful !!!');

                return response()->json($successResponse);
            }
            catch (Exception $e){
                
                $errorResponse = [
                    'statusCode'=> 500,
                    'errer'=>$e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else if(auth()->user()->can('Create Role'))
        {
            try
            {
                $role = Role::find($id);
                $role->name  = $role_name;
                $role->created_by = auth()->user()->id;
                $role->update();
                
                $role->syncPermissions($permissions);

                $successResponse = [
                    'statusCode'=>201
                ];

                Session::put('message', 'New Role With Permission Updated Successful !!!');

                return response()->json($successResponse);
            }
            catch (Exception $e){
                
                $errorResponse = [
                    'statusCode'=> 500,
                    'errer'=>$e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else{
            return response()
                    ->json(['statusCode'=> 401]);
        }
        
    }

    public function getStaffPayrolls()
    {
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;

        if(auth()->user()->can('View Salary Slip'))
        {
            $staffPayrolls =  DB::table('staffs')
                            ->join('users', 'users.id', '=', 'staffs.user_id')
                            ->join('staff_salary_scales','staff_salary_scales.staff_id','=','staffs.staff_id')
                            ->join('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                            ->distinct()
                            ->select('staffs.staff_id','staffs.payroll_no','users.first_name','users.middle_name','users.last_name')
                            ->where('salary_scales.organization_id',$organization_id)
                            ->whereNull('staffs.deleted_at')
                            ->get();
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];
            return response()->json($errorResponse);
        }          
        return response()->json($staffPayrolls);
    } 

    public function getHsfData()
    {
       
        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $healthServiceFunds =  DB::table('health_service_funds')
                            ->select('health_service_funds.hsf_id','health_service_funds.hsf_name')
                            ->whereNull('health_service_funds.deleted_at')
                            ->get();
        }
        else if(auth()->user()->can('User Profile'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();
    
            $organization_id = $organizationData[0]->organization_id;

            $healthServiceFunds =  DB::table('health_service_funds')
                            ->select('health_service_funds.hsf_id','health_service_funds.hsf_name')
                            ->where(function($query) use ($organization_id) {
                                $query->where('health_service_funds.organization_id', '=', $organization_id)
                                      ->orWhere('health_service_funds.hsf_id', '=', 1);
                            })
                            ->whereNull('health_service_funds.deleted_at')
                            ->get();
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];
            return response()->json($errorResponse);
        }

        return response()->json($healthServiceFunds);
    }

    public function getSsfData()
    {
        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $socialServiceFunds =  DB::table('social_service_funds')
                            ->select('social_service_funds.ssf_id','social_service_funds.ssf_name')
                            ->whereNull('social_service_funds.deleted_at')
                            ->get();
        }
        else if(auth()->user()->can('User Profile'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();
    
            $organization_id = $organizationData[0]->organization_id;

            $socialServiceFunds =  DB::table('social_service_funds')
                            ->select('social_service_funds.ssf_id','social_service_funds.ssf_name')
                            ->where(function($query) use ($organization_id) {
                                $query->where('social_service_funds.organization_id', '=', $organization_id)
                                      ->orWhere('social_service_funds.ssf_id', '=', 1);
                            })
                            ->whereNull('social_service_funds.deleted_at')
                            ->get();
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];
            return response()->json($errorResponse);
        }

        return response()->json($socialServiceFunds);
    }

    public function getOrganizationUploadType()
    {
        if(auth()->user()->can('View Organization'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();
    
            $organization_id = $organizationData[0]->organization_id;

            $uploadTypes = DB::table('upload_types')
                            ->select('upload_types.upload_type_id', 'upload_types.upload_name')
                            ->where(function($query) use ($organization_id) {
                                $query->where('upload_types.organization_id', '=', $organization_id)
                                    ->orWhere('upload_types.upload_type_id', '=', 21);
                            })
                            ->where('upload_types.for_all',1)
                            ->whereNull('upload_types.deleted_at')
                            ->get();
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];
            return response()->json($errorResponse);
        }

        return response()->json($uploadTypes);
    }

    public function getAssetUploadType()
    {
        if(auth()->user()->can('View Organization'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();
    
            $organization_id = $organizationData[0]->organization_id;

            $uploadTypes = DB::table('upload_types')
                            ->select('upload_types.upload_type_id', 'upload_types.upload_name')
                            ->where(function($query) use ($organization_id) {
                                $query->where('upload_types.organization_id', '=', $organization_id)
                                    ->orWhere('upload_types.upload_type_id', '!=', 25);
                            })
                            ->where('upload_types.for_all',2)
                            ->whereNull('upload_types.deleted_at')
                            ->get();
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];
            return response()->json($errorResponse);
        }

        return response()->json($uploadTypes);
    }

    public function getTaxDeduction()
    {
        if(auth()->user()->can('View Tax Deduction') && auth()->user()->can('HR Module'))
        {

            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();
    
            $organization_id = $organizationData[0]->organization_id;

            try
            {
                $taxDeductions = DB::table('tax_deductions')
                                ->select('tax_deductions.tax_deduction_id','tax_deductions.tax_deduction_name','tax_deductions.deduction_percent')
                                ->where('tax_deductions.organization_id', $organization_id)
                                ->get();
            }
            catch (Exception $e){
        
                $errorResponse = [
                    'statusCode'=> 500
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

        return response()->json($taxDeductions);
    }

    public function getDepartmentStaff()
    {
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $admin_hierarchy_id = $organizationData[0]->admin_hierarchy_id;
        $user_id = auth()->user()->id;
        $user = auth()->user(); 
        $roleNames = $user->getRoleNames();
        foreach ($roleNames as $role) {
            $parts = array_map('trim', explode('-', $role));
            
        }

        if(auth()->user()->can('Create Leave Request') && $parts[0] =="Project Service")
        {
            $userHierarchies =  DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('user_hierarchies.user_id','user_hierarchies.title','users.first_name','users.middle_name','users.last_name','users.phone_no')
                                // ->where('user_hierarchies.admin_hierarchy_id',$admin_hierarchy_id)
                                ->whereIn('roles.id',[2,3,5,6,7,9,10,11])
                                ->where('users.id','!=',$user_id)
                                ->whereNull('model_has_roles.deleted_at')
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();
        }
        else if(auth()->user()->can('Create Leave Request') && $parts[0] =="Human Rsource Service")
        {
            $userHierarchies =  DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('user_hierarchies.user_id','user_hierarchies.title','users.first_name','users.middle_name','users.last_name','users.phone_no')
                                ->whereIn('roles.id',[13,14,15,16,17,18,19,20,21])
                                ->where('users.id','!=',$user_id)
                                ->whereNull('model_has_roles.deleted_at')
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();
        }
        else if(auth()->user()->can('Create Leave Request') && $parts[0] =="Asset Service")
        {
            $userHierarchies =  DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('user_hierarchies.user_id','user_hierarchies.title','users.first_name','users.middle_name','users.last_name','users.phone_no')
                                ->whereIn('roles.id',[23,24,25,26,27,28,29,30])
                                ->where('users.id','!=',$user_id)
                                ->whereNull('model_has_roles.deleted_at')
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();
        }
        else if(auth()->user()->can('Create Leave Request') && $parts[0] =="All Service")
        {
            $userHierarchies =  DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('user_hierarchies.user_id','user_hierarchies.title','users.first_name','users.middle_name','users.last_name','users.phone_no')
                                ->whereIn('roles.id',[32,33,34,35,36,37,38,39,40,41])
                                ->where('users.id','!=',$user_id)
                                ->whereNull('model_has_roles.deleted_at')
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();
        }
        else if(auth()->user()->can('Create Leave Request') && $parts[0] =="Asset And Project Service")
        {
            $userHierarchies =  DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('user_hierarchies.user_id','user_hierarchies.title','users.first_name','users.middle_name','users.last_name','users.phone_no')
                                ->whereIn('roles.id',[43,44,45,46,47,48,49,50])
                                ->where('users.id','!=',$user_id)
                                ->whereNull('model_has_roles.deleted_at')
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();
        }
        else if(auth()->user()->can('Create Leave Request') && $parts[0] =="Human Rsource And Asset Service")
        {
            $userHierarchies =  DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('user_hierarchies.user_id','user_hierarchies.title','users.first_name','users.middle_name','users.last_name','users.phone_no')
                                ->whereIn('roles.id',[52,53,54,55,56,57,58,59,60])
                                ->where('users.id','!=',$user_id)
                                ->whereNull('model_has_roles.deleted_at')
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();
        }
        else if(auth()->user()->can('Create Leave Request') && $parts[0] =="Project And Human Resource Service")
        {
            $userHierarchies =  DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('user_hierarchies.user_id','user_hierarchies.title','users.first_name','users.middle_name','users.last_name','users.phone_no')
                                ->whereIn('roles.id',[62,63,64,65,66,67,68,69,70,71])
                                ->where('users.id','!=',$user_id)
                                ->whereNull('model_has_roles.deleted_at')
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($userHierarchies);
    }

    public function getRelationship()
    {
        if(auth()->user()->can('View Relation'))
        {
            try
            {
                $relationships = DB::table('relationships')
                                ->select('relationships.relation_id','relationships.relation_name')
                                ->get();
            }
            catch (Exception $e){
        
                $errorResponse = [
                    'statusCode'=> 500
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

        return response()->json($relationships);
    }

    public function getOrganizationDetails($organization_id)
    {
        if(auth()->user()->can('View Organization'))
        {
            $organization = DB::table('organizations')
                            ->join('social_service_funds', 'social_service_funds.ssf_id', '=', 'organizations.ssf_id')
                            ->join('health_service_funds', 'health_service_funds.hsf_id', '=', 'organizations.hsf_id')
                            ->join('user_hierarchies', 'user_hierarchies.organization_id', '=', 'organizations.organization_id')
                            ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                            ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                            ->select('organizations.*','users.first_name', 'users.middle_name', 'users.last_name','social_service_funds.ssf_name','health_service_funds.hsf_name','users.phone_no','users.email',)
                            ->whereNull('organizations.deleted_at')
                            ->where('organizations.organization_id', $organization_id)
                            // ->where('roles.id', 10)
                            ->whereNull('user_hierarchies.deleted_at')
                            ->get();

            $organizationDocuments = DB::table('organization_documents')
                        ->join('upload_types', 'upload_types.upload_type_id', '=', 'organization_documents.upload_type_id')
                        ->select('organization_documents.upload_file', 'organization_documents.upload_type_id', 'upload_types.upload_name')
                        ->where('organization_documents.organization_id', $organization_id)
                        ->whereNull('organization_documents.deleted_at')
                        ->get();
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];
            return response()->json($errorResponse);
        }

        $response = [
            'organization'=> $organization,
            'organizationDocuments'=> $organizationDocuments,
            'statusCode'=> 200
        ];

        return response()->json($response);
    }

    public function getReceiverStaff()
    {
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $admin_hierarchy_id = $organizationData[0]->admin_hierarchy_id;
        $organization_id = $organizationData[0]->organization_id;
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Change Password'))
        {
            $user = auth()->user(); 
            $roleNames = $user->getRoleNames();
            // $parts = explode('-', $roleNames);
            foreach ($roleNames as $role) {
                $parts = array_map('trim', explode('-', $role));
                
            }
            if($parts[0] =="Project Service"){
                $userHierarchies =  DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('user_hierarchies.title','user_hierarchies.user_id','users.first_name','users.middle_name','users.last_name','roles.name')
                                ->where('user_hierarchies.organization_id',$organization_id)
                                ->whereIn('roles.id',[2,3,5,6,7,9,10,11])
                                ->where('users.id','!=',$user_id)
                                ->whereNull('model_has_roles.deleted_at')
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();

            }
            else if($parts[0] =="Human Rsource Service")
            {
                $userHierarchies =  DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('user_hierarchies.title','user_hierarchies.user_id','users.first_name','users.middle_name','users.last_name','roles.name')
                                ->where('user_hierarchies.organization_id',$organization_id)
                                ->whereIn('roles.id',[13,14,15,16,17,18,19,20,21])
                                ->where('users.id','!=',$user_id)
                                ->whereNull('model_has_roles.deleted_at')
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();

            }
            else if($parts[0] =="Asset Service")
            {
                $userHierarchies =  DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('user_hierarchies.title','user_hierarchies.user_id','users.first_name','users.middle_name','users.last_name','roles.name')
                                ->where('user_hierarchies.organization_id',$organization_id)
                                ->whereIn('roles.id',[23,24,25,26,27,28,29,30])
                                ->where('users.id','!=',$user_id)
                                ->whereNull('model_has_roles.deleted_at')
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();
                
            }
            else if($parts[0] =="All Service")
            {
                $userHierarchies =  DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('user_hierarchies.title','user_hierarchies.user_id','users.first_name','users.middle_name','users.last_name','roles.name')
                                ->where('user_hierarchies.organization_id',$organization_id)
                                ->whereIn('roles.id',[32,33,34,35,36,37,38,39,40,41])
                                ->where('users.id','!=',$user_id)
                                ->whereNull('model_has_roles.deleted_at')
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();
                
            }
            else if($parts[0] =="Asset And Project Service")
            {
                $userHierarchies =  DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('user_hierarchies.title','user_hierarchies.user_id','users.first_name','users.middle_name','users.last_name','roles.name')
                                ->where('user_hierarchies.organization_id',$organization_id)
                                ->whereIn('roles.id',[43,44,45,46,47,48,49,50])
                                ->where('users.id','!=',$user_id)
                                ->whereNull('model_has_roles.deleted_at')
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();
                
            }
            else if($parts[0] =="Human Rsource And Asset Service")
            {
                $userHierarchies =  DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('user_hierarchies.title','user_hierarchies.user_id','users.first_name','users.middle_name','users.last_name','roles.name')
                                ->where('user_hierarchies.organization_id',$organization_id)
                                ->whereIn('roles.id',[52,53,54,55,56,57,58,59,60])
                                ->where('users.id','!=',$user_id)
                                ->whereNull('model_has_roles.deleted_at')
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();
            }
            else if($parts[0] =="Project And Human Resource Service")
            {
                $userHierarchies =  DB::table('user_hierarchies')
                                ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                                ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                ->select('user_hierarchies.title','user_hierarchies.user_id','users.first_name','users.middle_name','users.last_name','roles.name')
                                ->where('user_hierarchies.organization_id',$organization_id)
                                ->whereIn('roles.id',[62,63,64,65,66,67,68,69,70,71])
                                ->where('users.id','!=',$user_id)
                                ->whereNull('model_has_roles.deleted_at')
                                ->whereNull('user_hierarchies.deleted_at')
                                ->get();
             
            }
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($userHierarchies);
    }

    public function getAssetType()
    {
        if(auth()->user()->can('View Asset Type'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organizationId = $organizationData[0]->organization_id;
    
            $assetTypes = DB::table('asset_types')
                            ->select('asset_types.type_name','asset_types.asset_type_id')
                            ->where('asset_types.parent_id','!=',null)
                            ->whereNull("asset_types.deleted_at")
                            ->get();                  
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($assetTypes);
    }

    public function getProgramParent()
    {
        if(auth()->user()->can('View Program'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organizationId = $organizationData[0]->organization_id;
    
            $programs = DB::table('programs')
                            ->select('programs.programs_id','programs.program_name')
                            ->where('programs.parent_id','=',null)
                            ->where('programs.organization_id','=',$organizationId)
                            ->whereNull("programs.deleted_at")
                            ->get();                  
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($programs);
    }

    public function getAllProgram()
    {
        if(auth()->user()->can('View Program'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organizationId = $organizationData[0]->organization_id;
    
            $programs = DB::table('programs')
                            ->select('programs.programs_id','programs.program_name')
                            // ->where('programs.parent_id','!=',null)
                            ->where('programs.organization_id','=',$organizationId)
                            ->whereNull("programs.deleted_at")
                            ->get();                  
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json([$errorResponse]);
        }

        return response()->json([$programs,'statusCode'=> 200]);
    }

    public function getAsset($asset_type_id)
    {
        if(auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
    
            $assets = DB::table('assets')
                        ->select('assets.asset_id','assets.asset_name','assets.model_number')
                        ->where('assets.organization_id', $organization_id)
                        ->where('assets.asset_type_id', $asset_type_id)
                        ->whereNull("assets.deleted_at")
                        ->get();                  
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json([$assets]);
    }

    public function getCondition($asset_type_id)
    {
        if(auth()->user()->can('View Condition'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organizationId = $organizationData[0]->organization_id;
    
            if($asset_type_id == 7){
                $for_software = true;
            }
            else{
                 $for_software = false;
            }
            $conditions = DB::table('conditions')
                                ->select('conditions.condition_id','conditions.condition_name')
                                ->where('conditions.organization_id',$organizationId)
                                ->where('conditions.for_software',$for_software)
                                ->whereNull("conditions.deleted_at")
                                ->get();     
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($conditions);
    }

    public function getConditions()
    {
        if(auth()->user()->can('View Condition'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organizationId = $organizationData[0]->organization_id;
    
            // if($asset_type_id == 7){
            //     $for_software = true;
            // }
            // else{
            //      $for_software = false;
            // }
            $conditions = DB::table('conditions')
                                ->select('conditions.condition_id','conditions.condition_name')
                                ->where('conditions.organization_id',$organizationId)
                                // ->where('conditions.for_software',$for_software)
                                ->whereNull("conditions.deleted_at")
                                ->get();     
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($conditions);
    }

    public function getRegistedAsset($asset_type_id)
    {
        if(auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
    
            $assetRegistrations = DB::table('asset_registrations')
                                ->join('assets', 'assets.asset_id', '=', 'asset_registrations.asset_id')
                                ->select('asset_registrations.registration_number','assets.model_number','assets.asset_name')
                                ->where('assets.organization_id', $organization_id)
                                ->where('assets.asset_type_id', $asset_type_id)
                                ->whereNull("assets.deleted_at")
                                ->get();                  
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json([$assetRegistrations,'statusCode'=> 200]);
    }

    public function getFundSourceProject($fund_source_id)
    {
        if(auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
    
            $projects = DB::table('projects')
                        ->join('project_fund_sources', 'project_fund_sources.project_id', '=', 'projects.project_id')
                        ->select('projects.project_id','projects.project_name')
                        ->where('projects.organization_id', $organization_id)
                        ->where('project_fund_sources.fund_source_id', $fund_source_id)
                        ->whereNull("projects.deleted_at")
                        ->get();  

            if(sizeof($projects) == 0){

                $projects = DB::table('projects')
                            ->select('projects.project_id','projects.project_name')
                            ->whereNull('projects.organization_id')
                            ->whereNull("projects.deleted_at")
                            ->get(); 
            }   
                                             
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($projects);
    }

    public function getExternalAsset()
    {
        if(auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
    
            $assetRegistrations = DB::table('asset_registrations')
                                ->join('assets', 'assets.asset_id', '=', 'asset_registrations.asset_id')
                                ->select('asset_registrations.registration_number','assets.model_number','assets.asset_name','asset_registrations.asset_registration_id')
                                ->where('asset_registrations.is_external_device',true)
                                ->where('assets.organization_id', $organization_id)
                                ->whereNull("assets.deleted_at")
                                ->get();                  
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json([$assetRegistrations,'statusCode'=> 200]);
    }

    public function getAssetTypeParent()
    {
        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $assetTypes = DB::table('asset_types')
                            ->select('asset_types.asset_type_id','asset_types.type_name')
                            ->where('asset_types.parent_id',null)
                            ->whereNull("asset_types.deleted_at")
                            ->get();                  
        }
        else if(auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $assetTypes = DB::table('asset_types')
                            ->select('asset_types.asset_type_id','asset_types.type_name')
                            ->where('asset_types.parent_id',null)
                            ->whereNull("asset_types.deleted_at")
                            ->get();  
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
        return response()->json($assetTypes);
    }

    public function getAssetById($asset_registration_id)
    {
        if(auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
    
            $assetRegistrations = DB::table('asset_registrations')
                                ->join('assets', 'assets.asset_id', '=', 'asset_registrations.asset_id')
                                ->join('asset_types', 'asset_types.asset_type_id', '=', 'assets.asset_type_id')
                                ->leftJoin('asset_specifications', 'asset_specifications.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                ->select('asset_registrations.registration_number','assets.model_number','assets.asset_name','asset_types.asset_type_id','asset_specifications.ram_capacity','asset_specifications.disk_capacity','asset_specifications.cpu_capacity','asset_registrations.asset_registration_id')
                                ->where('assets.organization_id', $organization_id)
                                ->where('asset_registrations.asset_registration_id', $asset_registration_id)
                                ->whereNull("assets.deleted_at")
                                ->whereNull('asset_specifications.deleted_at')
                                ->get();    
                                
            return response()->json([$assetRegistrations,'statusCode'=> 200]);
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }

    public function getStaffByAssetDepartment($asset_registration_id)
    {
        if(auth()->user()->can('View Asset'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
    
            $assetRegistrations = DB::table('asset_registrations')
                                    ->join('assets', 'assets.asset_id', '=', 'asset_registrations.asset_id')
                                    ->join('asset_departments', 'asset_departments.asset_registration_id', '=', 'asset_registrations.asset_registration_id')
                                    ->select('asset_registrations.registration_number','asset_departments.admin_hierarchy_id','assets.model_number','assets.asset_name','asset_registrations.asset_registration_id')
                                    ->where('asset_registrations.asset_registration_id', $asset_registration_id)
                                    ->whereNull("asset_departments.deleted_at")
                                    ->first(); 

            $admin_hierarchy_id = $assetRegistrations->admin_hierarchy_id;

            $staffDetails = DB::table('user_hierarchies')
                            ->join('users', 'users.id', '=', 'user_hierarchies.user_id')
                            ->select('users.first_name', 'users.middle_name', 'users.last_name','user_hierarchies.user_id')
                            ->where('user_hierarchies.organization_id', $organization_id)
                            ->where('user_hierarchies.admin_hierarchy_id', $admin_hierarchy_id)
                            ->whereNull('user_hierarchies.deleted_at')
                            ->get();
        }
        else{
            $errorResponse = [
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }

        if($staffDetails->isEmpty()){
            return response()->json([
                'statusCode' => 404,
                'staff' => $staffDetails,
                'asset' => $assetRegistrations,
            ]);
        }
        else{
            return response()->json([
                'statusCode' => 200,
                'staff' => $staffDetails,
                'asset' => $assetRegistrations,
            ]);
        }
    }

    public function publishAdvertisement($advertisement_id)
    {
        if(auth()->user()->can('Delete Advertisement'))
        { 
            DB::table('advertisements')
                    ->where('advertisement_id', $advertisement_id)
                    ->whereNull('deleted_at')
                    ->update([
                        'is_published' => true,
                    ]);

            $successResponse = [
                'message'=>'Advertisement Published Successfuly',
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


    public function publishTraining($training_id)
    {
        if(auth()->user()->can('Create Training') || auth()->user()->can('Create Project'))
        { 
            DB::table('trainings')
                    ->where('training_id', $training_id)
                    ->whereNull('deleted_at')
                    ->update([
                        'is_published' => true,
                    ]);

            $successResponse = [
                'message'=>'Training Published Successfuly',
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

    public function publishAccount($id)
    {
        $randomPassword = new GeneralController();
        $password = $randomPassword->randomPassword();

        if(auth()->user()->can('Delete User'))
        {
            $user_id = auth()->user()->id;
            
            try{
                $user = User::withTrashed()->find($id);
                $user->deleted_at  = null;
                $user->login_status  = 0;
                $user->password  = Hash::make($password);
                $user->update();

                $successResponse = [
                    'message'=>'User Account Published Successfuly',
                    'statusCode'=> 201,
                    'user_name' => $user->email,
                    'password' => $password,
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
            return response()
            ->json(['error' => 'unAuthenticated','statusCode'=> 401]);
        }
    }

}
