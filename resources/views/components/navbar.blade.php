{{-- Navbar COMPANY PROFILE. Tanpa keranjang dan login: itu urusan toko (lihat x-shop-navbar). --}}
@php
    $links = [
        ['Beranda', 'home', 'home'],
        ['Produk', 'products.index', 'products.*'],
        ['Tentang', 'about', 'about'],
        ['Artikel', 'articles.index', 'articles.*'],
        ['Cabang', 'branches.index', 'branches.*'],
        ['FAQ', 'faq', 'faq'],
        ['Kontak', 'contact.index', 'contact.*'],
    ];
@endphp

{{-- Tanpa backdrop-blur di <header>: efek itu membuat panel menu mobile (fixed) terpotong setinggi header. --}}
<header x-data="{ open: false }" :style="open ? 'z-index:60' : ''"
        @keydown.escape.window="open = false"
        class="sticky top-0 z-40 border-b border-stone-200 bg-white">
    <div class="container-x flex h-16 items-center gap-6 lg:h-20">
        <a href="{{ route('home') }}" class="heading shrink-0 text-[22px] leading-none text-brand">
            @if(!empty($site['site_logo']))
                <img src="{{ media_url($site['site_logo']) }}" alt="{{ $site['site_name'] }}" class="h-14 w-auto lg:h-16">
            @else
                {{ $site['site_name'] }}
            @endif
        </a>

        <nav class="hidden flex-1 items-center gap-5 text-sm lg:flex xl:gap-7" aria-label="Menu utama">
            @foreach($links as [$label, $route, $pattern])
                <a href="{{ route($route) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif
                   class="{{ request()->routeIs($pattern) ? 'font-medium text-stone-900' : 'text-stone-500 hover:text-stone-900' }} transition">{{ $label }}</a>
            @endforeach
        </nav>

        {{-- Akun dari beranda (desktop): satu ikon, isinya Masuk / Daftar atau menu akun --}}
        <div x-data="{ menu: false }" @keydown.escape.window="menu = false" class="relative hidden lg:block">
            <button type="button" @click="menu = !menu" :aria-expanded="menu.toString()" aria-haspopup="true"
                    class="flex h-11 items-center gap-1.5 rounded-full px-2 text-stone-800 transition hover:text-copper-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-copper-500"
                    aria-label="{{ auth()->check() ? 'Menu akun' : 'Masuk atau daftar' }}">
                @auth
                    <x-avatar :user="auth()->user()" :size="28" />
                @else
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.8"/><path d="M4.5 20c.6-3.6 3.6-5.6 7.5-5.6s6.9 2 7.5 5.6"/></svg>
                @endauth
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
            </button>
            <div x-show="menu" x-cloak @click.outside="menu = false" x-transition.opacity
                 class="absolute right-0 mt-2 w-52 overflow-hidden rounded-lg border border-stone-200 bg-white py-1 text-sm shadow-lg shadow-stone-900/5">
                @auth
                    @if(auth()->user()->hasAnyRole(['super_admin', 'admin', 'staff', 'gudang', 'keuangan']))
                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 font-medium text-copper-600 hover:bg-stone-50">Panel Admin</a>
                    @endif
                    <a href="{{ route('customer.dashboard') }}" class="block px-4 py-2 hover:bg-stone-50">Dashboard</a>
                    <a href="{{ route('customer.orders.index') }}" class="block px-4 py-2 hover:bg-stone-50">Pesanan Saya</a>
                    <a href="{{ route('customer.profile.edit') }}" class="block px-4 py-2 hover:bg-stone-50">Profil</a>
                    <form method="POST" action="{{ route('logout') }}" class="border-t border-stone-100">@csrf
                        <button type="submit" class="w-full px-4 py-2 text-left text-red-600 hover:bg-stone-50">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block px-4 py-2 hover:bg-stone-50">Masuk</a>
                    <a href="{{ route('register') }}" class="block px-4 py-2 font-medium text-copper-600 hover:bg-stone-50">Daftar</a>
                @endauth
            </div>
        </div>

        <div class="ml-auto flex items-center gap-4 lg:hidden">
            <button type="button" @click="open = true" class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-copper-500 focus-visible:ring-offset-2" aria-label="Buka menu" :aria-expanded="open">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 8h16M4 16h10"/></svg>
            </button>
        </div>
    </div>

    {{-- Menu mobile: panel samping, bukan layar penuh --}}
    <x-mobile-drawer label="Menu utama">
        <x-slot:header>
            <a href="{{ route('home') }}" class="heading block truncate text-lg leading-none text-brand">
                @if(!empty($site['site_logo']))
                    <img src="{{ media_url($site['site_logo']) }}" alt="{{ $site['site_name'] }}" class="h-9 w-auto">
                @else
                    {{ $site['site_name'] }}
                @endif
            </a>
        </x-slot:header>

        <nav aria-label="Menu mobile">
            @foreach($links as [$label, $route, $pattern])
                @php $active = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}" @if($active) aria-current="page" @endif
                   class="flex min-h-12 items-center border-b border-stone-100 border-l-4 pr-5 text-[15px] {{ $active ? 'border-l-copper-500 bg-stone-50 pl-4 font-semibold text-brand' : 'border-l-transparent pl-4 font-medium text-stone-800 hover:bg-stone-50' }}">{{ $label }}</a>
            @endforeach
        </nav>

        <x-slot:footer>
            <div class="grid grid-cols-2 gap-2">
                @auth
                    <a href="{{ route('customer.dashboard') }}" class="col-span-2 flex min-h-11 items-center justify-center gap-2 rounded-xl bg-stone-100 px-3 text-sm font-medium"><x-avatar :user="auth()->user()" :size="24" /> Akun saya</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline !min-h-11 !rounded-xl">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary !min-h-11 !rounded-xl">Daftar</a>
                @endauth
            </div>
            @if(!empty($site['tagline']))
                <p class="mt-3 text-sm text-stone-600">{{ $site['tagline'] }}</p>
            @endif
        </x-slot:footer>
    </x-mobile-drawer>
</header>
