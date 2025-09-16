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
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    use ApiTrait;
    //
    public function show(){
        $user = User::find(Auth::user()->id);
        if(!$user){
            return $this->failureResponse('user is not fount',404);
        }
        return $this->successResponse('success',200,new UserResource($user));
    }
    public function update(Request $request){
        $validator = Validator::make($request->all(),[
            'name' => 'required|max:255',
            'email' => ['required', 'string', 'email', Rule::unique('users')->ignore(Auth::user()->id)],
            'phone_number' => 'required|min:9|max:20',
        ]);
        if($validator->fails()){
            return $this->failureResponse($validator->errors(),422);
        }
        $user = User::find(Auth::user()->id);
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number
        ]);
        return $this->successResponse('user has been updated successfully',200, new UserResource($user));


    }
    public function resetPassword(Request $request){
        $validator = Validator::make($request->all(),[
            'password' => 'required|string|min:8'
        ]);
        if($validator->fails()){
            return $this->failureResponse($validator->errors(),422);
        }
        $user = User::find(Auth::user()->id);
        $user->update([
            'password' => Hash::make($request->password)
        ]);
        return $this->successResponse('reset password successfully',200);
    }
}
