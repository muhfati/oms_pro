<?php

namespace App\Http\Controllers\MVC\Setup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MVC\Setup\GeneralController;
use Illuminate\Support\Facades\Redirect;
use App\Models\ConfidentialDocument;
use App\Models\UserHierarchy;
use Illuminate\Support\Str;
use App\Enums\Status;
use Exception;
use DB;

class ConfidentialDocumentController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('permission:View Confidential Document|Create Confidential Document|Create Confidential Document|View Confidential Document|Update Confidential Document|Delete Confidential Document', ['only' => ['index','create','store','show','edit','update','destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user_id = auth()->user()->id;
        $routeName = Route::currentRouteName();
        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('View Confidential Document') || auth()->user()->can('Change Password'))
        {
            $organizationDetails = new GeneralController();
            $organizationData =  $organizationDetails->getUserOrganizationDetails();

            $organization_id = $organizationData[0]->organization_id;

            try
            {    
                if($routeName == 'secretariat')
                {
                    $confidentialDocuments = DB::table('confidential_documents')
                                            ->join('users', 'users.id', '=', 'confidential_documents.created_by')
                                            ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                                            ->join('users as r', 'r.id', '=', 'confidential_documents.forwaard_to')
                                            ->select('confidential_documents.*','users.first_name','users.middle_name','users.last_name','r.first_name as receiver_first','r.middle_name as receiver_middle','r.last_name as receiver_last')
                                            ->where('confidential_documents.upload_type_id',23 )
                                             ->where('confidential_documents.forwaard_to',$user_id )
                                            ->where('user_hierarchies.organization_id',$organization_id)
                                            ->whereNull('confidential_documents.deleted_at')
                                            ->get();

                    return view('management.confidentialDocument.secretariat')->with(['secretariatDocuments'=>$confidentialDocuments]);
                }
                else{
                    
                    $confidentialDocuments = DB::table('confidential_documents')
                                            ->join('users', 'users.id', '=', 'confidential_documents.created_by')
                                            ->join('user_hierarchies', 'user_hierarchies.user_id', '=', 'users.id')
                                            ->join('users as r', 'r.id', '=', 'confidential_documents.forwaard_to')
                                            ->select('confidential_documents.*','users.first_name','users.middle_name','users.last_name','r.first_name as receiver_first','r.middle_name as receiver_middle','r.last_name as receiver_last')
                                            ->where('confidential_documents.forwaard_to',$user_id )
                                            ->where('user_hierarchies.organization_id',$organization_id)
                                            ->where('confidential_documents.upload_type_id',24 )
                                            ->get();

                    return view('management.confidentialDocument.index')->with(['confidentialDocuments'=>$confidentialDocuments]);
                }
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
        $receivers = $request->input('receiver');
        $requestComment = $request->input('requestComment');
        $uploadTypeId = $request->input('upload_type_id');

        $organizationDetails = new GeneralController();
        $organizationData =  $organizationDetails->getUserOrganizationDetails();

        $organization_id = $organizationData[0]->organization_id;
        
        if(auth()->user()->can('Create Confidential Document') || auth()->user()->can('Change Password'))
        {
            if($request->file('request_file_name'))
            {
                $pasport_size = $request->file('request_file_name');
                $file_name = ($pasport_size)->getClientOriginalName();
                $temp = explode(".", $file_name);
                $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                $pasport_size->move(public_path("uploads/organizationDocuments/"), $newfilename);

                try
                {
                    foreach ($receivers as $index => $value) 
                    {
                        $confidentialDocument = ConfidentialDocument::create([
                            'uuid' => Str::uuid(),
                            'file_name' => $newfilename,
                            'app_comment' => $requestComment,
                            'upload_type_id' => $uploadTypeId,
                            'status' => Status::submitted->value,
                            'forwaard_to' => $value,
                            'organization_id' => $organization_id,
                            'created_by' => $user_id
                        ]);
                    }
            
                    $respose =[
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
                $errorResponse = [
                    'statusCode'=> 404,
                    'meassage'=>'Confidential Document file not present'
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
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($confidential_document_id)
    {
        if(auth()->user()->can('Delete Confidential Document') || auth()->user()->can('Change Password'))
        {
            $user_id = auth()->user()->id;
            try{
                $confidentialDocument = ConfidentialDocument::withTrashed()->find($confidential_document_id);
                $confidentialDocument->deleted_at  = null;
                $confidentialDocument->update();

                $successResponse = [
                    'message'=>'Confidential Document unBlock Successfuly',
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
    public function edit($confidential_document_id)
    {
        $user_id = auth()->user()->id;

        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Update Confidential Document') || auth()->user()->can('Change Password'))
        {
            $confidentialDocuments = DB::table('confidential_documents')
                                    ->join('users', 'users.id', '=', 'confidential_documents.created_by')
                                    ->join('users as r', 'r.id', '=', 'confidential_documents.forwaard_to')
                                    ->select('confidential_documents.*','users.first_name','users.middle_name','users.last_name','r.first_name as receiver_first','r.middle_name as receiver_middle','r.last_name as receiver_last')
                                    ->where('banks.bank_id',$confidential_document_id)
                                    ->get();

            $successResponse = [
                'message'=>'Bank Get Successfuly',
                'statusCode'=> 200
            ];

            return response()->json([$confidentialDocuments,$successResponse]);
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
    public function update(Request $request, $confidential_document_id)
    {
        $user_id = auth()->user()->id;
        $auto_id = random_int(10000, 99999).time();

        if(auth()->user()->hasRole('ROLE ADMIN') || auth()->user()->can('Update Confidential Document') || auth()->user()->can('Change Password'))
        {
            if($request->file('file'))
            {
                $pasport_size = $request->file('file');
                $file_name = ($pasport_size)->getClientOriginalName();
                $temp = explode(".", $file_name);
                $newfilename = random_int(1000000000, 9999999999).time() . '.' . end($temp);
                $pasport_size->move(public_path("uploads/organizationDocuments/"), $newfilename);

                try
                {
                    $confidentialDocument = ConfidentialDocument::find($confidential_document_id);
                    $confidentialDocument->file_name = $newfilename;
                    $confidentialDocument->app_comment = $request->app_comment;
                    $confidentialDocument->status = Status::submitted->value;
                    $confidentialDocument->forwaard_to  = $request->forwaard_to;
                    $confidentialDocument->created_by = $user_id;
                    $confidentialDocument->update();

                    $successResponse = [
                        'message'=>'Confidential Document Update Successfuly',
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
                    'statusCode'=> 404,
                    'meassage'=>'Confidential Document file not present'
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
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($confidential_document_id)
    {
        if(auth()->user()->can('Delete Confidential Document') || auth()->user()->can('Change Password'))
        { 
            $delete = ConfidentialDocument::find($confidential_document_id);
            $delete->delete();

            $successResponse = [
                'message'=>'Confidential Document Blocked Successfuly',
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
