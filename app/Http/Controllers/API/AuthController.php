<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\AutoGenerate;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use App\Models\sub_stu_pays;
use App\Models\students;
use App\Models\payments;
use App\Models\User;
use Auth;
use Validator;
use DB;

class AuthController extends Controller
{
    //
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function login(Request $request)
    {
        $data = Validator::make($request->all(),[
            'email' => 'required|string|email|max:255',
            'password' => 'required'
        ]);

        if($data->fails()){
            return response()->json($data->errors());       
        }

        $user = User::where('email', $request['email'])->first();
        if(!$user || !Hash::check($request->password,$user->password)){
            return response()
                ->json(['message' => 'Unauthorized','status'=> 401]);
        }
        else{
            $token = $user->createToken('auth_token')->plainTextToken;
            $respose =[
                'user'=>$user,
            ];
            return response()->json(['access_token' => $token,'data'=>$user,'status'=> 200]);
        }
    }

    // method for user logout and delete token
    public function logout()
    {
        auth()->user()->tokens()->delete();

        return response()->json(['status'=> 401]);
    }

}
