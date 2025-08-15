<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Validators\ValidationException;
use App\Models\Training;
use App\Models\TrainingProgram;
use Illuminate\Support\Str;
use Exception;
use DB;

class TrainingController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        // $this->middleware('permission:View Training|Create Training|Create Training|View Training|Update Training|Delete Training', ['only' => ['index','create','store','show','edit','update','destroy']]);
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
                $trainings =  DB::table('trainings')
                                    ->join('users', 'users.id', '=', 'trainings.created_by')
                                    ->join('organizations', 'organizations.organization_id', '=', 'trainings.organization_id')
                                    ->select('trainings.*','users.first_name','users.last_name','organizations.organization_name')
                                    ->get();

                return view('management.training.index')->with(['trainings'=>$trainings]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Training') || auth()->user()->can('View Project'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                $trainings =  DB::table('trainings')
                                    ->join('users', 'users.id', '=', 'trainings.created_by')
                                    ->join('organizations', 'organizations.organization_id', '=', 'trainings.organization_id')
                                    ->select('trainings.*','users.first_name','users.last_name','organizations.organization_name')
                                    ->where('trainings.organization_id',$organization_id)
                                    ->get();

                return view('management.training.index')->with(['trainings'=>$trainings]);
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

        if((auth()->user()->can('Create Training') || auth()->user()->can('Create Project')) && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $check_value = DB::select("
                        SELECT training_name 
                        FROM trainings 
                        WHERE LOWER(training_name) = LOWER(?) AND organization_id = ?", 
                        [$request->trainingName, $organization_id]
                    );

            if(sizeof($check_value) == 0)
            {
                try
                {
                    $training = Training::create([
                        'uuid' => Str::uuid(),
                        'training_name' => $request->trainingName,
                        'training_hall' => $request->trainingHall,
                        'start_date' => $request->startDate,
                        'expire_date' => $request->expireDate,
                        'special_consideration' => $request->selectConsideration,
                        'description' => $request->description,
                        'is_training' => true,
                        'is_published' => false,
                        'organization_id' => $organization_id ,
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
    public function show($training_id)
    {
        if(auth()->user()->can('Delete Training') || auth()->user()->can('Delete Project'))
        {
            $user_id = auth()->user()->id;
            try{
                $program = Training::withTrashed()->find($training_id);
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
    public function edit($training_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->can('Update Training') || auth()->user()->can('Update Project'))
        {

            $trainings =  DB::table('trainings')
                            ->select('trainings.*')
                            ->where('trainings.training_id',$training_id)
                            ->get();

            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organizationId = $organizationData[0]->organization_id;
    
            $successResponse = [
                'statusCode'=> 200
            ];

            return response()->json([$trainings,$successResponse]);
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
    public function update(Request $request, $training_id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Update Training') || auth()->user()->can('Update Project'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();
            try{
                $training = Training::find($training_id);
                $training->training_name  = $request->editTrainingName;
                $training->training_hall  = $request->editTrainingHall;
                $training->start_date  = $request->editStartDate;
                $training->expire_date  = $request->editExpireDate;
                $training->special_consideration  = $request->editSelectConsideration;
                $training->organization_id  = $organizationData[0]->organization_id;
                $training->description  = $request->editDescription;
                $training->created_by  = $user_id;
                $training->update();
        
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
    public function destroy($training_id)
    {
        if(auth()->user()->can('Delete Training') || auth()->user()->can('Delete Project'))
        { 
            $delete = Training::find($training_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Training Blocked Successfuly',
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
