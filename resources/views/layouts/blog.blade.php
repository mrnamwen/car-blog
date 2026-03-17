<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('meta_title', 'AutoPulse - The Definitive Car Blog')</title>
    <meta name="description" content="@yield('meta_description', 'AutoPulse covers everything automotive: in-depth car reviews, EV insights, maintenance guides, motorsport coverage, and the latest industry news.')">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- Open Graph -->
    <meta property="og:title" content="@yield('meta_title', 'AutoPulse - The Definitive Car Blog')">
    <meta property="og:description" content="@yield('meta_description', 'AutoPulse covers everything automotive.')">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="AutoPulse">
    @if(View::hasSection('og_image'))
    <meta property="og:image" content="@yield('og_image')">
    @endif

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('meta_title', 'AutoPulse')">
    <meta name="twitter:description" content="@yield('meta_description')">

    <!-- JSON-LD Structured Data -->
    @yield('structured_data')

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: { 50: '#fef2f2', 100: '#fee2e2', 500: '#ef4444', 600: '#dc2626', 700: '#b91c1c', 800: '#991b1b', 900: '#7f1d1d' },
                        dark: { 50: '#f8fafc', 100: '#f1f5f9', 200: '#e2e8f0', 700: '#334155', 800: '#1e293b', 900: '#0f172a' }
                    }
                }
            }
        }
    </script>
    <style>
        .prose h2 { font-size: 1.5rem; font-weight: 700; margin-top: 2rem; margin-bottom: 1rem; color: #1e293b; }
        .prose h3 { font-size: 1.25rem; font-weight: 600; margin-top: 1.5rem; margin-bottom: 0.75rem; color: #334155; }
        .prose p { margin-bottom: 1rem; line-height: 1.75; color: #475569; }
        .prose ul, .prose ol { margin-bottom: 1rem; padding-left: 1.5rem; color: #475569; }
        .prose li { margin-bottom: 0.5rem; line-height: 1.75; }
        .prose ul { list-style-type: disc; }
        .prose ol { list-style-type: decimal; }
        .prose a { color: #dc2626; text-decoration: underline; }
        .prose a:hover { color: #991b1b; }
        .prose blockquote { border-left: 4px solid #dc2626; padding-left: 1rem; margin: 1.5rem 0; font-style: italic; color: #64748b; }
        .prose strong { color: #1e293b; }
    </style>
</head>
<body class="bg-gray-50 text-dark-800 antialiased">
    <!-- Navigation -->
    <nav class="bg-dark-900 text-white sticky top-0 z-50 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <svg class="w-8 h-8 text-brand-500" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/></svg>
                    <span class="text-xl font-bold tracking-tight">Auto<span class="text-brand-500">Pulse</span></span>
                </a>
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="hover:text-brand-500 transition">Home</a>
                    <a href="{{ route('articles.index') }}" class="hover:text-brand-500 transition">Blog</a>
                    @if(isset($categories))
                        @foreach($categories->take(5) as $cat)
                            <a href="{{ route('categories.show', $cat) }}" class="hover:text-brand-500 transition">{{ $cat->name }}</a>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark-900 text-gray-400 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-2 mb-4">
                        <svg class="w-8 h-8 text-brand-500" fill="currentColor" viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/></svg>
                        <span class="text-xl font-bold text-white">Auto<span class="text-brand-500">Pulse</span></span>
                    </div>
                    <p class="text-sm leading-relaxed max-w-md">AutoPulse is your trusted source for automotive journalism. From detailed car reviews and EV deep-dives to maintenance tips and motorsport coverage, we bring you the stories that matter to car enthusiasts.</p>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4">Categories</h3>
                    <ul class="space-y-2 text-sm">
                        @if(isset($categories))
                            @foreach($categories as $cat)
                                <li><a href="{{ route('categories.show', $cat) }}" class="hover:text-brand-500 transition">{{ $cat->name }}</a></li>
                            @endforeach
                        @endif
                    </ul>
                </div>
                <div>
                    <h3 class="text-white font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-brand-500 transition">Home</a></li>
                        <li><a href="{{ route('articles.index') }}" class="hover:text-brand-500 transition">All Articles</a></li>
                        <li><a href="{{ route('sitemap') }}" class="hover:text-brand-500 transition">Sitemap</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-sm text-center">
                <p>&copy; {{ date('Y') }} AutoPulse. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
