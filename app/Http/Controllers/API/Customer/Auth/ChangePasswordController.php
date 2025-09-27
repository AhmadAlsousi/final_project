<?php

namespace App\Http\Controllers\API\Customer\Auth;

use App\Http\Controllers\API\APIController;
use App\Http\Requests\Customer\ChangePasswordRequest;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ChangePasswordController extends APIController
{
    public function password(ChangePasswordRequest $request){
        $data=$request->validated();
        $authId=auth()->id();
        $customer=Customer::find($authId);
        if (Hash::check($data['current_password'],$customer->password)){
            $customer->password=Hash::make($data['password']);
            $customer->save();
            return $this->sendResponce(null,'Password Changed Successfully',200);
        }
        return $this->sendResponce(null,'Current Password is Incorrect',400);


    }
}
