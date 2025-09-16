<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Http\Resources\user\FeedbackResource;
use App\Models\Feedback;
use App\Models\User;
use App\Traits\ApiTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class FeedbackController extends Controller
{
    //
    use ApiTrait;
    public function store(Request $request){
        $validator = Validator::make($request->all(),[
            'feedback' => ['required','string'],
        ]);
        if($validator->fails()){
            return $this->failureResponse($validator->errors(),422);
        }
        $user = User::find(Auth::user()->id);
        $user->feedbacks()->create([
            'feedback' => $request->feedback,
        ]);
        return $this->successResponse('feedback created successfully',201);
    }
    public function index(){
        $feedbacks = Feedback::all();
        if($feedbacks->isEmpty()){
            return $this->failureResponse('there is not any feedbacks',404);
        }
        return $this->successResponse('success',200,FeedbackResource::collection($feedbacks));
    }
}
