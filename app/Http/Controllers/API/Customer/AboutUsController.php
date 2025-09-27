<?php

namespace App\Http\Controllers\API\Customer;

use App\Http\Controllers\API\APIController;
use App\Http\Requests\Customer\ContactUsRequest;
use App\Http\Resources\Customer\AboutUsResource;
use App\Http\Resources\Customer\PrivacyResource;
use App\Models\AboutUs;
use App\Models\ContactUS;
use App\Models\PrivacyPolicy;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Exceptions;

class AboutUsController extends APIController
{
public function aboutus(){

    $about_us = AboutUs::all();
    return $this->sendResponce(AboutUsResource::collection($about_us),'Data has been returned successfully.',200);

}
public function privacy_policy(){
    $privacy_policy = PrivacyPolicy::first();
    return $this->sendResponce(PrivacyResource::make($privacy_policy),'Data has been returned successfully.',200);
}
public function contactus(ContactUsRequest $request){
    DB::beginTransaction();
    try{
        $data=$request->validated();
        $contact_us = ContactUs::create($data);
       DB::commit();
        return $this->sendResponce(null,'The message was sent successfully.',201);
    }catch (\Exception $exception){
        DB::rollBack();
        return $this->sendResponce($exception->getMessage(),'error',400);
    }

}

}
