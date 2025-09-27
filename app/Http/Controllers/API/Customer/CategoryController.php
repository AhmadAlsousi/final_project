<?php

namespace App\Http\Controllers\API\Customer;

use App\Enum\Status\CategoryEnum;
use App\Enum\Status\SubcategoryEnum;
use App\Http\Controllers\API\APIController;
use App\Http\Resources\Customer\Category\indexResource;
use App\Http\Resources\Customer\Category\ShowResource;
use App\Models\Category;
use App\Services\SearchCategoryServices;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CategoryController extends APIController

{
    protected $search;

    public function __construct(SearchCategoryServices $search)
    {
        $this->search = $search;
    }
    public function index(Request $request)
    {
        $query = Category::query();
        $search = $request->input('search');
        $filter = $request->input('filter');
        $this->search->search($query, $search);
        if ($filter) {
            $this->search->filtertag($query, $filter);
        }

        $category = $query->get();
        return indexResource::collection(IndexResource::make( $category), 'The category has been returned successfully.', 200, true);
    }

    public function show($id)
    {
        $category = Category::where('id', $id)->first();
        return $this->sendResponce(ShowResource::make($category), 'The category has been returned successfully.', 200, true);


    }
}
