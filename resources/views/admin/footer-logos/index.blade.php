@extends('layouts.admin')

@section('title', 'Logo Footer')

@section('content')
<div class="space-y-6">
    <a href="{{ route('admin.settings.index') }}" class="text-sm font-medium hover:underline">&larr; Pengaturan</a>
    @if(session('success'))<p class="rounded-lg bg-green-50 px-4 py-2 text-sm text-green-800">{{ session('success') }}</p>@endif
    @if($errors->any())<p class="rounded-lg bg-red-50 px-4 py-2 text-sm text-red-800">{{ $errors->first() }}</p>@endif

    @foreach($groups as $key => $group)
        <section class="rounded-xl border border-stone-200 bg-white p-5">
            <h2 class="mb-3 font-semibold">{{ $group['title'] }}</h2>
            <ul class="mb-4 flex flex-wrap gap-3">
                @forelse($group['files'] as $file)
                    <li class="flex flex-col items-center gap-2 rounded-lg border border-stone-200 p-3">
                        <img src="{{ asset("images/footer/$key/$file") }}" alt="{{ $file }}" class="h-8 w-24 object-contain">
                        <form method="POST" action="{{ route('admin.footer-logos.destroy', $key) }}">
                            @csrf @method('DELETE')
                            <input type="hidden" name="file" value="{{ $file }}">
                            <button class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                        </form>
                    </li>
                @empty
                    <li class="text-sm text-stone-500">Belum ada logo.</li>
                @endforelse
            </ul>
            <form method="POST" action="{{ route('admin.footer-logos.store', $key) }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-3">
                @csrf
                <input type="file" name="logos[]" accept="image/png,image/jpeg,image/webp" multiple required class="text-sm">
                <button class="btn btn-primary btn-sm">Unggah</button>
            </form>
            <p class="mt-2 text-xs text-stone-500">PNG transparan disarankan, tinggi 60 px, maks 512 KB per file.</p>
        </section>
    @endforeach
</div>
@endsection
