<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\NewsService;

class NewsController extends Controller
{
    protected $newsService;

    public function __construct(NewsService $newsService)
    {
        $this->newsService = $newsService;
    }

    // GET /api/news
    public function index()
    {
        return response()->json($this->newsService->getAll());
    }

    // GET /api/news/{id}
    public function show($id)
    {
        return response()->json($this->newsService->find($id));
    }

    // POST /api/news
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'content' => 'required',
            'category_id' => 'required'
        ]);

        return response()->json($this->newsService->store($data));
    }

    // PUT /api/news/{id}
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'title' => 'required',
            'content' => 'required',
            'category_id' => 'required'
        ]);

        return response()->json($this->newsService->update($id, $data));
    }

    // DELETE /api/news/{id}
    public function destroy($id)
    {
        return response()->json([
            'message' => 'Berita berhasil dihapus'
        ]);
    }
}