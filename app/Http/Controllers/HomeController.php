<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\HomeData;
use App\Models\Listwork;

class HomeController extends Controller
{
    public function index()
    {
        $textBanner = HomeData::getTextBanner();
        $banners = HomeData::getBanners();
        $works = Listwork::latest()->get();
        $newsList = Event::where('type', 'news')
            ->orderBy('tanggal_event', 'desc')
            ->take(6)
            ->get();

        return view('page.home', compact(
            'textBanner',
            'banners',
            'works',
            'newsList'
        ));
    }
}