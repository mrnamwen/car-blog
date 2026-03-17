@extends('layouts.blog')

@section('meta_title', ($category->meta_title ?: $category->name . ' Articles') . ' | AutoPulse')
@section('meta_description', $category->meta_description ?: 'Browse all ' . $category->name . ' articles on AutoPulse. ' . $category->description)

@section('structured_data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "CollectionPage",
    "name": "{{ $category->name }} Articles",
    "description": "{{ $category->description }}",
    "url": "{{ route('categories.show', $category) }}",
    "isPartOf": {
        "@@type": "WebSite",
        "name": "AutoPulse",
        "url": "{{ route('home') }}"
    }
}
</script>

<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "BreadcrumbList",
    "itemListElement": [
        { "@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ route('home') }}" },
        { "@@type": "ListItem", "position": 2, "name": "{{ $category->name }}" }
    ]
}
</script>
@endsection

@section('content')
<section class="bg-dark-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="text-sm text-gray-400 mb-4">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <span class="mx-2">/</span>
            <span class="text-white">{{ $category->name }}</span>
        </nav>
        <h1 class="text-3xl md:text-4xl font-extrabold mb-3">{{ $category->name }}</h1>
        @if($category->description)
            <p class="text-lg text-gray-300 max-w-2xl">{{ $category->description }}</p>
        @endif
    </div>
</section>

<!-- Category Filter -->
<section class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('articles.index') }}" class="px-4 py-2 rounded-full text-sm font-medium bg-gray-100 text-gray-700 hover:bg-brand-50 hover:text-brand-600 transition">All</a>
            @foreach($categories as $cat)
                <a href="{{ route('categories.show', $cat) }}" class="px-4 py-2 rounded-full text-sm font-medium {{ $cat->id === $category->id ? 'bg-brand-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-brand-50 hover:text-brand-600' }} transition">
                    {{ $cat->name }} ({{ $cat->articles_count }})
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    @if($articles->isEmpty())
        <p class="text-gray-500 text-center py-12">No articles in this category yet.</p>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($articles as $article)
            <article class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition group">
                <div class="bg-gradient-to-br from-gray-100 to-gray-200 h-48 flex items-center justify-center">
                    <span class="text-4xl opacity-50 group-hover:scale-110 transition-transform">&#128663;</span>
                </div>
                <div class="p-6">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="text-xs font-semibold uppercase tracking-wider text-brand-600">{{ $article->category->name }}</span>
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
    @endif
</section>
@endsection
