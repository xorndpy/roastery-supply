{{-- Navbar TOKO. Jangan pakai backdrop-blur di <header>: itu membuat menu mobile (fixed) terpotong. --}}
@php
    // $navCats dan $cartCount datang dari App\View\Composers\ShopNavComposer.
    $navLink = 'rounded-full px-3.5 py-2 text-stone-600 transition hover:bg-stone-100 hover:text-stone-900';
@endphp

@php $hasNav = !request()->routeIs('products.show', 'customer.cart.*', '*checkout*'); @endphp
<style>
    .sembunyi { display: none !important; }
    @media (max-width: 1023px) { .sembunyi-hp { display: none !important; } }
</style>
<header @buka-cari.window="s = true; window.scrollTo(0, 0); $nextTick(() => document.getElementById('shop-search-m')?.focus())" x-data="{ open: false, cat: false, s: {{ request('search') ? 'true' : 'false' }} }" :style="open ? 'z-index:60' : ''" @keydown.escape.window="open = false; cat = false; s = false" class="sticky top-0 z-40 border-b border-stone-200 bg-white">
    <div class="container-x relative flex h-14 items-center gap-3 sm:h-16 lg:h-20 lg:gap-8">
        <a href="{{ route('products.index') }}" class="shrink-0 leading-none">
            @if(!empty($site['site_logo']))
                <img src="{{ media_url($site['site_logo']) }}" alt="{{ $site['site_name'] }}" class="h-9 w-auto sm:h-12 lg:h-16">
            @else
                <span class="heading block text-xl text-brand sm:text-[22px]">{{ $site['site_name'] }}</span>
            @endif
        </a>

        {{-- Menu desktop --}}
        <nav class="hidden items-center gap-1 self-stretch text-sm lg:flex" aria-label="Menu toko">
            <a href="{{ route('home') }}" class="{{ $navLink }}">Beranda</a>
            <a href="{{ route('products.index') }}" class="{{ $navLink }} {{ request()->routeIs('products.index') ? '!bg-stone-100 font-medium !text-stone-900' : '' }}">Produk</a>

            <div class="flex items-center self-stretch" x-data="{ aktif: 0 }" @mouseenter="cat = true" @mouseleave="cat = false" @keydown.escape="cat = false">
                <button type="button" @click="cat = !cat" :aria-expanded="cat" class="{{ $navLink }} inline-flex items-center gap-1.5">
                    Kategori
                    <svg class="h-3.5 w-3.5 transition" :class="cat && 'rotate-180'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                </button>
                {{-- Mega menu: kategori di kiri, isinya di kanan --}}
                <div x-show="cat" x-cloak x-transition.opacity class="absolute inset-x-4 top-full z-50">
                    <div class="flex h-[420px] overflow-hidden rounded-b-xl border border-stone-200 bg-white shadow-2xl shadow-stone-900/20">
                        <ul class="w-60 shrink-0 space-y-1 overflow-y-auto border-r border-stone-200 p-4">
                            @foreach($navCats as $i => $c)
                                <li>
                                    <a href="{{ route('products.index', ['category' => $c->slug]) }}" @mouseenter="aktif = {{ $i }}" @focus="aktif = {{ $i }}"
                                       class="block rounded-lg px-4 py-3 text-[15px] font-semibold"
                                       :class="aktif === {{ $i }} ? 'bg-copper-50 text-copper-700' : 'text-stone-700'">{{ $c->name }}</a>
                                </li>
                            @endforeach
                        </ul>
                        <div class="flex-1 overflow-y-auto p-5">
                            @foreach($navCats as $i => $c)
                                <ul x-show="aktif === {{ $i }}" class="grid grid-cols-3 gap-3 xl:grid-cols-4">
                                    @foreach($c->children->isNotEmpty() ? $c->children : collect([$c]) as $item)
                                        <li>
                                            <a href="{{ route('products.index', ['category' => $item->slug]) }}" class="flex h-[72px] items-center gap-3 rounded-lg border border-stone-200 px-3 hover:border-copper-500">
                                                @if($item->image)
                                                    <img src="{{ media_url($item->image) }}" alt="" loading="lazy" class="h-12 w-12 shrink-0 object-contain">
                                                @else
                                                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-stone-100 font-bold text-stone-500">{{ mb_substr($item->name, 0, 1) }}</span>
                                                @endif
                                                <span class="text-[13px] font-medium text-stone-800">{{ $c->children->isNotEmpty() ? $item->name : 'Semua ' . $item->name }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ route('products.brands') }}" class="{{ $navLink }} {{ request()->routeIs('products.brands') ? '!bg-stone-100 font-medium !text-stone-900' : '' }}">Merek</a>
            <a href="{{ route('faq') }}" class="{{ $navLink }}">Bantuan</a>
        </nav>

        {{-- Pencarian desktop --}}
        <form action="{{ route('products.index') }}" method="GET" role="search" class="relative hidden flex-1 md:block lg:ml-auto lg:max-w-md"
              x-data="suggest(@js(route('products.suggest')))" x-init="q = @js((string) request('search'))" @click.outside="close()">
            <label for="shop-search" class="sr-only">Cari produk</label>
            <div class="relative">
                <input id="shop-search" type="search" name="search" x-ref="input" x-model="q" @input="onInput()" @focus="if (q.trim().length >= 2 && total) open = true" @keydown.arrow-down.prevent="focusFirst()" @keydown.escape="close()"
                       role="combobox" aria-autocomplete="list" aria-controls="suggest-d" :aria-expanded="open.toString()" placeholder="Cari produk…" autocomplete="off"
                       class="h-10 w-full rounded-full border border-stone-300 bg-stone-50 pl-4 pr-12 text-sm placeholder:text-stone-500 focus:border-copper-500 focus:bg-white focus:ring-4 focus:ring-copper-500/15">
                <button type="submit" class="absolute right-1 top-1 flex h-8 w-8 items-center justify-center rounded-full bg-brand text-white transition hover:bg-brand-dark" aria-label="Cari">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="M16 16l4 4"/></svg>
                </button>
            </div>
            <x-search-suggest id="suggest-d" />
        </form>

        <div class="ml-auto flex items-center gap-1 md:ml-0 lg:gap-4">
            {{-- Tombol cari (HP): pencarian tidak lagi memakan satu baris permanen di header --}}
            <button type="button" @click="s = !s; if (s) $nextTick(() => document.getElementById('shop-search-m')?.focus())" :aria-expanded="s.toString()" aria-controls="shop-search-m-wrap"
                    class="{{ $hasNav ? 'sembunyi' : '' }} flex h-11 w-11 items-center justify-center rounded-full text-stone-800 hover:bg-stone-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-copper-500 md:hidden" aria-label="Cari produk">
                <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="M16 16l4 4"/></svg>
            </button>

            <a href="{{ route('wishlist.index') }}" aria-label="Wishlist" class="hidden h-11 w-11 items-center justify-center rounded-full text-stone-800 hover:text-copper-700 lg:flex">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M12 20S4 15 4 9a4 4 0 018-1 4 4 0 018 1c0 6-8 11-8 11z"/></svg>
            </a>
            <a href="{{ route('customer.cart.index') }}" class="{{ $hasNav ? 'sembunyi-hp' : '' }} relative flex h-11 w-11 items-center justify-center rounded-full text-stone-800 hover:text-copper-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-copper-500 lg:h-auto lg:w-auto" aria-label="Keranjang belanja{{ $cartCount > 0 ? ', ' . $cartCount . ' item' : '' }}">
                <svg class="h-[24px] w-[24px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 4h2.2l2.1 10.2a1.5 1.5 0 0 0 1.5 1.2h8.4a1.5 1.5 0 0 0 1.5-1.1L20 8H6.2"/><circle cx="9.5" cy="19.5" r="1.2"/><circle cx="17" cy="19.5" r="1.2"/>
                </svg>
                @if($cartCount > 0)
                    <span class="absolute right-0 top-0.5 flex h-[18px] min-w-[18px] lg:-right-2.5 lg:-top-2 items-center justify-center rounded-full bg-copper-500 px-1 text-[10px] font-semibold text-white">{{ $cartCount }}</span>
                @endif
            </a>

            <div class="hidden items-center gap-3 text-sm lg:flex">
                @auth
                    <div x-data="{ menu: false }" class="relative">
                        <button @click="menu = !menu" class="flex items-center gap-2 text-stone-800 hover:text-copper-600" :aria-expanded="menu">
                            <x-avatar :user="auth()->user()" :size="28" />
                            {{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
                        </button>
                        <div x-show="menu" x-cloak @click.outside="menu = false" x-transition.opacity class="absolute right-0 mt-3 w-52 overflow-hidden rounded-lg border border-stone-200 bg-white py-1 shadow-lg shadow-stone-900/5">
                            @if(auth()->user()->hasAnyRole(['super_admin', 'admin', 'staff', 'gudang', 'keuangan']))
                                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm font-medium text-copper-600 hover:bg-stone-50">Panel Admin</a>
                            @endif
                            <a href="{{ route('customer.dashboard') }}" class="block px-4 py-2 text-sm hover:bg-stone-50">Dashboard</a>
                            <a href="{{ route('customer.orders.index') }}" class="block px-4 py-2 text-sm hover:bg-stone-50">Pesanan Saya</a>
                            <a href="{{ route('customer.service.index') }}" class="block px-4 py-2 text-sm hover:bg-stone-50">Garansi & Servis</a>
                            <a href="{{ route('customer.returns.index') }}" class="block px-4 py-2 text-sm hover:bg-stone-50">Retur Saya</a>
                            <a href="{{ route('customer.profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-stone-50">Profil</a>
                            <form method="POST" action="{{ route('logout') }}" class="border-t border-stone-100">@csrf
                                <button type="submit" class="w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-stone-50">Keluar</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-stone-800 hover:text-copper-600">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm !rounded-full">Daftar</a>
                @endauth
            </div>

            {{-- Tombol menu mobile --}}
            <div x-data="{ akun: false }" class="relative lg:hidden">
                <button type="button" @click="akun = !akun" class="flex h-11 w-11 items-center justify-center rounded-full text-stone-800" aria-label="Akun">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0"/></svg>
                </button>
                <div x-show="akun" x-cloak @click.outside="akun = false" class="absolute right-0 z-50 mt-2 w-48 rounded-lg border border-stone-200 bg-white py-1 text-sm shadow-lg">
                    @auth
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-3">Profil</a>
                        <a href="{{ route('customer.orders.index') }}" class="block px-4 py-3">Pesanan Saya</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf<button class="w-full px-4 py-3 text-left text-red-600">Keluar</button></form>
                    @else
                        <a href="{{ route('login') }}" class="block px-4 py-3">Masuk</a>
                        <a href="{{ route('register') }}" class="block px-4 py-3">Daftar</a>
                    @endauth
                    <a href="{{ route('faq') }}" class="block border-t border-stone-100 px-4 py-3">Bantuan</a>
                </div>
            </div>
            <button @click="open = true" class="sembunyi ml-1 flex h-11 w-11 items-center justify-center rounded-xl text-stone-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-copper-500 lg:hidden" aria-label="Buka menu" :aria-expanded="open">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>

    {{-- Pencarian mobile: muncul saat ikon cari ditekan (terbuka otomatis bila sedang mencari) --}}
    <div id="shop-search-m-wrap" x-show="s" x-cloak x-transition.opacity.duration.150ms class="border-t border-stone-100 md:hidden">
        <form action="{{ route('products.index') }}" method="GET" role="search" class="container-x relative py-2.5"
              x-data="suggest(@js(route('products.suggest')))" x-init="q = @js((string) request('search'))" @click.outside="close()">
            <label for="shop-search-m" class="sr-only">Cari produk</label>
            <input x-ref="input" id="shop-search-m" type="search" name="search" x-model="q" @input="onInput()" @keydown.arrow-down.prevent="focusFirst()" @keydown.escape="close()" aria-controls="suggest-m" :aria-expanded="open.toString()" placeholder="Cari produk…" enterkeyhint="search" autocomplete="off"
                   class="h-11 w-full rounded-full border border-stone-300 bg-stone-50 px-4 text-base placeholder:text-stone-500 focus:border-copper-500 focus:ring-4 focus:ring-copper-500/15">
            <div class="relative"><x-search-suggest id="suggest-m" /></div>
        </form>
    </div>

    {{-- Menu mobile: panel samping, bukan layar penuh --}}
    <x-mobile-drawer label="Menu toko">
        <x-slot:header>
            <a href="{{ route('home') }}" class="heading block truncate text-lg leading-none text-brand">{{ $site['site_name'] }}</a>
        </x-slot:header>

        @php
            $row = 'flex min-h-12 w-full items-center justify-between border-b border-stone-100 border-l-4 border-l-transparent pl-4 pr-5 text-[15px] font-medium text-stone-800 hover:bg-stone-50';
        @endphp
        <nav x-data="{ prod: false }" aria-label="Menu mobile">
            <button type="button" @click="prod = !prod" class="{{ $row }}" :aria-expanded="prod.toString()">
                Produk
                <svg class="h-4 w-4 transition" :class="prod && 'rotate-180'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
            </button>
            <div x-show="prod" x-cloak class="border-b border-stone-100 bg-stone-50 py-1 text-sm">
                <a href="{{ route('products.index') }}" class="flex min-h-11 items-center pl-8 pr-5 font-semibold text-copper-700">Semua produk</a>
                @foreach($navCats as $c)
                    <a href="{{ route('products.index', ['category' => $c->slug]) }}" class="flex min-h-11 items-center pl-8 pr-5 text-stone-800">{{ $c->name }}</a>
                    @foreach($c->children->take(5) as $ch)
                        <a href="{{ route('products.index', ['category' => $ch->slug]) }}" class="flex min-h-10 items-center pl-12 pr-5 text-stone-600">{{ $ch->name }}</a>
                    @endforeach
                @endforeach
            </div>

            <a href="{{ route('products.brands') }}" class="{{ $row }}">Merek</a>
            <a href="{{ route('home') }}" class="{{ $row }}">Beranda</a>
            <a href="{{ route('about') }}" class="{{ $row }}">Tentang Kami</a>
            <a href="{{ route('faq') }}" class="{{ $row }}">Bantuan</a>
            <a href="{{ route('contact.index') }}" class="{{ $row }}">Hubungi Kami</a>
        </nav>

        <x-slot:footer>
            @auth
                <div class="grid grid-cols-2 gap-2 text-sm font-medium">
                    <a href="{{ route('customer.dashboard') }}" class="col-span-2 flex min-h-11 items-center justify-center gap-2 rounded-xl bg-stone-100 px-3"><x-avatar :user="auth()->user()" :size="24" /> Akun Saya</a>
                    <a href="{{ route('customer.orders.index') }}" class="flex min-h-11 items-center justify-center rounded-xl bg-stone-100 px-3">Pesanan</a>
                    <a href="{{ route('customer.service.index') }}" class="flex min-h-11 items-center justify-center rounded-xl bg-stone-100 px-3">Garansi</a>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">@csrf
                    <button class="flex min-h-11 w-full items-center justify-center rounded-xl border border-red-200 px-3 text-sm font-medium text-red-700">Keluar</button>
                </form>
            @else
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('login') }}" class="btn btn-outline !min-h-11 !rounded-xl">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary !min-h-11 !rounded-xl">Daftar</a>
                </div>
            @endauth
        </x-slot:footer>
    </x-mobile-drawer>
</header>
