<?php

namespace App\Traits;

trait ApiTrait
{
    //
    public function successResponse($message,$code,$data = null){
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data   
        ],$code);

    }
    public function failureResponse($error,$code){
        return response()->json([
            'status' => false,
            'error' => $error,
              
        ],$code);

    }  
}
