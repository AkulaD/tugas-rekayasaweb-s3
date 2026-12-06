<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'events';

    protected $fillable = [
        'nama',
        'tanggal_event',
        'type',
        'link',
    ];

    protected $casts = [
        'tanggal_event' => 'date',
    ];
}