<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="header">
                        <div class="flex-grow"></div>
                        <a href="{{ route('admin.articles.create') }}" class="btn btn-create">+ Add New Article</a>
                    </div>

                    <!-- Notifikasi Sukses  -->
                    @if (session('success'))
                        <div class="alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="table-container overflow-x-auto">
                        <table class="articles-table">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Summary</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($articles as $article)
                                    <tr>
                                        <td>
                                            @if ($article->image_url)
                                                <img src="{{ asset('storage/' . $article->image_url) }}" alt="Article Image" width="100" class="rounded">
                                            @else
                                                <span class="text-gray-500 text-sm">No Image</span>
                                            @endif
                                        </td>
                                        <td>{{ $article->title }}</td>
                                        <td>{{ Str::limit($article->summary, 70) }}</td>
                                        <td class="actions-cell">
                                            <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-edit">Edit</a>
                                            <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Yakin mau hapus artikel ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-delete">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4">Belum ada artikel.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
