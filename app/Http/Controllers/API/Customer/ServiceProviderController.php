<?php

namespace App\Http\Controllers\API\Customer;

use App\Enum\Status\OfferEnum;
use App\Enum\Status\ServiceProviderEnum;
use App\Http\Controllers\API\APIController;
use App\Http\Resources\Customer\Provider\IndexResource;
use App\Http\Resources\Customer\Provider\ShowResource;
use App\Models\ServiceProvider;
use App\Services\ProviderService;
use Illuminate\Http\Request;
use App\Models\City;
class ServiceProviderController extends ApiController
{
    protected $searchprovider;
    public function __construct(ProviderService $searchprovider){
        $this->searchprovider = $searchprovider;
    }

    public function index(Request $request)
    {

        $authcity=auth()->user()->city_id;
//        dd($authcity);
        $query=ServiceProvider::query();
        $this->searchprovider->filter_and_search($query,$request,$authcity);
        $provider=$query->with(['tags','views'])->get();
        return $this->sendResponce(IndexResource::collection($provider),'success',200);

    }
    public function show($id)
    {   $provider=ServiceProvider::query();
        $provider->where('status',ServiceProviderEnum::Active->value)->whereHas('offers',function ($q) use ($id){
            $q->where('status',OfferEnum::ACTIVE->value);
        });
        $provider->get();
        $provider=ServiceProvider::where('id',$id)->with(['offers','tags','category','subcategory','city','state'])->get();
        return $this->sendResponce(ShowResource::collection($provider),'success',200);
    }
}
