<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Validators\ValidationException;
use App\Models\FundSource;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\FundSourceImport;
use App\Models\UserHierarchy;
use Illuminate\Support\Str;
use Exception;
use DB;

class FundSourceController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:View Fund Source|Create Fund Source|Create Fund Source|View Fund Source|Update Fund Source|Delete Fund Source', ['only' => ['index','create','store','show','edit','update','destroy']]);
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
                $fundSources =  DB::table('fund_sources')
                                    ->join('users', 'users.id', '=', 'fund_sources.created_by')
                                    ->join('organizations', 'organizations.organization_id', '=', 'fund_sources.organization_id')
                                    ->join('fund_source_types', 'fund_source_types.fund_source_type_id', '=', 'fund_sources.fund_source_type_id')
                                    ->select('fund_sources.*','users.first_name','users.last_name','organizations.organization_name','fund_source_types.type_name')
                                    ->get();

                return view('management.fundSource.index')->with(['fundSources'=>$fundSources]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Fund Source'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $fundSources =  DB::table('fund_sources')
                                    ->join('users', 'users.id', '=', 'fund_sources.created_by')
                                    ->join('organizations', 'organizations.organization_id', '=', 'fund_sources.organization_id')
                                    ->join('fund_source_types', 'fund_source_types.fund_source_type_id', '=', 'fund_sources.fund_source_type_id')
                                    ->select('fund_sources.*','users.first_name','users.last_name','organizations.organization_name','fund_source_types.type_name')
                                    ->where('fund_sources.organization_id',$organization_id)
                                    ->get();

                return view('management.fundSource.index')->with(['fundSources'=>$fundSources]);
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

        if(auth()->user()->can('Create Fund Source') && $request->file('upload_excel'))
        {
            try
            {
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new fundSourceImport,request()->file('upload_excel'));

                $respose =[
                    'statusCode'=> 201
                ];

                return response()->json($respose);
            }
            catch (ValidationException $e) {
                $failures = $e->failures();
                $errorResponse = [
                    'statusCode' => 422,
                    'errors' => [],
                ];
            
                foreach ($failures as $failure) {
                    $errorResponse['errors'][] = [
                        'row' => $failure->row(),          // Row number with error
                        'attribute' => $failure->attribute(), // Column name
                        'errors' => $failure->errors(),    // Error messages
                    ];
                }
            
                return response()->json($errorResponse);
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
        else if(auth()->user()->can('Create Fund Source') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

             $check_value = DB::select("
                        SELECT source_name 
                        FROM fund_sources 
                        WHERE LOWER(source_name) = LOWER(?) AND organization_id = ?", 
                        [$request->fundSourceName, $organization_id]
                    );

            if(sizeof($check_value) == 0 && $request->file('fund_source_logo'))
            {
                $fund_source_logo = $request->file('fund_source_logo');
    
                $file_name = ($fund_source_logo)->getClientOriginalName();
                $temp = explode(".", $file_name);
                $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                $fund_source_logo->move(public_path("uploads/fundSourceLogo/"), $newfilename);
                
                try
                {
                    $fundSource = FundSource::create([
                        'uuid' => Str::uuid(),
                        'source_name' => $request->input('fundSourceName'),
                        'source_email' => $request->input('fundSourceEmail'),
                        'source_phone_number' => $request->input('sourcePhoneNumber'),
                        'fund_source_type_id' => $request->input('selectFundSourceTypeName'),
                        'organization_id' => $organization_id,
                        'fund_source_logo' => $newfilename,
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
            }
            else if(sizeof($check_value) == 0 && !$request->file('fund_source_logo'))
            {
                try
                {
                    $fundSource = FundSource::create([
                        'uuid' => Str::uuid(),
                        'source_name' => $request->input('fundSourceName'),
                        'source_email' => $request->input('fundSourceEmail'),
                        'source_phone_number' => $request->input('sourcePhoneNumber'),
                        'fund_source_type_id' => $request->input('selectFundSourceTypeName'),
                        'organization_id' => $organization_id,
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
    public function show($fund_source_id)
    {
        if(auth()->user()->can('Delete Fund Source'))
        {
            $user_id = auth()->user()->id;
            try{
                $fundSource = FundSource::withTrashed()->find($fund_source_id);
                $fundSource->deleted_at  = null;
                $fundSource->update();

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
    public function edit($fund_source_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Update Fund Source'))
        {
            $fundSourceTypes =  DB::table('fund_source_types')
                                ->select('fund_source_types.fund_source_type_id','fund_source_types.type_name')
                                ->get();

            $fundSources =  DB::table('fund_sources')
                                ->join('fund_source_types', 'fund_source_types.fund_source_type_id', '=', 'fund_sources.fund_source_type_id')
                                ->select('fund_sources.*','fund_source_types.type_name')
                                ->where('fund_sources.fund_source_id',$fund_source_id)
                                ->get();

            $successResponse = [
                'statusCode'=> 200
            ];

            return response()->json([$fundSources,$fundSourceTypes,$successResponse]);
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
    public function update(Request $request, $fund_source_id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Update Fund Source'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            if($request->file('fund_source_logo'))
            {
                $fund_source_logo = $request->file('fund_source_logo');
    
                $file_name = ($fund_source_logo)->getClientOriginalName();
                $temp = explode(".", $file_name);
                $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                $fund_source_logo->move(public_path("uploads/fundSourceLogo/"), $newfilename);
                
                try{
                    $fundSource = FundSource::find($fund_source_id);
                    $fundSource->source_name  = $request->sourceName;
                    $fundSource->source_email  = $request->sourceEmail;
                    $fundSource->source_phone_number  = $request->sourcePhoneNumber;
                    $fundSource->fund_source_type_id  = $request->selectFundSourceTypeName;
                    $fundSource->fund_source_logo  = $newfilename;
                    $fundSource->created_by  = $user_id;
                    $fundSource->update();
            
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

                 try{
                    $fundSource = FundSource::find($fund_source_id);
                    $fundSource->source_name  = $request->sourceName;
                    $fundSource->source_email  = $request->sourceEmail;
                    $fundSource->source_phone_number  = $request->sourcePhoneNumber;
                    $fundSource->fund_source_type_id  = $request->selectFundSourceTypeName;
                    $fundSource->created_by  = $user_id;
                    $fundSource->update();
            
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
    public function destroy($fund_source_id)
    {
        if(auth()->user()->can('Delete Fund Source'))
        { 
            $delete = FundSource::find($fund_source_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Fund Source Blocked Successfuly',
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
