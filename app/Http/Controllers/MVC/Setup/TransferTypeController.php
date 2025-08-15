<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\TransferType;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Exception;
use DB;

class TransferTypeController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');

        $this->middleware('permission:View Transfer Type|Create Transfer Type|Create Transfer Type|View Transfer Type|Update Transfer Type|Delete Transfer Type', ['only' => ['index','create','store','show','edit','update','destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user_id = auth()->user()->id;
        if(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('View Transfer Type'))
        {
            try
            {    
                $organizationDetails = new GeneralController();
                $organizationData =  $organizationDetails->getUserOrganizationDetails();

                $organization_id = $organizationData[0]->organization_id;

                $transferTypes =  DB::table('transfer_types')
                                    ->join('users', 'users.id', '=', 'transfer_types.created_by')
                                    ->select('transfer_types.*','users.first_name','users.last_name')
                                    ->where('transfer_types.organization_id',$organization_id)
                                    ->get();

                return view('management.transferType.index')->with(['transferTypes'=>$transferTypes]);
            }
            catch (Exception $e)
            {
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
        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;

        if(auth()->user()->can('Create Transfer Type') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $check_value = DB::select("
                        SELECT transfer_type_name 
                        FROM transfer_types 
                        WHERE LOWER(transfer_type_name) = LOWER(?) AND organization_id = ?", 
                        [$request->transferTypeName, $organization_id]
                    );

            if(sizeof($check_value) == 0)
            {
                try
                {
                    $transferType = TransferType::create([
                        'uuid' => Str::uuid(),
                        'transfer_type_name' => $request->transferTypeName,
                        'transfer_type_code' => $request->transferTypeCode,
                        'organization_id' => $organization_id,
                        'created_by' => $user_id
                    ]);
            
                    $respose =[
                        'message'=> 'Transfer Type Inserted Successfully',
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
    public function show($transfer_type_id)
    {
        if(auth()->user()->can('Delete Transfer Type'))
        {
            $user_id = auth()->user()->id;
            try{
                $TransferType = TransferType::withTrashed()->find($transfer_type_id);
                $TransferType->deleted_at  = null;
                $TransferType->update();

                $successResponse = [
                    'message'=>'Transfer Type unBlock Successfuly',
                    'statusCode'=> 201
                ];

                return response()->json($successResponse); 
            }
            catch (Exception $e)
            {
                $errorResponse = [
                   'message'=>'Transfer Type Server Error',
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
    public function edit($transfer_type_id)
    {
        $user_id = auth()->user()->id;
        $organizations = [];

        if(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('Update Transfer Type'))
        {
            $transferType =  DB::table('transfer_types')
                                ->select('transfer_types.*')
                                ->where('transfer_types.transfer_type_id',$transfer_type_id)
                                ->get();

            $successResponse = [
                'message'=>'Transfer Type Get Successfuly',
                'statusCode'=> 200
            ];

            return response()->json([$transferType,$successResponse]);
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
    public function update(Request $request, $transfer_type_id)
    {
        $user_id = auth()->user()->id;

        if(!auth()->user()->hasRole('ROLE ADMIN') && auth()->user()->can('Update Transfer Type'))
        {
            try
            {
                $transferType = TransferType::find($transfer_type_id);
                $transferType->transfer_type_name = $request->transferTypeName;
                $transferType->transfer_type_code = $request->transferTypeCode;
                $transferType->created_by = $user_id;
                $transferType->update();

                $successResponse = [
                    'message'=>'Transfer Type Update Successfuly',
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
    public function destroy($transfer_type_id)
    {
        if(auth()->user()->can('Delete Transfer Type'))
        { 
            $delete = TransferType::find($transfer_type_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Transfer Type Blocked Successfuly',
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
