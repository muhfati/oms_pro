<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\DrivesSendMail;
use App\Models\user;
use App\Models\CartPayment;
use App\Models\Payment;
use Validator;
use App\Models\subjects;
use DB;

class MobileApiController extends Controller
{
    /**
    * Create a new controller instance.
    *
    * @return void
    */
    public function __construct()
    {
        $this->middleware('auth:sanctum');

        $this->middleware('permission:User Profile|View Chargeable Cos|View Building|View Payment Typ|Create Payment|View Payment', ['only' => ['profile','chargeable_costs','building_details','payment_type_details','payment','payment_history']]);
    }

    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function chargeable_costs($building_type_id)
    {
        
        try{
            $chargeable_costs = DB::table('chargeable_costs')
                                        ->join('users', 'users.id', '=', 'chargeable_costs.created_by')
                                        ->join('building_types', 'building_types.building_type_id', '=', 'chargeable_costs.building_type_id')
                                        ->select('chargeable_costs.*','users.first_name','users.middle_name','users.last_name','building_types.building_type_name','building_types.building_type_id')
                                        ->whereNull('chargeable_costs.deleted_at')
                                        ->where('chargeable_costs.building_type_id',$building_type_id)
                                        ->get();
        }
        catch(Exception $e){
            return response()->json(['data'=>$e->getMessage(),'status'=> 500]);
        }

        if(sizeof($chargeable_costs)== 0)
        {
            return response()->json(['data'=>$chargeable_costs,'status'=> 404]);
            // return response()->json($chargeable_costs,401);
        }else{
            return response()->json(['data'=>$chargeable_costs,'status'=> 200]);
            // return response()->json($chargeable_costs, 200);
        }
    }

    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function profile()
    {
       try{ 
            $profile = DB::table('users')
                            ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                            ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                            ->select('users.first_name','users.middle_name','users.last_name','users.address','users.gender','users.phone','roles.name')
                            ->whereNull('users.deleted_at')
                            ->where('users.id','=',auth()->user()->id)
                            ->get();  

        }
        catch(Exception $e){
            return response()->json(['data'=>$e->getMessage(),'status'=> 500]);
        }

        if(sizeof($profile)== 0)
        {
            return response()->json(['data'=>$profile,'status'=> 404]);
            // return response()->json($profile,404);
        }else{
            return response()->json(['data'=>$profile,'status'=> 200]);
            // return response()->json($profile, 200);
        }
    }

    /**
    * Display a listing of the resource.
    *
    * @return \Illuminate\Http\Response
    */
    public function dashboard()
    {
        $user_id = auth()->user()->id;

        try{
           
            $total_user = DB::select("SELECT COUNT(id) as total_user FROM users WHERE id !='1' AND created_by ='$user_id'");
            
            $total_organization = DB::select("SELECT COUNT(organization_id) as total_organization FROM organizations WHERE deleted_at IS NULL");

            $total_build_count = DB::table('payments')
                                    ->selectRaw('COUNT(*) as count')
                                    ->where('payments.created_by', $user_id)
                                    ->whereBetween('payments.created_at',[$start_date->format('Y-m-d'), $end_date->format('Y-m-d')])
                                    ->get();

            $total_cart_count = DB::table('cart_payments')
                                    ->selectRaw('COUNT(*) as count')
                                    ->where('cart_payments.created_by', $user_id)
                                    ->whereBetween('cart_payments.created_at', [$start_date->format('Y-m-d'), $end_date->format('Y-m-d')])
                                    ->get();

            $card = ['total_build_income'=>$total_build_income[0]->total_cost,'total_cart_income'=>$total_cart_income[0]->total_cost,'total_build_count'=>$total_build_count[0]->count,'total_cart_count'=>$total_cart_count[0]->count];
        }
        catch (Exception $e){
            return response()->json(['data'=>$e->getMessage(),'status'=> 500]);
        } 


        if(sizeof($card)== 0)
        {
            return response()->json(['data'=>$card,'status'=> 404]);
        }else{
            return response()->json(['data'=>$card,'status'=> 200]);
        }
    }
}
