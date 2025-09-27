<?php

namespace App\Services;

class GovernmentService
{
    public function search_government($query,$search)
    {
        if($search){
            $query->where('name','like','%'.$search.'%');
        }
    }

}
