<?php

namespace App\Services;

class OfferService
{

    public function search_offers($query, $search){
        if ($search) {

        $query->whereHas('serviceProvider',function ($query) use($search){

         $query->where('shop_name','like','%'.$search.'%');
//            dd($query->get());
        });
    }}
    public function search_provider($query, $provider_id)
    {
        $query->whereHas('offers', function($query) use ($provider_id){
            $query->where('service_provider_id', $provider_id);
        });
    }

}
