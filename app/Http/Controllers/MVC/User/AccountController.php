<?php

namespace App\Http\Controllers\MVC\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use App\Models\User;
use App\Models\UserHierarchy;
use App\Models\UserEmploymentTypes;
use App\Models\StaffEducations;
use App\Models\Staffs;
use App\Models\StaffAttachments;
use Illuminate\Support\Str;
use App\Enums\Status;
use Exception;
use Carbon\Carbon;
use DB;

class AccountController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');

        $this->middleware('permission:View User|Create User|Create User|View User|Update User|Update User|Delete User', ['only' => ['index','create','store','show','edit','update','destroy']]);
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
                $accounts = DB::table('users')
                            ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                            ->join('user_hierarchies','user_hierarchies.user_id','=','users.id')
                            ->join('organizations','organizations.organization_id','=','user_hierarchies.organization_id')
                            ->join('admin_hierarchies','admin_hierarchies.admin_hierarchy_id','=','user_hierarchies.admin_hierarchy_id')
                            ->join('staffs', 'staffs.user_id', '=', 'users.id')
                            ->select('users.*','roles.name','organizations.organization_name','user_hierarchies.title','user_hierarchies.employment_date','admin_hierarchies.admin_hierarchy_name','staffs.payroll_no','user_hierarchies.status')
                            ->distinct()
                            ->where('roles.id','!=',1)
                            ->where('user_hierarchies.created_by','=',$user_id)
                            // ->orderby('model_has_roles.model_id', 'ASC')
                            ->get();
                            
                return view('management.account.index')->with('accounts',$accounts);
            }
            catch (Exception $e)
            {
                dd($e->getMessage());
                return Redirect::back()->with(['error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View User'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {
                $accounts = DB::table('users')
                            ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                            ->join('user_hierarchies','user_hierarchies.user_id','=','users.id')
                            ->join('organizations','organizations.organization_id','=','user_hierarchies.organization_id')
                            ->join('admin_hierarchies','admin_hierarchies.admin_hierarchy_id','=','user_hierarchies.admin_hierarchy_id')
                            ->join('staffs', 'staffs.user_id', '=', 'users.id')
                            ->select('users.*','roles.name','organizations.organization_name','user_hierarchies.title','user_hierarchies.employment_date','admin_hierarchies.admin_hierarchy_name','staffs.payroll_no','user_hierarchies.status')
                            ->distinct()
                            ->whereNotIn('roles.name',['ORGANIZATION ADMIN ROLE','ROLE ADMIN'])
                            ->where('user_hierarchies.organization_id','=',$organization_id)
                            ->get();
                            
                return view('management.account.index')->with('accounts',$accounts);
            }
            catch (Exception $e)
            {
                dd($e->getMessage());
                return Redirect::back()->with(['error' => $e->getMessage()]);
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
        $auto_id = random_int(100000, 999999);
        $randomPassword = new GeneralController();
        $password = $randomPassword->randomPassword();
    
        if (!auth()->user()->can('Create User')) {
            return response()->json(['error' => 'Unauthorized', 'statusCode' => 401]);
        }
    
        if (User::where('email', $request->emailName)->exists()) {
            return response()->json(['statusCode' => 400, 'error' => 'Email Already Exists']);
        }

        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            try 
            {
                $user = User::create([
                    'first_name' => $request->input('firstName'),
                    'middle_name' => $request->input('middleName'),
                    'last_name' => $request->input('lastName'),
                    'address' => $request->input('addressName'),
                    'gender' => $request->input('selectGender'),
                    'phone_no' => $request->input('phoneNo'),
                    'date_of_birth' => $request->input('dobName'),
                    'email' => $request->input('emailName'),
                    'signature' => $request->input('signature'),
                    'login_status' => 0,
                    'password' => Hash::make($password),
                    'created_by' => $user_id,
                ]);
        
                $user->assignRole($request->input('selectroleName'));
        
                $userHierarchy = UserHierarchy::create([
                    'uuid' => Str::uuid(),
                    'employment_date' => $request->input('employmentDate'),
                    'title' => $request->input('titleName'),
                    'admin_hierarchy_id' => $request->input('selectWorkingArea'),
                    'employment_type_id' => $request->input('selectEmployemntType'),
                    'organization_id' => $request->input('selectOrganizationArea'),
                    'contract_end_date'=> $request->input('contractEndDate'),
                    'fund_source_id'=> $request->input('selectFundSource'),
                    'user_id' => $user->id,
                    'status' => Status::active->value,
                    'created_by' => $user_id,
                ]);
        
                $staff = Staffs::create([
                    'uuid' => Str::uuid(),
                    'user_id' => $user->id,
                    'payroll_no' => $auto_id,
                    'created_by' => $user_id,
                ]);
        
                $user->delete();
                
                return response()->json([
                    'message' => 'Staff Account Saved Successfully',
                    'statusCode' => 201,
                    'password' => $password,
                ]);

            } catch (Exception $e) {
                return response()->json([
                    'statusCode' => 500,
                    'error' => $e->getMessage(),
                ]);
            }

        }
        else{
            try 
            {
                $user = User::create([
                    'first_name' => $request->input('firstName'),
                    'middle_name' => $request->input('middleName'),
                    'last_name' => $request->input('lastName'),
                    'address' => $request->input('addressName'),
                    'gender' => $request->input('selectGender'),
                    'phone_no' => $request->input('phoneNo'),
                    'date_of_birth' => $request->input('dobName'),
                    'email' => $request->input('emailName'),
                    'signature' => $request->input('signature'),
                    'login_status' => 0,
                    'password' => Hash::make($password),
                    'created_by' => $user_id,
                ]);
        
                $user->assignRole($request->input('selectroleName'));
        
                $userHierarchy = UserHierarchy::create([
                    'uuid' => Str::uuid(),
                    'employment_date' => $request->input('employmentDate'),
                    'title' => $request->input('titleName'),
                    'admin_hierarchy_id' => $request->input('selectWorkingArea'),
                    'employment_type_id' => $request->input('selectEmployemntType'),
                    'organization_id' => $request->input('selectOrganizationArea'),
                    'contract_end_date'=> $request->input('contractEndDate'),
                    'fund_source_id'=> $request->input('selectFundSource'),
                    'user_id' => $user->id,
                    'status' => Status::active->value,
                    'created_by' => $user_id,
                ]);
        
                $staff = Staffs::create([
                    'uuid' => Str::uuid(),
                    'user_id' => $user->id,
                    'payroll_no' => $auto_id,
                    'created_by' => $user_id,
                ]);
        
                return response()->json([
                    'message' => 'Staff Account Saved Successfully',
                    'statusCode' => 201,
                    'password' => $password,
                ]);

            } catch (Exception $e) {
                return response()->json([
                    'statusCode' => 500,
                    'error' => $e->getMessage(),
                ]);
            }

        }
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if(auth()->user()->can('Delete User'))
        {
            $user_id = auth()->user()->id;
            
            try{
                $bank = User::withTrashed()->find($id);
                $bank->deleted_at  = null;
                $bank->update();

                $successResponse = [
                    'message'=>'User Account unBlock Successfuly',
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
            return response()
            ->json(['error' => 'unAuthenticated','statusCode'=> 401]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($user_id)
    {
        $current_user_id = auth()->user()->id;
        $organizations = [];

        $accounts = DB::table('users')
                        ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                        ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                        ->leftJoin('user_hierarchies','user_hierarchies.user_id','=','users.id')
                        ->join('organizations','organizations.organization_id','=','user_hierarchies.organization_id')
                        ->leftJoin('fund_sources','fund_sources.fund_source_id','=','user_hierarchies.fund_source_id')
                        ->join('employment_types','employment_types.employment_type_id','=','user_hierarchies.employment_type_id')
                        ->join('admin_hierarchies','admin_hierarchies.admin_hierarchy_id','=','user_hierarchies.admin_hierarchy_id')
                        ->leftJoin('staffs','staffs.user_id','=','users.id')
                        ->select('users.*','roles.name','roles.id as role_id','organizations.organization_name','user_hierarchies.organization_id','user_hierarchies.title','user_hierarchies.admin_hierarchy_id','user_hierarchies.employment_date','admin_hierarchies.admin_hierarchy_name','employment_types.employment_type_name','user_hierarchies.employment_type_id','user_hierarchies.contract_end_date','staffs.payroll_no','staffs.staff_id','fund_sources.fund_source_id','fund_sources.source_name','user_hierarchies.status')
                        ->where('users.id','=',$user_id)
                        ->where('user_hierarchies.status',Status::active->value)
                        ->get();

        $employmentTypes = DB::table('employment_types')
                            ->select('employment_types.employment_type_id','employment_types.employment_type_name')
                            ->get();

        $organizationId = $accounts[0]->organization_id;

        $workingStations = DB::table('admin_hierarchies')
                            ->select('admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                            ->where("admin_hierarchies.is_working_area",true)
                            ->where("admin_hierarchies.organization_id",$organizationId)
                            ->whereNull("admin_hierarchies.deleted_at")
                            ->get(); 

        $fundSources =  DB::table('fund_sources')
                        ->select('fund_sources.fund_source_id','fund_sources.source_name')
                        ->where("fund_sources.organization_id",$organizationId)
                        ->get();    

        if(auth()->user()->hasrole('ROLE ADMIN'))
        {
            $roles = DB::table('roles')
                        ->select('roles.*')
                        ->where('roles.created_by',$current_user_id)
                        ->where('roles.id','!=',1)
                        ->whereNull('roles.deleted_at')
                        ->get();
        }
        else if(auth()->user()->can('Update User'))
        {
            $roles = DB::table('roles')
                    ->select('roles.*')
                    ->where('roles.organization_id',$organizationId)
                    ->where('roles.id','!=',1)
                    ->whereNull('roles.deleted_at')
                    ->get();
        }
        else{
            return Redirect::back()->with(['error' => 'Unauthorized !']);
        }

        $successResponse = [
            'message'=>'Bank Get Successfuly',
            'statusCode'=> 200
        ];

        return response()->json([$accounts,$employmentTypes,$workingStations,$roles,$successResponse,$fundSources]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user_id = auth()->user()->id;
        $roles_id = $request->selectrolename;
        $currentDate = date('Y-m-d');

        if(auth()->user()->can('Update User') || auth()->user()->can('Update User'))
        {
            try
            {
                $users = User::find($id);
                $users->first_name  = $request->firstname;
                $users->middle_name = $request->middlename;
                $users->last_name = $request->lastname;
                $users->address = $request->adressname;
                $users->phone_no = $request->phoneno;
                $users->date_of_birth = $request->dobname;
                $users->gender  = $request->selectGender;
                $users->email  = $request->emailname;
                $users->update();

                $staffs = DB::table('users')
                            ->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
                            ->select('model_has_roles.role_id')
                            ->where('model_has_roles.role_id','!=',1)
                            ->where('users.id','=',$id)
                            ->whereNull('model_has_roles.deleted_at')
                            ->get();

                $role_id = $staffs[0]->role_id;

                $model_has_roles = DB::table('model_has_roles')
                                        ->where('model_id', $id)
                                        ->where('role_id', $role_id)
                                        ->update([
                                            'deleted_at' => $currentDate,
                                        ]);

                $update_role = [
                    [
                        'role_id' => $roles_id, 'model_type' => 'App\Models\User', 'model_id' => $id
                    ]
                ];
        
                DB::table('model_has_roles')->insert($update_role);
                $new_status = Status::inactive->value;

                $userHierarchies = DB::table('user_hierarchies')
                                        ->where('user_id', $id)
                                        ->update([
                                            'status' => Status::inactive->value,
                                            'deleted_at' => $currentDate,
                                        ]);

                $userHierarchy = UserHierarchy::create([
                    'uuid' => Str::uuid(),
                    'employment_date' => $request->employmentDate,
                    'title' => $request->titlename,
                    'admin_hierarchy_id'=>$request->selectWorkingArea,
                    'employment_type_id'=>$request->selectEmployemntType,
                    'organization_id'=>$request->selectOrganizationArea,
                    'contract_end_date'=>$request->contractEndDate,
                    'fund_source_id'=> $request->selectFundSource,
                    'user_id' =>  $users->id,
                    'status' => Status::active->value,
                    'created_by' => $user_id,
                ]);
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
            'message'=>'User Account Updated successfully',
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
    public function destroy($id)
    {
        if(auth()->user()->can('Delete User'))
        { 
            $delete = User::find($id);
            $delete->delete();

            $successResponse = [
                'message'=>'User Account Blocked Successfuly',
                'statusCode'=> 201
            ];

            return response()->json($successResponse);
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized !']);
        }
    }
}
