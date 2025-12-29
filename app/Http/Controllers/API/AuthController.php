<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\User;

class AuthController extends Controller
{
    public function signup(Request $request){
        $validUser = Validator::make(
            $request->all(),
            ['name' => 'required',
            'phone' => 'required|numeric',
            'email' => 'required|email|unique:users,email',
            'password' => 'required']
        );

        if($validUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'not validated',
                'errors' -> $validUser->errors()->all()

            ],401);
        }

        $user = User::create([
            'name' => $request->name,
            'email'=> $request->email,
            'phone' =>$request->phone,
            'password' => $request->password,
        ]);

        return response()->json([
            'status' =>true,
            'message' => 'User create Successfully',
            'data' => $user,
        ],200);

    }

    public function login(Request $request){
         $validUser = Validator::make(
            $request->all(),
            ['email' => 'required|email',
            'password' => 'required']
        );

        if($validUser->fails()){
            return response()->json([
                'status' => false,
                'message' => 'Authorization error',
                'errors' -> $validUser->errors()->all()

            ],404);
        }
    /*     $user = User::where('email',$request->email)->first();
        if(!$user || !Hash::check($request->password, $user->password)){
             return response()->json([
                'status' => false,
                'message' => 'Email And password does not match',
            ],401);
        }

        return response()->json([
                'status' => true,
                'message' => 'Login successfully',
                'token' => $user->createToken('api token')->plainTextToken,
                'token_type' =>'bearer'
            ],200); */

        //when check api in postman
        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){
            $user = Auth::user();

            return response()->json([
                'status' => true,
                'message' => 'Login successfully',
                'token' => $user->createToken('api token')->plainTextToken,
                'token_type' =>'bearer'
            ],200);
        }else{
            return response()->json([
                'status' => false,
                'message' => 'Email And password does not match',
            ],401);
        }
        
    }

    public function logout(Request $request){
        $user = $request->user();
        $user->tokens()->delete();

        return response()->json([
                'status' => true,
                'user' => $user,
                'message' => 'logout Successfully',
            ],200);
    }
}
