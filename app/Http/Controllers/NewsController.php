<?php

namespace App\Http\Controllers;
use App\Services\NewsApiService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class NewsController extends Controller
{
    protected $newsApiService;

    // Gunakan dependency injection agar service otomatis di-load
    public function __construct(NewsApiService $newsApiService)
    {
        $this->newsApiService = $newsApiService;
    }

    // menampilkan daftar berita & hasil pencarian
    public function index(Request $request)
    {
    // search kosong
    $searchQuery = $request->input('search');
    $queryToSend = $searchQuery ?? 'teknologi'; // Gunakan 'teknologi' jika search null

    // Panggil service dengan query yang aman
    $articles = $this->newsApiService->fetchArticles($queryToSend);

    // pagination untuk halaman web
    $articlesCollection = collect($articles);
    $perPage = 12;
    $currentPage = request()->get('page', 1);
    $paginatedArticles = new LengthAwarePaginator(
        $articlesCollection->forPage($currentPage, $perPage)->values(), // ->values() untuk mereset key array
        $articlesCollection->count(),
        $perPage,
        $currentPage,
        ['path' => request()->url(), 'query' => request()->query()]
    );

    // Kirim variabel $paginatedArticles ke view
    return view('news.index', [
        'articles' => $paginatedArticles,
        'searchQuery' => $searchQuery
    ]);
}
}
