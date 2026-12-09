<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Track extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'title',
        'artist',
        'music',
        'image',
        'display',
        'play_count',
    ];

    
    public function getRouteKeyName() {
        return 'uuid';
    }

    public function playlists() : belongsToMany {
        return $this->belongsToMany(Playlist::class);
    }

}