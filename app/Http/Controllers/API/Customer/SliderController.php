<?php

namespace App\Http\Controllers\API\Customer;

use App\Models\AboutUs;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController
{
    public function index(){
        $sliders = Slider::all();
        $about = Aboutus::first();
        return view('Home.index', compact('sliders', 'about'));

    }
}
