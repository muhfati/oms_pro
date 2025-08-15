<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\MVC\Setup\GeneralController;
use App\Models\AdminHierarchy;
use App\Models\Organization;
use App\Models\UserHierarchy;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\AdminHierarchiesImport;
use Illuminate\Support\Str;
use Exception;
use DB;

class AdminHierarchyController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');

        $this->middleware('permission:View Admin Hierarchy|Create Admin Hierarchy|Update Admin Hierarchy|Update Admin Hierarchy|Delete Admin Hierarchy', ['only' => ['index','create','store','show','edit','update','destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $adminHierarchies = DB::table('admin_hierarchies as d')
                                ->join('users', 'users.id', '=', 'd.created_by')
                                ->rightJoin('admin_hierarchies as p', 'p.parent_id', '=', 'd.admin_hierarchy_id')
                                ->join('organizations', 'organizations.organization_id', '=', 'd.organization_id')
                                ->select('p.*','users.first_name','users.middle_name','users.last_name','users.id' ,'d.admin_hierarchy_name as parent_name','organizations.organization_name')
                                ->get();
        }
        else if(auth()->user()->can('View Admin Hierarchy'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $adminHierarchies = DB::table('admin_hierarchies as d')
                                ->join('users', 'users.id', '=', 'd.created_by')
                                ->rightJoin('admin_hierarchies as p', 'p.parent_id', '=', 'd.admin_hierarchy_id')
                                ->join('organizations', 'organizations.organization_id', '=', 'd.organization_id')
                                ->select('p.*','users.first_name','users.middle_name','users.last_name','users.id' ,'d.admin_hierarchy_name as parent_name','organizations.organization_name')
                                ->where("d.organization_id",$organization_id)
                                ->get();
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized !']);
        }
        $formattedAdminHierarchies = [];
        foreach ($adminHierarchies as $parent) {
            $parent->children = $this->getChildren($parent->admin_hierarchy_id);
            $formattedAdminHierarchies[] = $parent;
        }
        return view('management.adminHierarchy.index')->with('adminHierarchies',$formattedAdminHierarchies);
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

        if(auth()->user()->can('Create Admin Hierarchy') && $request->file('upload_excel'))
        {
            try
            {
                $this->validate($request, [
                    'upload_excel' => 'mimes:xls,xlsx'
                ]);

                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new AdminHierarchiesImport,request()->file('upload_excel'));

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
        else if(auth()->user()->can('Create Admin Hierarchy'))
        {
            $user_id = auth()->user()->id;
            $organization_id = $userHierarchies[0]->organization_id;

            
            $check_value = DB::select("SELECT admin_hierarchy_name FROM admin_hierarchies WHERE LOWER(admin_hierarchy_name) = LOWER('$request->adminHierarchyName') AND organization_id = '$organization_id'");

            if(sizeof($check_value) == 0)
            {
                try
                {
                    $adminHierarchy = AdminHierarchy::create([
                        'admin_hierarchy_id' => $auto_id,
                        'uuid' => Str::uuid(),
                        'admin_hierarchy_name' => $request->adminHierarchyName,
                        'organization_id' => $request->organizationId,
                        'parent_id' => $request->parentId,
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
            }else{
                $errorResponse = [
                    'statusCode'=> 400,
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
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($admin_hierarchy_id)
    {
        if(auth()->user()->can('Delete Admin Hierarchy'))
        {
            $user_id = auth()->user()->id;
            try{
                $adminHierarchy = AdminHierarchy::withTrashed()->find($admin_hierarchy_id);
                $adminHierarchy->deleted_at  = null;
                $adminHierarchy->update();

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
            // return Redirect::back()->with(['error' => 'You are not authorized !']);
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
    public function edit($admin_hierarchy_id)
    {
        $user_id = auth()->user()->id;
        $organizations = [];
        
        $oldAdminHierarchies = DB::table('admin_hierarchies')
                                ->select('admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                ->where("admin_hierarchies.admin_hierarchy_id",$admin_hierarchy_id)
                                ->whereNull('admin_hierarchies.deleted_at')
                                ->get();

        if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $adminHierarchies = DB::table('admin_hierarchies')
                                ->select('admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                ->whereNull('admin_hierarchies.parent_id')
                                ->whereNull('admin_hierarchies.deleted_at')
                                ->get();

            $organizations = DB::table('organizations')
                                ->select('organizations.organization_id','organizations.organization_name')
                                ->whereNull('organizations.deleted_at')
                                ->get();

            $successResponse = [
                'statusCode'=> 200
            ];

            return response()->json([$oldAdminHierarchies,$adminHierarchies,$organizations,$successResponse]);
        }
        else if(auth()->user()->can('Update Admin Hierarchy'))
        {
            $userHierarchies = DB::table('user_hierarchies')
                                ->select('user_hierarchies.organization_id','user_hierarchies.working_station_id')
                                ->where('user_hierarchies.user_id',$user_id)
                                ->get();

            if(sizeof($userHierarchies) == 0){
                return Redirect::back()->with(['error' => 'Unauthorized !']);
            }

            $organization_id = $userHierarchies[0]->organization_id;
            
            $adminHierarchies = DB::table('admin_hierarchies')
                                    ->select('admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull('admin_hierarchies.parent_id')
                                    ->whereNull('admin_hierarchies.deleted_at')
                                    ->get();

            $successResponse = [
                'statusCode'=> 200
            ];

            return response()->json([$oldAdminHierarchies,$adminHierarchies,$organizations,$successResponse]);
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
    public function update(Request $request, $admin_hierarchy_id)
    {
        // $user_id = auth()->user()->id;
        // $auto_id = random_int(10000, 99999).time();

        // if(auth()->user()->hasRole('ROLE ADMIN'))
        // {
        //     $this->validate($request, [
        //         'admin_hierarchy_name' => 'required'
        //     ]);

        //     try
        //     {
        //         $adminHierarchy = AdminHierarchy::find($admin_hierarchy_id);
        //         $adminHierarchy->admin_hierarchy_name  = $request->input('admin_hierarchy_name');
        //         $adminHierarchy->parent_id = $request->input('parent_id');
        //         $adminHierarchy->organization_id  = $request->input('organization_id');
        //         $adminHierarchy->created_by  = $user_id;
        //         $adminHierarchy->update();

        //         return redirect('adminHierarchy')->with('message','Admin hierarchies updated successfully !');
        //     }
        //     catch (Exception $e){
        //         return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
        //     } 
        // }
        // else if(auth()->user()->can('Update Admin Hierarchy'))
        // {
        //     $this->validate($request, [
        //         'admin_hierarchy_name' => 'required'
        //     ]);

        //     $userHierarchies = DB::table('user_hierarchies')
        //                         ->select('user_hierarchies.organization_id','user_hierarchies.working_station_id')
        //                         ->where('user_hierarchies.user_id',$user_id)
        //                         ->get();

        //     if(sizeof($userHierarchies) == 0){
        //         return Redirect::back()->with(['error' => 'Unauthorized !']);
        //     }

        //     $organization_id = $userHierarchies[0]->organization_id;

        //     try{
        //         $adminHierarchy = AdminHierarchy::find($admin_hierarchy_id);
        //         $adminHierarchy->admin_hierarchy_name  = $request->input('admin_hierarchy_name');
        //         $adminHierarchy->parent_id = $request->input('parent_id');
        //         $adminHierarchy->update();
        
        //         return redirect('adminHierarchy')->with('message','Admin hierarchies updated successfully !');
        //     }
        //     catch (Exception $e){
        //         return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
        //     } 
        // }else{
        //     return Redirect::back()->with(['error' => 'You are not authorized !']);
        // }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($admin_hierarchy_id)
    {
        if(auth()->user()->can('Delete Admin Hierarchy'))
        {
            try{
                $delete = AdminHierarchy::find($admin_hierarchy_id);
                if ($delete != null) {
                    $delete->delete();

                    $successResponse = [
                        'statusCode'=> 201
                    ];

                    return response()->json($successResponse);
                }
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
                'statusCode'=> 401,
            ];

            return response()->json($errorResponse);
        }
    }

    private function getChildren($parentId)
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

        return $grandChildrenHierarchy;
    }

    private function getGrandChildren($parentId)
    {
        $children = DB::table('admin_hierarchies')
                    ->select('admin_hierarchies.*')
                    ->where('parent_id', $parentId)
                    ->get();

        return $children;
    }
}
