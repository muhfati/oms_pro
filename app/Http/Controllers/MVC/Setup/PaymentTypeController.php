<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Http\Controllers\MVC\Setup\GeneralController;
use App\Models\PaymentType;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PaymentTypeImport;
use Illuminate\Support\Str;
use Exception;
use DB;

class PaymentTypeController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');

        $this->middleware('permission:View Payment Type|Create Payment Type|Create Payment Type|View Payment Type|Update Payment Type|Update Payment Type|Delete Payment Type', ['only' => ['index','create','store','show','edit','update','destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('View Payment Type'))
        {
            try
            {    
                $paymentTypes =  DB::table('payment_types')
                                    ->join('users', 'users.id', '=', 'payment_types.created_by')
                                    ->select('payment_types.*','users.first_name','users.last_name')
                                    ->get();

                return view('management.paymentType.index')->with(['paymentTypes'=>$paymentTypes]);
            }
            catch (Exception $e){
                dd($e->getMessage());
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
        $auto_id = random_int(10000, 99999);

        if(auth()->user()->can('Create Payment Type') && $request->file('upload_excel'))
        {
            try
            {
                $this->validate($request, [
                    'upload_excel' => 'mimes:xls,xlsx'
                ]);

                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new PaymentTypeImport,request()->file('upload_excel'));

                $respose =[
                    'message'=>'Payment Type Uploaded Successfuly',
                    'statusCode'=> 201
                ];

                return response()->json($respose);
            }
            catch (Exception $e)
            {
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=>$e->failures()
                ];

                return response()->json($errorResponse);
            } 
        }
        else if(auth()->user()->hasRole('ROLE ADMIN'))
        {
            $check_value = DB::select("
                        SELECT payment_type_name 
                        FROM payment_types 
                        WHERE LOWER(payment_type_name) = LOWER(?) AND organization_id = ?", 
                        [$request->paymentTypeName, $organization_id]
                    );

            if(sizeof($check_value) == 0)
            {
                try{
                    $paymentType = PaymentType::create([
                        'uuid' => Str::uuid(),
                        'payment_type_name' => $request->paymentTypeName,
                        'payment_type_code' => $request->paymentTypeCode,
                        'organization_id'=> $request->organization_id,
                        'created_by' => $user_id
                    ]);

                    $respose =[
                        'message' =>'Payment Type Inserted Successfully',
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose);
                }
                catch (Exception $e){
                    dd($e->getMessage());
                    $errorResponse = [
                        'message'=>'Internal Server Error',
                        'statusCode'=> 500,
                        'error'=>$e->getMessage()
                    ];

                    return response()->json($errorResponse);
                }
            }
            else{
                $respose =[
                    'statusCode'=> 400
                ];
                return response()->json($respose);
            }
        }
        else if(auth()->user()->can('Create Payment Type'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();
    
            $organization_id = $organizationData[0]->organization_id;
            
            $check_value = DB::select("SELECT payment_type_name FROM payment_types WHERE LOWER(payment_type_name) = LOWER('$request->paymentTypeName')");

            if(sizeof($check_value) == 0)
            {
                try{
                    $paymentType = PaymentType::create([
                        'uuid' => Str::uuid(),
                        'payment_type_name' => $request->paymentTypeName,
                        'payment_type_code' => $request->paymentTypeCode,
                        'organization_id'=> $organization_id,
                        'created_by' => $user_id
                    ]);

                    $respose =[
                        'message' =>'Payment Type Inserted Successfully',
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose);
                }
                catch (Exception $e){
                    dd($e->getMessage());
                    $errorResponse = [
                        'message'=>'Internal Server Error',
                        'statusCode'=> 500,
                        'error'=>$e->getMessage()
                    ];

                    return response()->json($errorResponse);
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
                'message'=>'Unauthorizes',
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
    public function show($payment_type_id)
    {
        if(auth()->user()->can('Delete Payment Type'))
        {
            $user_id = auth()->user()->id;
            try{
                $paymentType = PaymentType::withTrashed()->find($payment_type_id);
                $paymentType->deleted_at  = null;
                $paymentType->update();

                $successResponse = [
                    'message'=>'Payment Type unBlock Successfuly',
                    'statusCode'=> 201
                ];

                return response()->json($successResponse); 
            }
            catch (Exception $e){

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
                'message'=>'Unauthorizes',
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
    public function edit($payment_type_id)
    {
        $user_id = auth()->user()->id;
       
        if(auth()->user()->can('Update Payment Type'))
        {
            try
            {
                $paymentTypes =  DB::table('payment_types')
                                    ->select('payment_types.*')
                                    ->where('payment_types.payment_type_id',$payment_type_id)
                                    ->get();

                $successResponse = [
                    'message'=>'Payment Type Get Successfuly',
                    'statusCode'=> 200
                ];

                return response()->json([$paymentTypes,$successResponse]);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'statusCode'=> 500,
                    'error'=> $e->getMessage()
                ];

                return response()->json($errorResponse);
            }
        }
        else
        {
            $errorResponse = [
                'message'=>'Unauthorizes',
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
    public function update(Request $request, $payment_type_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Update Payment Type'))
        {
            
            $user_id = auth()->user()->id;
            try
            { 
                $paymentType = PaymentType::find($payment_type_id);
                $paymentType->payment_type_name  = $request->editPaymentTypeName;
                $paymentType->payment_type_code  = $request->editPaymentTypeCode;
                $paymentType->created_by  = $user_id;
                $paymentType->update();

                $successResponse = [
                    'message'=>'Payment Type Update Successfuly',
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
                'message'=>'Unauthorizes',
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
    public function destroy($payment_type_id)
    {
        if(auth()->user()->can('Delete Payment Type'))
        { 
            $delete = PaymentType::find($payment_type_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Payment Type Blocked Successfuly',
                'statusCode'=> 201
            ];

            return response()->json($successResponse);
        }
        else{
            $errorResponse = [
                'message'=>'Unauthorizes',
                'statusCode'=> 401,
            ];
            return response()->json($errorResponse);
        }
    }
}
