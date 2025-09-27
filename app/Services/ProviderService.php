<?php

namespace App\Services;

use App\Enum\Status\ServiceProviderEnum;

class ProviderService
{
    public function filter_and_search($query, $request,$authId)
    {
        $order = $request->input('order');
        $search = $request->input('search');
        $filter_category = $request->input('filter_category');
        $filter_subcategory = $request->input('filter_subcategory');
        $filter_city = $request->input('filter_city');
        $filter_state = $request->input('filter_state');
        $filter_tags = $request->input('filter_tags');

        $this->order($query,$order);
        $this->search($query, $search);
        $this->filter_category($query, $filter_category);
        $this->filter_subcategory($query, $filter_subcategory);
        $this->filter_state($query, $filter_state);
        $this->filter_city($query, $filter_city,$authId);
        $this->filter_tags($query, $filter_tags);


    }

    public function  order($query,$order)
    {
        if($order){
        $query->orderBy('number_of_views',$order);
    }}
    public function search($query, $search)
    {
        if (filled($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('status', ServiceProviderEnum::Active->value)
                    ->where('shop_name', 'like', '%' . $search . '%');
            });
        }
    }

    public function filter_category($query, $filter)
    {
        if (filled($filter)) {
            $query->where(function ($query) use ($filter) {
                $query->where('status', ServiceProviderEnum::Active->value)
                    ->whereHas('category', function ($query) use ($filter) {
                        $query->where('name', 'like', '%' . $filter . '%');
                    });
            });
        }

    }

    public function filter_subcategory($query, $filter)
    {
        if (filled($filter)) {
            $query->where(function ($query) use ($filter) {
                $query->where('status', ServiceProviderEnum::Active->value)
                    ->whereHas('subcategory', function ($query) use ($filter) {
                        $query->where('name', 'like', '%' . $filter . '%');
                    });
            });
        }

    }

    public function filter_state($query, $filter)
    {
        if (filled($filter)) {
            $query->where(function ($query) use ($filter) {
                $query->where('status', ServiceProviderEnum::Active->value)
                    ->whereHas('state', function ($query) use ($filter) {
                        $query->where('name', 'like', '%' . $filter . '%');
                    });
            });
        }

    }


    public function filter_city($query, $filter,$authId)
    {
       if (blank($filter)){
           $query->whereHas('city', function ($query) use ($authId) {
               $query->where('id', 'like', '%' . $authId . '%');

           });
       }

        if(filled($filter)){
  $query->where(function ($query) use ($filter) {
                $query->where('status', ServiceProviderEnum::Active->value)
                    ->whereHas('city', function ($query) use ($filter) {
                        $query->where('name', 'like', '%' . $filter . '%');
                    });
            });
        }

    }

    public function filter_tags($query, $filter)
    {
        if (filled($filter)) {
            $query->where(function ($query) use ($filter) {
                $query->where('status', ServiceProviderEnum::Active->value)
                    ->whereHas('tags', function ($query) use ($filter) {
                        $query->where('name', 'like', '%' . $filter . '%');
                    });
            });
        }

    }
}
