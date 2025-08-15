<?php

namespace App\Http\Controllers\MVC\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use Spatie\Permission\Models\Permission;
use Exception;
use DB;

class PermissionController extends Controller
{

    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');

        $this->middleware('permission:View Permission', ['only' => ['index']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(auth()->user()->can('View Permission') && auth()->user()->can('Project Module') && auth()->user()->can('HR Module') && auth()->user()->can('Asset Module') )
        {
            try
            {
                $permission = DB::table('permissions')
                                ->orderBy('id','asc')->get();
                
                        
                return view('management.permission.index')->with('permission',$permission);
            }
            catch (Exception $e){
        
                return Redirect::back()->with(['error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Permission') && auth()->user()->can('Project Module') && auth()->user()->can('HR Module'))
        {
            try
            {
                $permission = DB::table('permissions')
                                ->whereIn('permissions.id',['1', '2', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', 
                                '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', 
                                '41', '42','43', '44', '45', '46', '47', '48', '49', '50', '51', '52', '53', '54', '55', '56', '57', '58', '59', '60', 
                                '61', '62','63', '64', '65', '66', '67', '68', '69', '70', '71', '72', '73', '74', '75', '76', '77', '78', '79', '80', 
                                '81', '82', '83', '84', '85', '86','91', '92', '93', '94', '95', '96', '97', '98', '99', '100', 
                                '101', '102', '103', '104', '105', '106', '107', '108', '109'])
                                ->orderBy('id','asc')->get();
                
                return view('management.permission.index')->with('permission',$permission);
            }
            catch (Exception $e){
        
                return Redirect::back()->with(['error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Permission') && auth()->user()->can('Project Module') && auth()->user()->can('Asset Module'))
        {
            try
            {
                $permission = DB::table('permissions')
                                ->whereIn('permissions.id',['1', '2', '3', '4', '5', '6', '7', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', 
                                '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', 
                                '41', '42', '43', '44', '45', '46', '47', '48', '49', '50', '51', '52', '53', '54', '55', '56', '57', '58', '59', '60', '61', '62', '63', '64', '65', '66', '67', '68', '69', '70', '71', '72', '73', '74', '75', '76', '77', '78', '79', '80', '81', '82', '87', '88', '89', '90', '100', '101', '102', '103'])
                                ->orderBy('id','asc')->get();
                
                return view('management.permission.index')->with('permission',$permission);
            }
            catch (Exception $e){
        
                return Redirect::back()->with(['error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Permission') && auth()->user()->can('HR Module') && auth()->user()->can('Asset Module'))
        {
            try
            {
                $permission = DB::table('permissions')
                                ->whereIn('permissions.id',['1', '2', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', 
                                '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', 
                                '41', '42', '51', '52', '53', '54', '55', '56', '57', '58', '59', '60', 
                                '61', '62', '79', '80', 
                                '81', '82', '83', '84', '85', '86','91', '92', '93', '94', '95', '96', '97', '98', '99', '100', 
                                '101', '102', '103', '104', '105', '106', '107', '108', '109'])
                                ->orderBy('id','asc')->get();
                
                return view('management.permission.index')->with('permission',$permission);
            }
            catch (Exception $e){
        
                return Redirect::back()->with(['error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Permission') && auth()->user()->can('HR Module'))
        {
            try
            {
                $permission = DB::table('permissions')
                                ->whereIn('permissions.id',['1', '2', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', 
                                '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', 
                                '41', '42', '51', '52', '53', '54', '55', '56', '57', '58', '59', '60', 
                                '61', '62', '79', '80', 
                                '81', '82', '83', '84', '85', '86','91', '92', '93', '94', '95', '96', '97', '98', '99', '100', 
                                '101', '102', '103', '104', '105', '106', '107', '108', '109'])
                                ->orderBy('id','asc')->get();
                
                return view('management.permission.index')->with('permission',$permission);
            }
            catch (Exception $e){
        
                return Redirect::back()->with(['error' => $e->getMessage()]);
            }
        }
        else if(auth()->user()->can('View Permission') && auth()->user()->can('Asset Module'))
        {
            
        }
        else if(auth()->user()->can('View Permission') && auth()->user()->can('Project Module'))
        {
            try
            {
                $permission = DB::table('permissions')
                                ->whereIn('permissions.id',['1', '2', '3', '4', '5', '6', '7', '9', '10', '11', '12', '13', '14', '15', '16', '17', '18', '19', '20', 
                                '21', '22', '23', '24', '25', '26', '27', '28', '29', '30', '31', '32', '33', '34', '35', '36', '37', '38', '39', '40', 
                                '41', '42', '43', '44', '45', '46', '47', '48', '49', '50', '51', '52', '53', '54', '55', '56', '57', '58', '59', '60', '61', '62', '63', '64', '65', '66', '67', '68', '69', '70', '71', '72', '73', '74', '75', '76', '77', '78', '79', '80', '81', '82', '87', '88', '89', '90', '100', '101', '102', '103'])
                                ->orderBy('id','asc')->get();
                
                return view('management.permission.index')->with('permission',$permission);
            }
            catch (Exception $e){
        
                return Redirect::back()->with(['error' => $e->getMessage()]);
            }
        }
        else{
            return Redirect::back()->with(['error' => 'Unauthorized']);
            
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
        //
        return response()->json(['statusCode'=> 200]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
