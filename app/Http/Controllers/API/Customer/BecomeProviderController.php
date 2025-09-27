<?php

namespace App\Http\Controllers\API\Customer;

use App\Enum\Image\ProviderEnum;
use App\Events\ProviderOrder;
use App\Http\Controllers\API\APIController;
use App\Http\Requests\Customer\BecomeProviderRequest;
use App\Models\BecomeProvider;
use App\Models\City;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BecomeProviderController extends APIController
{
   public function becomeProvider(BecomeProviderRequest $request){
      DB::beginTransaction();
      try{
          $input = $request->validated();
//        dd($input);
          $Subcategory=Subcategory::where('id',$input['subcategory_id'])->where('category_id',$input['category_id'])->first();
          $city=City::where('id',$input['city_id'])->where('state_id',$input['state_id'])->first();
          if($Subcategory && $city){
              $provider = BecomeProvider::create($input);
              $provider->addMedia($input['image'])->toMediaCollection(ProviderEnum::Order_Provider->value);
              event(new ProviderOrder($provider));
              DB::commit();
              return $this->sendResponce($provider, 'success',200);}
          else{
              DB::commit();
              return $this->sendResponce(null,'not found category and not found state',404);

          }
      }catch (\Exception $exception){
          DB::rollBack();
          return $this->sendResponce($exception->getMessage(),'error',400);
      }


   }
}
