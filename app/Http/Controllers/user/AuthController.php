<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Http\Resources\user\UserResource;
use App\Models\User;
use App\Traits\ApiTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    use ApiTrait;
    //
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',

        ]);

        if ($validator->fails()) {
            return $this->failureResponse($validator->errors(), 422);
        }

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = User::where('email', $request->email)->first();
            $token = $user->createToken('access-token')->plainTextToken;
            $data = [
                'user' => new UserResource($user),
                'token' => $token
            ];
            return $this->successResponse('login successfully', 200, $data);
        }

        return $this->failureResponse('Invalid credentials', 422);
    }
    public function signup(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|max:255',
            'email' => 'required|unique:users|string',
            'password' => 'required|string|min:8',
            'phone_number' => 'required|min:9|max:20',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180'
        ]);
        if ($validator->fails()) {
            return $this->failureResponse($validator->errors(), 422);
            //return response()->json($validator->errors(),422);
        }


        $user = new User([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone_number' => $request->phone_number,
            'longitude' => $request->longitude,
            'latitude' => $request->latitude
        ]);

        $user->save();
        $token = $user->createToken('access-token')->plainTextToken;
        $data = [
            'token' => $token,
            'user' => new UserResource($user)
        ];
        return $this->successResponse('Successful register', 201, $data);
    }
    public function logout()
    {

        Auth::user()->currentAccessToken()->delete();
        return $this->successResponse('successfully logged out', 200);
    }
}
