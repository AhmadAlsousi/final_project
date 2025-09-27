<?php

namespace App\Services;

use App\Enum\Status\Tag\TagEnum;

class SearchSubcategoryService
{
    public function search($data, $search)
    {

        if (filled($search)) {
            $data->where(function ($query) use ($search) {
                $query->whereHas('service', function ($query) use ($search) {
                    $query->whereHas('tags', function ($query) use ($search) {
                        $query->where('status', TagEnum::Active->value)
                            ->where('name', 'like', '%' . $search . '%');
                    });
                });
            });

        }
    }

    public function click_item($idsubcategory,$query)
    {
//    $query=ServiceProvider::where('subcategory_id',$idsubcategory);

        $query->whereHas('subcategory', function ($query) use ($idsubcategory) {
        $query->where('id', $idsubcategory);

});}
}
