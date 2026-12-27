@extends('layouts.app')

@section('title', $site['about_title'])

@section('content')
@php
    $paras = fn (?string $t) => array_values(array_filter(preg_split('/\R{2,}/', trim((string) $t))));
    $heroImg = !empty($site['about_header_bg']) ? media_url($site['about_header_bg']) : null;
    $photo = !empty($site['about_photo']) ? media_url($site['about_photo']) : null;

    // Nilai kerja. Ubah sesuai kenyataan usaha Anda; jangan menambahkan klaim yang belum bisa dibuktikan.
    $values = [
        ['Produk resmi', 'Kami hanya menjual produk dari distributor resmi dengan garansi, sehingga keaslian dan perlindungan purna jual terjamin.'],
        ['Rekomendasi yang sesuai', 'Saran kami mengikuti kapasitas dan anggaran usaha Anda, bukan sekadar spesifikasi tertinggi.'],
        ['Dukungan purna jual', 'Teknisi dan suku cadang tersedia agar gangguan peralatan dapat ditangani dengan cepat dan operasional kedai tetap berjalan.'],
        ['Pengiriman yang hati-hati', 'Setiap unit dikemas rapi dan diasuransikan selama pengiriman, karena peralatan berharga perlu tiba dalam kondisi baik.'],
        ['Pendampingan operasional', 'Instalasi di lokasi dan pelatihan dasar bagi tim barista membantu peralatan langsung digunakan secara optimal.'],
        ['Komunikasi yang jelas', 'Tim kami siap menjawab pertanyaan melalui WhatsApp dan email pada jam operasional, dengan informasi yang lugas.'],
    ];
@endphp

{{-- ============ HERO ============ --}}
<section class="relative overflow-hidden bg-[#1a0f0a] text-white">
    {{-- Visual: foto bila ada, kalau tidak pola biji kopi --}}
    <div class="absolute inset-0 lg:inset-y-0 lg:left-auto lg:right-0 lg:w-[60%]">
        @if($heroImg)
            <img src="{{ $heroImg }}" alt="" class="h-full w-full object-cover" fetchpriority="high">
        @else
            <div class="absolute inset-0 bg-gradient-to-br from-[#2b1a10] to-[#4a2f21]"></div>
            <div class="auth-beans absolute inset-0 opacity-90"></div>
            <div class="absolute -right-24 top-1/4 h-96 w-96 rounded-full bg-copper-500/20 blur-3xl"></div>
        @endif
    </div>
    <div class="absolute inset-0 bg-[#1a0f0a]/80 lg:hidden"></div>
    <div class="absolute inset-0 hidden bg-gradient-to-r from-[#1a0f0a] from-[40%] via-[#1a0f0a]/55 via-[62%] to-transparent lg:block"></div>
    <div class="absolute inset-x-0 bottom-0 h-1/4 bg-gradient-to-t from-[#1a0f0a]/70 to-transparent"></div>

    <div class="container-x relative py-16 sm:py-20 lg:py-28">
        <div class="max-w-[34rem]">
            <p class="eyebrow auth-rise !text-copper-300">{{ $site['about_title'] }}</p>
            <h1 class="heading auth-rise mt-4 text-4xl leading-[1.1] sm:text-[3.25rem] [text-wrap:balance]" style="--d:70ms">{{ $site['about_headline'] }}</h1>
            <p class="auth-rise mt-6 text-base leading-relaxed text-stone-100 sm:text-[17px]" style="--d:140ms">{{ $site['about_lead'] }}</p>
        </div>
    </div>
</section>

{{-- ============ PROFIL ============ --}}
<section class="container-x py-16 sm:py-24" aria-labelledby="profil-title">
    <div class="grid gap-10 lg:grid-cols-[5fr_7fr] lg:gap-20">
        <div data-reveal>
            <p class="eyebrow">Profil usaha</p>
            <h2 id="profil-title" class="heading mt-3 text-3xl leading-[1.15] sm:text-[2.25rem] [text-wrap:balance]">Fokus pada peralatan kopi profesional.</h2>
            @if($photo)
                <img src="{{ $photo }}" alt="" loading="lazy" class="mt-8 aspect-[4/3] w-full rounded-xl object-cover">
            @endif
        </div>
        <div class="space-y-5 text-[17px] leading-[1.8] text-stone-600" data-reveal style="--d: 100ms">
            @foreach($paras($site['about_body']) as $paragraph)
                <p>{!! nl2br(e($paragraph)) !!}</p>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ VISI & MISI ============ --}}
@php
    $vision = trim((string) ($site['about_vision'] ?? ''));
    $missions = collect(preg_split('/\R/', (string) ($site['about_mission'] ?? '')))->map(fn ($t) => trim($t))->filter();
@endphp
@if($vision !== '' || $missions->isNotEmpty())
    <section class="container-x grid gap-6 pb-16 md:grid-cols-2 sm:pb-24" aria-label="Visi dan misi">
        @if($vision !== '')
            <div class="rounded-2xl border border-stone-200 bg-white p-6 sm:p-8">
                <h2 class="heading text-2xl">Visi</h2>
                <p class="mt-3 leading-relaxed text-stone-600">{{ $vision }}</p>
            </div>
        @endif
        @if($missions->isNotEmpty())
            <div class="rounded-2xl border border-stone-200 bg-white p-6 sm:p-8">
                <h2 class="heading text-2xl">Misi</h2>
                <ol class="mt-3 list-decimal space-y-2 pl-5 leading-relaxed text-stone-600">
                    @foreach($missions as $mission)<li>{{ $mission }}</li>@endforeach
                </ol>
            </div>
        @endif
    </section>
@endif

{{-- ============ TIM (Admin > Pengaturan > Halaman Tentang) ============ --}}
@php
    $team = collect(range(1, 6))->map(fn ($i) => [
        'name' => trim((string) ($site["team_{$i}_name"] ?? '')),
        'role' => $site["team_{$i}_role"] ?? '',
        'photo' => $site["team_{$i}_photo"] ?? null,
    ])->filter(fn ($m) => $m['name'] !== '');
@endphp
@if($team->isNotEmpty())
    <section class="container-x pb-16 sm:pb-24" aria-labelledby="tim-title">
        <p class="eyebrow text-center">Tim kami</p>
        <h2 id="tim-title" class="heading mt-3 text-center text-3xl sm:text-[2.25rem]">Orang di balik {{ $site['site_name'] }}.</h2>
        <ul class="mt-10 flex flex-wrap justify-center gap-6">
            @foreach($team as $member)
                <li class="text-center" style="width:min(100%,300px)">
                    @if($member['photo'])
                        <img src="{{ media_url($member['photo']) }}" alt="{{ $member['name'] }}" loading="lazy" class="w-full rounded-2xl object-cover" style="aspect-ratio:4/5">
                    @else
                        <div class="flex w-full items-center justify-center rounded-2xl bg-stone-200 text-4xl font-bold text-stone-500" style="aspect-ratio:4/5">{{ mb_substr($member['name'], 0, 1) }}</div>
                    @endif
                    <p class="mt-3 font-semibold text-stone-900">{{ $member['name'] }}</p>
                    <p class="text-sm text-stone-500">{{ $member['role'] }}</p>
                </li>
            @endforeach
        </ul>
    </section>
@endif

{{-- ============ PERJALANAN (milestone, Admin > Milestone) ============ --}}
@if($milestones->isNotEmpty())
    <section id="perjalanan" class="container-x pb-16 sm:pb-24" aria-labelledby="perjalanan-title">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <p class="eyebrow">Perjalanan kami</p>
            <h2 id="perjalanan-title" class="heading mt-3 text-3xl leading-[1.15] [text-wrap:balance] sm:text-[2.25rem]">Dari satu langkah ke langkah berikutnya.</h2>
        </div>
        <div class="mt-14"><x-milestones :items="$milestones" /></div>
    </section>
@endif

{{-- ============ NILAI ============ --}}
<section class="border-y border-stone-200 bg-stone-100/70 py-16 sm:py-24" aria-labelledby="nilai-title">
    <div class="container-x">
        <div class="max-w-xl" data-reveal>
            <p class="eyebrow">Nilai kerja</p>
            <h2 id="nilai-title" class="heading mt-3 text-3xl leading-[1.15] sm:text-[2.25rem] [text-wrap:balance]">Cara kami bekerja bersama pelanggan.</h2>
        </div>
        <ol class="mt-12 grid gap-x-12 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($values as $i => [$title, $desc])
                <li class="val-item" data-reveal style="--d: {{ ($i % 3) * 90 }}ms">
                    <span class="val-no" aria-hidden="true">0{{ $i + 1 }}</span>
                    <h3 class="val-title">{{ $title }}</h3>
                    <p class="val-desc">{{ $desc }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ============ MEREK & REKANAN (dari Admin > Partner) ============ --}}
@if($partners->isNotEmpty())
    <section class="container-x py-16 sm:py-24" aria-labelledby="brand-title" x-data="{ all: false, scroll(d) { $refs.track.scrollBy({ left: d * $refs.track.clientWidth * 0.8, behavior: 'smooth' }) } }">
        <div class="text-center" data-reveal>
            <p class="eyebrow">Merek &amp; rekanan</p>
            <h2 id="brand-title" class="heading mt-3 text-3xl leading-[1.15] sm:text-[2.25rem]">Merek yang kami layani.</h2>
        </div>

        <div x-ref="track" class="mt-10 grid grid-cols-2 gap-3 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden sm:grid-flow-col sm:grid-cols-none sm:grid-rows-2 sm:auto-cols-[calc(33.333%-9.5px)] sm:justify-center sm:gap-3.5 sm:overflow-x-auto sm:scroll-smooth sm:pb-1 lg:auto-cols-[calc(16.666%-11.7px)]" data-reveal style="--d: 100ms">
            @foreach($partners as $p)
                @php
                    $logo = '<img src="' . e(media_url($p->logo)) . '" alt="' . e($p->name) . '" loading="lazy" class="max-h-14 max-w-[75%] object-contain opacity-70 grayscale transition group-hover:opacity-100 group-hover:grayscale-0 sm:max-h-16">';
                    $card = 'group h-28 items-center justify-center rounded-xl border border-stone-200 bg-white p-3 sm:h-32 sm:p-4';
                    $extra = $loop->index >= 6; // di HP hanya 6 merek pertama sampai "Tampilkan semua" ditekan
                @endphp
                @if($p->link)
                    <a href="{{ $p->link }}" target="_blank" rel="noopener noreferrer" @if($extra) :class="all ? 'flex' : 'hidden sm:flex'" @endif class="{{ $card }} {{ $extra ? '' : 'flex' }} transition hover:border-copper-500">{!! $logo !!}</a>
                @else
                    <div @if($extra) :class="all ? 'flex' : 'hidden sm:flex'" @endif class="{{ $card }} {{ $extra ? '' : 'flex' }}">{!! $logo !!}</div>
                @endif
            @endforeach
        </div>

        @if($partners->count() > 6)
            <button type="button" x-show="!all" @click="all = true" class="mt-5 w-full rounded-full border border-stone-300 py-2.5 text-sm font-medium text-stone-700 hover:border-copper-500 sm:hidden">Tampilkan semua merek</button>
        @endif

        @if($partners->count() > 6)
            <div class="mt-6 hidden justify-center gap-3 sm:flex">
                <button type="button" @click="scroll(-1)" class="flex h-10 w-10 items-center justify-center rounded-full border border-stone-200 bg-white hover:border-copper-500" aria-label="Sebelumnya">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 6l-6 6 6 6"/></svg>
                </button>
                <button type="button" @click="scroll(1)" class="flex h-10 w-10 items-center justify-center rounded-full border border-stone-200 bg-white hover:border-copper-500" aria-label="Berikutnya">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 6l6 6-6 6"/></svg>
                </button>
            </div>
        @endif
    </section>
@endif

{{-- ============ CTA ============ --}}
<section class="container-x {{ $partners->isNotEmpty() ? '' : 'pt-16 sm:pt-24' }} pb-4">
    <div class="flex flex-col items-start justify-between gap-6 rounded-2xl bg-brand p-8 text-white sm:flex-row sm:items-center sm:p-10" data-reveal>
        <div>
            <h2 class="heading text-2xl sm:text-3xl">Diskusikan kebutuhan kedai Anda.</h2>
            <p class="mt-1 max-w-md text-sm text-white/80">Tim kami siap membantu memilih peralatan yang sesuai dengan kapasitas dan anggaran usaha Anda.</p>
        </div>
        <a href="{{ route('contact.index') }}" class="btn shrink-0 bg-white text-brand hover:bg-copper-100">Hubungi Kami</a>
    </div>
</section>
@endsection
