<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Event;
use App\Models\Listwork;

class HomeController extends Controller
{
    public function index()
    {
        $profile = CompanyProfile::getCurrent();

        $resolveBanner = function (?string $filename, string $fallback): string {
            $file = $filename ?: $fallback;

            if (str_starts_with($file, 'http')) {
                return $file;
            }

            return asset('images/' . basename($file));
        };

        $textBanner = [
            'title' => $profile->banner_title,
            'subtitle' => $profile->banner_subtitle,
            'description' => $profile->banner_description,
        ];

        $banners = [
            [
                'image' => $resolveBanner($profile->slide_1_image, 'banner1.jpg'),
                'title' => $profile->slide_1_title,
            ],
            [
                'image' => $resolveBanner($profile->slide_2_image, 'banner2.jpg'),
                'title' => $profile->slide_2_title,
            ],
            [
                'image' => $resolveBanner($profile->slide_3_image, 'banner3.jpg'),
                'title' => $profile->slide_3_title,
            ],
        ];

        $works = Listwork::orderByDesc('tahun_rilis')
            ->orderByDesc('id')
            ->get();

        $newRelease = $works->first();

        $newsList = Event::where('type', 'news')
            ->orderBy('tanggal_event', 'desc')
            ->take(6)
            ->get();

        return view('page.home', compact('textBanner', 'banners', 'works', 'newRelease', 'newsList'));
    }
}