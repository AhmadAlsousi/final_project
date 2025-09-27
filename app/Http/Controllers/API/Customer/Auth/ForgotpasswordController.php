<?php

namespace App\Http\Controllers\API\Customer\Auth;

use App\Http\Controllers\API\APIController;
use App\Models\Customer;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class ForgotpasswordController extends APIController
{
   public function forgotpassword(Request $request,WhatsAppService $whatsapp){

        $customer=Customer::where('phone',$request->phone)->first();
       if(!$customer){
           return $this->sendError(null,'The phone number you entered is incorrect.', 400);
       }
       $phone = '+963' . substr($request->phone, 1);
       $otp = rand(1000, 9999);
       $customer->code_verify = $otp;
       $customer->save();
       $message = 'the code is ' . $otp;
       $response = $whatsapp->sendMessage($phone, $message);
       return $this->sendResponce(null, 'The code has been sent to you.', 201);
   }

}
