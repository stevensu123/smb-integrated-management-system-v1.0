<?php

namespace App\Http\Controllers\Frontend\Konten;

use App\Models\Banner;
use App\Models\AboutUs;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class WebsiteController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
  

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $banners = Banner::all();
        $about = AboutUs::first();
        return view('Frontend.home',compact('banners','about'));
    }
}
