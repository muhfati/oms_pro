<?php

namespace App\Http\Controllers\MVC\Setup;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\GeographicalLocationImport;
use App\Models\GeographicalLocation;
use App\Models\user;
use Exception;
use DB;

class GeographicalLocationController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');

        $this->middleware('permission:View Location|Create Location|Create Location|View Location|Update Location|Update Location|Delete Location', ['only' => ['index','create','store','show','edit','update','destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(auth()->user()->can('View Location'))
        {
            try
            {
                $geographical_locations = DB::table('geographical_locations')
                ->join('users', 'users.id', '=', 'geographical_locations.created_by')
                ->select('geographical_locations.*')
                // ->whereNull('geographical_locations.deleted_at')
                ->get();

                return view('management.gegraphicalLocation.index')->with('geographical_locations',$geographical_locations);
            }
            catch (Exception $e){

                $errorResponse = [
                    'message'=>'Internal Server Error'
                ];

                return view('admin.gegraphicalLocation.index')->with(['geographical_locations'=>[],'errorResponse'=>$errorResponse]);
            }
        }
        else{
            return abort(403);  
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
        if(auth()->user()->can('Create Location') && $request->file('upload_excel'))
        {
            try{
                $this->validate($request, [
                    'upload_excel' => 'mimes:xls,xlsx'
                ]);

                $path = $request->file('upload_excel')->getRealPath();
                $data = Excel::import(new GeographicalLocationImport,request()->file('upload_excel'));

                $respose =[
                    'message'=>'Geographical Location Uploaded Successfuly'
                ];

                return response()->json($respose);
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Internal Server Error',
                    'error'=>$e->failures()
                ];

                return response()->json($errorResponse);
            } 
        }
        else if(auth()->user()->can('Create Location'))
        {
            $user_id = auth()->user()->id;

            $this->validate($request, [
                'location_name' => 'required|unique:geographical_locations',
                'parent_id' => 'required',
                'lable' =>'required|min:25',
            ]);

            try{
                $GeographicalLocation = GeographicalLocation::create([
                    'location_name' => $request->input('location_name'),
                    'parent_id' => $request->input('parent_id'),
                    'lable' => $request->input('lable'),
                    'created_by' => $user_id
                ]);
    
                return redirect('location')->with('message', ' New Location Are Recorded Seccessfuly !!!');
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Inernal Server Error'
                ];

                return response()->json($errorResponse);
            }
        }
        else{
            return abort(403);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($location_id)
    {
        if(auth()->user()->can('Delete Location'))
        {
            $user_id = auth()->user()->id;
            try{
                $GeographicalLocation = GeographicalLocation::withTrashed()->find($location_id);
                $GeographicalLocation->deleted_at  = null;
                $GeographicalLocation->created_by = $user_id;
                $GeographicalLocation->update();

                $successResponse = [
                    'message'=>'Geographical Location Activated Succefully'
                ];

                return response()->json($successResponse);
                
            }
            catch (Exception $e){

                $errorResponse = [
                    'message'=>'Inernal Server Error'
                ];

                return response()->json($errorResponse);
            } 
        }
        else{
            return abort(403);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($location_id)
    {
        if(auth()->user()->can('Update Location'))
        {
            try{
                $geographical_locations = DB::table('geographical_locations')
                ->select('geographical_locations.*')
                ->where('location_id', '=',$location_id)
                ->whereNull('deleted_at')
                ->get();

                if (sizeof($geographical_locations) > 0)
                {
                    return view('admin.location.edit')->with(['geographical_locations'=>$geographical_locations]);
                }else{

                    return abort(500);
                }
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Inernal Server Error'
                ];

                return response()->json($errorResponse); 
            }
        }
        else{
            return abort(403);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $location_id)
    {
        if(auth()->user()->can('Update Location'))
        {
            try{
                $user_id = auth()->user()->id;

                $this->validate($request, [
                    'location_name' => 'required|unique:geographical_locations',
                    'parent_id' => 'required',
                    'lable' =>'required|min:25',
                ]);
    
                $GeographicalLocation = GeographicalLocation::find($location_id);
                $GeographicalLocation->location_name  = $request->input('location_name');
                $GeographicalLocation->parent_id = $request->input('parent_id');
                $GeographicalLocation->created_by = $user_id;
                $GeographicalLocation->update();
    
                return redirect('location')->with('message', ' Location recorded updated successfully Seccessfuly !!!');
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Inernal Server Error'
                ];

                return response()->json($errorResponse);   
            }
        }
        else{
            return abort(403); 
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($location_id)
    {
        if(auth()->user()->can('Delete Location'))
        {
            try{
                $delete = GeographicalLocation::find($location_id);
                if ($delete != null) {
                    $delete->delete();

                    $successResponse = [
                        'message'=>'Geographical Location Blocked Succefully'
                    ];

                    return response()->json($successResponse);
                }
            }
            catch (Exception $e){
                $errorResponse = [
                    'message'=>'Inernal Server Error'
                ];

                return response()->json($errorResponse);
            }  
        }
        else{
            return abort(403);
        }
    }
}
