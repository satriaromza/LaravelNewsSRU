<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class NewsApiService
{
    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->baseUrl = config('services.newsapi.url');
        $this->apiKey = config('services.newsapi.key');
    }

    //Mengambil artikel berdasarkan query pencarian
    public function fetchArticles(string $query = 'indonesia')
    {
        // Buat key cache yang unik berdasarkan query
        $cacheKey = 'news_articles_' . \Illuminate\Support\Str::slug($query);
        // Simpan hasil di cache selama 1 jam (3600 detik)
        return Cache::remember($cacheKey, 3600, function () use ($query) { // Fixed: Unclosed '(' on line 25 does not match '}'
        try {
            $response = Http::get($this->baseUrl . 'everything', [
                'q' => $query,
                'apiKey' => $this->apiKey,
                'sortBy' => 'publishedAt',
                'language' => 'id', // berita dalam bahasa Indonesia
            ]);

            if ($response->failed()) { // Catat error jika request gagal
                Log::error('News API request failed: ' . $response->body());
                return [];
            }

            return $response->json()['articles'];

        } catch (\Exception $e) { // jika ada exception misal: DNS, timeout
            Log::error('Exception during News API request: ' . $e->getMessage());
            return [];
        }
    });
}
}
