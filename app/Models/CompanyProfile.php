<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'about_tagline',
        'company_name',
        'head_office_address',
        'fourth_studio_address',
        'foundation_date',
        'capital',
        'capital_composition',
        'president',
        'associated_companies',
        'banner_title',
        'banner_subtitle',
        'banner_description',
        'slide_1_title',
        'slide_1_image',
        'slide_2_title',
        'slide_2_image',
        'slide_3_title',
        'slide_3_image',
    ];

    protected $casts = [
        'associated_companies' => 'array',
    ];

    public static function defaultAttributes(): array
    {
        return [
            'about_tagline' => 'Crafting the future of animation by bringing dreams to reality through unparalleled passion and world-class storytelling.',
            'company_name' => 'A-1 Pictures Inc.',
            'head_office_address' => '4-38-18 Naritahigashi Suginami-KU TOKYO 166-0015 Japan',
            'fourth_studio_address' => '4-28-3 Koenjiminami Suginami-KU TOKYO 166-0003 Japan',
            'foundation_date' => '9th.May.2005',
            'capital' => '100,000,000 yen',
            'capital_composition' => '100% Aniplex Inc.',
            'president' => 'Akira Shimizu',
            'associated_companies' => [
                ['name' => 'Aniplex (Japanese only)', 'url' => 'https://www.aniplex.co.jp/'],
                ['name' => 'Aniplex of America', 'url' => 'https://aniplexusa.com/'],
                ['name' => 'CloverWorks', 'url' => 'https://cloverworks.co.jp/'],
                ['name' => 'Boundary', 'url' => 'https://www.boundary.co.jp/'],
            ],
            'banner_title' => 'A-1 PICTURES',
            'banner_subtitle' => 'Bringing Imagination to Life',
            'banner_description' => 'A-1 Pictures is a premier Japanese animation studio dedicated to crafting unforgettable stories and world-class animation.',
            'slide_1_title' => 'SWORD ART ONLINE',
            'slide_1_image' => 'banner1.jpg',
            'slide_2_title' => '86 EIGHTY-SIX',
            'slide_2_image' => 'banner2.jpg',
            'slide_3_title' => 'Make Heroine ga Oosugiru!',
            'slide_3_image' => 'banner3.jpg',
        ];
    }

    public static function getCurrent(): self
    {
        $profile = self::first();

        if (!$profile) {
            $profile = self::create(self::defaultAttributes());
        }

        return $profile;
    }
}