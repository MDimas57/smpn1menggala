<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Page extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = ['title', 'slug', 'content', 'sidebar_content'];

    protected $casts = [
        'sidebar_content' => 'json',
    ];

    public function registerMediaCollections(): void
    {
        $this
            ->addMediaCollection('page_image')
            ->withResponsiveImages()
            ->singleFile(); // Gambar utama halaman (misal: struktur organisasi)
        
        $this
            ->addMediaCollection('sidebar_image')
            ->withResponsiveImages()
            ->singleFile(); // Gambar untuk sidebar
    }
}