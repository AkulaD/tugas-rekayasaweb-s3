<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AdminCompanyProfileController extends Controller
{
    private function deleteOldBanner(?string $filename): void
    {
        if (!$filename || str_starts_with($filename, 'http')) {
            return;
        }

        $path = file_exists(public_path($filename))
            ? public_path($filename)
            : public_path('images/' . basename($filename));

        if (File::exists($path)) {
            File::delete($path);
        }
    }

    public function edit()
    {
        $profile = CompanyProfile::getCurrent();

        return view('admin.page.profile', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = CompanyProfile::getCurrent();

        $validated = $request->validate([
            'about_tagline' => ['required', 'string', 'max:1000'],
            'company_name' => ['required', 'string', 'max:255'],
            'head_office_address' => ['required', 'string', 'max:500'],
            'fourth_studio_address' => ['nullable', 'string', 'max:500'],
            'foundation_date' => ['required', 'string', 'max:100'],
            'capital' => ['required', 'string', 'max:100'],
            'capital_composition' => ['required', 'string', 'max:150'],
            'president' => ['required', 'string', 'max:150'],
            'associated_names' => ['nullable', 'array'],
            'associated_names.*' => ['nullable', 'string', 'max:150'],
            'associated_urls' => ['nullable', 'array'],
            'associated_urls.*' => ['nullable', 'string', 'max:255'],
            'banner_title' => ['required', 'string', 'max:150'],
            'banner_subtitle' => ['required', 'string', 'max:200'],
            'banner_description' => ['required', 'string', 'max:1000'],
            'slide_1_title' => ['required', 'string', 'max:150'],
            'slide_1_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'slide_2_title' => ['required', 'string', 'max:150'],
            'slide_2_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'slide_3_title' => ['required', 'string', 'max:150'],
            'slide_3_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'about_tagline.required' => 'About tagline is required.',
            'company_name.required' => 'Company name is required.',
            'head_office_address.required' => 'Head office address is required.',
            'foundation_date.required' => 'Date of foundation is required.',
            'capital.required' => 'Capital is required.',
            'capital_composition.required' => 'Capital composition is required.',
            'president.required' => 'President name is required.',
            'banner_title.required' => 'Hero banner title is required.',
            'banner_subtitle.required' => 'Hero banner subtitle is required.',
            'banner_description.required' => 'Hero banner description is required.',
            'slide_1_title.required' => 'Slide 1 title is required.',
            'slide_1_image.image' => 'Slide 1 file must be an image.',
            'slide_1_image.mimes' => 'Slide 1 image must be JPG, JPEG, PNG, or WEBP.',
            'slide_1_image.max' => 'Slide 1 image size cannot exceed 2 MB.',
            'slide_2_title.required' => 'Slide 2 title is required.',
            'slide_2_image.image' => 'Slide 2 file must be an image.',
            'slide_2_image.mimes' => 'Slide 2 image must be JPG, JPEG, PNG, or WEBP.',
            'slide_2_image.max' => 'Slide 2 image size cannot exceed 2 MB.',
            'slide_3_title.required' => 'Slide 3 title is required.',
            'slide_3_image.image' => 'Slide 3 file must be an image.',
            'slide_3_image.mimes' => 'Slide 3 image must be JPG, JPEG, PNG, or WEBP.',
            'slide_3_image.max' => 'Slide 3 image size cannot exceed 2 MB.',
        ]);

        $associatedCompanies = [];
        $names = $request->input('associated_names', []);
        $urls = $request->input('associated_urls', []);

        foreach ($names as $index => $name) {
            $trimmedName = trim((string) $name);
            if ($trimmedName !== '') {
                $trimmedUrl = trim((string) ($urls[$index] ?? ''));
                $associatedCompanies[] = [
                    'name' => $trimmedName,
                    'url' => $trimmedUrl !== '' ? $trimmedUrl : '#',
                ];
            }
        }

        foreach (['slide_1_image', 'slide_2_image', 'slide_3_image'] as $field) {
            if ($request->hasFile($field)) {
                $this->deleteOldBanner($profile->$field);
                $file = $request->file($field);
                $filename = time() . '_' . $field . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
                $file->move(public_path('images'), $filename);
                $profile->$field = $filename;
            }
        }

        $profile->about_tagline = $validated['about_tagline'];
        $profile->company_name = $validated['company_name'];
        $profile->head_office_address = $validated['head_office_address'];
        $profile->fourth_studio_address = $validated['fourth_studio_address'] ?? null;
        $profile->foundation_date = $validated['foundation_date'];
        $profile->capital = $validated['capital'];
        $profile->capital_composition = $validated['capital_composition'];
        $profile->president = $validated['president'];
        $profile->associated_companies = $associatedCompanies;
        $profile->banner_title = $validated['banner_title'];
        $profile->banner_subtitle = $validated['banner_subtitle'];
        $profile->banner_description = $validated['banner_description'];
        $profile->slide_1_title = $validated['slide_1_title'];
        $profile->slide_2_title = $validated['slide_2_title'];
        $profile->slide_3_title = $validated['slide_3_title'];
        $profile->save();

        return redirect()->route('admin.profile.index')->with('success', 'Company profile and banners updated successfully.');
    }
}