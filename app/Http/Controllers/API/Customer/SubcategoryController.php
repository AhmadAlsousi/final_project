<?php

namespace App\Http\Controllers\API\Customer;

use App\Http\Controllers\API\APIController;
use App\Http\Resources\Customer\Subcategory\IndexResource;
use App\Http\Resources\Customer\Subcategory\ProviderResource;
use App\Models\ServiceProvider;
use App\Models\Subcategory;
use App\Services\SearchSubcategoryService;
use Illuminate\Http\Request;

class SubcategoryController extends APIController
{
    protected $search;
    public function __construct(SearchSubcategoryService $search)
    {
        $this->search = $search;
    }
    public function index(Request $request)
    {
        $data = Subcategory::query();
        $search=$request->input('search');
        $filter=$request->input('filter');
         $this->search->search($data,$search);

        $data=$data->paginate(10);
        return $this->sendResponce(IndexResource::collection($data),
            'Data has been returned successfully.',200);

    }
    public function getprovider($id){

        $query=ServiceProvider::query()->with('tags');
        $this->search->click_item($id,$query);
        $provider=$query->get();

        return $this->sendResponce(\App\Http\Resources\Customer\Provider\IndexResource::collection($provider),
            'Data has been returned successfully.',200);
    }
}
