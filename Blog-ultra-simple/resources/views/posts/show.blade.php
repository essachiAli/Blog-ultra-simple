@extends('layouts.app')

@section('title', $post['title'])

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Navigation -->
        <div class="mb-6">
            <a href="{{ route('posts.index') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                ← Retour aux articles
            </a>
        </div>

        <!-- Article principal -->
        <article class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-8">
                <header class="mb-8">
                    <div class="flex justify-between items-center mb-4">
                        <time class="text-gray-500 text-sm">{{ $post['created_at'] }}</time>
                        <span class="px-3 py-1 bg-indigo-100 text-indigo-800 text-xs font-semibold rounded-full">
                            Article
                        </span>
                    </div>

                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">{{ $post['title'] }}</h1>

                    <div class="flex items-center text-gray-600">
                        <span class="font-medium">Par {{ $post['author'] }}</span>
                    </div>
                </header>

                <div class="prose max-w-none text-gray-700 mb-8">
                    <p class="text-lg leading-relaxed">{{ $post['content'] }}</p>
                </div>

                <!-- Informations techniques -->
                <div class="mt-10 pt-6 border-t border-gray-200">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">
                        Informations techniques
                    </h3>
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1 bg-gray-100 text-gray-800 text-xs rounded-full">
                            Slug: {{ $post['slug'] }}
                        </span>
                        <span class="px-3 py-1 bg-gray-100 text-gray-800 text-xs rounded-full">
                            ID: {{ $post['id'] }}
                        </span>
                        <span class="px-3 py-1 bg-gray-100 text-gray-800 text-xs rounded-full">
                            Données simulées
                        </span>
                    </div>
                </div>
            </div>
        </article>

        <!-- Articles récents -->
        @if(count($recentPosts) > 0)
            <div class="mt-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Articles récents</h2>
                <div class="grid gap-6 md:grid-cols-3">
                    @foreach($recentPosts as $recentPost)
                        @if($recentPost['slug'] !== $post['slug'])
                            <div class="bg-white rounded-lg shadow p-5 hover:shadow-md transition">
                                <h3 class="font-bold text-gray-900 mb-2">
                                    <a href="{{ route('posts.show', ['slug' => $recentPost['slug']]) }}"
                                       class="hover:text-indigo-600 transition">
                                        {{ $recentPost['title'] }}
                                    </a>
                                </h3>
                                <p class="text-sm text-gray-600 mb-3">{{ $recentPost['excerpt'] }}</p>
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-500">{{ $recentPost['created_at'] }}</span>
                                    <a href="{{ route('posts.show', ['slug' => $recentPost['slug']]) }}"
                                       class="text-indigo-600 hover:text-indigo-800">
                                        Lire →
                                    </a>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Lien vers la liste -->
        <div class="mt-10 text-center">
            <a href="{{ route('posts.index') }}"
               class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                Voir tous les articles
            </a>
        </div>
    </div>
@endsection
