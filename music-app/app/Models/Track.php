<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use HasFactory;

class Track extends Model
{
    protected $fillable = [
        'uid',
        'title',
        'artist',
        'music',
        'image',
        'display',
        'play_count',
    ];
}
