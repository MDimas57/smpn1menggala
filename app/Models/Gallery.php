<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Gallery extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = ['title', 'type', 'video_url'];

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('gallery_photos')
            ->withResponsiveImages(); // Ini bisa multiple files
    }

    // Helper untuk mengambil URL video YouTube
    public function getEmbedUrlAttribute()
    {
        if ($this->type === 'video' && $this->video_url) {
            if (preg_match('/(youtube\.com|youtu\.be)\/(watch\?v=)?(embed\/)?([a-zA-Z0-9_-]{11})/i', $this->video_url, $matches)) {
                return 'https://www.youtube.com/embed/' . $matches[4];
            }
        }
        return null;
    }
}