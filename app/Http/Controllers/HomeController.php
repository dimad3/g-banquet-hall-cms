<?php

namespace App\Http\Controllers;

use App\Models\GalleryImage;
use App\Models\Menu;
use App\Models\SliderImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    public function index()
    {
        ($images = SliderImage::orderBy('order')->get());

        return view('home', compact(['images']));
    }

    public function menus()
    {
        ($menus = Menu::with('menuItems')->orderBy('order')->get());

        return view('pages.menu', compact(['menus']));
    }

    public function gallery()
    {
        ($images = GalleryImage::orderBy('order')->get());

        return view('pages.gallery', compact(['images']));
    }

    public function contacts()
    {
        return view('pages.contacts');
    }

    public function privacyPolicy()
    {
        return view('pages.privacy-policy');
    }

    public function changeLanguage(Request $request)
    {
        Session::put('lang', $request->lang);

        return back();
    }
}
