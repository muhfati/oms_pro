<?php

namespace App\Http\Controllers\MVC\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Spatie\Permission\Models\Role;
use Session;
use Exception;
use DB;

class RoleController extends Controller
{
        /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');

        $this->middleware('permission:View Role|Create Role|Delete Role', ['only' => ['index','store','destroy']]);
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
                $roles =  DB::table('roles')
                        ->join('users', 'users.id', '=', 'roles.created_by')
                        ->select('roles.*','users.first_name','users.last_name')
                        ->orderBy('id','asc')
                        ->where('roles.id','!=',1)
                        ->get();

                return view('management.roles.index')->with(['roles'=>$roles]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['error'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('HR Module') && auth()->user()->can('Project Module') && auth()->user()->can('Asset Module'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $roles =  DB::table('roles')
                        ->join('users', 'users.id', '=', 'roles.created_by')
                        ->select('roles.*','users.first_name','users.last_name')
                        ->orderBy('id','asc')
                        ->where('roles.id','!=',1)
                        ->where(function ($query) use ($organization_id) {
                            $query->where('roles.organization_id', $organization_id)
                                ->orWhereIn('roles.id', [31,32,33,34,35,36,37,38,39,40,41]);
                        })
                        ->get();

                return view('management.roles.index')->with(['roles'=>$roles]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('HR Module') && auth()->user()->can('Project Module'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $roles =  DB::table('roles')
                        ->join('users', 'users.id', '=', 'roles.created_by')
                        ->select('roles.*','users.first_name','users.last_name')
                        ->orderBy('id','asc')
                        ->where('roles.id','!=',1)
                        ->where(function ($query) use ($organization_id) {
                            $query->where('roles.organization_id', $organization_id)
                            ->orWhereIn('roles.id', [61,62,63,64,65,66,67,68,69,70,71]);
                        })
                        ->get();

                return view('management.roles.index')->with(['roles'=>$roles]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('Project Module') && auth()->user()->can('Asset Module'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $roles =  DB::table('roles')
                        ->join('users', 'users.id', '=', 'roles.created_by')
                        ->select('roles.*','users.first_name','users.last_name')
                        ->orderBy('id','asc')
                        ->where('roles.id','!=',1)
                        ->where(function ($query) use ($organization_id) {
                            $query->where('roles.organization_id', $organization_id)
                                ->orWhereIn('roles.id', [42,43,44,45,46,47,48,49,50,72]);
                        })
                        ->get();

                return view('management.roles.index')->with(['roles'=>$roles]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('HR Module') && auth()->user()->can('Asset Module'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $roles =  DB::table('roles')
                        ->join('users', 'users.id', '=', 'roles.created_by')
                        ->select('roles.*','users.first_name','users.last_name')
                        ->orderBy('id','asc')
                        ->where('roles.id','!=',1)
                        ->where(function ($query) use ($organization_id) {
                            $query->where('roles.organization_id', $organization_id)
                               ->orWhereIn('roles.id', [51,52,53,54,55,56,57,58,59,60]);
                        })
                        ->get();

                return view('management.roles.index')->with(['roles'=>$roles]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('HR Module'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $roles =  DB::table('roles')
                        ->join('users', 'users.id', '=', 'roles.created_by')
                        ->select('roles.*','users.first_name','users.last_name')
                        ->orderBy('id','asc')
                        ->where('roles.id','!=',1)
                        ->where(function ($query) use ($organization_id) {
                            $query->where('roles.organization_id', $organization_id)
                                ->orWhereIn('roles.id', [12,13,14,15,16,17,18,19,20,21]);
                        })
                        ->get();

                return view('management.roles.index')->with(['roles'=>$roles]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('Project Module'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $roles =  DB::table('roles')
                        ->join('users', 'users.id', '=', 'roles.created_by')
                        ->select('roles.*','users.first_name','users.last_name')
                        ->orderBy('id','asc')
                        ->where('roles.id','!=',1)
                        ->where(function ($query) use ($organization_id) {
                            $query->where('roles.organization_id', $organization_id)
                                ->orWhereIn('roles.id', [2,3,4,5,6,7,8,9,10,11]);
                        })
                        ->get();

                return view('management.roles.index')->with(['roles'=>$roles]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('Asset Module'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $roles =  DB::table('roles')
                        ->join('users', 'users.id', '=', 'roles.created_by')
                        ->select('roles.*','users.first_name','users.last_name')
                        ->orderBy('id','asc')
                        ->where('roles.id','!=',1)
                        ->where(function ($query) use ($organization_id) {
                            $query->where('roles.organization_id', $organization_id)
                                ->orWhereIn('roles.id', [22,23,24,25,26,27,28,29,30]);
                        })
                        ->get();

                return view('management.roles.index')->with(['roles'=>$roles]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else{
            return Redirect::back()->withErrors(['error' => 'You are not authorized']);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // if(auth()->user()->can('Create Role'))
        // {
        //     $permission =  DB::table('permissions')
        //                     ->select('id','name')
        //                     ->get();

        //     $counts = DB::select("SELECT COUNT(*) AS total FROM permissions");

        //     return view('management.roles.create')->with(['counts'=>$counts,'permission'=>$permission]);
        // }
        // else{
        //     return Redirect::back()->with(['error' => 'Unauthorized !']);
        // }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $permission = $request->input('permission', []);
        $rolename = $request->input('role_name');
        $user_id = auth()->user()->id;

        $check_value = DB::select("SELECT r.name FROM roles r WHERE r.name = '$rolename'");

        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            if(sizeof($check_value) == 0)
            {
                try
                {
                    $role = Role::create([
                        'name' => $rolename,
                        'guard_name' => 'web',
                        'created_by' => $user_id
                    ]);
                    
                    $role->syncPermissions($permission);

                    $successResponse = [
                        'message'=>'Role With Permission Saved Successfuly'
                    ];

                    Session::put('message', 'New Role With Permission Saved Successful !!!');

                    return response()->json($successResponse);
                }
                catch (Exception $e){
                    
                    $errorResponse = [
                        'statusCode'=> 500,
                        'errer'=>$e->getMessage()
                    ];

                    return response()->json($errorResponse);
                }

            }else{

                $respose =[
                    'statusCode'=> 400
                ];
    
                return response()->json($respose); 
            }
        }
        else if(auth()->user()->can('Create Role'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            if(sizeof($check_value) == 0)
            {
                try
                {
                    $role = Role::create([
                        'name' => $rolename,
                        'guard_name' => 'web',
                        'organization_id' => $organization_id,
                        'created_by' => $user_id
                    ]);
                    
                    $role->syncPermissions($permission);

                    $successResponse = [
                        'message'=>'Role With Permission Saved Successfuly'
                    ];

                    Session::put('message', 'New Role With Permission Saved Successful !!!');

                    return response()->json($successResponse);
                }
                catch (Exception $e){
                    
                    $errorResponse = [
                        'statusCode'=> 500,
                        'errer'=>$e->getMessage()
                    ];

                    return response()->json($errorResponse);
                }

            }else{

                $errorResponse = [
                    'statusCode' =>400
                ];

                return response()->json($errorResponse);
            }
        }
        else{
            return Redirect::back()->withErrors(['error' => 'You are not authorized']);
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
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        if(auth()->user()->hasRole('ROLE ADMIN')){

            $roles = DB::table('roles')
                        ->join('role_has_permissions', 'role_has_permissions.role_id', '=', 'roles.id')
                        ->join('permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                        ->select('roles.id','roles.name','permissions.id as permission_id','permissions.name as permission_name')
                        ->where('roles.id',$id)
                        ->orderBy('id','asc')->get();


            $permission = DB::table('roles')
                            ->join('role_has_permissions', 'role_has_permissions.role_id', '=', 'roles.id')
                            ->join('permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                             ->select('permissions.id as permission_id','permissions.name as permission_name')
                            ->where('roles.id',$id)
                            ->orderBy('permissions.id','asc')->get();
        }
        else
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $roles = DB::table('roles')
                        ->join('role_has_permissions', 'role_has_permissions.role_id', '=', 'roles.id')
                        ->join('permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                        ->select('roles.id','roles.name','permissions.id as permission_id','permissions.name as permission_name')
                        ->where('roles.organization_id',$organization_id)
                        ->where('roles.id',$id)
                        ->orderBy('id','asc')->get();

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
                                    ->select('permissions.id as permission_id','permissions.name as permission_name')
                                    ->whereIn('permissions.id',['1', '2', '3','4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', 
                                    '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', 
                                    '41', '42','43', '44', '45', '46', '47', '48', '49', '50', '51', '52', '53', '54', '55', '56', '57', '58', '59', '60', 
                                    '61', '62','63', '64', '65', '66', '67', '68', '69', '70', '71', '72', '73', '74', '75', '76', '77', '78', '79', '80', 
                                    '81', '82', '83', '84', '85', '86','87', '88','89', '90', '91', '92', '93', '94', '95', '96', '97', '98', '99', '100', 
                                    '101', '102', '103', '104', '105', '106', '107', '108', '109','110','111','112','113','114','115','116','117','118','119','120','121','122','123','124','125','126','127','128','129','130','132','133','134','135','140', '141', '142', '143', '144', '145', '146', '147', '148', '149', '150', '151'])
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
                                    ->select('permissions.id as permission_id','permissions.name as permission_name')
                                    ->whereIn('permissions.id',['1', '2', '3', '4', '5', '6', '7', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', 
                                    '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', 
                                    '41', '42', '43', '44', '45', '46', '47', '48', '49', '50', '51', '52', '53', '54', '55', '56', '57', '58', '59', '60', '61', '62', '63', '64', '65', '66', '67', '68', '69', '70', '71', '72', '73', '74', '75', '76', '77', '78', '79', '80', '81', '82', '87', '88', '89', '90', '100', '101', '102','110', '111','112','113','114','115','116','117','118','119','120','121','122','123','124','125','126','127','128','129','130'])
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
                                    ->select('permissions.id as permission_id','permissions.name as permission_name')
                                    ->whereIn('permissions.id',['1', '2', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', 
                                    '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', 
                                    '41', '42', '51', '52', '53', '54', '55', '56', '57', '58', '59', '60', 
                                    '61', '62', '79', '80', 
                                    '81', '82', '83', '84', '85', '86','91', '92', '93', '94', '95', '96', '97', '98', '99', '100', 
                                    '101', '102', '103', '104', '105', '106', '107', '108', '109','132','133','134','135','140', '141', '142', '143', '144', '145', '146', '147', '148', '149', '150', '151'])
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
                                    ->select('permissions.id as permission_id','permissions.name as permission_name')
                                    ->whereIn('permissions.id',['1', '2', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', 
                                    '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', 
                                    '41', '42', '51', '52', '53', '54', '55', '56', '57', '58', '59', '60', 
                                    '61', '62', '79', '80', 
                                    '81', '82', '83', '84', '85', '86','91', '92', '93', '94', '95', '96', '97', '98', '99', '100', 
                                    '101', '102', '103', '104', '105', '106', '107', '108', '109','132','133','134','135','140', '141', '142', '143', '144', '145', '146', '147', '148', '149', '150', '151'])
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
                
            }
            else if(auth()->user()->can('View Permission') && auth()->user()->can('Project Module'))
            {
                try
                {
                    $permission = DB::table('permissions')
                                    ->select('permissions.id as permission_id','permissions.name as permission_name')
                                    ->whereIn('permissions.id',['1', '2', '3', '4', '5', '6', '7', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', 
                                    '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', 
                                    '41', '42', '43', '44', '45', '46', '47', '48', '49', '50', '51', '52', '53', '54', '55', '56', '57', '58', '59', '60', '61', '62', '63', '64', '65', '66', '67', '68', '69', '70', '71', '72', '73', '74', '75', '76', '77', '78', '79', '80', '81', '82', '87', '88', '89', '90', '100', '101', '102', '103','110'])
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
        }

        return response()->json([
            'statusCode' => 200,
            'role' => $roles,
            'permissions' => $permission
        ]);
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
        
        $permissions = $request->input('editPermission', []); // this is an array
        $role_name = $request->input('editRoleName'); // get role name

        dd([
            'role_name' => $role_name,
            'permissions' => $permissions,
        ]);
        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            try
            {
                $role = Role::find($id);
                $role->name  = $request->firstname;
                $role->created_by = auth()->user()->id;
                $role->update();
                
                $role->syncPermissions($permission);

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
                $role->name  = $request->firstname;
                $role->created_by = auth()->user()->id;
                $role->update();
                
                $role->syncPermissions($permission);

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
        else{
            return response()
                    ->json(['statusCode'=> 401]);
        }
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if(auth()->user()->can('Delete Role'))
        {
            try{
                $delete = Role::find($id);
                if ($delete != null) {
                    $delete->delete();

                    $successResponse = [
                        'message'=>'Role Deleted Successfuly'
                    ];

                    return response()->json($successResponse);
                }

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
            $errorResponse = [
                'statusCode'=> 401,
            ];

            return response()->json($errorResponse);
        }
    }
}
