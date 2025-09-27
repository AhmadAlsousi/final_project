<?php

namespace App\Http\Controllers\API\Customer\Auth;

use App\Http\Controllers\API\APIController;
use App\Http\Requests\Customer\Auth\RegisteRequest;

use App\Http\Resources\Customer\Auth\RegisteResource;
use App\Models\Customer;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Hash;
use Kavenegar\KavenegarApi;
use App\Services\NumberServices;
class RegisterAPIController extends APIController
{
    protected $sms;


    public function register(RegisteRequest $request,WhatsAppService $whatsapp)
    {
//        dd(env('ULTRAMSG_TOKEN'), env('ULTRAMSG_INSTANCE_ID'));



        $datacustomer = $request->validated();
        $customer = Customer::create($datacustomer);
        $token= $customer->access_token=$customer->createToken('token')->plainTextToken;


         // يعرض نتيجة الإرسال (نجاح أو خطأ)

        return $this->sendResponce(RegisteResource::make($customer), 'Customer created successfully', 201);
    }

}
