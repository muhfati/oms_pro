<?php

namespace App\Http\Controllers\API\PublicResource;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Enums\Status;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Hash;
use App\Imports\AdminHierarchiesImport;
use App\Models\ApplicantAdvertAttachment;
use App\Models\ApplicantAdvertisement;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\AdvertisementProgram;
use App\Models\ApplicantAttachment;
use App\Models\Advertisement;
use App\Models\AdverPosition;
use App\Models\Organization;
use App\Models\Applicant;
use App\Models\ApplicantTraining;
use App\Models\ApplicantTrainingAttachment;
use App\Models\User;
use App\Models\Staffs;
use App\Models\UserHierarchy;
use Carbon\Carbon;
use DateTime;
use Exception;
use Validator;
use DB;

class RegistrationController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/storeApplicantInfo",
     *     summary="Store a new applicant",
     *     tags={"applicationRegistrations"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="first_name", type="string"),
     *             @OA\Property(property="middle_name", type="string"),
     *             @OA\Property(property="last_name", type="string"),
     *             @OA\Property(property="gender", type="string"),
     *             @OA\Property(property="phone_number", type="string"),
     *             @OA\Property(property="email", type="string"),
     *             @OA\Property(property="date_of_birth",type="string",format="date"),
     *             @OA\Property(property="place_of_birth", type="string"),
     *             @OA\Property(property="identification_number", type="string"),
     *             @OA\Property(property="location_id", type="string"),
     *             @OA\Property(property="applicant_id", type="integer"),
     *             @OA\Property(property="applicant_attachment_id", type="integer"),
     *             @OA\Property(property="pasport_size", type="string")
     *         )
     *     ),
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="applicant_id", type="integer"),
    *                     @OA\Property(property="applicant_attachment_id", type="integer"),
    *                     @OA\Property(property="reference_no", type="string"),
    *                     @OA\Property(property="upload_file_name", type="string")
    *                 )
    *             ),
    *             @OA\Property(property="message", type="string"),
    *             @OA\Property(property="statusCode", type="integer")
    *         )
    *     )
    * )
    */
    public function store_applicant_info(Request $request)
    {
        $auto_id = random_int(100, 999).time();

        $data = Validator::make($request->all(),[
            'first_name' => 'required',
            'middle_name' => 'required',
            'last_name' => 'required',
            'gender' => 'required',
            'email' => 'required',
            'date_of_birth' => 'required',
            'place_of_birth' => 'required',
            'identification_number' => 'required',
            'location_id' => 'required',
        ]);

        if($data->fails()){
            $messages = $data->errors()->all();
            return response()->json(['message'=>$messages,'statusCode'=> 400]);      
        }

        $auto_id = random_int(100, 999).time();
        $reference_no = random_int(100000, 999999);

        if($request->applicant_id && $request->applicant_id  != "null")
        {
            $applicant_id = $request->applicant_id;

            if($request->file('pasport_size'))
            {
                $pasport_size = $request->file('pasport_size');
    
                $file_name = ($pasport_size)->getClientOriginalName();
                $temp = explode(".", $file_name);
                $newfilename = random_int(1000000000, 9999999999) . $auto_id.'.' . end($temp);
                $pasport_size->move(public_path("uploads/ApplicationPictures/"), $newfilename);

                try
                {
                    $applications = Applicant::find($applicant_id);
                    $applications->first_name  = $request->first_name;
                    $applications->middle_name = $request->middle_name;
                    $applications->last_name  = $request->last_name;
                    $applications->phone_no = $request->phone_number;
                    $applications->email = $request->email;
                    $applications->gender =  $request->gender;
                    $applications->date_of_birth  = $request->date_of_birth;
                    $applications->place_of_birth = $request->place_of_birth;
                    $applications->identification_number = $request->identification_number;
                    $applications->location_id = $request->location_id;
                    $applications->update();

                    $applicantAttachment = ApplicantAttachment::find($applicant_attachment_id);
                    $applicantAttachment->applicant_id  = $applicant_id;
                    $applicantAttachment->upload_file_name = $newfilename;
                    $applicantAttachment->upload_type_id = 2;
                    $applicantAttachment->update();

                    $resp_data = [
                        'applicant_id' => $applicant_id,
                        'applicant_attachment_id' => $applicant_attachment_id,
                        'upload_file_name' => $newfilename,
                    ];

                    $respose =[
                        'data' => $resp_data,
                        'message' => 'Your information updated successfully',
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose); 
                }
                catch (Exception $e)
                {
                    return response()
                            ->json(['message' => 'Internal Server error','statusCode'=> 500,'error'=> $e->getMessage()]);
                }
            }
            else
            {
                try
                {
                    $applications = Applicant::find($applicant_id);
                    $applications->first_name  = $request->first_name;
                    $applications->middle_name = $request->middle_name;
                    $applications->last_name  = $request->last_name;
                    $applications->phone_number = $request->phone_number;
                    $applications->email = $request->email;
                    $applications->gender =  $request->gender;
                    $applications->date_of_birth  = $request->date_of_birth;
                    $applications->place_of_birth = $request->place_of_birth;
                    $applications->identification_number = $request->identification_number;
                    $applications->location_id = $request->location_id;
                    $applications->update();

                    $resp_data = [
                        'applicant_id' => $applicant_id,
                    ];

                    $respose =[
                        'data' => $resp_data,
                        'message' => 'Your information updated successfully',
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose); 
                }
                catch (Exception $e)
                {
                    return response()
                            ->json(['message' => 'Internal Server error','statusCode'=> 500,'error'=> $e->getMessage()]);
                }
            }
        }
        else
        {
            $check_value = DB::table('applicants')
                        ->where('email',$request->email)
                        ->orWhere('phone_no',$request->phone_number)
                        ->get();

            if(sizeof($check_value) != 0){
                return response()->json(['message'=>'Email or Phone Number already taken by another user, if you have any doubt please contact with system administrator','statusCode'=> 400]);      
            }

            if(!$request->file('pasport_size'))
            {
                try
                {
                    $applications = Applicant::create([ 
                        'uuid' => Str::uuid(),
                        'first_name' => $request->first_name,
                        'middle_name' => $request->middle_name,
                        'last_name' => $request->last_name,
                        'phone_no' => $request->phone_number,
                        'email' => $request->email,
                        'gender' => $request->gender,
                        'date_of_birth' => $request->date_of_birth,
                        'place_of_birth' => $request->place_of_birth,
                        'identification_number' => $request->identification_number,
                        'old_reference_number' => $reference_no,
                        'reference_number' => $reference_no,
                        'location_id' => $request->location_id
                    ]);
        
                    $applicant_id = $applications->applicant_id;
            
                    $resp_data = [
                        'applicant_id' => $applicant_id,
                        'reference_no' => $reference_no,
                    ];

                    $respose =[
                        'data' => $resp_data,
                        'message' => 'Your information saved successfully',
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose); 
                }
                catch (Exception $e)
                {
                    return response()
                            ->json(['message' => 'Internal Server error','statusCode'=> 500,'error'=> $e->getMessage()]);
                }
    
            }
            else if($request->file('pasport_size'))
            {
                $check_value = DB::table('applicants')
                        ->where('email',$request->email)
                        ->orWhere('phone_no',$request->phone_number)
                        ->get();

                if(sizeof($check_value) != 0){
                    return response()->json(['message'=>'Email or Phone Number already taken by another user, if you have any doubt please contact with system administrator','statusCode'=> 400]);      
                }

                $pasport_size = $request->file('pasport_size');
    
                $file_name = ($pasport_size)->getClientOriginalName();
                $temp = explode(".", $file_name);
                $newfilename = random_int(1000000000, 9999999999) .$auto_id. '.' . end($temp);
                $pasport_size->move(public_path("uploads/ApplicationPictures/"), $newfilename);

                $identification_id = $request->identification_id;

                try
                {
                    $applications = Applicant::create([ 
                        'uuid' => Str::uuid(),
                        'first_name' => $request->first_name,
                        'middle_name' => $request->middle_name,
                        'last_name' => $request->last_name,
                        'phone_no' => $request->phone_number,
                        'email' => $request->email,
                        'gender' => $request->gender,
                        'date_of_birth' => $request->date_of_birth,
                        'place_of_birth' => $request->place_of_birth,
                        'identification_number' => $request->identification_number,
                        'old_reference_number' => $reference_no,
                        'reference_number' => $reference_no,
                        'location_id' => $request->location_id
                    ]);
        
                    $applicant_id = $applications->applicant_id;

                    $applicantAttachment = ApplicantAttachment::create([ 
                        'uuid' => Str::uuid(),
                        'upload_file_name' => $newfilename,
                        'upload_type_id' => 2,
                        'applicant_id' => $applicant_id,
                    ]);
            
                    $resp_data = [
                        'applicant_id' => $applicant_id,
                        'reference_no' => $reference_no,
                        'upload_file_name' => $newfilename,
                        'applicant_attachment_id' => $applicantAttachment->applicant_attachment_id,
                    ];

                    $respose =[
                        'data' => $resp_data,
                        'message' => 'Your information saved successfully',
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose); 
                }
                catch (Exception $e)
                {
                    return response()
                            ->json(['message' => 'Internal Server error','statusCode'=> 500,'error'=> $e->getMessage()]);
                }
            }else{
                return response()
                    ->json(['message' => 'pasport size not Present','statusCode'=> 404]);
            }
        }
    }

     /**
     * @OA\Post(
     *     path="/api/storeApplicantAttachment",
     *     summary="Store a new applicant attachments",
     *     tags={"applicationRegistrations"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="upload_type_id", type="integer"),
     *             @OA\Property(property="applicant_id", type="integer"),
     *             @OA\Property(property="applicant_attachment_id", type="integer"),
     *             @OA\Property(property="upload_file_name", type="string")
     *         )
     *     ),
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="applicant_id", type="integer"),
    *                     @OA\Property(property="applicant_attachment_id", type="integer"),
    *                     @OA\Property(property="upload_file_name", type="string")
    *                 )
    *             ),
    *             @OA\Property(property="message", type="string"),
    *             @OA\Property(property="statusCode", type="integer")
    *         )
    *     )
    * )
    */
    public function store_applicant_attachment(Request $request)
    {
        $auto_id = random_int(100, 999).time();
        $reference_no = random_int(100000, 999999);

        $data = Validator::make($request->all(),[
            'upload_type_id' => 'required',
            'upload_file_name' => 'required',
            'applicant_id' => 'required'
        ]);

        if($data->fails()){
            $messages = $data->errors()->all();
            return response()->json(['message'=>$messages,'statusCode'=> 400]);      
        }

        $applicant_id = $request->applicant_id;

        $upload_type_id = $request->upload_type_id;

        if($request->applicant_attachment_id)
        {
            $applicant_attachment_id = $request->applicant_attachment_id;

            if($request->file('upload_file_name'))
            {
                $upload_file_name = $request->file('upload_file_name');
    
                $file_name = ($upload_file_name)->getClientOriginalName();
                $temp = explode(".", $file_name);
                $newfilename = random_int(1000000000, 9999999999).time().'.' . end($temp);
                $upload_file_name->move(public_path("uploads/ApplicantAttachments/"), $newfilename);

                try
                {
                    $applicantAttachment = ApplicantAttachment::find($applicant_attachment_id);
                    $applicantAttachment->upload_file_name  = $newfilename;
                    $applicantAttachment->upload_type_id = $request->upload_type_id;
                    $applicantAttachment->applicant_id = $request->applicant_id;
                    $applicantAttachment->update();
            
                    $resp_data = [
                        'applicant_id' => $request->applicant_id,
                        'applicant_attachment_id' => $applicantAttachment->applicant_attachment_id,
                        'upload_file_name' => $newfilename
                    ];

                    $respose =[
                        'data' => $resp_data,
                        'message' => 'Your information update successfully',
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose); 
                }
                catch (Exception $e)
                {
                    return response()
                            ->json(['message' => 'Internal Server error','statusCode'=> 500,'error'=> $e->getMessage()]);
                }
            }
            else
            {
                $resp_data = [
                    'applicant_id' => $request->applicant_id,
                ];

                $respose =[
                    'data' => $resp_data,
                    'message' => 'No upload file submitted, Please submit the file',
                    'statusCode'=> 404
                ];
                return response()->json($respose); 
            }
        }
        else
        {
            if($request->file('upload_file_name'))
            {
                $upload_file_name = $request->file('upload_file_name');
    
                $file_name = ($upload_file_name)->getClientOriginalName();
                $temp = explode(".", $file_name);
                $newfilename = random_int(1000000000, 9999999999).time().'.' . end($temp);
                $upload_file_name->move(public_path("uploads/ApplicantAttachments"), $newfilename);
                
                try{

                    $applicantAttachment = ApplicantAttachment::create([ 
                        'uuid' => Str::uuid(),
                        'upload_file_name' => $newfilename,
                        'upload_type_id' => $request->upload_type_id,
                        'applicant_id' => $request->applicant_id,
                    ]);

                    $resp_data = [
                        'applicant_id' => $request->applicant_id,
                        'applicant_attachment_id' => $applicantAttachment->applicant_attachment_id,
                        'upload_file_name' => $newfilename
                    ];

                    $respose =[
                        'data' => $resp_data,
                        'message' => 'Your information saved successfully',
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose); 
                }
                catch (Exception $e)
                {
                    return response()
                            ->json(['message' => 'Internal Server error','statusCode'=> 500,'error'=> $e->getMessage()]);
                }
            }
            else{
                $resp_data = [
                    'applicant_id' => $request->applicant_id,
                ];

                $respose =[
                    'data' => $resp_data,
                    'message' => 'No upload file submitted, Please submit the file',
                    'statusCode'=> 404
                ];
                return response()->json($respose); 
            }
        }
    }

    /**
     * @OA\Post(
     *     path="/api/storeApplicationRequest",
     *     summary="Store a new application request",
     *     tags={"applicationRegistrations"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="applicant_id", type="integer"),
     *             @OA\Property(property="advertisement_id", type="integer"),
     *             @OA\Property(property="programs_id", type="integer"),
     *             @OA\Property(property="applicant_adver_id", type="integer"),
     *             @OA\Property(property="applicant_advert_attach_id", type="integer"),
     *             @OA\Property(property="application_later", type="string")
     *         )
     *     ),
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="applicant_id", type="integer"),
    *                     @OA\Property(property="applicant_advert_attach_id", type="integer"),
    *                     @OA\Property(property="applicant_adver_id", type="integer"),
    *                     @OA\Property(property="app_file_name", type="string"),
    *                     @OA\Property(property="advertisement_id", type="integer")
    *                 )
    *             ),
    *             @OA\Property(property="message", type="string"),
    *             @OA\Property(property="statusCode", type="integer")
    *         )
    *     )
    * )
    */
    public function store_application_request(Request $request)
    {
        $auto_id = random_int(100, 999).time();

        $data = Validator::make($request->all(),[
            'applicant_id' => 'required',
            'advertisement_id' => 'required',
            'programs_id' => 'required',
            'application_later' => 'required',
        ]);

        if($data->fails()){
            $messages = $data->errors()->all();
            return response()->json(['message'=>$messages,'statusCode'=> 400]);      
        }

        if(($request->applicant_adver_id && $request->applicant_adver_id  != "null") && ($request->applicant_advert_attach_id && $request->applicant_advert_attach_id  != "null"))
        {
            $applicant_id = $request->applicant_id;
            $applicant_adver_id = $request->applicant_adver_id;
            $applicant_advert_attach_id = $request->applicant_advert_attach_id;

            if($request->file('application_later'))
            {
                $admission_later = $request->file('application_later');
    
                $file_name = ($admission_later)->getClientOriginalName();
                $temp = explode(".", $file_name);
                $newfilename = random_int(1000000000, 9999999999) . $auto_id.'.' . end($temp);
                $admission_later->move(public_path("uploads/ApplicationFile/"), $newfilename);

                try
                {
                    $applicantAdvertisement = ApplicantAdvertisement::find($applicant_adver_id);
                    $applicantAdvertisement->advertisement_id  = $request->advertisement_id;
                    $applicantAdvertisement->app_comment = Status::submitted->value;
                    $applicantAdvertisement->programs_id  = $request->programs_id;
                    $applicantAdvertisement->app_status = Status::submitted->value;
                    $applicantAdvertisement->applicant_id = $applicant_id;
                    $applicantAdvertisement->update();

                    $applicantAdvertAttachment = ApplicantAdvertAttachment::find($applicant_advert_attach_id);
                    $applicantAdvertAttachment->applicant_adver_id  = $applicant_adver_id;
                    $applicantAdvertAttachment->advertisement_id = $request->advertisement_id;
                    $applicantAdvertAttachment->applicant_id  = $applicant_id;
                    $applicantAdvertAttachment->app_file_name = $newfilename;
                    $applicantAdvertAttachment->update();

                    $resp_data = [
                        'applicant_id' => $applicant_id,
                        'advertisement_id' =>$request->advertisement_id,
                        'applicant_advert_attach_id' => $applicant_advert_attach_id,
                        'applicant_adver_id' => $applicant_adver_id,
                        'app_file_name' => $newfilename,
                    ];

                    $respose =[
                        'data' => $resp_data,
                        'message' => 'Your information updated successfully',
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose); 
                }
                catch (Exception $e)
                {
                    return response()
                            ->json(['message' => 'Internal Server error','statusCode'=> 500,'error'=> $e->getMessage()]);
                }
            }
            else
            {
                $resp_data = [
                    'applicant_id' => $applicant_id,
                    'advertisement_id' =>$request->advertisement_id,
                ];

                $respose =[
                    'data' => $resp_data,
                    'message' => 'No upload file submitted, Please submit the file',
                    'statusCode'=> 404
                ];
        
                return response()->json($respose); 
            }
        }
        else
        {
            $check_value = DB::table('applicant_advertisements')
                            ->join('applicants' ,'applicants.applicant_id' ,'=','applicant_advertisements.applicant_id')
                            ->where('applicant_advertisements.applicant_id',$request->applicant_id)
                            ->where('applicant_advertisements.advertisement_id',$request->advertisement_id)
                            ->get();

            if(sizeof($check_value) != 0){
                return response()->json(['message'=>'You have already apply this advertisement','statusCode'=> 400]);      
            }

            if(!$request->file('application_later'))
            {
               $resp_data = [
                    'applicant_id' => $request->applicant_id,
                     'advertisement_id' =>$request->advertisement_id,
                ];

                $respose =[
                    'data' => $resp_data,
                    'message' => 'No upload file submitted, Please submit the file',
                    'statusCode'=> 404
                ];
        
                return response()->json($respose); 
            }
            else if($request->file('admission_later'))
            {
                $admission_later = $request->file('admission_later');
    
                $file_name = ($admission_later)->getClientOriginalName();
                $temp = explode(".", $file_name);
                $newfilename = random_int(1000000000, 9999999999) .$auto_id. '.' . end($temp);
                $admission_later->move(public_path("uploads/ApplicationFile/"), $newfilename);

                try
                {
                    $applicantAdvertisement = ApplicantAdvertisement::create([ 
                        'uuid' => Str::uuid(),
                        'advertisement_id' => $request->advertisement_id,
                        'app_comment' => Status::submitted->value,
                        'programs_id' => $request->programs_id,
                        'app_status' => Status::submitted->value,
                        'applicant_id' => $request->applicant_id,
                    ]);

                    $applicantAdvertAttachment = ApplicantAdvertAttachment::create([ 
                       'uuid' => Str::uuid(),
                        'app_file_name' => $newfilename,
                        'upload_type_id' => 29,
                        'advertisement_id' => $request->advertisement_id,
                        'applicant_id' => $request->applicant_id,
                        'applicant_advert_id' =>  $applicantAdvertisement->applicant_advert_id,
                    ]);
            
                    $resp_data = [
                        'applicant_id' => $request->applicant_id,
                        'applicant_advert_attach_id' => $applicantAdvertAttachment->applicant_advert_attach_id,
                        'advertisement_id' => $request->advertisement_id,
                        'applicant_adver_id' => $applicantAdvertisement->applicant_advert_id,
                    ];

                    $respose =[
                        'data' => $resp_data,
                        'message' => 'Your information saved successfully',
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose); 
                }
                catch (Exception $e)
                {
                    return response()
                            ->json(['message' => 'Internal Server error','statusCode'=> 500,'error'=> $e->getMessage()]);
                }
            }else{
                return response()
                    ->json(['message' => 'admission later not Present','statusCode'=> 404]);
            }
        }
    }

    /**
     * @OA\Get(
     *     path="/api/getAdvertisement",
     *     summary="Get a list of advertisement",
     *     tags={"applicationRegistrations"},
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="uuid", type="integer"),
    *                     @OA\Property(property="advertisement_id", type="integer"),
    *                     @OA\Property(property="advertisement_name", type="string")
    *                 )
    *             ),
    *             @OA\Property(property="statusCode", type="integer", example=200)
    *         )
    *     )
    * )
    */
    public function get_advertisement()
    {
        $advertisement = DB::table('advertisements')
                    ->join('admin_hierarchies', 'admin_hierarchies.admin_hierarchy_id', '=', 'advertisements.admin_hierarchy_id')
                    ->select('advertisements.advertisement_id','advertisements.advertisement_name','advertisements.uuid','advertisements.working_status','advertisements.minimum_experience','advertisements.special_consideration','admin_hierarchies.admin_hierarchy_name','advertisements.is_training')
                    ->where('advertisements.is_published',true)
                    ->whereNull('advertisements.deleted_at')
                    ->get();

        $respose =[
            'data' => $advertisement,
            'statusCode'=> 200
        ];
        return response()->json($respose);
    }

    /**
     * @OA\Get(
     *     path="/api/getProgramByAdvertisement/{advertisement_id}",
     *     summary="Get a list of program by advertisement Id",
     *     tags={"applicationRegistrations"},
     *     @OA\Parameter(
     *         name="advertisement_id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="programs_id", type="integer"),
    *                     @OA\Property(property="uuid", type="string"),
    *                     @OA\Property(property="program_name", type="string")
    *                 )
    *             ),
    *             @OA\Property(property="statusCode", type="integer", example=200)
    *         )
    *     )
    * )
    */
    public function get_program_by_advertisement($advertisement_id){

        $programs = DB::table('advertisement_programs')
                    ->join('programs', 'programs.programs_id', '=', 'advertisement_programs.programs_id')
                    ->select('programs.programs_id','program_name','programs.uuid')
                    ->select('programs.programs_id','programs.program_name','programs.uuid')
                    ->where('advertisement_id', $advertisement_id)
                    ->whereNull('advertisement_programs.deleted_at')
                    ->get();

        $respose =[
            'data' => $programs,
            'statusCode'=> 200
        ];

        return response()->json($respose);
    }

    /**
     * @OA\Get(
     *     path="/api/getUploadType",
     *     summary="Get a list of upload type",
     *     tags={"applicationRegistrations"},
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="uuid", type="integer"),
    *                     @OA\Property(property="upload_type_id", type="integer"),
    *                     @OA\Property(property="upload_name", type="string")
    *                 )
    *             ),
    *             @OA\Property(property="statusCode", type="integer", example=200)
    *         )
    *     )
    * )
    */
    public function get_upload_type(){

        $programs = DB::table('upload_types')
                    ->select('upload_types.upload_type_id','upload_name','uuid')
                    ->whereIn('upload_type_id',[1,3,4,5])
                    ->get();

        $respose =[
            'data' => $programs,
            'statusCode'=> 200
        ];

        return response()->json($respose);
    }

    /**
     * @OA\Post(
     *     path="/api/getApplicantByRefernceNo",
     *     summary="get applicant by refernce number",
     *     tags={"applicationRegistrations"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="reference_no", type="integer")
     *         )
     *     ),
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
     *                       @OA\Property(property="first_name", type="string"),
     *                       @OA\Property(property="middle_name", type="string"),
     *                       @OA\Property(property="last_name", type="string"),
     *                       @OA\Property(property="gender", type="string"),
     *                       @OA\Property(property="phone_number", type="string"),
     *                       @OA\Property(property="email", type="string"),
     *                       @OA\Property(property="date_of_birth",type="string",format="date"),
     *                       @OA\Property(property="place_of_birth", type="string"),
     *                       @OA\Property(property="identification_number", type="string"),
     *                       @OA\Property(property="location_id", type="string"),
     *                       @OA\Property(property="applicant_id", type="integer")
    *                 )
    *             ),
    *             @OA\Property(property="message", type="string"),
    *             @OA\Property(property="statusCode", type="integer")
    *         )
    *     )
    * )
    */
    public function get_applicant_by_refernce_no(Request $request)
    {
        $auto_id = random_int(100, 999).time();

        $data = Validator::make($request->all(),[
            'reference_no' => 'required',
        ]);

        if($data->fails()){
            $messages = $data->errors()->all();
            return response()->json(['message'=>$messages,'statusCode'=> 400]);      
        }

        $check_value = DB::table('applicants')
                    ->where('reference_number',$request->reference_no)
                    ->whereNull('deleted_at')
                    ->get();

        if(sizeof($check_value) == 0){
            return response()->json(['message'=>'No Data Found for refernce number '.$request->reference_no,'statusCode'=> 400]);      
        }

        $respose =[
            'data' => $check_value,
            'message' => 'Applicant Information',
            'statusCode'=> 200
        ];

        return response()->json($respose); 
    }

    /**
     * @OA\Post(
     *     path="/api/storeOranizationInfo",
     *     summary="Store a new Organization",
     *     tags={"clientRegistration"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="org_name", type="string"),
     *             @OA\Property(property="abbreviation", type="string"),
     *             @OA\Property(property="org_email", type="string"),
     *             @OA\Property(property="org_phone_no", type="string"),
     *             @OA\Property(property="post_office_box", type="string"),
     *             @OA\Property(property="registration_no", type="string"),
     *             @OA\Property(property="org_bank_account", type="string"),
     *             @OA\Property(property="website",type="string"),
     *             @OA\Property(property="parent_id", type="integer"),
     *             @OA\Property(property="location_id", type="string"),
     *             @OA\Property(property="ssf_uuid", type="integer"),
     *             @OA\Property(property="ssf_percent", type="integer"),
     *             @OA\Property(property="hsf_uuid", type="string"),
     *             @OA\Property(property="hsf_percent", type="string"),
     *         )
     *     ),
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="organization_uuid", type="string"),
    *                     @OA\Property(property="ssf_uuid", type="string"),
    *                     @OA\Property(property="hsf_uuid", type="string"),
    *                     @OA\Property(property="location_id", type="string"),
    *                 )
    *             ),
    *             @OA\Property(property="message", type="string"),
    *             @OA\Property(property="statusCode", type="integer")
    *         )
    *     )
    * )
    */
    public function store_oranization_info(Request $request)
    {
        $data = Validator::make($request->all(),[
            'org_name' => 'required',
            'abbreviation' => 'required',
            'org_email' => 'required',
            'org_phone_no' => 'required',
            'post_office_box' => 'required',
            'registration_no' => 'required',
            'org_bank_account' => 'required',
            'website' => 'required',
            'location_id' => 'required',
            'ssf_uuid' => 'required',
            'ssf_percent' => 'required',
            'hsf_uuid' => 'required',
            'hsf_percent' => 'required',
        ]);

        if($data->fails()){
            $messages = $data->errors()->all();
            return response()->json(['message'=>$messages,'statusCode'=> 400]);      
        }

        $header = $request->header('Authorization');
        if($header == 'Basic ZU9wc0VudGVyOmVPcHNFbnRlckAyMDI1')
        {
            $check_value = DB::select("SELECT organization_name 
                            FROM organizations 
                            WHERE LOWER(organization_name) = LOWER(?)", 
                            [$request->org_name]
                        );
                    
            if(sizeof($check_value) != 0)
            {
                $respose =[
                    'message' => 'Organization name already exist',
                    'statusCode'=> 400
                ];
    
                return response()->json($respose);       
            }

            $socialServiceFund = DB::select("SELECT ssf_id,ssf_name 
                                    FROM social_service_funds 
                                    WHERE uuid = ?", 
                                    [$request->ssf_uuid]
                                );

            $healthServiceFund = DB::select("SELECT hsf_id,hsf_name 
                                    FROM health_service_funds 
                                    WHERE uuid = ?", 
                                    [$request->hsf_uuid]
                                );

            if(sizeof($socialServiceFund) == 0)
            {
                $respose =[
                    'message' => 'Social Service fund with uuid '.$request->ssf_uuid. ' not found',
                    'statusCode'=> 400
                ];
    
                return response()->json($respose);       
            }

            if(sizeof($healthServiceFund) == 0)
            {
                 $respose =[
                    'message' => 'Health Service fund with uuid '.$request->hsf_uuid. ' not found',
                    'statusCode'=> 400
                ];
                return response()->json($respose);       
            }

            $hsf_id = $healthServiceFund[0]->hsf_id;
            $ssf_id = $socialServiceFund[0]->ssf_id;
            
            try
            {
                $uuid = Str::uuid();

                $Organization = Organization::create([ 
                    'uuid' => $uuid,
                    'organization_name' => $request->org_name,
                    'abraviation' => $request->abbreviation,
                    'organization_email' => $request->org_email,
                    'organization_phone_no' => $request->org_phone_no,
                    'location_id' => $request->location_id,
                    'post_office_box' => $request->post_office_box,
                    'registration_no' => $request->registration_no,
                    'website' => $request->website,
                    'parent_id' => $request->parent_id,
                    'org_bank_account'=> $request->org_bank_account,
                    'ssf_id' => $ssf_id,
                    'ssf_percent' => $request->ssf_percent,
                    'hsf_id' => $hsf_id,
                    'hsf_percent' => $request->hsf_percent,
                    'created_by' => 1
                ]);;
        
                $resp_data = [
                    'organization_uuid' => $uuid,
                    'ssf_uuid' => $request->ssf_uuid,
                    'hsf_uuid' => $request->hsf_uuid,
                    'location_id' => $request->location_id,
                ];

                $respose =[
                    'data' => $resp_data,
                    'message' =>'Organization Inserted Successfully',
                    'statusCode'=> 201
                ];
            
                return response()->json($respose); 
            }
            catch (Exception $e)
            {
                return response()
                    ->json(['message' => 'Internal Server error','error'=> $e->getMessage(),'statusCode'=> 500]);
            }
        }
        else{
            return response()
                ->json(['message' => 'unAuthenticated','statusCode'=> 401]);
        }
    }

    /**
     * @OA\Post(
     *     path="/api/storeOrganizationAdminHierarchy",
     *     summary="Store a new organization admin hierarchy",
     *     tags={"clientRegistration"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="organization_uuid", type="string"),
     *             @OA\Property(property="upload_excel", type="string")
     *         )
     *     ),
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="organization_uuid", type="string"),
    *                 )
    *             ),
    *             @OA\Property(property="message", type="string"),
    *             @OA\Property(property="statusCode", type="integer")
    *         )
    *     )
    * )
    */
    public function store_organization_admin_hierarchy(Request $request)
    {
        $data = Validator::make($request->all(),[
            'organization_uuid' => 'required',
            'upload_excel' => 'mimes:xls,xlsx'
        ]);

        if($data->fails()){
            $messages = $data->errors()->all();
            return response()->json(['message'=>$messages,'statusCode'=> 400]);      
        }

        $header = $request->header('Authorization');
        if($header == 'Basic ZU9wc0VudGVyOmVPcHNFbnRlckAyMDI1' && $request->file('upload_excel'))
        {
            $check_value = DB::select("SELECT organization_name 
                            FROM organizations 
                            WHERE uuid = ?", 
                            [$request->organization_uuid]
                        );
                    
            if(sizeof($check_value) == 0)
            {
                $respose =[
                    'message' => 'Organization with uuid '.$request->organization_uuid. ' not found',
                    'statusCode'=> 400
                ];
    
                return response()->json($respose);       
            }

            try
            {
                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new AdminHierarchiesImport,request()->file('upload_excel'));

                $resp_data = [
                    'organization_uuid' => $request->organization_uuid,
                ];

                $respose =[
                    'data' => $resp_data,
                    'message' =>'Organization admin hierarchy inserted Successfully',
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
    }

    /**
     * @OA\Post(
     *     path="/api/storeOranizationContactPerson",
     *     summary="Store a new oranization contact person",
     *     tags={"clientRegistration"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="first_name", type="string"),
     *             @OA\Property(property="middle_name", type="string"),
     *             @OA\Property(property="last_name", type="string"),
     *             @OA\Property(property="gender", type="string"),
     *             @OA\Property(property="phone_no", type="string"),
     *             @OA\Property(property="email", type="string"),
     *             @OA\Property(property="date_of_birth",type="string",format="date"),
     *             @OA\Property(property="address", type="string"),
     *             @OA\Property(property="employment_date", type="string",format="date"),
     *             @OA\Property(property="admin_hierarchy_uuid", type="string"),
     *             @OA\Property(property="role_name", type="string"),
     *             @OA\Property(property="employment_type_uuid", type="string"),
     *             @OA\Property(property="organization_uuid", type="string"),
     *             @OA\Property(property="contract_end_date", type="string",format="date")
     *         )
     *     ),
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="organization_uuid", type="string"),
    *                     @OA\Property(property="employment_type_uuid", type="string"),
    *                     @OA\Property(property="admin_hierarchy_uuid", type="string"),
    *                     @OA\Property(property="username", type="string"),
    *                     @OA\Property(property="defautl_password", type="string"),
    *                 )
    *             ),
    *             @OA\Property(property="message", type="string"),
    *             @OA\Property(property="statusCode", type="integer")
    *         )
    *     )
    * )
    */
    public function store_oranization_admin(Request $request)
    {
        $data = Validator::make($request->all(),[
            'first_name' => 'required',
            'middle_name' => 'required',
            'last_name' => 'required',
            'gender' => 'required',
            'phone_no' => 'required',
            'email' => 'required',
            'date_of_birth' => 'required',
            'address' => 'required',
            'employment_date' => 'required',
            'employment_type_uuid' => 'required',
            'organization_uuid' => 'required',
            'contract_end_date' => 'required',
            'admin_hierarchy_uuid' => 'required',
            'role_name' => 'required',
        ]);

        if($data->fails()){
            $messages = $data->errors()->all();
            return response()->json(['message'=>$messages,'statusCode'=> 400]);      
        }

        $header = $request->header('Authorization');
        if($header == 'Basic ZU9wc0VudGVyOmVPcHNFbnRlckAyMDI1'){
            // $user_id = auth()->user()->id;
    
            $organizations = DB::select("SELECT organization_name,organization_id
                            FROM organizations 
                            WHERE uuid = ?", 
                            [$request->organization_uuid]
                        );
                    
            if(sizeof($organizations) == 0)
            {
                $respose =[
                    'message' => 'Organization with uuid '.$request->organization_uuid. ' not found',
                    'statusCode'=> 400
                ];
    
                return response()->json($respose);       
            }

            $employmentType = DB::select("SELECT employment_type_id,employment_type_name 
                                    FROM employment_types 
                                    WHERE uuid = ?", 
                                    [$request->employment_type_uuid]
                                );

            $adminHierarchies = DB::select("SELECT admin_hierarchy_id,admin_hierarchy_name 
                                    FROM admin_hierarchies 
                                    WHERE uuid = ?", 
                                    [$request->admin_hierarchy_uuid]
                                );

            $roles = DB::select("SELECT id,name 
                                    FROM roles 
                                    WHERE name = ?", 
                                    [$request->role_name]
                                );

            if(sizeof($adminHierarchies) == 0)
            {
                $respose =[
                    'message' => 'Admin hierarchy with uuid '.$request->admin_hierarchy_uuid. ' not found',
                    'statusCode'=> 400
                ];
    
                return response()->json($respose);       
            }

            if(sizeof($employmentType) == 0)
            {
                 $respose =[
                    'message' => 'employment types with uuid '.$request->employment_type_uuid. ' not found',
                    'statusCode'=> 400
                ];
                return response()->json($respose);       
            }

            if(sizeof($roles) == 0)
            {
                $respose =[
                    'message' => 'role with name '.$request->role_name. ' not found',
                    'statusCode'=> 400
                ];
                return response()->json($respose);       
            }

            if($request->role_name == 'Project Service -Admin'){
                $service_used = 'Project Service';
            }
            else if($request->role_name == 'Human Rsource Service -Admin'){
                $service_used = 'Human Rsource Service';
            }
            else if($request->role_name == 'Asset Service -Admin'){
                $service_used = 'Asset Service';
            }
            else if($request->role_name == 'All Service -Admin'){
                $service_used = 'All Service';
            }
            else if($request->role_name == 'Asset And Project Service -Admin'){
                $service_used = 'Asset And Project Service';
            }
            else if($request->role_name == 'Human Rsource And Asset Service -Admin'){
                $service_used = 'Human Rsource And Asset Service';
            }
            else if($request->role_name == 'Project And Human Resource Service -Admin'){
                $service_used = 'Project And Human Resource Service';
            }
            else{
                $service_used = 'General';
            }

            $admin_hierarchy_id = $adminHierarchies[0]->admin_hierarchy_id;
            $employment_type_id = $employmentType[0]->employment_type_id;
            $organization_id = $organizations[0]->organization_id;
            $role_id = $roles[0]->id;
            
            try 
            {
                $auto_id = random_int(100000, 999999);
                $randomPassword = new GeneralController();
                $password = $randomPassword->randomPassword();

                $user = User::create([
                    'first_name' => $request->first_name,
                    'middle_name' => $request->middle_name,
                    'last_name' => $request->last_name,
                    'address' => $request->address,
                    'gender' => $request->gender,
                    'phone_no' => $request->phone_no,
                    'date_of_birth' => $request->date_of_birth,
                    'email' => $request->email,
                    'login_status' => 0,
                    'password' => Hash::make($password),
                    'created_by' => 1,
                ]);

                $user->assignRole($role_id);
        
                $userHierarchy = UserHierarchy::create([
                    'uuid' => Str::uuid(),
                    'employment_date' => $request->employment_date,
                    'title' => 'Administrator',
                    'admin_hierarchy_id' => $admin_hierarchy_id,
                    'employment_type_id' => $employment_type_id,
                    'organization_id' => $organization_id,
                    'contract_end_date'=> $request->contract_end_date,
                    'user_id' => $user->id,
                    'status' => Status::inactive->value,
                    'created_by' => 1,
                ]);
        
                $staff = Staffs::create([
                    'uuid' => Str::uuid(),
                    'user_id' => $user->id,
                    'payroll_no' => $auto_id,
                    'created_by' => 1,
                ]);
        
                $resp_data = [
                    'organization_uuid' => $request->organization_uuid,
                    'employment_type_uuid' => $request->employment_type_uuid,
                    'admin_hierarchy_uuid' => $request->admin_hierarchy_uuid,
                    'service_used' => $service_used,
                    'username' => $request->email,
                    'defautl_password' =>$password,
                ];

                $user->delete();

                $respose =[
                    'data' => $resp_data,
                    'message' =>'Client account inserted Successfully',
                    'statusCode'=> 201
                ];
            
                return response()->json($respose); 

            } catch (Exception $e) {
                return response()->json([
                    'statusCode' => 500,
                    'error' => $e->getMessage(),
                ]);
            }
        }
        else{
            return response()
                ->json(['message' => 'unAuthenticated','statusCode'=> 401]);
        }
    }

     /**
     * @OA\Get(
     *     path="/api/getRoles",
     *     summary="Get a list of Roles",
     *     tags={"clientRegistration"},
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="role_name", type="string"),
    *                 )
    *             ),
    *             @OA\Property(property="statusCode", type="integer", example=200)
    *         )
    *     )
    * )
    */
    public function get_roles(Request $request)
    {
        $header = $request->header('Authorization');
        if($header == 'Basic ZU9wc0VudGVyOmVPcHNFbnRlckAyMDI1')
        {
            try
            {
                $roles = DB::table('roles')
                        ->select('name as role_name')
                        ->whereIn('roles.id', [2,12,22,31,42,51,61])
                        ->get();

                $respose =[
                    'data' => $roles,
                    'statusCode'=> 200
                ];

                return response()->json($respose);
            }
            catch (Exception $e)
            {
                return response()
                        ->json(['message' => 'Internal Server error','error'=> $e->getMessage(),'statusCode'=> 500,]);
            }
        }
        else{
            return response()
                ->json(['message' => 'unAuthenticated','statusCode'=> 401]);
        }
    }

     /**
     * @OA\Get(
     *     path="/api/getSocialServiceFunds",
     *     summary="Get a list of social service fund",
     *     tags={"clientRegistration"},
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="ssf_uuid", type="integer"),
    *                     @OA\Property(property="ssf_name", type="string"),
    *                 )
    *             ),
    *             @OA\Property(property="statusCode", type="integer", example=200)
    *         )
    *     )
    * )
    */
    public function get_ssf(Request $request)
    {
        $header = $request->header('Authorization');
        if($header == 'Basic ZU9wc0VudGVyOmVPcHNFbnRlckAyMDI1')
        {
            try
            {
                $socialServiceFunds =  DB::table('social_service_funds')
                                        ->select('social_service_funds.uuid as ssf_uuid','social_service_funds.ssf_name')
                                        ->whereNull('social_service_funds.deleted_at')
                                        ->get();

                $respose =[
                    'data' => $socialServiceFunds,
                    'statusCode'=> 200
                ];

                return response()->json($respose);
            }
            catch (Exception $e)
            {
                return response()
                        ->json(['message' => 'Internal Server error','error'=> $e->getMessage(),'statusCode'=> 500,]);
            }
        }
        else{
            return response()
                ->json(['message' => 'unAuthenticated','statusCode'=> 401]);
        }
    }

     /**
     * @OA\Get(
     *     path="/api/getHealthServiceFunds",
     *     summary="Get a list of health service fund",
     *     tags={"clientRegistration"},
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="hsf_uuid", type="integer"),
    *                     @OA\Property(property="hsf_name", type="string"),
    *                 )
    *             ),
    *             @OA\Property(property="statusCode", type="integer", example=200)
    *         )
    *     )
    * )
    */
    public function get_hsf(Request $request)
    {
        $header = $request->header('Authorization');
        if($header == 'Basic ZU9wc0VudGVyOmVPcHNFbnRlckAyMDI1')
        {
            try
            {
                $healthServiceFunds =  DB::table('health_service_funds')
                                        ->select('health_service_funds.uuid as hsf_uuid','health_service_funds.hsf_name')
                                        ->whereNull('health_service_funds.deleted_at')
                                        ->get();

                $respose =[
                    'data' => $healthServiceFunds,
                    'statusCode'=> 200
                ];

                return response()->json($respose);
            }
            catch (Exception $e)
            {
                return response()
                        ->json(['message' => 'Internal Server error','error'=> $e->getMessage(),'statusCode'=> 500,]);
            }
        }
        else{
            return response()
                ->json(['message' => 'unAuthenticated','statusCode'=> 401]);
        }
    }

     /**
     * @OA\Post(
     *     path="/api/getAdminHierarchyByOrganizationUuid",
     *     summary="Store a new oranization admin hierarchy",
     *     tags={"clientRegistration"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="organization_uuid", type="string"),
     *         )
     *     ),
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="organization_uuid", type="string"),
    *                     @OA\Property(property="admin_hierarchy_uuid", type="string"),
    *                     @OA\Property(property="admin_hierarchy_name", type="string")
    *                 )
    *             ),
    *             @OA\Property(property="message", type="string"),
    *             @OA\Property(property="statusCode", type="integer")
    *         )
    *     )
    * )
    */
    public function get_admin_hierarchy_by_org_uuid(Request $request)
    {
        $header = $request->header('Authorization');
        if($header == 'Basic ZU9wc0VudGVyOmVPcHNFbnRlckAyMDI1')
        {
            $organizations = DB::select("SELECT organization_id,uuid 
                                    FROM organizations 
                                    WHERE uuid = ?", 
                                    [$request->organization_uuid]
                                );

            if(sizeof($organizations) == 0)
            {
                $respose =[
                    'message' => 'Organization with uuid '.$request->organization_uuid. ' not found',
                    'statusCode'=> 400
                ];
    
                return response()->json($respose);       
            }

            $organization_id = $organizations[0]->organization_id;

            try
            {
                $adminHierarchies = DB::table('admin_hierarchies')
                                    ->join('organizations', 'organizations.organization_id', '=', 'admin_hierarchies.organization_id')
                                    ->select('admin_hierarchies.uuid as admin_hierarchy_uuid','admin_hierarchies.admin_hierarchy_name','organizations.uuid as organization_uuid')
                                    ->where("admin_hierarchies.is_working_area",true)
                                    ->where("admin_hierarchies.organization_id",$organization_id)
                                    ->whereNull("admin_hierarchies.deleted_at")
                                    ->get();   

                $respose =[
                    'data' => $adminHierarchies,
                    'statusCode'=> 200
                ];

                return response()->json($respose);
            }
            catch (Exception $e)
            {
                return response()
                        ->json(['message' => 'Internal Server error','error'=> $e->getMessage(),'statusCode'=> 500,]);
            }
        }
        else{
            return response()
                ->json(['message' => 'unAuthenticated','statusCode'=> 401]);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/getDistricts",
     *     summary="Get a list of locations",
     *     tags={"clientRegistration"},
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="location_id", type="integer"),
    *                     @OA\Property(property="label", type="string"),
    *                 )
    *             ),
    *             @OA\Property(property="statusCode", type="integer", example=200)
    *         )
    *     )
    * )
    */
    public function get_districts()
    {
        try
        {
            $parentIds = array_merge(range(100428, 100453), [100003, 100004, 100005, 100006, 100007]);

            $geographicalLocations = DB::select("SELECT d.location_id, d.lable  as label
                                        FROM geographical_locations z
                                        JOIN geographical_locations r ON r.parent_id = z.location_id
                                        JOIN geographical_locations d ON d.parent_id = r.location_id
                                        WHERE d.parent_id::int IN (" . implode(',', $parentIds) . ")");

            $respose =[
                'data' => $geographicalLocations,
                'statusCode'=> 200
            ];

            return response()->json($respose);
        }
        catch (Exception $e)
        {
            return response()
                    ->json(['message' => 'Internal Server error','statusCode'=> 500,'error'=> $e->getMessage()]);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/getShehiasByDistrictUuid/{location_id}",
     *     summary="Get a list of locations",
     *     tags={"clientRegistration"},
     *     @OA\Parameter(
     *         name="location_id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="location_id", type="integer"),
    *                     @OA\Property(property="label", type="string"),
    *                 )
    *             ),
    *             @OA\Property(property="statusCode", type="integer", example=200)
    *         )
    *     )
    * )
    */
    public function get_shehia($location_id)
    {
        try
        {
            $district_ID = DB::select("SELECT d.location_id
                                        FROM geographical_locations z
                                        JOIN geographical_locations r ON r.parent_id = z.location_id
                                        JOIN geographical_locations d ON d.parent_id = r.location_id
                                        WHERE d.location_id = '$location_id'");

            if(sizeof($district_ID) == 0){
                return response()
                        ->json(['message' => 'No data found for uuid '.$location_id, 'statusCode'=> 400]);
            }
            else{
                $district_id = $district_ID[0]->location_id;

                $geographicalLocations = DB::select("SELECT s.location_id, s.lable as label FROM geographical_locations z
                                        JOIN geographical_locations r ON r.parent_id=z.location_id
                                        JOIN geographical_locations d ON d.parent_id=r.location_id
                                        JOIN geographical_locations s ON s.parent_id=d.location_id
                                        WHERE s.parent_id = '$district_id'");

            $respose =[
                'data' => $geographicalLocations,
                'statusCode'=> 200
            ];

            return response()->json($respose);
            }
        }
        catch (Exception $e)
        {
            return response()
                    ->json(['message' => 'Internal Server error','statusCode'=> 500,'error'=> $e->getMessage()]);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/getEmploymentTypes",
     *     summary="Get a list of employment types",
     *     tags={"clientRegistration"},
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="employment_type_uuid", type="integer"),
    *                     @OA\Property(property="employment_type_name", type="string"),
    *                 )
    *             ),
    *             @OA\Property(property="statusCode", type="integer", example=200)
    *         )
    *     )
    * )
    */
    public function get_employment_type()
    {
        try
        {
            $employmentTypes =  DB::table('employment_types')
                                    ->select('employment_types.uuid as employment_type_uuid','employment_types.employment_type_name')
                                    ->get();

            $respose =[
                'data' => $employmentTypes,
                'statusCode'=> 200
            ];

            return response()->json($respose);
        }
        catch (Exception $e)
        {
            return response()
                    ->json(['message' => 'Internal Server error','error'=> $e->getMessage(),'statusCode'=> 500,]);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/getAdminHierByOrgUuid/{organization_uuid}",
     *     summary="Get a list of locations",
     *     tags={"clientRegistration"},
     *     @OA\Parameter(
     *         name="organization_uuid",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="admin_hierarchy_uuid", type="integer"),
    *                     @OA\Property(property="admin_hierarchy_name", type="string"),
    *                 )
    *             ),
    *             @OA\Property(property="statusCode", type="integer", example=200)
    *         )
    *     )
    * )
    */
    public function get_admin_hierarchy_by_organization_uuid($organization_uuid)
    {
        try
        {
            $organizations = DB::select("SELECT organization_name,organization_id
                            FROM organizations 
                            WHERE uuid = ?", 
                            [$request->organization_uuid]
                        );
                    
            if(sizeof($organizations) == 0)
            {
                $respose =[
                    'message' => 'Organization with uuid '.$request->organization_uuid. ' not found',
                    'statusCode'=> 400
                ];
    
                return response()->json($respose);       
            }

            $organization_id = $organizations[0]->organization_id;

            $adminHierarchies = DB::table('admin_hierarchies')
                                ->select('admin_hierarchies.admin_hierarchy_id','admin_hierarchies.admin_hierarchy_name')
                                ->where("admin_hierarchies.is_working_area",true)
                                ->where("admin_hierarchies.organization_id",$organization_id)
                                ->whereNull("admin_hierarchies.deleted_at")
                                ->get(); 

            $respose =[
                'data' => $adminHierarchies,
                'statusCode'=> 200
            ];

            return response()->json($respose);

        }
        catch (Exception $e)
        {
            return response()
                    ->json(['message' => 'Internal Server error','statusCode'=> 500,'error'=> $e->getMessage()]);
        }
    }


    /**
     * @OA\Post(
     *     path="/api/storeTrainingRequest",
     *     summary="Store a new application request",
     *     tags={"trainingRegistration"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="applicant_id", type="integer"),
     *             @OA\Property(property="training_id", type="integer"),
     *             @OA\Property(property="applicant_training_id", type="integer"),
     *             @OA\Property(property="app_training_attach_id", type="integer"),
     *             @OA\Property(property="application_later", type="string")
     *         )
     *     ),
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="applicant_id", type="integer"),
    *                     @OA\Property(property="app_training_attach_id", type="integer"),
    *                     @OA\Property(property="applicant_training_id", type="integer"),
    *                     @OA\Property(property="app_file_name", type="string"),
    *                     @OA\Property(property="training_id", type="integer")
    *                 )
    *             ),
    *             @OA\Property(property="message", type="string"),
    *             @OA\Property(property="statusCode", type="integer")
    *         )
    *     )
    * )
    */
    public function store_training_request(Request $request)
    {
        $auto_id = random_int(100, 999).time();

        $data = Validator::make($request->all(),[
            'applicant_id' => 'required',
            'training_id' => 'required',
            'application_later' => 'required',
        ]);

        if($data->fails()){
            $messages = $data->errors()->all();
            return response()->json(['message'=>$messages,'statusCode'=> 400]);      
        }

        if(($request->applicant_training_id && $request->applicant_training_id  != "null") && ($request->app_training_attach_id && $request->app_training_attach_id  != "null"))
        {
            $applicant_id = $request->applicant_id;
            $applicant_training_id = $request->applicant_training_id;
            $app_training_attach_id = $request->app_training_attach_id;

            if($request->file('application_later'))
            {
                $admission_later = $request->file('application_later');
    
                $file_name = ($admission_later)->getClientOriginalName();
                $temp = explode(".", $file_name);
                $newfilename = random_int(1000000000, 9999999999) . $auto_id.'.' . end($temp);
                $admission_later->move(public_path("uploads/ApplicationFile/"), $newfilename);

                try
                {
                    $applicantTraining = ApplicantTraining::find($applicant_training_id);
                    $applicantTraining->training_id  = $request->training_id;
                    $applicantTraining->app_status = Status::submitted->value;
                    $applicantTraining->applicant_id = $applicant_id;
                    $applicantTraining->update();

                    $applicantTrainingAttachment = ApplicantTrainingAttachment::find($app_training_attach_id);
                    $applicantTrainingAttachment->applicant_training_id  = $applicant_training_id;
                    $applicantTrainingAttachment->training_id = $request->training_id;
                    $applicantTrainingAttachment->applicant_id  = $applicant_id;
                    $applicantTrainingAttachment->app_file_name = $newfilename;
                    $applicantTrainingAttachment->update();

                    $resp_data = [
                        'applicant_id' => $applicant_id,
                        'training_id' =>$request->training_id,
                        'app_training_attach_id' => $applicant_advert_attach_id,
                        'applicant_training_id' => $applicant_training_id,
                        'app_file_name' => $newfilename,
                    ];

                    $respose =[
                        'data' => $resp_data,
                        'message' => 'Your information updated successfully',
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose); 
                }
                catch (Exception $e)
                {
                    return response()
                            ->json(['message' => 'Internal Server error','statusCode'=> 500,'error'=> $e->getMessage()]);
                }
            }
            else
            {
                $resp_data = [
                    'applicant_id' => $applicant_id,
                    'training_id' =>$request->training_id,
                ];

                $respose =[
                    'data' => $resp_data,
                    'message' => 'No upload file submitted, Please submit the file',
                    'statusCode'=> 404
                ];
        
                return response()->json($respose); 
            }
        }
        else
        {
            $check_value = DB::table('applicant_trainings')
                            ->join('applicants' ,'applicants.applicant_id' ,'=','applicant_trainings.applicant_id')
                            ->where('applicant_trainings.applicant_id',$request->applicant_id)
                            ->where('applicant_trainings.training_id',$request->training_id)
                            ->get();

            if(sizeof($check_value) != 0){
                return response()->json(['message'=>'You have already apply this training','statusCode'=> 400]);      
            }

            if(!$request->file('application_later'))
            {
               $resp_data = [
                    'applicant_id' => $request->applicant_id,
                    'training_id' =>$request->training_id,
                ];

                $respose =[
                    'data' => $resp_data,
                    'message' => 'No upload file submitted, Please submit the file',
                    'statusCode'=> 404
                ];
        
                return response()->json($respose); 
            }
            else if($request->file('application_later'))
            {
                $admission_later = $request->file('application_later');
    
                $file_name = ($admission_later)->getClientOriginalName();
                $temp = explode(".", $file_name);
                $newfilename = random_int(1000000000, 9999999999) .$auto_id. '.' . end($temp);
                $admission_later->move(public_path("uploads/ApplicationFile/"), $newfilename);

                try
                {
                    $applicantTraining = ApplicantTraining::create([ 
                        'uuid' => Str::uuid(),
                        'training_id' => $request->training_id,
                        'app_status' => Status::submitted->value,
                        'applicant_id' => $request->applicant_id,
                    ]);

                    $applicantTrainingAttachment = ApplicantTrainingAttachment::create([ 
                       'uuid' => Str::uuid(),
                        'app_file_name' => $newfilename,
                        'upload_type_id' => 29,
                        'training_id' => $request->training_id,
                        'applicant_id' => $request->applicant_id,
                        'applicant_training_id' =>  $applicantTraining->applicant_training_id,
                    ]);
            
                    $resp_data = [
                        'applicant_id' => $request->applicant_id,
                        'app_training_attach_id' => $applicantTrainingAttachment->app_training_attach_id,
                        'training_id' => $request->training_id,
                        'applicant_training_id' => $applicantTraining->applicant_training_id,
                    ];

                    $respose =[
                        'data' => $resp_data,
                        'message' => 'Your information saved successfully',
                        'statusCode'=> 201
                    ];
            
                    return response()->json($respose); 
                }
                catch (Exception $e)
                {
                    return response()
                            ->json(['message' => 'Internal Server error','statusCode'=> 500,'error'=> $e->getMessage()]);
                }
            }else{
                return response()
                    ->json(['message' => 'admission later not Present','statusCode'=> 404]);
            }
        }
    }

    /**
     * @OA\Get(
     *     path="/api/getTraining",
     *     summary="Get a list of trainings",
     *     tags={"trainingRegistration"},
    *     @OA\Response(
    *         response=200,
    *         description="Successful operation",
    *         @OA\Header(
    *             header="Cache-Control",
    *             description="Cache control header",
    *             @OA\Schema(type="string", example="no-cache, private")
    *         ),
    *         @OA\Header(
    *             header="Content-Type",
    *             description="Content type header",
    *             @OA\Schema(type="string", example="application/json; charset=UTF-8")
    *         ),
    *         @OA\JsonContent(
    *             type="object",
    *             @OA\Property(
    *                 property="data",
    *                 type="array",
    *                 @OA\Items(
    *                     type="object",
    *                     @OA\Property(property="uuid", type="integer"),
    *                     @OA\Property(property="training_id", type="integer"),
    *                     @OA\Property(property="training_name", type="string")
    *                 )
    *             ),
    *             @OA\Property(property="statusCode", type="integer", example=200)
    *         )
    *     )
    * )
    */
    public function get_training()
    {
        $training = DB::table('trainings')
                    ->select('trainings.training_id','trainings.training_name','trainings.uuid','trainings.special_consideration','trainings.is_training')
                    ->where('trainings.is_published',true)
                    ->whereNull('trainings.deleted_at')
                    ->get();

        $respose =[
            'data' => $training,
            'statusCode'=> 200
        ];
        return response()->json($respose);
    }

}
