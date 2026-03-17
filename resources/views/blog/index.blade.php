@extends('layouts.blog')

@section('meta_title', 'AutoPulse - The Definitive Car Blog | Reviews, News & Guides')
@section('meta_description', 'Discover expert car reviews, EV insights, maintenance guides, motorsport coverage, and the latest automotive industry news at AutoPulse.')

@section('structured_data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "Blog",
    "name": "AutoPulse",
    "description": "The definitive car blog covering reviews, news, and guides",
    "url": "{{ route('home') }}",
    "publisher": {
        "@@type": "Organization",
        "name": "AutoPulse",
        "url": "{{ route('home') }}"
    }
}
</script>
@endsection

@section('content')
<!-- Hero Section -->
<section class="bg-dark-900 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4 leading-tight">
                Your Daily Dose of <span class="text-brand-500">Automotive</span> Excellence
            </h1>
            <p class="text-lg text-gray-300 mb-8">Expert car reviews, in-depth guides, and the latest news from the world of automobiles. Written by enthusiasts, for enthusiasts.</p>
        </div>
    </div>
</section>

<!-- Category Filter -->
<section class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('articles.index') }}" class="px-4 py-2 rounded-full text-sm font-medium bg-brand-600 text-white">All</a>
            @foreach($categories as $category)
                <a href="{{ route('categories.show', $category) }}" class="px-4 py-2 rounded-full text-sm font-medium bg-gray-100 text-gray-700 hover:bg-brand-50 hover:text-brand-600 transition">
                    {{ $category->name }} <span class="text-gray-400">({{ $category->articles_count }})</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Article -->
@if($articles->onFirstPage() && $articles->first())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @php $featured = $articles->first(); @endphp
    <article class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition">
        <div class="md:flex">
            <div class="md:w-1/2 bg-gradient-to-br from-dark-800 to-dark-900 flex items-center justify-center p-12">
                <div class="text-center text-white">
                    <span class="text-6xl">&#128663;</span>
                    <p class="text-sm mt-2 text-gray-400">Featured Article</p>
                </div>
            </div>
            <div class="md:w-1/2 p-8 md:p-10 flex flex-col justify-center">
                <div class="flex items-center gap-3 mb-3">
                    <a href="{{ route('categories.show', $featured->category) }}" class="text-xs font-semibold uppercase tracking-wider text-brand-600 bg-brand-50 px-3 py-1 rounded-full">{{ $featured->category->name }}</a>
                    <time class="text-xs text-gray-400" datetime="{{ $featured->published_at->toDateString() }}">{{ $featured->published_at->format('M d, Y') }}</time>
                </div>
                <h2 class="text-2xl md:text-3xl font-bold mb-3">
                    <a href="{{ route('articles.show', $featured) }}" class="hover:text-brand-600 transition">{{ $featured->title }}</a>
                </h2>
                <p class="text-gray-500 mb-4 line-clamp-3">{{ $featured->excerpt }}</p>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-400">{{ $featured->readingTime() }} min read</span>
                    <a href="{{ route('articles.show', $featured) }}" class="text-brand-600 font-semibold text-sm hover:text-brand-700 transition">Read More &rarr;</a>
                </div>
            </div>
        </div>
    </article>
</section>
@endif

<!-- Article Grid -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <h2 class="text-2xl font-bold mb-8">Latest Articles</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($articles->skip($articles->onFirstPage() ? 1 : 0) as $article)
        <article class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition group">
            <div class="bg-gradient-to-br from-gray-100 to-gray-200 h-48 flex items-center justify-center">
                <span class="text-4xl opacity-50 group-hover:scale-110 transition-transform">&#128663;</span>
            </div>
            <div class="p-6">
                <div class="flex items-center gap-3 mb-3">
                    <a href="{{ route('categories.show', $article->category) }}" class="text-xs font-semibold uppercase tracking-wider text-brand-600">{{ $article->category->name }}</a>
                    <time class="text-xs text-gray-400" datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->format('M d, Y') }}</time>
                </div>
                <h3 class="font-bold text-lg mb-2 line-clamp-2">
                    <a href="{{ route('articles.show', $article) }}" class="hover:text-brand-600 transition">{{ $article->title }}</a>
                </h3>
                <p class="text-gray-500 text-sm line-clamp-3 mb-4">{{ $article->excerpt }}</p>
                <div class="flex items-center justify-between text-sm">
                    <span class="text-gray-400">{{ $article->readingTime() }} min read</span>
                    <a href="{{ route('articles.show', $article) }}" class="text-brand-600 font-medium hover:text-brand-700">Read &rarr;</a>
                </div>
            </div>
        </article>
        @endforeach
    </div>

    <div class="mt-10">
        {{ $articles->links() }}
    </div>
</section>
@endsection
