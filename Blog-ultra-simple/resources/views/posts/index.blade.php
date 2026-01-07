@extends('layouts.app')

@section('title', 'Liste des articles')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Articles du blog</h1>
        <p class="mt-2 text-gray-600">
            Découvrez tous nos articles. Ce blog utilise des données simulées sans base de données.
        </p>
    </div>

    @if(count($posts) > 0)
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($posts as $post)
                <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <span class="inline-block px-3 py-1 text-xs font-semibold text-indigo-600 bg-indigo-100 rounded-full">
                                    Article
                                </span>
                            </div>
                            <time class="text-sm text-gray-500">{{ $post['created_at'] }}</time>
                        </div>

                        <h2 class="text-xl font-bold text-gray-900 mb-3">
                            <a href="{{ route('posts.show', ['slug' => $post['slug']]) }}"
                               class="hover:text-indigo-600 transition">
                                {{ $post['title'] }}
                            </a>
                        </h2>

                        <p class="text-gray-600 mb-4">{{ $post['excerpt'] }}</p>

                        <div class="flex justify-between items-center mt-6">
                            <span class="text-sm text-gray-500">Par {{ $post['author'] }}</span>
                            <a href="{{ route('posts.show', ['slug' => $post['slug']]) }}"
                               class="text-indigo-600 hover:text-indigo-800 font-medium text-sm">
                                Lire l'article →
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8 text-center">
            <p class="text-gray-600">
                Affichage de {{ count($posts) }} article(s) au total
            </p>
        </div>
    @else
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
            <p class="text-yellow-700">Aucun article disponible pour le moment.</p>
        </div>
    @endif
@endsection
