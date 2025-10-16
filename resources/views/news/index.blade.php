<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Terkini</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Memanggil file CSS  -->
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
</head>
<body>

    <div class="container">
        <header class="header">
            <h1>Berita Terkini</h1>
            <p>Jelajahi berita terbaru dari seluruh dunia</p>
        </header>

        <form action="{{ route('news.index') }}" method="GET" class="search-form">
            <input
                type="text"
                name="search"
                class="search-input"
                placeholder="Cari berita tentang..."
                value="{{ $searchQuery ?? '' }}">
            <button type="submit" class="search-button">Cari</button>
        </form>

        <main class="articles-grid">
            @forelse ($articles as $article)
                <div class="article-card">
                    <img src="{{ $article['urlToImage'] ?? 'https://via.placeholder.com/400x250.png?text=Gambar+Tidak+Tersedia' }}" alt="Gambar Berita">
                    <div class="card-content">
                        <h3>{{ $article['title'] }}</h3>
                        <p>{{ Str::limit($article['description'], 120) }}</p>
                        <a href="{{ $article['url'] }}" target="_blank" class="read-more-link">Baca Selengkapnya →</a>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <p>Maaf, tidak ada artikel yang ditemukan untuk pencarian "{{ $searchQuery }}". Silakan coba kata kunci lain.</p>
                </div>
            @endforelse
        </main>
    </div>

</body>
</html>
