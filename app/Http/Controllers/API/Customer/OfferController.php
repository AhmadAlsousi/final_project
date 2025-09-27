<?php

namespace App\Http\Controllers\API\Customer;

use App\Http\Controllers\API\APIController;
use App\Http\Resources\Customer\Offers\IndexOfferResource;
use App\Http\Resources\Customer\Offers\Provider_OfferResource;
use App\Http\Resources\Customer\Provider\ShowResource;
use App\Models\Offer;
use App\Models\ServiceProvider;
use App\Services\OfferService;
use App\Services\ProviderService;
use Illuminate\Http\Request;

class OfferController extends APIController
{
    protected $service;

    public function __construct(OfferService $service)
    {
        $this->service = $service;;
    }

    public function index(Request $request)
    {
        $query = Offer::query();
        $search = $request->input('search');
        $this->service->search_offers($query, $search);
        $offers = $query->with('serviceProvider')->get();

        return $this->sendResponce(IndexOfferResource::collection($offers), 'Offers retrieved successfully.', 200);

    }
    public function getprovider($provider_id)
    {
     $query=  ServiceProvider::query();
     $this->service->search_provider($query, $provider_id);
     $provider= $query->with(['offers','tags','category','subcategory','city','state'])->get();
     return $this->sendResponce(ShowResource::collection($provider), 'true',200);

    }
}
