<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Hash;
use App\Charts\ChartData;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Organization;
use App\Models\StaffAttachments;
use App\Models\StaffNextOfKin;
use App\Models\StaffDeduction;
use App\Models\StaffStipend;
use App\Exports\UserDetails;
use Illuminate\Support\Str;
use App\Models\user;
use DB;
use Session;
use Auth;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:Dashboard|User Profile|Logs List|Change Password', ['only' => ['index','profile','logs_function','change_password']]);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $login_details = $this->check_login();
        if(sizeof($login_details) == 0){
            return $this->dashboard();
        }
        else{
            return  abort(429);
        }
        
    }

    function check_login() 
    {
        $user_id = auth()->user()->id;

        $staffs = DB::table('users')
                  ->select('users.*')
                  ->where('users.login_status','!=',1)
                  ->where('users.id','=',$user_id)
                  ->get();
  
        return $staffs;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function dashboard()
    {
        $check = null;
        $labels = array();
        $store = array();
        $data = array();
        $user_id = auth()->user()->id;
        
        if(auth()->user()->can('Dashboard')){
           
            $Payment = Organization::select(
                DB::raw("SUM(organization_id) as count"), 
                DB::raw("TO_CHAR(created_at, 'Month') as month_name")
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy(DB::raw("TO_CHAR(created_at, 'Month')"), DB::raw("TO_CHAR(created_at, 'MM')"))
            ->orderBy(DB::raw("TO_CHAR(created_at, 'MM')"))
            ->pluck('count', 'month_name');

            $labels = $Payment->keys();
            $data = $Payment->values();

            $CartPayment = Organization::select(
                DB::raw("SUM(organization_id) as count"), 
                DB::raw("TO_CHAR(created_at, 'Month') as month_name")
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy(DB::raw("TO_CHAR(created_at, 'Month')"), DB::raw("TO_CHAR(created_at, 'MM')"))
            ->orderBy(DB::raw("TO_CHAR(created_at, 'MM')"))
            ->pluck('count', 'month_name');

            $cartLabels = $CartPayment->keys();
            $cartData = $CartPayment->values();

            return view('management.dashboard.index', compact('labels', 'data','cartLabels','cartData'));

        }  
    }

    /**
     * Show user profile.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function profile()
    {   
        $user_id = auth()->user()->id;

        if(auth()->user()->can('User Profile') || auth()->user()->can('Change Password'))
        {
            $staff = DB::table('users')
                        ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                        ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                        ->join('user_hierarchies','user_hierarchies.user_id','=','users.id')
                        ->leftJoin('staff_attachments', 'staff_attachments.user_id', '=', 'users.id')
                        ->join('organizations','organizations.organization_id','=','user_hierarchies.organization_id')
                        ->join('admin_hierarchies','admin_hierarchies.admin_hierarchy_id','=','user_hierarchies.admin_hierarchy_id')
                        ->join('employment_types','employment_types.employment_type_id','=','user_hierarchies.employment_type_id')
                        ->join('staffs','staffs.user_id','=','user_hierarchies.user_id')
                        ->leftJoin('banks','banks.bank_id','=','staffs.bank_id')
                        ->leftJoin('staff_salary_scales','staff_salary_scales.staff_id','=','staffs.staff_id')
                        ->leftJoin('salary_scales','salary_scales.salary_scale_id','=','staff_salary_scales.salary_scale_id')
                        ->leftJoin('fund_sources','fund_sources.fund_source_id','=','salary_scales.fund_source_id')
                        ->leftJoin('staff_educations','staff_educations.staff_id','=','staffs.staff_id')
                        ->leftJoin('education_levels','education_levels.education_level_id','=','staff_educations.education_level_id')
                        ->select('users.*','roles.name','organizations.organization_name','user_hierarchies.title','user_hierarchies.employment_date','admin_hierarchies.admin_hierarchy_name','employment_types.employment_type_name','education_levels.education_level_name','salary_scales.scale_code','salary_scales.salary_amount','salary_scales.stipend_percent','salary_scales.tax_percent','salary_scales.unit','fund_sources.source_name','staff_attachments.upload_file','banks.abraviation','staffs.payroll_no','staffs.bank_account_no' ,'staffs.staff_id','staffs.tin_number','staffs.ssf_number','staffs.hsf_number')   
                        ->distinct()
                        ->where('roles.id','!=',1)
                        ->where('users.id', '=',$user_id)
                        ->where('staff_attachments.upload_type_id','=',2)
                        ->get();

            if(sizeof($staff) == 0){
                return view('management.dashboard.profile')->with(['profile'=>[],'staffAttachments'=>[],'staffNextOfKins'=>[]]);
            }

            $staffAttachments = DB::table('staff_attachments')
                                ->join('upload_types', 'upload_types.upload_type_id', '=', 'staff_attachments.upload_type_id')
                                ->select('staff_attachments.*','upload_types.upload_name')
                                ->where('staff_attachments.user_id', '=',$user_id)
                                ->get();

            $staffNextOfKins = DB::table('staff_next_of_kins')
                                ->select('staff_next_of_kins.*')
                                ->where('staff_next_of_kins.staff_id', '=',$staff[0]->staff_id)
                                ->get();
        }
        else
        {
            $errorResponse = [
                'statusCode'=> 401
            ];
            return response()->json($errorResponse);
        }
        if(empty($staff)){
            return view('management.dashboard.profile')->with(['profile'=>[],'staffAttachments'=>[],'staffNextOfKins'=>[]]);
        }
        
        return view('management.dashboard.profile')->with(['profile'=>$staff,'staffAttachments'=>$staffAttachments,'staffNextOfKins'=>$staffNextOfKins]);
    }

    /**
     * Show user profile.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function change_profile()
    {
        if(auth()->user()->can('User Profile'))
        {
            
            $profile = DB::table('users')
                        ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                        ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                        ->join('staff_attachments', 'staff_attachments.user_id', '=', 'users.id')
                        ->select('users.*','roles.name','staff_attachments.upload_file')
                        ->whereNull('users.deleted_at')
                        ->where('users.id','=',auth()->user()->id)
                        ->where('staff_attachments.upload_type_id','=',2)
                        ->get();         
        }
        else{
            
             return Redirect::back()->with(['error' => 'Unauthorized']);
        }
        
        return view('management.dashboard.profile')->with(['profile'=>$profile,'message'=>'Your Password changed Successfully !']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function change_password(Request $request)
    {
        $id = auth()->user()->id;
        $newPassword = $request->input('newPassword');
        $confirmPassword = $request->input('password_confirmation');
        if(auth()->user()->can('Change Password'))
        {
            try
            {
                $users = DB::select(DB::raw("SELECT password from users WHERE id = '$id'"));
                if(Hash::check($request->input('oldPassword'), $users[0]->password))
                {
                    if ($confirmPassword == $newPassword){
                        $users = User::find($id);
                        $users->password = bcrypt($newPassword);
                        $users->login_status = 1;
                        $users->update();
        
                        $successResponse = [
                            'message'=>'Change Password Successfuly'
                        ];
        
                        return response()->json($successResponse); 
                    }else
                    {
                        $errorResponse = [
                            'message'=>'New Password and Old Password not Match'
                        ];
            
                        return response()->json($errorResponse);
                    } 
                }
                else{
                    $errorResponse = [
                        'message'=>'Invalid Old Password'
                    ];
        
                    return response()->json($errorResponse);  
                }
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>$e->getMessage()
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

    public function audit()
    {
        $search = 0;
        if(auth()->user()->can('View Logs'))
        {
            return view('management.logs.index')->with('activity',[]);  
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
    public function showAudit(Request $request)
    {
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        if(empty($start_date) && empty($end_date)){
            $start_date = '00000';
            $end_date = '00000';
            return redirect()->action(
                [HomeController::class, 'viewFilterAudit'],[$start_date,$end_date]
            );
        }else{
            return redirect()->action(
                [HomeController::class, 'viewFilterAudit'],[$start_date,$end_date]
            );
        } 
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewFilterAudit($start_date,$end_date)
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->hasRole('ROLE ADMIN') && $start_date != '00000' && $end_date != '00000')
        {
            try
            {    
                $activity = DB::table('activity_log')
                            ->join('users', 'users.id', '=', 'activity_log.causer_id')
                            ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                            ->where('users.id', '!=', 1)
                            ->whereBetween('activity_log.created_at', [$start_date, $end_date])
                            ->orderBy('activity_log.id', 'DESC')
                            ->limit(1500)
                            ->select([
                                'users.phone_no',
                                'users.email',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'activity_log.properties',
                                'activity_log.created_at',
                                'activity_log.description',
                                'activity_log.subject_type as subject',
                                'activity_log.id'
                            ])
                            ->get();

                return view('management.logs.index')->with('activity',$activity);  
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Logs') && $start_date != '00000' && $end_date != '00000')
        {
            try
            {  
                $organizationDetails = new GeneralController();
                $organizationData =  $organizationDetails->getUserOrganizationDetails();
    
                $organization_id = $organizationData[0]->organization_id;
    
                $activity = DB::table('activity_log')
                                ->join('users', 'users.id', '=', 'activity_log.causer_id')
                                ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                                ->where('users.id', '!=', 1)
                                ->where('user_hierarchies.organization_id', $organization_id)
                                ->whereBetween('activity_log.created_at', [$start_date, $end_date])
                                ->orderBy('activity_log.id', 'DESC')
                                ->limit(1500)
                                ->select([
                                    'users.phone_no',
                                    'users.email',
                                    'users.first_name',
                                    'users.middle_name',
                                    'users.last_name',
                                    'activity_log.properties',
                                    'activity_log.created_at',
                                    'activity_log.description',
                                    'activity_log.subject_type as subject',
                                    'activity_log.id'
                                ])
                                ->get();

                return view('management.logs.index')->with('activity',$activity);            
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized']);
        }
    }

    public function logs_function()
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $activity = DB::table('activity_log')
                        ->join('users', 'users.id', '=', 'activity_log.causer_id')
                        ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                        ->where('users.id', '!=', 1)
                        ->orderBy('activity_log.id', 'DESC')
                        ->limit(1500)
                        ->select([
                            'users.phone_no',
                            'users.email',
                            'users.first_name',
                            'users.middle_name',
                            'users.last_name',
                            'activity_log.properties',
                            'activity_log.created_at',
                            'activity_log.description',
                            'activity_log.subject_type as subject',
                            'activity_log.id'
                        ])
                        ->get();
            return view('management.logs.index')->with('activity',$activity);
        }
        else if(auth()->user()->can('View Logs'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $activity = DB::table('activity_log')
                            ->join('users', 'users.id', '=', 'activity_log.causer_id')
                            ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                            ->where('users.id', '!=', 1)
                            ->where('user_hierarchies.organization_id', $organization_id)
                            ->orderBy('activity_log.id', 'DESC')
                            ->limit(1500)
                            ->select([
                                'users.phone_no',
                                'users.email',
                                'users.first_name',
                                'users.middle_name',
                                'users.last_name',
                                'users.properties',
                                'activity_log.created_at',
                                'activity_log.description',
                                'activity_log.subject_type as subject',
                                'activity_log.id'
                            ])
                            ->get();
            return view('management.logs.index')->with('activity',$activity);

        }
        else{
            return Redirect::back()->withErrors(['message' => 'Unauthorized']);
            
        }
    }

    /**
     * Log out account user.
     *
     * @return \Illuminate\Routing\Redirector
     */
    public function destroy_section()
    {
        Session::flush();

        Auth::logout();

        return redirect('/');
    }

    public function console_access(Request $request)
    {
        $id = auth()->user()->id;
        $user_id = $request->user_id;
        $custom_password = $request->custom_password;
        $forceChangePassword = $request->forceChangePassword;

        if($custom_password != null && $custom_password != "")
        {
            $password = $custom_password;
        }
        else
        {
            $randomPassword = new GeneralController();
            $password =  $randomPassword->randomPassword();
        }
       
        if($forceChangePassword == 'on')
        {
            $login_status = 1;
        }
        else
        {
            $login_status = 0;
        }

        if(auth()->user()->can('Create User'))
        {
            try{
                $users = User::find($user_id);
                $users->password = bcrypt($password);
                $users->login_status = $login_status;
                $users->update();

                // $response = [
                //     'message' => 'Password Reset Successfully',
                //     'username' => $users->email,
                //     'password' => $password,
                //     'user_id' => $users->id,
                //     'statusCode' => 201
                // ];
                // return response()->json($response);

                return response()->json([
                                    'message' => 'Password Reset Successfully',
                                    'username' => $users->email,
                                    'password' => $password,
                                    'user_id' => $users->id,
                                    'statusCode' => 201
                                ], 201);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>$e->getMessage()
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

    public function chart()
    {
        $chart = new ChartData();

        $projectMainActivity = $chart->public_project_main_activity();
        $mainActivitySub = $chart->public_main_activity_sub();

        return response()->json([
            'project_name' => $projectMainActivity[1], // Project Names
            'total_activity' => $projectMainActivity[0], // Total Activities
            'activity_name' => $mainActivitySub[1], // Activity Names
            'total_sub' => $mainActivitySub[0], // Total Sub Activities
        ], 200);
    }


    public function exportUserDetails($user_id, $password) 
    {
        return Excel::download(new UserDetails($user_id,$password), 'UserDetails.xlsx');

    }

     public function reset_password(Request $request)
    {
        $id = auth()->user()->id;
        $user_id = $request->user_id;
        $new_password = random_int(10000000, 99999999);

        try{
            $users = User::find($user_id);
            $users->password = bcrypt($new_password);
            $users->login_status = 0;
            $users->update();

            return response($new_password); 
        }
        catch (Exception $e){
            $errorResponse = [
                'message'=>$e->getMessage()
            ];

            return response()->json($errorResponse);
        }
    }

    

}
