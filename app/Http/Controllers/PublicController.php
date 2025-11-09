<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\Page;
use App\Models\Post;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PublicController extends Controller
{
    // Beranda
    public function home()
    {
        $banners = Banner::where('is_active', true)->orderBy('created_at', 'desc')->get();
        $posts = Post::orderBy('published_at', 'desc')->take(6)->get();
        $teachers = Teacher::take(4)->get();
        return view('home', compact('banners', 'posts', 'teachers'));
    }

    // Halaman Tenaga Pendidik
    public function teachers()
    {
        $teachers = Teacher::orderBy('name', 'asc')->get();
        return view('teachers', compact('teachers'));
    }

    // Halaman Galeri
    public function gallery()
    {
        $galleries = Gallery::orderBy('created_at', 'desc')->get();
        return view('gallery', compact('galleries'));
    }

    // Halaman Kontak
    public function contact()
    {
        return view('contact');
    }

    // Proses Submit Kontak
    public function contactSubmit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Contact::create($request->all());

        return back()->with('success', 'Pesan Anda telah terkirim. Terima kasih.');
    }

    // Detail Berita
    public function postDetail($slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        $relatedPosts = Post::where('id', '!=', $post->id)->orderBy('published_at', 'desc')->take(3)->get();
        return view('page', compact('post', 'relatedPosts')); // Menggunakan view 'page' untuk detail
    }

    // Halaman Statis (Profil, PPDB, dll)
    public function page($slug)
    {
        $page = Page::where('slug', $slug)->firstOrFail();
        
        // Cek apakah ini halaman informasi
        $sidebar = null;
        if ($slug === 'informasi-terkini') { // Ganti 'informasi-terkini' sesuai slug di admin
            // Kita anggap 'informasi-terkini' punya sidebar, kita ambil data dari page itu sendiri
            $sidebar = [
                'title' => $page->sidebar_content['title'] ?? 'Info',
                'description' => $page->sidebar_content['description'] ?? '',
                'image' => $page->getFirstMedia('sidebar_image')?->getUrl()
            ];
        }

        return view('page', compact('page', 'sidebar'));
    }
}