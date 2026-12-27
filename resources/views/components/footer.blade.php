@props(['toko' => false])
@php
    $wa = !empty($site['contact_whatsapp']) ? preg_replace('/\D/', '', $site['contact_whatsapp']) : null;
    $socials = array_filter([
        'whatsapp'  => $wa ? 'https://wa.me/' . $wa : null,
        'instagram' => $site['social_instagram'] ?? null,
        'tiktok'    => $site['social_tiktok'] ?? null,
        'linkedin'  => $site['social_linkedin'] ?? null,
        'facebook'  => $site['social_facebook'] ?? null,
        'youtube'   => $site['social_youtube'] ?? null,
    ]);
    $columns = [
        $site['site_name'] => [['Tentang Kami', 'about'], ['Katalog', 'products.index'], ['Merek', 'products.brands'], ['Artikel', 'articles.index'], ['Cabang', 'branches.index']],
        'Bantuan' => [['FAQ', 'faq'], ['Lacak Pesanan', 'customer.orders.index'], ['Syarat & Ketentuan', 'legal.terms'], ['Kebijakan Privasi', 'legal.privacy']],
        'Customer Care' => [['Hubungi Kami', 'contact.index'], ['Bandingkan Produk', 'compare.index'], ['Wishlist', 'wishlist.index']],
    ];
    $couriers = \App\Models\ShippingMethod::active()->orderBy('sort_order')->pluck('name');
    $payments = collect(explode(',', (string) ($site['footer_payments'] ?? '')))->map(fn ($t) => trim($t))->filter();
    if ($payments->isEmpty()) {
        $payments = collect(['Transfer Bank']);
        if (app(\App\Services\Payments\MidtransService::class)->configured()) $payments->prepend('Pembayaran Online Midtrans');
    }
    $contacts = array_filter([
        ['pin',   $site['contact_address'] ?? null, null],
        ['mail',  $site['contact_email'] ?? null, !empty($site['contact_email']) ? 'mailto:' . $site['contact_email'] : null],
        ['phone', $site['contact_phone'] ?? null, !empty($site['contact_phone']) ? 'tel:' . preg_replace('/[^0-9+]/', '', $site['contact_phone']) : null],
    ], fn ($c) => filled($c[1]));
@endphp

<footer class="mt-12 border-t border-stone-200 bg-white">
    <div class="container-x grid gap-10 py-10 lg:grid-cols-[1.4fr_2fr]">
        <div>
            <h4 class="mb-4 text-base font-bold text-stone-900">Kontak Kami</h4>
            <ul class="space-y-3 text-sm text-stone-600">
                @foreach($contacts as [$icon, $text, $href])
                    <li class="flex items-start gap-3">
                        <x-ui-icon :name="$icon" class="mt-0.5 h-4 w-4 shrink-0" />
                        @if($href)<a href="{{ $href }}" class="break-all hover:text-copper-600">{{ $text }}</a>@else<span class="whitespace-pre-line">{{ $text }}</span>@endif
                    </li>
                @endforeach
                @if(!empty($site['contact_hours']))<li class="pl-7 text-xs">{{ $site['contact_hours'] }}</li>@endif
            </ul>
            @if($socials)
                <h4 class="mb-3 mt-6 text-base font-bold text-stone-900">Ikuti Kami</h4>
                <div class="flex flex-wrap gap-2.5">
                    @foreach($socials as $name => $url)
                        @php
                            $logo = (glob(public_path("images/footer/sosmed/*$name*.{png,jpg,jpeg,webp}"), GLOB_BRACE) ?: [])[0] ?? null;
                            $color = ['whatsapp' => '#25D366', 'instagram' => 'linear-gradient(45deg,#F58529,#DD2A7B,#8134AF)', 'tiktok' => '#000', 'facebook' => '#1877F2', 'youtube' => '#FF0000'][$name] ?? '#44403c';
                        @endphp
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ ucfirst($name) }}" class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-full text-white" @unless($logo) style="background:{{ $color }}" @endunless>
                            @if($logo)
                                <img src="{{ asset('images/footer/sosmed/' . rawurlencode(basename($logo))) }}" alt="" class="h-full w-full object-contain">
                            @else
                                <x-ui-icon :name="$name" class="h-5 w-5" />
                            @endif
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="grid grid-cols-2 gap-8 sm:grid-cols-3">
            @foreach($columns as $title => $links)
                <div>
                    <h4 class="mb-4 text-base font-bold text-stone-900">{{ $title }}</h4>
                    <ul class="space-y-3 text-sm">
                        @foreach($links as [$label, $route])
                            <li><a href="{{ route($route) }}" class="text-stone-600 hover:text-copper-600">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>

    @if($toko)
    {{-- Logo: taruh file di public/images/footer/{pembayaran,pengiriman,keamanan}. Tanpa file, tampil teks. --}}
    <style>
        .flogo-grid { display: grid; gap: 2rem; }
        @media (min-width: 768px) { .flogo-grid { grid-template-columns: 2.2fr 1fr 1.4fr; } }
        .flogo { display: flex; align-items: center; justify-content: center; width: 104px; height: 56px; padding: 10px 12px; background: #fff; border: 1px solid #e7e5e4; border-radius: 6px; }
        .flogo img { width: 100%; height: 100%; object-fit: contain; filter: brightness(1.08); }
    </style>
    <div class="container-x flogo-grid border-t border-stone-200 py-8">
        @foreach(['pembayaran' => ['Metode Pembayaran', $payments], 'keamanan' => ['Keamanan Berbelanja', collect()], 'pengiriman' => ['Jasa Pengiriman', $couriers]] as $folder => [$title, $names])
            @php $logos = glob(public_path("images/footer/$folder/*.{png,jpg,jpeg,webp,svg,PNG,JPG}"), GLOB_BRACE) ?: []; @endphp
            @if($logos || $names->isNotEmpty())
                <div>
                    <h4 class="mb-4 text-base font-bold text-stone-900">{{ $title }}</h4>
                    <ul class="flex flex-wrap items-center gap-2.5">
                        @forelse($logos as $file)
                            <li class="flogo"><img src="{{ asset("images/footer/$folder/" . rawurlencode(basename($file))) }}" alt="{{ pathinfo($file, PATHINFO_FILENAME) }}" loading="lazy"></li>
                        @empty
                            @foreach($names as $item)<li class="rounded-md border border-stone-200 px-3 py-1.5 text-xs font-semibold text-stone-700">{{ $item }}</li>@endforeach
                        @endforelse
                    </ul>
                </div>
            @endif
        @endforeach
    </div>
    @endif

    <div class="border-t border-stone-200">
        <div class="container-x flex flex-wrap items-center justify-between gap-x-6 gap-y-2 py-5 text-xs text-stone-600">
            <span>&copy; {{ date('Y') }} {{ $site['site_name'] }}. Seluruh hak cipta dilindungi.@if(!empty($site['company_npwp'])) <span class="whitespace-nowrap">&middot; NPWP {{ $site['company_npwp'] }}</span>@endif</span>
            <nav aria-label="Kebijakan" class="flex flex-wrap gap-x-5 gap-y-1">
                <a href="{{ route('legal.privacy') }}" class="hover:text-copper-600 hover:underline">Kebijakan Privasi</a>
                <a href="{{ route('legal.terms') }}" class="hover:text-copper-600 hover:underline">Syarat &amp; Ketentuan</a>
                <button type="button" data-koff-open hidden class="hover:text-copper-600 hover:underline">Pengaturan cookie</button>
            </nav>
        </div>
    </div>
</footer>
<x-cookie-consent />
