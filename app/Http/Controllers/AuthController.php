<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\BaseApiController;
use App\Services\AuthService;
use http\Env\Request;

class AuthController extends BaseApiController
{
     public function __construct(
        protected AuthService $authService
    ) {}

    public  function   index(Request $request){
        return   $this->executeAction(function () use ($request) {

              $url =  $this->authService->generateAuthorizationUrl($request->valid());
                return [
                'data' => ['authorization_url' => $url],
                'message' => 'آدرس احراز هویت با موفقیت ساخته شد',
                'statusCode' => 200,
            ];
        });
    }
}
