<?php

namespace App\Http\Controllers\API\Customer\Auth;

use App\Enum\Image\CustomerEnum;
use App\Http\Controllers\API\APIController;
use App\Http\Requests\Customer\Auth\ProfileRequest;
use App\Models\Customer;

class ProfileController extends APIController
{
    public function profile(ProfileRequest $request)
    {

        $auth=auth()->user()->id;
        $data=$request->validated();
        $customer=Customer::find($auth);

        $customer->update($data);
        $customer->clearMediaCollection(CustomerEnum::Image_Customer->value);
        if ($request->hasFile('image')) {
            $customer->addMediaFromRequest('image')->toMediaCollection(CustomerEnum::Image_Customer->value);
        }

        return $this->sendResponce(null,'the customer is updated',201);

    }
}
