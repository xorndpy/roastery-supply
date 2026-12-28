<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($site['meta_title'] ?? null) ?: ($site['site_name'] ?? config('app.name')))</title>
    <meta name="description" content="@yield('description', $site['meta_description'] ?? ($site['tagline'] ?? ''))">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    <x-seo />
    <x-analytics />
    <x-favicon />
</head>
<body class="shop-ui shop-site min-h-screen bg-stone-50 font-sans text-stone-900 antialiased">
    <x-info-bar />
    <x-shop-navbar />
    @unless(request()->routeIs('wishlist.*', 'customer.cart.*'))<x-ticker />@endunless

    <main>
        @yield('content')
    </main>

    <x-footer :toko="true" />
    @unless(str_contains((string) request()->userAgent(), 'KofflineApp') || request()->routeIs('products.show', 'customer.cart.*', '*checkout*'))<x-bottom-nav />@endunless
    <x-chat-widget />
    <x-cart-toast />
    <x-compare-bar />
    <script>
        // Pilih/batal pilih produk untuk dibandingkan (disimpan di sesi, maks. sesuai batas di server).
        window.toggleCompare = async function (cb) {
            const want = cb.checked; cb.disabled = true;
            try {
                const r = await fetch(cb.dataset.compareUrl, { method: 'POST', headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '' } });
                const j = await r.json();
                cb.checked = r.ok ? !!j.selected : !want;
                if (r.ok) window.dispatchEvent(new CustomEvent('compare:changed', { detail: { count: j.count } }));
                else window.dispatchEvent(new CustomEvent('compare:error', { detail: j.message || 'Tidak bisa menambahkan produk.' }));
                document.querySelectorAll('input[data-compare-url="' + cb.dataset.compareUrl + '"]').forEach(i => i.checked = cb.checked);
            } catch (e) { cb.checked = !want; } finally { cb.disabled = false; }
        };
    </script>

    @stack('scripts')
    <x-confirm-dialog />
</body>
</html>
