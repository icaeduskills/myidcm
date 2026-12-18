<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use App\Models\Location;
use App\Models\Curriculum;
use App\Models\Institute;
use Illuminate\Support\Facades\DB;

class LocationController extends Controller
{
    //
    public function index($slug, Request $request)
    {
        $contentMain = Location::where('slug', $slug)->firstOrFail();
        $contentMain->model = "Location";
        $cityCenters = Institute::where('city_id', $contentMain->city_id)->get();
        $testimonials = Testimonial::where('course_id', $contentMain->course_id)->get();
        return view("location.view", compact('contentMain', 'cityCenters', 'testimonials'));
    }
}
