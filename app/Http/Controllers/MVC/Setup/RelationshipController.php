<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Validators\ValidationException;
use App\Models\Relationship;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\UserHierarchy;
use Illuminate\Support\Str;
use Exception;
use DB;

class RelationshipController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:View Relation|Create Relation|Create Relation|View Relation|Update Relation|Delete Relation', ['only' => ['index','create','store','show','edit','update','destroy']]);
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
                $relationships =  DB::table('relationships')
                                    ->join('users', 'users.id', '=', 'relationships.created_by')
                                    ->select('relationships.*','users.first_name','users.last_name')
                                    ->get();

                return view('management.relationship.index')->with(['relationships'=>$relationships]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Relation'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $relationships =  DB::table('relationships')
                                    ->join('users', 'users.id', '=', 'relationships.created_by')
                                    ->select('relationships.*','users.first_name','users.last_name')
                                    ->get();

                return view('management.relationship.index')->with(['relationships'=>$relationships]);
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

        if(auth()->user()->can('Create Relation') || auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $check_value = DB::select("
                        SELECT relation_name 
                        FROM relationships 
                        WHERE LOWER(relation_name) = LOWER(?) AND organization_id = ?", 
                        [$request->relationName, $organization_id]
                    );

            if(sizeof($check_value) == 0)
            {
                try
                {
                    $relationship = Relationship::create([
                        'uuid' => Str::uuid(),
                        'relation_name' => $request->relationName,
                        'relation_code' => $request->relationCode,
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
    public function show($relation_id)
    {
        if(auth()->user()->can('Delete Relation'))
        {
            $user_id = auth()->user()->id;
            try{
                $relationship = Relationship::withTrashed()->find($relation_id);
                $relationship->deleted_at  = null;
                $relationship->update();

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
    public function edit($relation_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Update Relation'))
        {
            $relationships =  DB::table('relationships')
                                ->select('relationships.relation_id','relationships.relation_name','relationships.relation_code')
                                ->where('relationships.relation_id',$relation_id)
                                ->get();

            $successResponse = [
                'statusCode'=> 200
            ];

            return response()->json([$relationships,$successResponse]);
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
    public function update(Request $request, $relation_id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Update Relation'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            try{
                $relationship = Relationship::find($relation_id);
                $relationship->relation_name  = $request->relationName;
                $relationship->relation_code  = $request->relationCode;
                $relationship->created_by  = $user_id;
                $relationship->update();
        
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
    public function destroy($relation_id)
    {
        if(auth()->user()->can('Delete Relation'))
        { 
            $delete = Relationship::find($relation_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Relation Blocked Successfuly',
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
