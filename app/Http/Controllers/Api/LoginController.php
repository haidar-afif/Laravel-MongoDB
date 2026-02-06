<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
     public function __invoke(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $credentials =$request->only('email','password');

        if (!$token = auth()->guard('api')->attempt($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'User atau Password salah'
            ], 401);
        } 
        else {
            return response()->json([
                'success' => true,
                'message' => 'Login berhasil',
                'user' => auth()->guard('api')->user(),
                'token' => $token

            ], 200) ;
        }   
    }
}
