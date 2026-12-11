<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Unit Converter - Web Konversi Satuan')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <header class="site-header">
        <div class="container">
            <a href="{{ route('converter.index') }}" class="brand-title">
                Unit Converter
            </a>

            <x-category-nav
                :categories="$categories ?? []"
                :active-category="$activeCategory ?? null"
            />
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            @yield('content')
        </div>
    </main>

</body>
</html>