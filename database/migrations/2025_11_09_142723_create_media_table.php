<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // ==== TAMBAHKAN DUA TABEL INI ====

        // Tabel User Bawaan Laravel (PENTING UNTUK LOGIN)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        // Tabel Password Reset Bawaan Laravel
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // ===================================


        // Tabel untuk Banner di Beranda
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('link_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Tabel untuk Berita
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('content');
            $table->date('published_at');
            $table->timestamps();
        });

        // Tabel untuk Tenaga Pendidik (Guru)
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nik')->unique()->nullable();
            $table->string('gender')->nullable(); // Laki-laki, Perempuan
            $table->string('birth_place')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('gtk_type')->nullable(); // Jenis GTK (Guru Mapel, Guru BK, dll)
            $table->string('position')->nullable(); // Jabatan (Kepala Sekolah, Guru, Staf)
            $table->timestamps();
        });

        // Tabel untuk Galeri (Foto & Video)
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Nama Kegiatan
            $table->string('type')->default('photo'); // photo, video
            $table->string('video_url')->nullable(); // Jika tipe video (link YouTube)
            $table->timestamps();
        });

        // Tabel untuk Halaman Statis (Profil, Visi Misi, PPDB, dll)
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('content');
            $table->json('sidebar_content')->nullable(); // Untuk sidebar 'Informasi' (Foto & Deskripsi)
            $table->timestamps();
        });

        // Tabel untuk Kritik & Saran (Kontak Kami)
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject')->nullable();
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
        Schema::dropIfExists('posts');
        Schema::dropIfExists('teachers');
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('contacts');

        // ==== TAMBAHKAN INI DI AKHIR ====
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        // ===================================
    }
};