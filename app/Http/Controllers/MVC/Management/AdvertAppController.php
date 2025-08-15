<?php

namespace App\Http\Controllers\MVC\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Enums\Status;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\ApplicantAdvertisement;
use App\Models\ApplicantExam;
use Illuminate\Support\Str;
use Exception;
use Carbon\Carbon;
use DB;

class AdvertAppController extends Controller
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

    public function getApplicationRequest()
    {
        $search = 0;
        if(auth()->user()->can('Create Advertisement') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();
            $organization_id = $organizationData[0]->organization_id;
        }
        return view('management.advertisement.advertisementRequest')->with(['advertisements'=>[],'search'=>$search]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function showApplicationRequest(Request $request)
    {
        $status_name = $request->input('status_name');
        if(empty($status_name)){
            $status_name = '00000';
            return redirect()->action(
                [AdvertAppController::class, 'viewFilterApplicationRequest'],[$status_name]
            );
        }else{
            return redirect()->action(
                [AdvertAppController::class, 'viewFilterApplicationRequest'], [$status_name]
            );
        } 
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function viewFilterApplicationRequest($status_name)
    {
        if(auth()->user()->can('Create Advertisement'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {  
                if ($status_name == 'SUBMITTED') {
                    $advertisements = DB::table('advertisements')
                        ->join('applicant_advertisements', 'applicant_advertisements.advertisement_id', '=', 'advertisements.advertisement_id')
                        ->join('adver_positions', 'adver_positions.advertisement_id', '=', 'advertisements.advertisement_id')
                        ->select(
                            'advertisements.uuid',
                            'advertisements.advertisement_id',
                            'advertisements.advertisement_name',
                            'advertisements.start_date',
                            'advertisements.expire_date',
                            'advertisements.is_training',
                            'adver_positions.position_name',
                            'advertisements.deleted_at',
                            'applicant_advertisements.app_status'
                        )
                        ->where('advertisements.organization_id', $organization_id)
                        ->whereNull('applicant_advertisements.deleted_at')
                        ->whereNull('advertisements.deleted_at')
                        ->whereNotIn('applicant_advertisements.advertisement_id', function ($query) use ($status_name) {
                            $query->select('advertisement_id')
                                ->from('applicant_advertisements')
                                ->where('app_status', '!=', $status_name)
                                ->whereNull('deleted_at');
                        })
                        ->where('applicant_advertisements.app_status', $status_name)
                        ->get();
                } else {
                    $advertisements = DB::table('advertisements')
                        ->join('applicant_advertisements', 'applicant_advertisements.advertisement_id', '=', 'advertisements.advertisement_id')
                        ->join('adver_positions', 'adver_positions.advertisement_id', '=', 'advertisements.advertisement_id')
                        ->select(
                            'advertisements.uuid',
                            'advertisements.advertisement_id',
                            'advertisements.advertisement_name',
                            'advertisements.start_date',
                            'advertisements.expire_date',
                            'advertisements.is_training',
                            'adver_positions.position_name',
                            'advertisements.deleted_at',
                            'applicant_advertisements.app_status'
                        )
                        ->where('advertisements.organization_id', $organization_id)
                        ->where('applicant_advertisements.app_status', $status_name)
                        ->whereNull('applicant_advertisements.deleted_at')
                        ->whereNull('advertisements.deleted_at')
                        ->get();
                }

                

             
                                    
                $response = [
                    'statusCode'=> 200
                ];

                return view('management.advertisement.advertisementRequest')->with(['advertisements'=>$advertisements,'search'=>1]);
            }
            catch (Exception $e){
                return Redirect::back()->with(['message'=>'Internal server error','error' => $e->getMessage()]);
            }
        }
        else{
            return Redirect::back()->with(['error' => 'You are not authorized']);
        }
    }

    public function viewAdvertisementMore($advertisement_id)
    {              
        if(auth()->user()->can('View Advertisement'))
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

                $advertisements =  DB::table('advertisements')
                                    ->join('adver_positions', 'adver_positions.advertisement_id', '=', 'advertisements.advertisement_id')
                                    ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'advertisements.admin_hierarchy_id')
                                    ->select('advertisements.advertisement_id','advertisements.advertisement_name','advertisements.start_date','advertisements.expire_date','advertisements.is_training','adver_positions.position_name','admin_hierarchies.admin_hierarchy_name','advertisements.special_consideration','advertisements.minimum_experience','advertisements.working_status')
                                    ->where('advertisements.advertisement_id',$advertisement_id)
                                    ->whereNull('advertisements.deleted_at')
                                    ->get();

                $advertisementPrograms = DB::table('advertisement_programs')
                                    ->join('programs', 'programs.programs_id', '=', 'advertisement_programs.programs_id')
                                    ->select('programs.program_name','programs.programs_id')
                                    ->where('advertisement_programs.advertisement_id',$advertisement_id)
                                    ->get();

                $applicationRequest =  DB::table('applicant_advertisements')
                                        ->join('applicants', 'applicants.applicant_id', '=', 'applicant_advertisements.applicant_id')
                                        ->join('programs', 'programs.programs_id', '=', 'applicant_advertisements.programs_id')
                                        ->select('applicant_advertisements.uuid','applicant_advertisements.advertisement_id','applicants.first_name','applicants.middle_name','applicants.last_name','applicants.phone_no','applicants.email','programs.program_name','applicant_advertisements.app_status')
                                        ->where('applicant_advertisements.advertisement_id',$advertisement_id)
                                        ->whereNull('applicant_advertisements.deleted_at')
                                        ->get();

                return response()->json([
                    'advertisements' => $advertisements,
                    'advertisementPrograms' => $advertisementPrograms,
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

    public function allAdvertisementByUUid($advertisement_id)
    {              
        if(auth()->user()->can('View Advertisement'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            {  
                $advertisements =  DB::table('advertisements')
                                    ->join('applicant_advertisements', 'applicant_advertisements.advertisement_id', '=', 'advertisements.advertisement_id')
                                    ->join('adver_positions', 'adver_positions.advertisement_id', '=', 'advertisements.advertisement_id')
                                    ->select('advertisements.advertisement_id','advertisements.advertisement_name','advertisements.start_date','advertisements.expire_date','advertisements.is_training','adver_positions.position_name','applicant_advertisements.app_status')
                                    ->where('advertisements.uuid',$advertisement_id)
                                    ->whereNull('advertisements.deleted_at')
                                    // ->orderBy('applicant_advertisements.advertisement_id','ASC')
                                    ->get();

                $advertisementId = $advertisements[0]->advertisement_id;

                $advertisementPrograms = DB::table('advertisement_programs')
                                    ->join('programs', 'programs.programs_id', '=', 'advertisement_programs.programs_id')
                                    ->select('programs.program_name','programs.programs_id','advertisement_programs.advertisement_id')
                                    ->where('advertisement_programs.advertisement_id',$advertisementId)
                                    ->get();

                $applicationRequest =  DB::table('applicant_advertisements')
                                        ->join('applicants', 'applicants.applicant_id', '=', 'applicant_advertisements.applicant_id')
                                        ->join('programs', 'programs.programs_id', '=', 'applicant_advertisements.programs_id')
                                        ->join('applicant_advert_attachments', 'applicant_advert_attachments.applicant_id', '=', 'applicant_advertisements.applicant_id')
                                        ->leftJoin('applicant_exams', 'applicant_exams.applicant_advert_id', '=', 'applicant_advertisements.applicant_advert_id')
                                        ->select('applicant_advertisements.uuid','applicant_advertisements.advertisement_id','applicants.first_name','applicants.middle_name','applicants.last_name','applicants.phone_no','applicants.email','applicants.place_of_birth','programs.program_name','applicant_advertisements.app_status','applicant_advert_attachments.app_file_name','applicants.applicant_id','applicants.date_of_birth','applicant_advertisements.applicant_advert_id','applicant_exams.exam_remak')
                                        ->where('applicant_advertisements.advertisement_id',$advertisementId)
                                        ->where('applicant_advert_attachments.advertisement_id',$advertisementId)
                                        ->whereNull('applicant_advertisements.deleted_at')
                                        ->orderBy('applicant_exams.exam_remak', 'ASC')
                                        ->get();

                return view('management.advertisement.allAdvertisementRequest')->with(
                    [
                        'advertisements' => $advertisements,
                        'advertisementPrograms' => $advertisementPrograms,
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

    public function getApplicanByAdvertisementId($advertisement_id)
    {              
        if(auth()->user()->can('View Advertisement'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            { 
                $applicationRequest =  DB::table('applicant_advertisements')
                                        ->join('applicants', 'applicants.applicant_id', '=', 'applicant_advertisements.applicant_id')
                                        ->select('applicant_advertisements.uuid','applicant_advertisements.advertisement_id','applicants.first_name','applicants.middle_name','applicants.last_name','applicants.phone_no','applicants.applicant_id')
                                        ->where('applicant_advertisements.advertisement_id',$advertisement_id)
                                        ->whereNull('applicant_advertisements.deleted_at')
                                        ->get();

                $advertisements =  DB::table('advertisements')
                                    ->join('adver_positions', 'adver_positions.advertisement_id', '=', 'advertisements.advertisement_id')
                                    ->select('advertisements.advertisement_id','advertisements.advertisement_name','advertisements.start_date','advertisements.expire_date','advertisements.is_training','adver_positions.position_name')
                                    ->where('advertisements.advertisement_id',$advertisement_id)
                                    ->whereNull('advertisements.deleted_at')
                                    ->get();

               return response()->json([$applicationRequest,$advertisements]);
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

    public function storeExamSchedule(Request $request)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Create Advertisement') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $examDate = $request->input('examDate');
            $examLocation = $request->input('examLocation');
            $advertisementId = $request->input('advertisementId');
            $permissions = $request->input('permition');
    
            try
            {
                foreach ($permissions as $index => $value) 
                {
                    $getApplicantAdvertisement = ApplicantAdvertisement::where('advertisement_id', $advertisementId)
                                                ->where('applicant_id', $value)
                                                ->whereNull('deleted_at')
                                                ->first();

                    DB::table('applicant_advertisements')
                        ->where('advertisement_id', $advertisementId)
                        ->where('applicant_id', $value)
                        ->whereNull('deleted_at')
                        ->update([
                            'deleted_at' => \Carbon\Carbon::now(),
                    ]);

                    $applicantAdvertisement = ApplicantAdvertisement::create([
                        'uuid' => Str::uuid(),
                        'advertisement_id' => $getApplicantAdvertisement->advertisement_id,
                        'applicant_id' => $value,
                        'programs_id' => $getApplicantAdvertisement->programs_id,
                        'app_status' =>   Status::scheduled->value,
                        'forward_by' => $user_id,
                        'created_by' => $user_id
                    ]);

                    $applicantExam = ApplicantExam::create([
                        'uuid' => Str::uuid(),
                        'exam_date' => $examDate,
                        'exam_comment' =>$examLocation,
                        'exam_status' => Status::scheduled->value,
                        'applicant_advert_id' =>   $applicantAdvertisement->applicant_advert_id,
                        'applicant_id' => $value,
                        'created_by' => $user_id
                    ]);
                }
                
                DB::table('applicant_advertisements')
                        ->where('advertisement_id', $advertisementId)
                        ->where('app_status', Status::submitted->value)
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

    public function getAppByIdAndAppAdvertId(Request $request)
    {              
        if(auth()->user()->can('View Advertisement'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            { 
                $applicantDetails =  DB::table('applicant_advertisements')
                                        ->join('advertisements', 'advertisements.advertisement_id', '=', 'applicant_advertisements.advertisement_id')
                                        ->join('adver_positions', 'adver_positions.advertisement_id', '=', 'advertisements.advertisement_id')
                                        ->join('applicants', 'applicants.applicant_id', '=', 'applicant_advertisements.applicant_id')
                                        ->select('applicant_advertisements.advertisement_id','applicants.first_name','applicants.middle_name','applicants.last_name','applicants.phone_no','advertisements.advertisement_name','adver_positions.position_name')
                                        ->where('applicant_advertisements.applicant_advert_id',$request->applicantAdvertId)
                                        ->where('applicant_advertisements.applicant_id',$request->applicantId)
                                        ->whereNull('applicant_advertisements.deleted_at')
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
    
    public function storeExamMark(Request $request)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Create Advertisement') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $examMark = $request->input('examMark');
            $applicantAdvertId = $request->input('applicantAdvertId');
            $applicantId = $request->input('applicantId');
            $advertisementId = $request->input('advertisementIdMark');
    
            try
            {
                $getApplicantExam = ApplicantExam::where('applicant_advert_id', $applicantAdvertId)
                                        ->where('applicant_id', $applicantId)
                                        ->whereNull('deleted_at')
                                        ->first();

                $getApplicantAdvertisement = ApplicantAdvertisement::where('applicant_advert_id', $applicantAdvertId)
                                        ->where('applicant_id', $applicantId)
                                        ->whereNull('deleted_at')
                                        ->first();

                DB::table('applicant_advertisements')
                    ->where('applicant_advert_id', $applicantAdvertId)
                    ->where('applicant_id', $applicantId)
                    ->whereNull('deleted_at')
                    ->update([
                        'deleted_at' => \Carbon\Carbon::now(),
                ]);

                $applicantAdvertisement = ApplicantAdvertisement::create([
                    'uuid' => Str::uuid(),
                    'advertisement_id' => $getApplicantAdvertisement->advertisement_id,
                    'applicant_id' => $applicantId,
                    'programs_id' => $getApplicantAdvertisement->programs_id,
                    'app_status' =>   Status::exam_completed->value,
                    'forward_by' => $user_id,
                    'created_by' => $user_id
                ]);

                DB::table('applicant_exams')
                    ->where('applicant_advert_id', $applicantAdvertId)
                    ->where('applicant_id', $applicantId)
                    ->whereNull('deleted_at')
                    ->update([
                        'deleted_at' => \Carbon\Carbon::now(),
                ]);

                $applicantExam = ApplicantExam::create([
                    'uuid' => Str::uuid(),
                    'exam_date' => $getApplicantExam->exam_date,
                    'exam_comment' => $getApplicantExam->exam_comment,
                    'exam_status' => Status::exam_completed->value,
                    'applicant_advert_id' => $applicantAdvertisement->applicant_advert_id,
                    'applicant_id' => $applicantId,
                    'exam_remak' => $examMark,
                    'created_by' => $user_id
                ]);

                // $advertisements = DB::table('advertisements')
                //                     ->join('applicant_advertisements', 'applicant_advertisements.advertisement_id', '=', 'advertisements.advertisement_id')
                //                     ->join('applicant_exams', 'applicant_exams.applicant_advert_id', '=', 'applicant_advertisements.applicant_advert_id')
                //                     ->where('applicant_exams.exam_status', Status::scheduled->value)
                //                     ->where('applicant_advertisements.advertisement_id', $advertisementId)
                //                     ->count();

                // if($advertisements == 0)
                // {
                //     DB::table('applicant_advertisements')
                //         ->where('applicant_advert_id', $applicantAdvertId)
                //         ->where('applicant_id', $applicantId)
                //         ->whereNull('deleted_at')
                //         ->update([
                //             'app_status' => Status::exam_completed->value,
                //     ]);
                // }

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

    public function storeSelectedApplicantion(Request $request)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->can('Create Advertisement') && !auth()->user()->hasRole('ROLE ADMIN'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            $advertisementId = $request->input('selectAdvertisementId');
            $permissions = $request->input('select_permition');
   
            try
            {
                foreach ($permissions as $index => $value) 
                {
                    $getApplicantAdvertisement = ApplicantAdvertisement::where('advertisement_id', $advertisementId)
                                                ->where('applicant_id', $value)
                                                ->whereNull('deleted_at')
                                                ->first();
 
                    DB::table('applicant_advertisements')
                        ->where('advertisement_id', $advertisementId)
                        ->where('applicant_id', $value)
                        ->whereNull('deleted_at')
                        ->update([
                            'deleted_at' => \Carbon\Carbon::now(),
                    ]);

                    $applicantAdvertisement = ApplicantAdvertisement::create([
                        'uuid' => Str::uuid(),
                        'advertisement_id' => $getApplicantAdvertisement->advertisement_id,
                        'applicant_id' => $value,
                        'programs_id' => $getApplicantAdvertisement->programs_id,
                        'app_status' =>   Status::selected->value,
                        'forward_by' => $user_id,
                        'created_by' => $user_id
                    ]);

                    $getApplicantExam = ApplicantExam::where('applicant_advert_id', $getApplicantAdvertisement->applicant_advert_id)
                                        ->where('applicant_id', $value)
                                        ->whereNull('deleted_at')
                                        ->first();

                    DB::table('applicant_exams')
                        ->where('applicant_advert_id', $getApplicantAdvertisement->applicant_advert_id)
                        ->where('applicant_id', $value)
                        ->whereNull('deleted_at')
                        ->update([
                            'deleted_at' => \Carbon\Carbon::now(),
                    ]);

                    $applicantExam = ApplicantExam::create([
                        'uuid' => Str::uuid(),
                        'exam_date' => $getApplicantExam->exam_date,
                        'exam_comment' => $getApplicantExam->exam_comment,
                        'exam_status' => Status::selected->value,
                        'applicant_advert_id' => $applicantAdvertisement->applicant_advert_id,
                        'applicant_id' => $value,
                        'exam_remak' => $getApplicantExam->exam_remak,
                        'created_by' => $user_id
                    ]);
                }
                
                DB::table('applicant_advertisements')
                        ->where('advertisement_id', $advertisementId)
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


    public function getSelectedApplicant($advertisement_id)
    {              
        if(auth()->user()->can('View Advertisement'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;
            $fund_source_id =  $organizationData[0]->fund_source_id;

            try
            { 
                $applicationRequest =  DB::table('applicant_advertisements')
                                        ->join('applicants', 'applicants.applicant_id', '=', 'applicant_advertisements.applicant_id')
                                        ->join('applicant_exams', 'applicant_exams.applicant_advert_id', '=', 'applicant_advertisements.applicant_advert_id')
                                        ->select('applicant_advertisements.uuid','applicant_advertisements.advertisement_id','applicant_advertisements.applicant_advert_id','applicants.first_name','applicants.middle_name','applicants.last_name','applicants.phone_no','applicants.applicant_id','applicant_exams.exam_remak')
                                        ->where('applicant_advertisements.advertisement_id',$advertisement_id)
                                        ->whereNull('applicant_advertisements.deleted_at')
                                        ->whereNotNull('applicant_exams.exam_remak')
                                        ->get();

                $advertisements =  DB::table('advertisements')
                                    ->join('adver_positions', 'adver_positions.advertisement_id', '=', 'advertisements.advertisement_id')
                                    ->select('advertisements.advertisement_id','advertisements.advertisement_name','advertisements.start_date','advertisements.expire_date','advertisements.is_training','adver_positions.position_name')
                                    ->where('advertisements.advertisement_id',$advertisement_id)
                                    ->whereNull('advertisements.deleted_at')
                                    ->get();

               return response()->json([$applicationRequest,$advertisements]);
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
