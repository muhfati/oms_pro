<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Validators\ValidationException;
use App\Models\Advertisement;
use App\Models\AdvertisementProgram;
use App\Models\AdverPosition;
use Illuminate\Support\Str;
use Exception;
use DB;

class AdvertisementController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:View Advertisement|Create Advertisement|Create Advertisement|View Advertisement|Update Advertisement|Delete Advertisement', ['only' => ['index','create','store','show','edit','update','destroy']]);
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
                $advertisements =  DB::table('advertisements')
                                    ->join('users', 'users.id', '=', 'advertisements.created_by')
                                    ->join('organizations', 'organizations.organization_id', '=', 'advertisements.organization_id')
                                    ->select('advertisements.*','users.first_name','users.last_name','organizations.organization_name')
                                    ->get();

                return view('management.advertisement.index')->with(['advertisements'=>$advertisements]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Advertisement'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $advertisements =  DB::table('advertisements')
                                    ->join('users', 'users.id', '=', 'advertisements.created_by')
                                    ->join('organizations', 'organizations.organization_id', '=', 'advertisements.organization_id')
                                    ->select('advertisements.*','users.first_name','users.last_name','organizations.organization_name')
                                    ->where('advertisements.organization_id',$organization_id)
                                    ->get();

                return view('management.advertisement.index')->with(['advertisements'=>$advertisements]);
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

        if(auth()->user()->can('Create Advertisement') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $check_value = DB::select("
                        SELECT advertisement_name 
                        FROM advertisements 
                        WHERE LOWER(advertisement_name) = LOWER(?) AND organization_id = ?", 
                        [$request->advertisementName, $organization_id]
                    );

            if(sizeof($check_value) == 0)
            {
                if($request->isTraining == "No"){
                    $isTraining = false;
                }else{
                    $isTraining = true;

                }
                try
                {
                    $advertisement = Advertisement::create([
                        'uuid' => Str::uuid(),
                        'advertisement_name' => $request->advertisementName,
                        'description' => $request->description,
                        'start_date' => $request->startDate,
                        'expire_date' => $request->expireDate,
                        'working_status' => $request->selectWorkingStatus,
                        'minimum_experience' => $request->workExperience,
                        'admin_hierarchy_id' => $request->selectWorkingArea,
                        'special_consideration' => $request->selectConsideration,
                        'is_training' => false,
                        'is_published' => false,
                        'organization_id' => $organization_id ,
                        'created_by' => $user_id
                    ]);
                        
                    AdverPosition::create([
                        'uuid' => Str::uuid(),
                        'position_name' => $request->positionName,
                        'advertisement_id' => $advertisement->advertisement_id,
                        'created_by' => $user_id
                    ]);

                    foreach ($request->selected_program_id as $value) 
                    {
                        AdvertisementProgram::create([
                            'uuid' => Str::uuid(),
                            'programs_id' => $value,
                            'advertisement_id' => $advertisement->advertisement_id,
                            'created_by' => $user_id
                        ]);
                    }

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
    public function show($advertisement_id)
    {
        if(auth()->user()->can('Delete Advertisement'))
        {
            $user_id = auth()->user()->id;
            try{
                $program = Advertisement::withTrashed()->find($advertisement_id);
                $program->deleted_at  = null;
                $program->update();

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
    public function edit($advertisement_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Update Advertisement'))
        {

            $advertisements =  DB::table('advertisements')
                                ->join('advertisement_programs', 'advertisement_programs.advertisement_id', '=', 'advertisements.advertisement_id')
                                ->join('programs', 'programs.programs_id', '=', 'advertisement_programs.programs_id')
                                ->join('adver_positions', 'adver_positions.advertisement_id', '=', 'advertisements.advertisement_id')
                                ->leftJoin('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'advertisements.admin_hierarchy_id')
                                ->select('advertisement_programs.programs_id','programs.program_name','advertisements.*','adver_positions.position_name','admin_hierarchies.admin_hierarchy_name')
                                ->where('advertisement_programs.advertisement_id',$advertisement_id)
                                ->get();

            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organizationId = $organizationData[0]->organization_id;
    
            $adminHierarchies = DB::table('admin_hierarchies')
                                ->select('admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                ->where("admin_hierarchies.is_working_area",true)
                                ->where("admin_hierarchies.organization_id",$organizationId)
                                ->whereNull("admin_hierarchies.deleted_at")
                                ->get(); 

            $successResponse = [
                'statusCode'=> 200
            ];

            return response()->json([$advertisements,$successResponse,$adminHierarchies]);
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
    public function update(Request $request, $advertisement_id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Update Advertisement'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            try{
                $advertisement = Advertisement::find($advertisement_id);
                $advertisement->advertisement_name  = $request->editAdvertisementName;
                $advertisement->description  = $request->editDescription;
                $advertisement->start_date  = $request->editStartDate;
                $advertisement->expire_date  = $request->editExpireDate;
                $advertisement->working_status  = $request->editSelectWorkingStatus;
                $advertisement->minimum_experience  = $request->editWorkExperience;
                $advertisement->special_consideration  = $request->editSelectConsideration;
                $advertisement->admin_hierarchy_id  = $request->editSelectWorkingArea;
                $advertisement->is_training  = $request->isTrainingEdit;
                // $advertisement->is_published  = $isPublished;
                $advertisement->created_by  = $user_id;
                $advertisement->update();

                 DB::table('advertisement_programs')
                    ->where('advertisement_id', $advertisement_id)
                    ->whereNull('deleted_at')
                    ->update([
                        'deleted_at' => \Carbon\Carbon::now(),
                    ]);   

                DB::table('adver_positions')
                    ->where('advertisement_id', $advertisement_id)
                    ->whereNull('deleted_at')
                    ->update([
                        'deleted_at' => \Carbon\Carbon::now(),
                    ]);   

                AdverPosition::create([
                    'uuid' => Str::uuid(),
                    'position_name' => $request->editPositionName,
                    'advertisement_id' => $advertisement_id,
                    'created_by' => $user_id
                ]);

                foreach ($request->selected_program_id_edit as $value) 
                {
                    AdvertisementProgram::create([
                        'uuid' => Str::uuid(),
                        'programs_id' => $value,
                        'advertisement_id' => $advertisement_id,
                        'created_by' => $user_id
                    ]);
                }
        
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
    public function destroy($advertisement_id)
    {
        if(auth()->user()->can('Delete Advertisement'))
        { 
            $delete = Advertisement::find($advertisement_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Advertisement Blocked Successfuly',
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
