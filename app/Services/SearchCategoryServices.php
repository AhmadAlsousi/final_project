<?php

namespace App\Services;

use App\Enum\Status\CategoryEnum;
use App\Enum\Status\ServiceProviderEnum;
use App\Enum\Status\SubcategoryEnum;

class SearchCategoryServices
{


    public function search($query, $search)
    {
        if (filled('search')) {
            $query->where(function ($query) use ($search) {
                $query->where('status', CategoryEnum::Active->value)
                    ->Where('name->en', 'like', '%' . $search . '%')
                    ->orWhere('name->ar', 'like', '%' . $search . '%')
                    ->orWhereHas('subcategories', function ($query) use ($search) {
                        $query->where('name', 'like', '%' . $search . '%')
                            ->where('status', SubcategoryEnum::Active->value);
                    });
            });
        }
    }
    public function filtertag($query, $filter)
    {
        if (filled('filter')) {
            $query->where(function ($query) use ($filter) {
                $query->where('status', CategoryEnum::Active->value)
                    ->WhereHas('service', function ($query) use ($filter) {
                        $query->where('status', ServiceProviderEnum::Active->value)
                            ->whereHas('tags',function ($query) use ($filter) {
                                $query->where('name', 'like', '%' . $filter . '%');
                            });
                    });
            });
        }
    }
}
