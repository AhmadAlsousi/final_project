<?php

namespace App\Http\Controllers\API\Customer;

use App\Http\Controllers\API\APIController;
use App\Http\Resources\Customer\government\IndexGovernmentResource;
use App\Models\GovernmentEntity;
use App\Services\GovernmentService;
use Illuminate\Http\Request;


class GovernmentEntitiesController extends APIController
{
    protected $service;
    public function __construct(GovernmentService $service){
        $this->service = $service;
    }

    public function index( Request $request ){

        $query=GovernmentEntity::query();
        $search= $request->input('search');
        $this->service->search_government($query,$search);
        $government= $query->get();
        return $this->sendResponce(IndexGovernmentResource::collection($government), 'true',200);
    }
}
