<?php

namespace App\Http\Controllers;

use App\Models\Listwork;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Listwork::query();

        if ($request->filled('search')) {
            $query->where('judul_anime', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        if ($request->filled('musim')) {
            $query->where('musim_rilis', 'like', '%' . $request->musim . '%');
        }

        $projects = $query->latest()->paginate(10)->withQueryString();

        $tipes = Listwork::select('tipe')
            ->whereNotNull('tipe')
            ->distinct()
            ->pluck('tipe');

        return view('admin.page.projects', compact('projects', 'tipes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_anime' => ['required', 'string', 'max:255'],
            'tipe' => ['required', 'string', 'max:100'],
            'tahun_rilis' => ['required', 'date', 'after_or_equal:1990-01-01', 'before_or_equal:2099-12-31'],
            'genre_utama' => ['required', 'string', 'max:150'],
            'sumber_adaptasi' => ['required', 'string', 'max:150'],
            'sutradara' => ['required', 'string', 'max:150'],
            'jumlah_episode' => ['required', 'integer', 'min:1', 'max:5000'],
            'musim_rilis' => ['required', 'string', 'in:Winter,Spring,Summer,Fall'],
            'nama_file_gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'judul_anime.required' => 'Anime title is required.',
            'tipe.required' => 'Production type is required.',
            'tahun_rilis.required' => 'Release date is required.',
            'tahun_rilis.date' => 'Release date must be a valid date.',
            'genre_utama.required' => 'Main genre is required.',
            'sumber_adaptasi.required' => 'Adaptation source is required.',
            'sutradara.required' => 'Director name is required.',
            'jumlah_episode.required' => 'Episode count is required.',
            'jumlah_episode.integer' => 'Episode count must be a number.',
            'musim_rilis.required' => 'Release season is required.',
            'musim_rilis.in' => 'Release season must be Winter, Spring, Summer, or Fall.',
            'nama_file_gambar.required' => 'Poster image is required.',
            'nama_file_gambar.image' => 'The file must be an image.',
            'nama_file_gambar.mimes' => 'The image format must be JPG, JPEG, PNG, or WEBP.',
            'nama_file_gambar.max' => 'The maximum image size is 2 MB.',
        ]);

        $releaseYear = Carbon::parse($validated['tahun_rilis'])->format('Y');
        $combinedSeason = $validated['musim_rilis'] . ' ' . $releaseYear;

        $file = $request->file('nama_file_gambar');
        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('images'), $filename);

        $project = new Listwork();
        $project->judul_anime = $validated['judul_anime'];
        $project->tipe = $validated['tipe'];
        $project->tahun_rilis = $validated['tahun_rilis'];
        $project->genre_utama = $validated['genre_utama'];
        $project->sumber_adaptasi = $validated['sumber_adaptasi'];
        $project->sutradara = $validated['sutradara'];
        $project->jumlah_episode = $validated['jumlah_episode'];
        $project->musim_rilis = $combinedSeason;
        $project->nama_file_gambar = $filename;
        $project->save();

        return redirect()->route('admin.projects.index')->with('success', 'New project added successfully.');
    }

    public function update(Request $request, $id)
    {
        $project = Listwork::findOrFail($id);

        $validated = $request->validate([
            'judul_anime' => ['required', 'string', 'max:255'],
            'tipe' => ['required', 'string', 'max:100'],
            'tahun_rilis' => ['required', 'date', 'after_or_equal:1990-01-01', 'before_or_equal:2099-12-31'],
            'genre_utama' => ['required', 'string', 'max:150'],
            'sumber_adaptasi' => ['required', 'string', 'max:150'],
            'sutradara' => ['required', 'string', 'max:150'],
            'jumlah_episode' => ['required', 'integer', 'min:1', 'max:5000'],
            'musim_rilis' => ['required', 'string', 'in:Winter,Spring,Summer,Fall'],
            'nama_file_gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'judul_anime.required' => 'Anime title is required.',
            'tipe.required' => 'Production type is required.',
            'tahun_rilis.required' => 'Release date is required.',
            'tahun_rilis.date' => 'Release date must be a valid date.',
            'genre_utama.required' => 'Main genre is required.',
            'sumber_adaptasi.required' => 'Adaptation source is required.',
            'sutradara.required' => 'Director name is required.',
            'jumlah_episode.required' => 'Episode count is required.',
            'jumlah_episode.integer' => 'Episode count must be a number.',
            'musim_rilis.required' => 'Release season is required.',
            'musim_rilis.in' => 'Release season must be Winter, Spring, Summer, or Fall.',
            'nama_file_gambar.image' => 'The file must be an image.',
            'nama_file_gambar.mimes' => 'The image format must be JPG, JPEG, PNG, or WEBP.',
            'nama_file_gambar.max' => 'The maximum image size is 2 MB.',
        ]);

        if ($request->hasFile('nama_file_gambar')) {
            $project->removePosterFile();

            $file = $request->file('nama_file_gambar');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('images'), $filename);
            $project->nama_file_gambar = $filename;
        }

        $releaseYear = Carbon::parse($validated['tahun_rilis'])->format('Y');
        $combinedSeason = $validated['musim_rilis'] . ' ' . $releaseYear;

        $project->judul_anime = $validated['judul_anime'];
        $project->tipe = $validated['tipe'];
        $project->tahun_rilis = $validated['tahun_rilis'];
        $project->genre_utama = $validated['genre_utama'];
        $project->sumber_adaptasi = $validated['sumber_adaptasi'];
        $project->sutradara = $validated['sutradara'];
        $project->jumlah_episode = $validated['jumlah_episode'];
        $project->musim_rilis = $combinedSeason;
        $project->save();

        return redirect()->route('admin.projects.index')->with('success', 'Project data updated successfully.');
    }

    public function destroy($id)
    {
        $project = Listwork::findOrFail($id);
        $project->removePosterFile();
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project and poster image deleted successfully.');
    }

    public function exportPdf(Request $request)
    {
        $query = Listwork::query();

        if ($request->filled('search')) {
            $query->where('judul_anime', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        if ($request->filled('musim')) {
            $query->where('musim_rilis', 'like', '%' . $request->musim . '%');
        }

        $projects = $query->orderBy('tahun_rilis', 'desc')->get();

        $filters = [
            'search' => $request->search,
            'tipe' => $request->tipe,
            'musim' => $request->musim,
        ];

        $pdf = Pdf::loadView('admin.page.projects-pdf', compact('projects', 'filters'))
            ->setPaper('a4', 'landscape')
            ->setOption(['isRemoteEnabled' => true]);

        return $pdf->stream('Projects-Report-A1-Pictures.pdf');
    }
}