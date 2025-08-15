<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\Bank;
use App\Models\UserHierarchy;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\BankImport;
use Illuminate\Support\Str;
use Exception;
use DB;

class BankController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:View Bank|Create Bank|Create Bank|View Bank|Update Bank|Delete Bank', ['only' => ['index','create','store','show','edit','update','destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user_id = auth()->user()->id;
        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('View Bank'))
        {
            try
            {    
                $banks = DB::table('banks as d')
                                ->join('users', 'users.id', '=', 'd.created_by')
                                ->rightJoin('banks as p', 'p.parent_id', '=', 'd.bank_id')
                                ->join('geographical_locations', 'geographical_locations.location_id', '=', 'p.location_id')
                                ->select('p.*','users.first_name','users.middle_name','users.last_name','d.bank_name as parent_name','geographical_locations.location_name','geographical_locations.location_id')
                                ->get();

                return view('management.bank.index')->with(['banks'=>$banks]);
            }
            catch (Exception $e){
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

        if(auth()->user()->hasRole('ROLE ADMIN') && $request->upload_excel){

            $data = Validator::make($request->all(),[
                'upload_excel' => 'mimes:xls,xlsx,csv'
            ]);

            if($data->fails()){
                return response()->json($data->errors());
            }

            try{
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new BankImport,request()->file('upload_excel'));

                $respose =[
                    'message'=> 'Bank Inserted Successfully',
                    'statusCode'=> 201
                ];
                return response()->json($respose);
            }
            catch (Exception $e)
            {
                return response()
                    ->json(['message' => $e->getMessage(),'statusCode'=> 500]);
            }

        }
        else if(auth()->user()->can('Create Bank'))
        {
             $check_value = DB::select("
                        SELECT bank_name 
                        FROM banks 
                        WHERE LOWER(bank_name) = LOWER(?)", 
                        [$request->bankName]
                    );

            if(sizeof($check_value) == 0)
            {
                try
                {
                    $bank = Bank::create([
                        'uuid' => Str::uuid(),
                        'bank_name' => $request->bankName,
                        'abraviation' => $request->bankAbraviation,
                        'bank_email' => $request->bankEmail,
                        'bank_phone_no' => $request->bankPhoneNo,
                        'location_id' => $request->bankAddress,
                        'parent_id' => $request->selectparentName,
                        'created_by' => $user_id
                    ]);
            
                    $respose =[
                        'statusCode'=> 201
                    ];
                    return response()->json($respose);
                }
                catch (Exception $e){
                    return response()
                        ->json(['message' => $e->getMessage(),'statusCode'=> 500]);
                } 
            }else{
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
    public function show($bank_id)
    {
        if(auth()->user()->can('Delete Bank'))
        {
            $user_id = auth()->user()->id;
            try{
                $bank = Bank::withTrashed()->find($bank_id);
                $bank->deleted_at  = null;
                $bank->update();

                $successResponse = [
                    'message'=>'Bank unBlock Successfuly',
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
    public function edit($bank_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Update Bank'))
        {
            $banks =  DB::table('banks')
                        ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'banks.location_id')
                        ->select('banks.*','geographical_locations.location_name','geographical_locations.parent_id','geographical_locations.lable')
                        ->where('banks.bank_id',$bank_id)
                        ->get();

            $districts = DB::select("SELECT d.location_id as district_id, d.lable 
                                        FROM geographical_locations z
                                        JOIN geographical_locations r ON r.parent_id = z.location_id
                                        JOIN geographical_locations d ON d.parent_id = r.location_id
                                        WHERE d.parent_id BETWEEN '100003' AND '100007'");

            $geographicalLocations = DB::select("
                                    SELECT s.location_id, s.lable FROM geographical_locations z
                                    JOIN geographical_locations r ON r.parent_id = z.location_id
                                    JOIN geographical_locations d ON d.parent_id = r.location_id
                                    JOIN geographical_locations s ON s.parent_id = d.location_id
                                    WHERE s.parent_id = ?", [$banks[0]->parent_id]);

            $parentBanks =  DB::table('banks')
                        ->select('banks.*')
                        ->whereNull('banks.parent_id')
                        ->get();

            $successResponse = [
                'message'=>'Bank Get Successfuly',
                'statusCode'=> 200
            ];

            return response()->json([$banks,$parentBanks,$successResponse,$districts,$geographicalLocations]);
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
    public function update(Request $request, $bank_id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Update Bank'))
        {
            try
            {
                $bank = Bank::find($bank_id);
                $bank->bank_name = $request->bankName;
                $bank->abraviation = $request->bankAbraviation;
                $bank->bank_email = $request->bankEmail;
                $bank->bank_phone_no  = $request->bankPhoneNo;
                $bank->location_id = $request->bankAddress;
                $bank->parent_id = $request->selectparentName;
                $bank->created_by = $user_id;
                $bank->update();

                $successResponse = [
                    'message'=>'Bank Update Successfuly',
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
    public function destroy($bank_id)
    {
        if(auth()->user()->can('Delete Bank'))
        { 
            $delete = Bank::find($bank_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Bank Blocked Successfuly',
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
