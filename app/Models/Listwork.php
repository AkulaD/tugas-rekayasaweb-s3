<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;

class Listwork extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul_anime',
        'tipe',
        'tahun_rilis',
        'genre_utama',
        'sumber_adaptasi',
        'sutradara',
        'jumlah_episode',
        'musim_rilis',
        'nama_file_gambar'
    ];

    protected $casts = [
        'tahun_rilis' => 'date',
    ];

    protected $table = 'listworks';

    protected $guarded = ['id'];

    protected static function booted(): void
    {
        static::deleting(function (Listwork $project) {
            $project->removePosterFile();
        });
    }

    public function removePosterFile(): void
    {
        $filename = $this->nama_file_gambar;
        if (!$filename || str_starts_with($filename, 'http')) {
            return;
        }

        $cleanName = ltrim($filename, '/\\');
        $candidates = [
            public_path($cleanName),
            public_path('images/' . basename($cleanName)),
        ];

        foreach (array_unique($candidates) as $path) {
            if (is_file($path) && File::exists($path)) {
                File::delete($path);
            }
        }
    }
}