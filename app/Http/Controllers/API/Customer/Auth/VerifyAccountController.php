<?php

namespace App\Http\Controllers\API\Customer\Auth;

use App\Http\Controllers\API\APIController;
use App\Models\Customer;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class VerifyAccountController extends APIController
{
    public function verifyAccount(Request $request)
    {
        $Customer=Customer::where('phone',$request->phone)->first();
        if(!$Customer){
            return $this->sendError('The phone number you entered is incorrect.', 400);
        }
        if ($Customer->code_verify==$request->code_verify){
            $Customer->verify_date=Carbon::now();;
            $Customer->save();
            return $this->sendResponce(null,'The account has been verified.', 200);
        }


    }
}
