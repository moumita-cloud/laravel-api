<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function sendResponse($data,$message){
        $response = [
            'status' => true,
            'message' => $message,
            'data' => $data,
        ];

        return response()->json($response,200);
    }

    public function errorResponse($message,$errorMessage=[], $code=404){
            $response = [
                'status' => false,
                'message' => $message,
                'error' => $errorMessage,
            ];

            return response()->json($response,$code);
    }
}
