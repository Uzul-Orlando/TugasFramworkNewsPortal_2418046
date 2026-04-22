<?php

namespace App\Services;

use App\Models\News;

class NewsService
{
    // Ambil semua berita + relasi kategori
    public function getAll()
    {
        return News::with('category')->latest()->get();
    }

    // Ambil 1 berita berdasarkan ID
    public function find($id)
    {
        return News::findOrFail($id);
    }

    // Simpan data berita baru
    public function store($data)
    {
        return News::create($data);
    }

    // Update berita
    public function update($id, $data)
    {
        $news = News::findOrFail($id);
        $news->update($data);
        return $news;
    }

    // Hapus berita
    public function delete($id)
    {
        $news = News::findOrFail($id);
        $news->delete();

        return true;
    }
}