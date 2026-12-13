<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Playlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'slug',
        'user_id',
        'title'
    ];

    public function getRouteKeyName() {
        return 'slug';
    }
    
    public function user() : BelongsTo{
        return $this->belongsTo(User::class);
    }

    public function tracks(): belongsToMany {
        return $this->belongsToMany(Track::class)->withPivot('plays_count')->withTimestamps();
    }
}

