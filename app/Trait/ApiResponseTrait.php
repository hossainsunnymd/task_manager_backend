<?php

namespace App\Trait;

trait ApiResponseTrait
{
    protected function successResponse(mixed $data=null,$message='', $code = 200)
    {
        return response()->json(['status'=>true,'data' => $data,'message' => $message], $code);
    }

    protected function errorResponse($message=[], $code = 500)
    {
        return response()->json(['status'=>false,'message' => $message], $code);
    }
}
