@extends('layouts.blog')

@section('meta_title', $article->meta_title ?: $article->title . ' | AutoPulse')
@section('meta_description', $article->meta_description ?: $article->excerpt)
@section('og_type', 'article')
@section('canonical', route('articles.show', $article))

@section('structured_data')
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "BlogPosting",
    "headline": "{{ $article->title }}",
    "description": "{{ $article->meta_description ?: $article->excerpt }}",
    "datePublished": "{{ $article->published_at->toIso8601String() }}",
    "dateModified": "{{ $article->updated_at->toIso8601String() }}",
    "author": {
        "@@type": "Person",
        "name": "{{ $article->author }}"
    },
    "publisher": {
        "@@type": "Organization",
        "name": "AutoPulse",
        "url": "{{ route('home') }}"
    },
    "mainEntityOfPage": {
        "@@type": "WebPage",
        "@@id": "{{ route('articles.show', $article) }}"
    },
    "articleSection": "{{ $article->category->name }}",
    "wordCount": {{ str_word_count(strip_tags($article->content)) }}
}
</script>

<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "BreadcrumbList",
    "itemListElement": [
        { "@@type": "ListItem", "position": 1, "name": "Home", "item": "{{ route('home') }}" },
        { "@@type": "ListItem", "position": 2, "name": "{{ $article->category->name }}", "item": "{{ route('categories.show', $article->category) }}" },
        { "@@type": "ListItem", "position": 3, "name": "{{ $article->title }}" }
    ]
}
</script>
@endsection

@section('content')
<!-- Breadcrumbs -->
<div class="bg-white border-b">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <nav class="text-sm text-gray-500" aria-label="Breadcrumb">
            <ol class="flex items-center space-x-2">
                <li><a href="{{ route('home') }}" class="hover:text-brand-600 transition">Home</a></li>
                <li><span class="mx-1">/</span></li>
                <li><a href="{{ route('categories.show', $article->category) }}" class="hover:text-brand-600 transition">{{ $article->category->name }}</a></li>
                <li><span class="mx-1">/</span></li>
                <li class="text-gray-800 font-medium truncate max-w-xs">{{ $article->title }}</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Article Header -->
<header class="bg-white pb-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">
        <a href="{{ route('categories.show', $article->category) }}" class="inline-block text-xs font-semibold uppercase tracking-wider text-brand-600 bg-brand-50 px-3 py-1 rounded-full mb-4">{{ $article->category->name }}</a>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-dark-900 leading-tight mb-4">{{ $article->title }}</h1>
        <p class="text-lg text-gray-500 mb-6">{{ $article->excerpt }}</p>
        <div class="flex items-center gap-4 text-sm text-gray-400 border-t pt-4">
            <span class="font-medium text-gray-700">{{ $article->author }}</span>
            <span>&bull;</span>
            <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->format('F j, Y') }}</time>
            <span>&bull;</span>
            <span>{{ $article->readingTime() }} min read</span>
        </div>
    </div>
</header>

<!-- Article Body -->
<article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <div class="prose max-w-none">
        {!! $article->content !!}
    </div>
</article>

<!-- Related Articles -->
@if($relatedArticles->isNotEmpty())
<section class="bg-gray-100 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold mb-8">Related Articles</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedArticles as $related)
            <article class="bg-white rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
                <div class="p-5">
                    <a href="{{ route('categories.show', $related->category) }}" class="text-xs font-semibold uppercase tracking-wider text-brand-600">{{ $related->category->name }}</a>
                    <h3 class="font-bold mt-2 mb-2 line-clamp-2">
                        <a href="{{ route('articles.show', $related) }}" class="hover:text-brand-600 transition">{{ $related->title }}</a>
                    </h3>
                    <p class="text-gray-500 text-sm line-clamp-2">{{ $related->excerpt }}</p>
                    <div class="mt-3 text-sm">
                        <a href="{{ route('articles.show', $related) }}" class="text-brand-600 font-medium hover:text-brand-700">Read &rarr;</a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Browse More -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h2 class="text-2xl font-bold mb-6">Explore More Topics</h2>
    <div class="flex flex-wrap gap-3">
        @foreach($categories as $cat)
        <a href="{{ route('categories.show', $cat) }}" class="px-5 py-2.5 rounded-full text-sm font-medium {{ $cat->id === $article->category_id ? 'bg-brand-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-brand-50 hover:text-brand-600' }} transition">
            {{ $cat->name }} ({{ $cat->articles_count }})
        </a>
        @endforeach
    </div>
</section>
@endsection
