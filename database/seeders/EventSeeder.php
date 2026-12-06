<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'nama' => 'ANIME EXPO 2026 Event Report',
                'tanggal_event' => '2026-07-24',
                'type' => 'event',
                'link' => 'https://a1p.jp/',
            ],
            [
                'nama' => 'ANIME EXPO 2025 Event Report (Part 2)',
                'tanggal_event' => '2025-07-18',
                'type' => 'event',
                'link' => 'https://a1p.jp/',
            ],
            [
                'nama' => 'ANIME EXPO 2025 Event Report (Part 1)',
                'tanggal_event' => '2025-07-18',
                'type' => 'event',
                'link' => 'https://a1p.jp/',
            ],
            [
                'nama' => 'A-1 Pictures 20th Anniversary Special',
                'tanggal_event' => '2025-05-09',
                'type' => 'event',
                'link' => 'https://a1p.jp/',
            ],
            [
                'nama' => 'ANIME EXPO 2024 Event Report',
                'tanggal_event' => '2024-08-19',
                'type' => 'event',
                'link' => 'https://a1p.jp/',
            ],
            [
                'nama' => 'Happy New Year 2024 Greeting',
                'tanggal_event' => '2024-01-01',
                'type' => 'event',
                'link' => 'https://a1p.jp/',
            ],
            [
                'nama' => 'ANIME EXPO 2023 Event Report',
                'tanggal_event' => '2023-08-07',
                'type' => 'event',
                'link' => 'https://a1p.jp/',
            ],
            [
                'nama' => 'Happy New Year 2021 Greeting',
                'tanggal_event' => '2021-01-04',
                'type' => 'event',
                'link' => 'https://a1p.jp/',
            ],
            [
                'nama' => 'Happy New Year 2020 Greeting',
                'tanggal_event' => '2020-01-06',
                'type' => 'event',
                'link' => 'https://a1p.jp/',
            ],
            [
                'nama' => 'ANIME EXPO 2019 Event Report',
                'tanggal_event' => '2019-07-29',
                'type' => 'event',
                'link' => 'https://a1p.jp/',
            ],
            [
                'nama' => 'HAPPY NEW YEAR 2019!!',
                'tanggal_event' => '2019-01-07',
                'type' => 'event',
                'link' => 'https://a1p.jp/',
            ],
            [
                'nama' => 'We will participate in the "Entertainment Industry Research Expo Vol.2" on August 31, 2026!',
                'tanggal_event' => '2026-08-24',
                'type' => 'news',
                'link' => 'https://a1p.jp/',
            ],
            [
                'nama' => 'Notice regarding management enhancement and 2nd batch recruitment for animation studio "FLINT BASE"',
                'tanggal_event' => '2026-08-21',
                'type' => 'news',
                'link' => 'https://a1p.jp/',
            ],
            [
                'nama' => '[Important Warning] Please beware of suspicious emails impersonating our company name',
                'tanggal_event' => '2026-08-18',
                'type' => 'news',
                'link' => 'https://a1p.jp/',
            ],
            [
                'nama' => '[Career Recruitment] Career mid-service recruitment has started for 7 job types!',
                'tanggal_event' => '2026-07-31',
                'type' => 'news',
                'link' => 'https://a1p.jp/',
            ],
            [
                'nama' => 'ANIME EXPO 2026 Event Report Published!',
                'tanggal_event' => '2026-07-24',
                'type' => 'news',
                'link' => 'https://a1p.jp/',
            ],
            [
                'nama' => '[2027 New Graduate Recruitment] Entry applications are now closed',
                'tanggal_event' => '2026-05-15',
                'type' => 'news',
                'link' => 'https://a1p.jp/',
            ],
        ];

        foreach ($items as $item) {
            Event::create($item);
        }
    }
}