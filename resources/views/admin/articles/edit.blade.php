<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <!-- Menampilkan Error Validasi  -->
                    @if ($errors->any())
                        <div class="alert-danger">
                            <strong class="font-bold"> Sepertinya ada yang salah.</strong>
                            <ul class="list-disc mt-2 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!--  Form untuk mengedit artikel -->
                    <form action="{{ route('admin.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $article->title) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="summary">Summary</label>
                            <input type="text" name="summary" id="summary" class="form-control" value="{{ old('summary', $article->summary) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="content">Content</label>
                            <textarea name="content" id="content" class="form-control" required>{{ old('content', $article->content) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="image">Ganti Gambar </label>
                            <input type="file" name="image" id="image" class="form-control p-2 border">

                            @if ($article->image_url)
                                <div class="mt-4">
                                    <p class="font-semibold">Gambar Saat Ini:</p>
                                    <img src="{{ asset('storage/' . $article->image_url) }}" alt="Current Image" class="mt-2 rounded" style="max-width: 200px; height: auto;">
                                </div>
                            @endif
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn btn-submit" style="background-color: #3b82f6;">Update Artikel</button>
                            <a href="{{ route('admin.articles.index') }}" class="link-cancel">Batal</a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
