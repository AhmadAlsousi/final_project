<?php

namespace App\Http\Controllers\API\Customer\Auth;

use App\Http\Controllers\API\APIController;
use App\Http\Requests\Customer\Auth\LoginRequest;
use App\Models\Customer;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;

class LoginAPIController extends APIController
{
    public function login(LoginRequest $request)
    {


        $datacustomer=  $request->validated();
      $customer=Customer::where('phone',$datacustomer['phone'])->first();

      if(!Hash::check( $datacustomer['password'] , $customer->password)){
          return $this->sendError('the password is incorrect');
      }
      if(is_null($customer->verify_date)){
          return $this->sendError('You must verify your account.');
      }
      $token= $customer->access_token=$customer->createToken('token')->plainTextToken;

      return $this->sendResponce($token,'login successfully',200);

    }
    public function logout(){
       $customer= auth('customer')->user();

       $customer->currentAccessToken()->delete();
       return $this->sendResponce(null,'logout successfully',200);

    }
}
