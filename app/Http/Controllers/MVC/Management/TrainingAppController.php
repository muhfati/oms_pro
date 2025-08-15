<?php

namespace App\Http\Controllers\MVC\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Enums\Status;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\ApplicantAdvertisement;
use App\Models\ApplicantTraining;
use Illuminate\Support\Str;
use Exception;
use Carbon\Carbon;
use DB;

class TrainingAppController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        // $this->middleware('permission:View Project|Create Project|Create Project|View Bank|Update Bank|Delete Bank', ['only' => ['index','store','create','show','edit','update','destroy']]);

    }

    public function getTrainingRequest()
    {
        $search = 0;
        if(auth()->user()->can('Create Training') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();
            $organization_id = $organizationData[0]->organization_id;
        }
        return view('management.training.trainingRequest')->with(['trainings'=>[],'search'=>$search]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showTrainingRequest(Request $request)
    {
        $status_name = $request->input('status_name');
        if(empty($status_name)){
            $status_name = '00000';
            return redirect()->action(
                [TrainingAppController::class, 'viewFilterTrainingRequest'],[$status_name]
            );
        }else{
            return redirect()->action(
                [TrainingAppController::class, 'viewFilterTrainingRequest'], [$status_name]
            );
        } 
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewFilterTrainingRequest($status_name)
    {
        if(auth()->user()->can('Create Training') || auth()->user()->can('Create Project'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {  
                if ($status_name == 'SUBMITTED') {
                    $trainings = DB::table('trainings')
                        ->join('applicant_trainings', 'applicant_trainings.training_id', '=', 'trainings.training_id')
                        ->select(
                            'trainings.uuid',
                            'trainings.training_id',
                            'trainings.training_name',
                            'trainings.training_hall',
                            'trainings.start_date',
                            'trainings.expire_date',
                            'trainings.is_training',
                            'trainings.deleted_at',
                            'applicant_trainings.app_status'
                        )
                        ->where('trainings.organization_id', $organization_id)
                        ->whereNull('applicant_trainings.deleted_at')
                        ->whereNull('trainings.deleted_at')
                        ->whereNotIn('applicant_trainings.training_id', function ($query) use ($status_name) {
                            $query->select('training_id')
                                ->from('applicant_trainings')
                                ->where('app_status', '!=', $status_name)
                                ->whereNull('deleted_at');
                        })
                        ->where('applicant_trainings.app_status', $status_name)
                        ->get();

                } else {
                    $trainings = DB::table('trainings')
                        ->join('applicant_trainings', 'applicant_trainings.training_id', '=', 'trainings.training_id')
                        ->select(
                            'trainings.uuid',
                            'trainings.training_id',
                            'trainings.training_name',
                            'trainings.training_hall',
                            'trainings.start_date',
                            'trainings.expire_date',
                            'trainings.is_training',
                            'trainings.deleted_at',
                            'applicant_trainings.app_status'
                        )
                        ->where('trainings.organization_id', $organization_id)
                        ->where('applicant_trainings.app_status', $status_name)
                        ->whereNull('applicant_trainings.deleted_at')
                        ->whereNull('trainings.deleted_at')
                        ->get();
                }
                                    
                $response = [
                    'statusCode'=> 200
                ];

                return view('management.training.trainingRequest')->with(['trainings'=>$trainings,'search'=>1]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized']);
        }
    }

    public function viewTrainingMore($training_id)
    {              
        if(auth()->user()->can('View Training') || auth()->user()->can('View Project'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            {  
                $organization = DB::table('organizations')
                            ->leftJoin('geographical_locations', 'geographical_locations.location_id', '=', 'organizations.location_id')
                            ->select('organizations.*','geographical_locations.location_name')
                            ->whereNull('organizations.deleted_at')
                            ->where('organizations.organization_id', $organization_id)
                            ->get();

                $trainings =  DB::table('trainings')
                                    ->select('trainings.training_id','trainings.training_name','trainings.start_date','trainings.expire_date','trainings.is_training','trainings.special_consideration','trainings.training_hall')
                                    ->where('trainings.training_id',$training_id)
                                    ->whereNull('trainings.deleted_at')
                                    ->get();

                $applicationRequest =  DB::table('applicant_trainings')
                                        ->join('applicants', 'applicants.applicant_id', '=', 'applicant_trainings.applicant_id')
                                        ->join('trainings', 'trainings.training_id', '=', 'applicant_trainings.training_id')
                                        ->select('applicant_trainings.uuid','applicant_trainings.training_id','trainings.training_name','applicants.first_name','applicants.middle_name','applicants.last_name','applicants.phone_no','applicants.email','applicant_trainings.app_status')
                                        ->where('applicant_trainings.training_id',$training_id)
                                        ->whereNull('applicant_trainings.deleted_at')
                                        ->get();

                return response()->json([
                    'trainings' => $trainings,
                    'applicationRequest' => $applicationRequest,
                    'organization' =>$organization,
                    'statusCode' => 200
                ]);
                
            }
            catch (Exception $e){ 
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else{
             
            return Redirect::back()->with(['error' => 'You are not authorized']);
        }
    }

    public function allTrainingByUUid($training_id)
    {              
        if(auth()->user()->can('View Training') || auth()->user()->can('View Project'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            {  
                $trainings =  DB::table('trainings')
                                    ->join('applicant_trainings', 'applicant_trainings.training_id', '=', 'trainings.training_id')
                                    ->select('trainings.training_id','trainings.training_hall','trainings.training_name','trainings.start_date','trainings.expire_date','trainings.is_training','applicant_trainings.app_status')
                                    ->where('trainings.uuid',$training_id)
                                    ->whereNull('trainings.deleted_at')
                                    ->get();

                $trainingId = $trainings[0]->training_id;

                $applicationRequest =  DB::table('applicant_trainings')
                                        ->join('applicants', 'applicants.applicant_id', '=', 'applicant_trainings.applicant_id')
                                        ->join('applicant_training_attachments', 'applicant_training_attachments.applicant_id', '=', 'applicant_trainings.applicant_id')
                                        ->select('applicant_trainings.uuid','applicant_trainings.training_id','applicants.first_name','applicants.middle_name','applicants.last_name','applicants.phone_no','applicants.email','applicants.place_of_birth','applicant_trainings.app_status','applicant_training_attachments.app_file_name','applicants.applicant_id','applicants.date_of_birth','applicant_trainings.applicant_training_id')
                                        ->where('applicant_trainings.training_id',$trainingId)
                                        ->where('applicant_training_attachments.training_id',$trainingId)
                                        ->whereNull('applicant_trainings.deleted_at')
                                        ->get();

                return view('management.training.allTrainingRequest')->with(
                    [
                        'trainings' => $trainings,
                        'applicationRequest' => $applicationRequest,
                        'appAdverStatus' =>$applicationRequest[0]->app_status

                    ]);
                
            }
            catch (Exception $e){ 
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else{
             
            return Redirect::back()->with(['error' => 'You are not authorized']);
        }
    }

    public function getApplicanByTrainingId($training_id)
    {              
        if(auth()->user()->can('View Advertisement'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            { 
                $applicationRequest =  DB::table('applicant_trainings')
                                        ->join('applicants', 'applicants.applicant_id', '=', 'applicant_trainings.applicant_id')
                                        ->select('applicant_trainings.uuid','applicant_trainings.training_id','applicants.first_name','applicants.middle_name','applicants.last_name','applicants.phone_no','applicants.applicant_id')
                                        ->where('applicant_trainings.training_id',$training_id)
                                        ->whereNull('applicant_trainings.deleted_at')
                                        ->get();

                $trainings =  DB::table('trainings')
                                    ->select('trainings.training_id','trainings.training_name','trainings.start_date','trainings.expire_date','trainings.is_training')
                                    ->where('trainings.training_id',$training_id)
                                    ->whereNull('trainings.deleted_at')
                                    ->get();

               return response()->json([$applicationRequest,$trainings]);
            }
            catch (Exception $e){ 
                return response()
                ->json(['message' => $e->getMessage(),'statusCode'=> 404]);
            }
        }
        else{
             
            return response()
                ->json(['message' => 'You are not authorized','statusCode'=> 401]);
        }
    }

    public function getAppByIdAndAppTrainingId(Request $request)
    {              
        if(auth()->user()->can('View Training'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            { 
                $applicantDetails =  DB::table('applicant_trainings')
                                        ->join('trainings', 'trainings.training_id', '=', 'applicant_trainings.training_id')
                                        ->join('applicants', 'applicants.applicant_id', '=', 'applicant_trainings.applicant_id')
                                        ->select('applicant_trainings.training_id','applicants.first_name','applicants.middle_name','applicants.last_name','applicants.phone_no','trainings.training_name')
                                        ->where('applicant_trainings.applicant_training_id',$request->applicantAdvertId)
                                        ->where('applicant_trainings.applicant_id',$request->applicantId)
                                        ->whereNull('applicant_trainings.deleted_at')
                                        ->get();

               return response()->json($applicantDetails);
                
            }
            catch (Exception $e){ 
                return response()
                ->json(['message' => $e->getMessage(),'statusCode'=> 404]);
            }
        }
        else{
             
            return response()
                ->json(['message' => 'You are not authorized','statusCode'=> 401]);
        }
    }
    

    public function storeSelectTrainingApp(Request $request)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if((auth()->user()->can('Create Training') || auth()->user()->can('Create Project')) && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $trainingId = $request->input('selectTrainingId');
            $permissions = $request->input('select_permition');

            try
            {
                foreach ($permissions as $index => $value) 
                {
                    $getApplicantTraining = ApplicantTraining::where('training_id', $trainingId)
                                                ->where('applicant_id', $value)
                                                ->whereNull('deleted_at')
                                                ->first();
 
                    DB::table('applicant_trainings')
                        ->where('training_id', $trainingId)
                        ->where('applicant_id', $value)
                        ->whereNull('deleted_at')
                        ->update([
                            'deleted_at' => \Carbon\Carbon::now(),
                    ]);

                    $applicantTraining = ApplicantTraining::create([
                        'uuid' => Str::uuid(),
                        'training_id' => $getApplicantTraining->training_id,
                        'applicant_id' => $value,
                        'app_status' =>   Status::selected->value,
                        'forward_by' => $user_id,
                        'created_by' => $user_id
                    ]);

                }
                
                DB::table('applicant_trainings')
                        ->where('training_id', $trainingId)
                        ->where('app_status', Status::exam_completed->value)
                        ->whereNull('deleted_at')
                        ->update([
                            'deleted_at' => \Carbon\Carbon::now(),
                            'app_status' => Status::rejected->value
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
                'statusCode'=> 401
            ];

            return response()->json($errorResponse);
        }
    }


    public function getSelectedTrainingApplicant($training_id)
    {              
        if(auth()->user()->can('View Training') || auth()->user()->can('View Project'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            { 
                $applicationRequest =  DB::table('applicant_trainings')
                                        ->join('applicants', 'applicants.applicant_id', '=', 'applicant_trainings.applicant_id')
                                        ->select('applicant_trainings.uuid','applicant_trainings.training_id','applicant_trainings.applicant_training_id','applicants.first_name','applicants.middle_name','applicants.last_name','applicants.phone_no','applicants.applicant_id')
                                        ->where('applicant_trainings.training_id',$training_id)
                                        ->whereNull('applicant_trainings.deleted_at')
                                        ->get();

                $trainings =  DB::table('trainings')
                                    ->select('trainings.training_id','trainings.training_hall','trainings.training_name','trainings.start_date','trainings.expire_date','trainings.is_training')
                                    ->where('trainings.training_id',$training_id)
                                    ->whereNull('trainings.deleted_at')
                                    ->get();

               return response()->json([$applicationRequest,$trainings]);
            }
            catch (Exception $e){ 
                return response()
                ->json(['message' => $e->getMessage(),'statusCode'=> 404]);
            }
        }
        else{
             
            return response()
                ->json(['message' => 'You are not authorized','statusCode'=> 401]);
        }
    }

    
    
}
